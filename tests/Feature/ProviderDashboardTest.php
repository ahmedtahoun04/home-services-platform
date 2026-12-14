<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\ProviderApplication;
use App\Models\Service;
use App\Models\User;
use App\Notifications\HomelyNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProviderDashboardTest extends TestCase
{
    use RefreshDatabase;

    private function approvedProviderWithService(User $user, Service $service): ProviderApplication
    {
        $application = ProviderApplication::create([
            'user_id' => $user->id,
            'phone' => '+90 555 111 2233',
            'service_category' => $service->category,
            'experience_years' => 5,
            'district' => 'Şişli',
            'bio' => 'Experienced home service professional.',
            'status' => ProviderApplication::STATUS_APPROVED,
        ]);

        $application->services()->attach($service);

        return $application;
    }

    public function test_approved_provider_sees_bookings_for_assigned_services(): void
    {
        $providerUser = User::factory()->create();
        $service = Service::factory()->create();
        $this->approvedProviderWithService($providerUser, $service);
        $booking = Booking::factory()->create(['service_id' => $service->id]);

        $this->actingAs($providerUser)
            ->get(route('provider.dashboard'))
            ->assertOk()
            ->assertSee($service->name)
            ->assertSee('Booking #'.$booking->id);
    }

    public function test_provider_can_approve_assigned_booking_and_customer_is_notified(): void
    {
        $providerUser = User::factory()->create();
        $customer = User::factory()->create();
        $service = Service::factory()->create();
        $this->approvedProviderWithService($providerUser, $service);
        $booking = Booking::factory()->create([
            'user_id' => $customer->id,
            'service_id' => $service->id,
            'status' => Booking::STATUS_PENDING,
        ]);

        $this->actingAs($providerUser)
            ->patch(route('provider.bookings.status', $booking), [
                'status' => Booking::STATUS_APPROVED,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => Booking::STATUS_APPROVED,
        ]);

        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $customer->id,
            'notifiable_type' => User::class,
            'type' => HomelyNotification::class,
        ]);

        $notification = $customer->notifications()->firstOrFail();
        $this->assertSame('Booking status updated', $notification->data['title']);
    }


    public function test_provider_can_mark_approved_booking_completed_and_customer_is_notified(): void
    {
        $providerUser = User::factory()->create();
        $customer = User::factory()->create();
        $service = Service::factory()->create();
        $this->approvedProviderWithService($providerUser, $service);
        $booking = Booking::factory()->create([
            'user_id' => $customer->id,
            'service_id' => $service->id,
            'status' => Booking::STATUS_APPROVED,
        ]);

        $this->actingAs($providerUser)
            ->patch(route('provider.bookings.status', $booking), [
                'status' => Booking::STATUS_COMPLETED,
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => Booking::STATUS_COMPLETED,
        ]);

        $notification = $customer->notifications()->firstOrFail();
        $this->assertSame('Booking status updated', $notification->data['title']);
        $this->assertStringContainsString('is now Completed', $notification->data['message']);
    }

    public function test_provider_can_filter_dashboard_bookings_by_status(): void
    {
        $providerUser = User::factory()->create();
        $service = Service::factory()->create();
        $this->approvedProviderWithService($providerUser, $service);

        $pending = Booking::factory()->create([
            'service_id' => $service->id,
            'status' => Booking::STATUS_PENDING,
        ]);
        $approved = Booking::factory()->create([
            'service_id' => $service->id,
            'status' => Booking::STATUS_APPROVED,
        ]);

        $this->actingAs($providerUser)
            ->get(route('provider.dashboard', ['status' => Booking::STATUS_APPROVED]))
            ->assertOk()
            ->assertSee('Booking #'.$approved->id)
            ->assertDontSee('Booking #'.$pending->id);
    }


    public function test_provider_can_filter_cancelled_bookings_and_see_cancelled_count(): void
    {
        $providerUser = User::factory()->create();
        $service = Service::factory()->create();
        $this->approvedProviderWithService($providerUser, $service);

        $cancelled = Booking::factory()->create([
            'service_id' => $service->id,
            'status' => Booking::STATUS_CANCELLED,
        ]);
        Booking::factory()->create([
            'service_id' => $service->id,
            'status' => Booking::STATUS_PENDING,
        ]);

        $this->actingAs($providerUser)
            ->get(route('provider.dashboard', ['status' => Booking::STATUS_CANCELLED]))
            ->assertOk()
            ->assertSee('Cancelled bookings')
            ->assertSee('Booking #'.$cancelled->id)
            ->assertSee('bg-rose-50 text-rose-700', false)
            ->assertSee('>1</p>', false);
    }

    public function test_provider_cannot_update_booking_for_unassigned_service(): void
    {
        $providerUser = User::factory()->create();
        $service = Service::factory()->create();
        $otherService = Service::factory()->create();
        $this->approvedProviderWithService($providerUser, $service);
        $booking = Booking::factory()->create(['service_id' => $otherService->id]);

        $this->actingAs($providerUser)
            ->patch(route('provider.bookings.status', $booking), [
                'status' => Booking::STATUS_APPROVED,
            ])
            ->assertNotFound();

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => Booking::STATUS_PENDING,
        ]);
    }
}
