<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\ProviderApplication;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IntegratedHomelyTest extends TestCase
{
    use RefreshDatabase;

    private function provider(Service $service): User
    {
        $provider = User::factory()->create();
        $application = ProviderApplication::create([
            'user_id' => $provider->id, 'phone' => '555',
            'district' => 'Fatih', 'service_category' => $service->category,
            'experience_years' => 3, 'bio' => 'Experienced provider',
            'status' => ProviderApplication::STATUS_APPROVED,
        ]);
        $application->services()->attach($service);

        return $provider;
    }

    private function appointment(Service $service): array
    {
        return [
            'service_id' => $service->id, 'booking_time' => '12:00',
            'booking_date' => now('Europe/Istanbul')->addDays(4)->nextWeekday()->toDateString(),
            'district' => 'Fatih', 'address' => 'Example Street 12',
        ];
    }

    public function test_only_selected_provider_receives_the_booking_and_message_on_a_shared_service(): void
    {
        $service = Service::factory()->create();
        $customer = User::factory()->create();
        $chosen = $this->provider($service);
        $other = $this->provider($service);
        $data = $this->appointment($service);
        $this->actingAs($customer)->get(route('appointment', $service))->assertOk()->assertSee($chosen->name)->assertSee($other->name);
        $this->postJson('/bookings', $data)->assertJsonValidationErrors('provider_id');
        $this->postJson('/bookings', $data + ['provider_id' => $customer->id])->assertJsonValidationErrors('provider_id');
        $this->postJson('/bookings', $data + ['provider_id' => $chosen->id])->assertCreated();
        $booking = Booking::sole();
        $this->assertSame($chosen->id, $booking->provider_id);
        $this->assertSame($chosen->name, $booking->snapshot['provider']);
        $this->post(route('messages.store', $booking), ['body' => 'Confirm the address'])->assertRedirect();

        $this->actingAs($other)->get(route('provider.dashboard'))->assertOk()->assertDontSee('Booking #'.$booking->id);
        $this->get(route('messages.show', $booking))->assertNotFound();
        $this->patch(route('provider.bookings.status', $booking), ['status' => 'Approved'])->assertNotFound();
        $this->getJson(route('inbox.counts'))->assertJsonPath('notifications', 0)->assertJsonPath('messages', 0);

        $this->actingAs($chosen)->getJson(route('inbox.counts'))->assertJsonPath('notifications', 2)->assertJsonPath('messages', 1);
        $this->get(route('messages.show', $booking))->assertSee('Confirm the address');
        $this->getJson(route('inbox.counts'))->assertJsonPath('messages', 0);
        $this->patch(route('provider.bookings.status', $booking), ['status' => 'Completed'])->assertSessionHasErrors('status');
        $this->patch(route('provider.bookings.status', $booking), ['status' => 'Approved'])->assertRedirect();
        $this->assertSame('Approved', $booking->refresh()->history[1]['action']);
        $this->assertSame($chosen->name, $booking->history[1]['actor']);
    }

    public function test_calendar_blocks_the_same_provider_across_services_but_allows_another_provider(): void
    {
        $a = Service::factory()->create();
        $b = Service::factory()->create();
        $first = $this->provider($a);
        $second = $this->provider($a);
        ProviderApplication::where('user_id', $first->id)->firstOrFail()->services()->attach($b);

        $this->actingAs(User::factory()->create())
            ->postJson('/bookings', $this->appointment($a) + ['provider_id' => $first->id])->assertCreated();
        $this->postJson('/bookings', $this->appointment($b))->assertJsonValidationErrors('booking_time');
        $this->get(route('appointment', $b))->assertOk()->assertViewHas('reserved',
            fn ($reserved) => $reserved[$first->id][$this->appointment($b)['booking_date']] === ['12:00']);
        $this->postJson('/bookings', $this->appointment($a) + ['provider_id' => $second->id])->assertCreated();
    }

    public function test_html_slots_and_existing_twelve_hour_reservations_use_the_same_calendar(): void
    {
        $service = Service::factory()->create();
        $this->actingAs(User::factory()->create());
        $payload = $this->appointment($service);
        Booking::factory()->create([
            'service_id' => $service->id, 'booking_date' => $payload['booking_date'],
            'booking_time' => '12:00 PM', 'status' => Booking::STATUS_PENDING,
        ]);
        $this->postJson('/bookings', $payload)->assertJsonValidationErrors('booking_time');
        $this->get(route('appointment', $service))->assertViewHas('reserved',
            fn ($reserved) => $reserved[0][$payload['booking_date']] === ['12:00']);
        Booking::sole()->forceFill(['status' => Booking::STATUS_CANCELLED])->save();
        foreach (['09:30', '10:15', '11:30', '12:00', '14:00', '15:15', '16:30', '17:45'] as $slot) {
            $this->postJson('/bookings', ['booking_time' => $slot] + $payload)->assertCreated();
        }
    }

    public function test_direct_questions_and_booking_messages_have_independent_read_counts(): void
    {
        $customer = User::factory()->create();
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $booking = Booking::factory()->create(['user_id' => $customer->id]);
        $thread = route('messages', [$booking->service, $customer->id]);
        $this->actingAs($customer)->post($thread, ['body' => 'Service question'])->assertRedirect();
        $this->post(route('messages.store', $booking), ['body' => 'Appointment question'])->assertRedirect();
        $this->actingAs($admin)->getJson(route('inbox.counts'))->assertJsonPath('direct', 1)->assertJsonPath('bookings', 1)->assertJsonPath('messages', 2);
        $this->get($thread)->assertSee('Service question');
        $this->getJson(route('inbox.counts'))->assertJsonPath('messages', 1);
        $this->get(route('messages.show', $booking))->assertSee('Appointment question');
        $this->getJson(route('inbox.counts'))->assertJsonPath('messages', 0);
    }

    public function test_changing_password_preserves_homely_profile_and_requires_confirmation(): void
    {
        $user = User::factory()->create(['password' => 'Example1234', 'profile' => ['phone' => '555', 'district' => 'Fatih']]);
        $changes = ['name' => $user->name, 'email' => $user->email, 'password' => 'Updated1234', 'current_password' => 'Example1234'];
        $this->actingAs($user)->patch(route('profile.update'), $changes)->assertSessionHasErrors('password');
        $this->patch(route('profile.update'), $changes + ['password_confirmation' => 'Updated1234'])->assertSessionHasNoErrors();
        $this->assertSame('Fatih', $user->refresh()->profile['district']);
        $this->assertSame('555', $user->profile['phone']);
    }
}
