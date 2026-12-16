<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\ProviderApplication;
use App\Models\Service;
use App\Models\User;
use App\Notifications\HomelyNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingMessageTest extends TestCase
{
    use RefreshDatabase;

    private function providerFor(User $user, Service $service): ProviderApplication
    {
        $provider = ProviderApplication::create([
            'user_id' => $user->id,
            'phone' => '+90 555 111 2233',
            'service_category' => $service->category,
            'experience_years' => 4,
            'district' => 'Şişli',
            'bio' => 'Experienced professional providing reliable home services in Istanbul.',
            'status' => ProviderApplication::STATUS_APPROVED,
        ]);

        $provider->services()->attach($service);

        return $provider;
    }

    public function test_booking_customer_can_open_and_send_messages(): void
    {
        $customer = User::factory()->create();
        $service = Service::factory()->create();
        $booking = Booking::factory()->create(['user_id' => $customer->id, 'service_id' => $service->id]);

        $this->actingAs($customer)
            ->get(route('messages.show', $booking))
            ->assertOk()
            ->assertSee('Start the conversation');

        $this->actingAs($customer)
            ->post(route('messages.store', $booking), ['body' => 'Hello, I have a question.'])
            ->assertRedirect(route('messages.show', $booking).'#latest-message');

        $this->assertDatabaseHas('booking_messages', [
            'booking_id' => $booking->id,
            'sender_id' => $customer->id,
            'body' => 'Hello, I have a question.',
        ]);
    }

    public function test_assigned_approved_provider_can_open_booking_conversation(): void
    {
        $customer = User::factory()->create();
        $providerUser = User::factory()->create();
        $service = Service::factory()->create();
        $booking = Booking::factory()->create(['user_id' => $customer->id, 'service_id' => $service->id]);
        $this->providerFor($providerUser, $service);

        $this->actingAs($providerUser)
            ->get(route('messages.show', $booking))
            ->assertOk()
            ->assertSee($service->name);
    }

    public function test_unassigned_user_cannot_read_or_send_booking_messages(): void
    {
        $customer = User::factory()->create();
        $outsider = User::factory()->create();
        $booking = Booking::factory()->create(['user_id' => $customer->id]);

        $this->actingAs($outsider)
            ->get(route('messages.show', $booking))
            ->assertNotFound();

        $this->actingAs($outsider)
            ->post(route('messages.store', $booking), ['body' => 'Unauthorized'])
            ->assertNotFound();

        $this->assertDatabaseCount('booking_messages', 0);
    }

    public function test_provider_dashboard_displays_unread_message_count_for_its_bookings(): void
    {
        $customer = User::factory()->create();
        $providerUser = User::factory()->create();
        $service = Service::factory()->create();
        $booking = Booking::factory()->create(['user_id' => $customer->id, 'service_id' => $service->id]);
        $this->providerFor($providerUser, $service);

        $booking->messages()->create([
            'sender_id' => $customer->id,
            'body' => 'Can you confirm the appointment?',
        ]);

        $this->actingAs($providerUser)
            ->get(route('provider.dashboard'))
            ->assertOk()
            ->assertSee('Message customer')
            ->assertSee('>1</span>', false);
    }

    public function test_new_booking_message_notifies_the_other_conversation_participant(): void
    {
        $customer = User::factory()->create();
        $providerUser = User::factory()->create();
        $service = Service::factory()->create();
        $booking = Booking::factory()->create([
            'user_id' => $customer->id,
            'service_id' => $service->id,
        ]);
        $this->providerFor($providerUser, $service);

        $this->actingAs($customer)
            ->post(route('messages.store', $booking), ['body' => 'Could you confirm the appointment?'])
            ->assertRedirect(route('messages.show', $booking).'#latest-message');

        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $providerUser->id,
            'notifiable_type' => User::class,
            'type' => HomelyNotification::class,
        ]);

        $notification = $providerUser->notifications()->firstOrFail();
        $this->assertSame('New booking message', $notification->data['title']);
        $this->assertSame(route('messages.show', $booking), $notification->data['url']);
    }

    public function test_whitespace_only_booking_messages_are_rejected(): void
    {
        $customer = User::factory()->create();
        $booking = Booking::factory()->create(['user_id' => $customer->id]);

        $this->actingAs($customer)
            ->from(route('messages.show', $booking))
            ->post(route('messages.store', $booking), ['body' => "   \n\t  "])
            ->assertRedirect(route('messages.show', $booking))
            ->assertSessionHasErrors('body');

        $this->assertDatabaseCount('booking_messages', 0);
    }

    public function test_provider_reply_notifies_customer_and_customer_can_read_it(): void
    {
        $customer = User::factory()->create();
        $providerUser = User::factory()->create();
        $service = Service::factory()->create();
        $booking = Booking::factory()->create([
            'user_id' => $customer->id,
            'service_id' => $service->id,
        ]);
        $this->providerFor($providerUser, $service);

        $this->actingAs($providerUser)
            ->post(route('messages.store', $booking), ['body' => 'I can confirm your appointment.'])
            ->assertRedirect(route('messages.show', $booking).'#latest-message');

        $notification = $customer->notifications()->firstOrFail();
        $this->assertSame('New booking message', $notification->data['title']);
        $this->assertSame(route('messages.show', $booking), $notification->data['url']);

        $message = $booking->messages()->firstOrFail();
        $this->actingAs($customer)
            ->get(route('messages.show', $booking))
            ->assertOk()
            ->assertSee('I can confirm your appointment.');

        $this->assertNotNull($message->fresh()->read_at);
    }

    public function test_guest_cannot_open_messages(): void
    {
        $this->get(route('messages.index'))->assertRedirect(route('login'));
    }
}
