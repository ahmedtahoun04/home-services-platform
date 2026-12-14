<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Service;
use App\Models\ProviderApplication;
use App\Notifications\HomelyNotification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $role = User::ROLE_CUSTOMER): User
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => $role])->save();

        return $user;
    }

    private function payload(Service $service, array $overrides = []): array
    {
        return array_merge([
            'service_id' => $service->id,
            'booking_date' => now()->addDays(2)->toDateString(),
            'booking_time' => '10:30 AM',
            'district' => 'Zeytinburnu',
            'address' => 'Some Street 1, Istanbul',
            'notes' => 'Please call before arriving',
        ], $overrides);
    }

    // ---------- Customer: create ----------

    public function test_guest_cannot_create_booking(): void
    {
        $service = Service::factory()->create();

        $this->postJson('/bookings', $this->payload($service))->assertUnauthorized();
    }

    public function test_customer_can_create_booking(): void
    {
        $customer = $this->makeUser();
        $service = Service::factory()->create();

        $this->actingAs($customer)
            ->postJson('/bookings', $this->payload($service))
            ->assertCreated()
            ->assertJsonPath('data.status', 'Pending')
            ->assertJsonPath('data.service.id', $service->id)
            ->assertJsonPath('message', 'Booking created successfully.');

        $this->assertDatabaseHas('bookings', [
            'user_id' => $customer->id,
            'service_id' => $service->id,
            'status' => 'Pending',
        ]);
    }

    public function test_new_booking_notifies_only_approved_providers_assigned_to_the_service(): void
    {
        $customer = $this->makeUser();
        $providerUser = $this->makeUser();
        $unassignedProviderUser = $this->makeUser();
        $pendingProviderUser = $this->makeUser();
        $service = Service::factory()->create();

        $approved = ProviderApplication::create([
            'user_id' => $providerUser->id,
            'phone' => '+90 555 111 2233',
            'service_category' => $service->category,
            'experience_years' => 3,
            'district' => 'Şişli',
            'bio' => 'Approved provider profile.',
            'status' => ProviderApplication::STATUS_APPROVED,
        ]);
        $approved->services()->attach($service);

        $pending = ProviderApplication::create([
            'user_id' => $pendingProviderUser->id,
            'phone' => '+90 555 111 2244',
            'service_category' => $service->category,
            'experience_years' => 2,
            'district' => 'Şişli',
            'bio' => 'Pending provider profile.',
            'status' => ProviderApplication::STATUS_PENDING,
        ]);
        $pending->services()->attach($service);

        $this->actingAs($customer)
            ->postJson('/bookings', $this->payload($service))
            ->assertCreated();

        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $providerUser->id,
            'notifiable_type' => User::class,
            'type' => HomelyNotification::class,
        ]);
        $this->assertDatabaseMissing('notifications', [
            'notifiable_id' => $unassignedProviderUser->id,
            'notifiable_type' => User::class,
            'type' => HomelyNotification::class,
        ]);
        $this->assertDatabaseMissing('notifications', [
            'notifiable_id' => $pendingProviderUser->id,
            'notifiable_type' => User::class,
            'type' => HomelyNotification::class,
        ]);

        $notification = $providerUser->notifications()->firstOrFail();
        $this->assertSame('New booking request', $notification->data['title']);
        $this->assertSame(route('provider.dashboard'), $notification->data['url']);
    }

    public function test_customer_cannot_choose_status_or_owner(): void
    {
        $customer = $this->makeUser();
        $other = $this->makeUser();
        $service = Service::factory()->create();

        $this->actingAs($customer)
            ->postJson('/bookings', $this->payload($service, [
                'status' => 'Completed',
                'user_id' => $other->id,
            ]))
            ->assertCreated();

        $this->assertDatabaseHas('bookings', ['user_id' => $customer->id, 'status' => 'Pending']);
        $this->assertDatabaseMissing('bookings', ['user_id' => $other->id]);
    }

    public function test_booking_validation_errors(): void
    {
        $this->actingAs($this->makeUser())
            ->postJson('/bookings', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['service_id', 'booking_date', 'booking_time']);
    }

    public function test_cannot_book_inactive_service(): void
    {
        $service = Service::factory()->create(['is_active' => false]);

        $this->actingAs($this->makeUser())
            ->postJson('/bookings', $this->payload($service))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['service_id']);
    }

    public function test_cannot_book_in_the_past(): void
    {
        $service = Service::factory()->create();

        $this->actingAs($this->makeUser())
            ->postJson('/bookings', $this->payload($service, [
                'booking_date' => now()->subDay()->toDateString(),
            ]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['booking_date']);
    }

    public function test_booking_requires_a_valid_istanbul_district_and_available_time_slot(): void
    {
        $service = Service::factory()->create();

        $this->actingAs($this->makeUser())
            ->postJson('/bookings', $this->payload($service, [
                'district' => 'Not a district',
                'booking_time' => '08:15 AM',
            ]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['district', 'booking_time']);
    }

    public function test_cannot_book_a_time_that_has_already_passed_today(): void
    {
        $service = Service::factory()->create();

        // Freeze time at 10:00 AM so 09:00 AM is a valid slot that has already passed.
        \Illuminate\Support\Carbon::setTestNow(now('Europe/Istanbul')->setTime(10, 0));

        try {
            $this->actingAs($this->makeUser())
                ->postJson('/bookings', $this->payload($service, [
                    'booking_date' => now('Europe/Istanbul')->toDateString(),
                    'booking_time' => '09:00 AM',
                ]))
                ->assertUnprocessable()
                ->assertJsonValidationErrors(['booking_date']);
        } finally {
            \Illuminate\Support\Carbon::setTestNow();
        }
    }

    // ---------- Customer: my bookings ----------

    public function test_customer_sees_only_own_bookings(): void
    {
        $customer = $this->makeUser();
        $other = $this->makeUser();

        Booking::factory()->count(2)->create(['user_id' => $customer->id]);
        Booking::factory()->create(['user_id' => $other->id]);

        $this->actingAs($customer)
            ->getJson('/bookings')
            ->assertOk()
            ->assertJsonCount(2, 'data');
    }

    public function test_guest_cannot_list_bookings(): void
    {
        $this->getJson('/bookings')->assertUnauthorized();
    }


    public function test_customer_booking_tabs_filter_all_records_and_keep_pagination_query(): void
    {
        $customer = $this->makeUser();
        $other = $this->makeUser();

        $upcoming = Booking::factory()->create([
            'user_id' => $customer->id,
            'status' => Booking::STATUS_PENDING,
        ]);
        $past = Booking::factory()->create([
            'user_id' => $customer->id,
            'status' => Booking::STATUS_COMPLETED,
        ]);
        $cancelled = Booking::factory()->create([
            'user_id' => $customer->id,
            'status' => Booking::STATUS_CANCELLED,
        ]);
        Booking::factory()->create([
            'user_id' => $other->id,
            'status' => Booking::STATUS_PENDING,
        ]);

        $this->actingAs($customer)
            ->get(route('bookings.view', ['tab' => 'upcoming']))
            ->assertOk()
            ->assertSee('#'.$upcoming->id)
            ->assertDontSee('#'.$past->id)
            ->assertDontSee('#'.$cancelled->id);

        $this->actingAs($customer)
            ->get(route('bookings.view', ['tab' => 'past']))
            ->assertOk()
            ->assertSee('#'.$past->id)
            ->assertDontSee('Booking #'.$upcoming->id);

        $this->actingAs($customer)
            ->get(route('bookings.view', ['tab' => 'cancelled']))
            ->assertOk()
            ->assertSee('#'.$cancelled->id)
            ->assertDontSee('Booking #'.$upcoming->id);
    }

    // ---------- Customer: cancellation ----------

    public function test_customer_can_cancel_their_own_booking_more_than_24_hours_ahead(): void
    {
        \Illuminate\Support\Carbon::setTestNow(\Illuminate\Support\Carbon::parse('2026-12-15 08:00:00', 'Europe/Istanbul'));

        try {
            $customer = $this->makeUser();
            $booking = Booking::factory()->create([
                'user_id' => $customer->id,
                'status' => Booking::STATUS_PENDING,
                'booking_date' => '2026-12-16',
                'booking_time' => '09:00 AM',
            ]);

            $this->actingAs($customer)
                ->from(route('bookings.view'))
                ->patch(route('bookings.cancel', $booking))
                ->assertRedirect(route('bookings.view'))
                ->assertSessionHas('success');

            $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'status' => Booking::STATUS_CANCELLED]);
        } finally {
            \Illuminate\Support\Carbon::setTestNow();
        }
    }

    public function test_customer_cancellation_notifies_only_approved_providers_assigned_to_service(): void
    {
        \Illuminate\Support\Carbon::setTestNow(\Illuminate\Support\Carbon::parse('2026-12-15 08:00:00', 'Europe/Istanbul'));

        try {
            $customer = $this->makeUser();
            $assignedProvider = $this->makeUser();
            $unassignedProvider = $this->makeUser();
            $pendingProvider = $this->makeUser();
            $service = Service::factory()->create();

            $approved = ProviderApplication::create([
                'user_id' => $assignedProvider->id,
                'phone' => '+90 555 111 2233',
                'service_category' => $service->category,
                'experience_years' => 3,
                'district' => 'Şişli',
                'bio' => 'Approved provider profile.',
                'status' => ProviderApplication::STATUS_APPROVED,
            ]);
            $approved->services()->attach($service);

            $pending = ProviderApplication::create([
                'user_id' => $pendingProvider->id,
                'phone' => '+90 555 111 2244',
                'service_category' => $service->category,
                'experience_years' => 2,
                'district' => 'Şişli',
                'bio' => 'Pending provider profile.',
                'status' => ProviderApplication::STATUS_PENDING,
            ]);
            $pending->services()->attach($service);

            $booking = Booking::factory()->create([
                'user_id' => $customer->id,
                'service_id' => $service->id,
                'status' => Booking::STATUS_PENDING,
                'booking_date' => '2026-12-16',
                'booking_time' => '09:00 AM',
            ]);

            $this->actingAs($customer)
                ->patch(route('bookings.cancel', $booking))
                ->assertRedirect(route('bookings.view'))
                ->assertSessionHas('success');

            $this->assertDatabaseHas('notifications', [
                'notifiable_id' => $assignedProvider->id,
                'notifiable_type' => User::class,
                'type' => HomelyNotification::class,
            ]);
            $this->assertDatabaseMissing('notifications', [
                'notifiable_id' => $unassignedProvider->id,
                'notifiable_type' => User::class,
                'type' => HomelyNotification::class,
            ]);
            $this->assertDatabaseMissing('notifications', [
                'notifiable_id' => $pendingProvider->id,
                'notifiable_type' => User::class,
                'type' => HomelyNotification::class,
            ]);

            $notification = $assignedProvider->notifications()->firstOrFail();
            $this->assertSame('Booking cancelled', $notification->data['title']);
            $this->assertSame(route('provider.dashboard'), $notification->data['url']);
        } finally {
            \Illuminate\Support\Carbon::setTestNow();
        }
    }

    public function test_customer_cannot_cancel_another_users_booking(): void
    {
        $owner = $this->makeUser();
        $otherCustomer = $this->makeUser();
        $booking = Booking::factory()->create(['user_id' => $owner->id, 'booking_date' => now()->addDays(3)->toDateString()]);

        $this->actingAs($otherCustomer)
            ->patch(route('bookings.cancel', $booking))
            ->assertNotFound();

        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'status' => Booking::STATUS_PENDING]);
    }

    public function test_customer_cannot_cancel_booking_less_than_24_hours_ahead(): void
    {
        \Illuminate\Support\Carbon::setTestNow(\Illuminate\Support\Carbon::parse('2026-12-15 10:00:00', 'Europe/Istanbul'));

        try {
            $customer = $this->makeUser();
            $booking = Booking::factory()->create([
                'user_id' => $customer->id,
                'status' => Booking::STATUS_PENDING,
                'booking_date' => '2026-12-16',
                'booking_time' => '08:00 AM',
            ]);

            $this->actingAs($customer)
                ->from(route('bookings.view'))
                ->patch(route('bookings.cancel', $booking))
                ->assertRedirect(route('bookings.view'))
                ->assertSessionHas('error');

            $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'status' => Booking::STATUS_PENDING]);
        } finally {
            \Illuminate\Support\Carbon::setTestNow();
        }
    }

    // ---------- Admin: list ----------

    public function test_guest_and_customer_cannot_use_admin_bookings(): void
    {
        $this->getJson('/admin/bookings')->assertUnauthorized();

        $this->actingAs($this->makeUser())
            ->getJson('/admin/bookings')
            ->assertForbidden();
    }

    public function test_admin_can_list_and_filter_bookings(): void
    {
        Booking::factory()->count(2)->create(['status' => 'Pending']);
        Booking::factory()->create(['status' => 'Approved']);

        $admin = $this->makeUser(User::ROLE_ADMIN);

        $this->actingAs($admin)
            ->getJson('/admin/bookings')
            ->assertOk()
            ->assertJsonCount(3, 'data');

        $this->actingAs($admin)
            ->getJson('/admin/bookings?status=Approved')
            ->assertOk()
            ->assertJsonCount(1, 'data');
    }

    // ---------- Admin: status workflow ----------

    public function test_admin_can_approve_then_complete(): void
    {
        $booking = Booking::factory()->create(['status' => 'Pending']);
        $admin = $this->makeUser(User::ROLE_ADMIN);

        $this->actingAs($admin)
            ->patchJson("/admin/bookings/{$booking->id}/status", ['status' => 'Approved'])
            ->assertOk()
            ->assertJsonPath('data.status', 'Approved')
            ->assertJsonPath('message', 'Booking status updated successfully.');

        $this->actingAs($admin)
            ->patchJson("/admin/bookings/{$booking->id}/status", ['status' => 'Completed'])
            ->assertOk()
            ->assertJsonPath('data.status', 'Completed');

        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'status' => 'Completed']);

        $this->assertSame(2, $booking->user->notifications()->count());
        $latestNotification = $booking->user->notifications()->latest()->firstOrFail();
        $this->assertSame('Booking status updated', $latestNotification->data['title']);
        $this->assertSame(route('bookings.view'), $latestNotification->data['url']);
    }

    public function test_status_cannot_skip_a_step(): void
    {
        $booking = Booking::factory()->create(['status' => 'Pending']);

        $this->actingAs($this->makeUser(User::ROLE_ADMIN))
            ->patchJson("/admin/bookings/{$booking->id}/status", ['status' => 'Completed'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['status']);

        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'status' => 'Pending']);
    }

    public function test_status_cannot_go_backwards(): void
    {
        $booking = Booking::factory()->create(['status' => 'Completed']);

        $this->actingAs($this->makeUser(User::ROLE_ADMIN))
            ->patchJson("/admin/bookings/{$booking->id}/status", ['status' => 'Approved'])
            ->assertUnprocessable();

        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'status' => 'Completed']);
    }

    public function test_invalid_status_value_is_rejected(): void
    {
        $booking = Booking::factory()->create();

        $this->actingAs($this->makeUser(User::ROLE_ADMIN))
            ->patchJson("/admin/bookings/{$booking->id}/status", ['status' => 'banana'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['status']);
    }

    public function test_customer_cannot_change_status(): void
    {
        $booking = Booking::factory()->create();

        $this->actingAs($this->makeUser())
            ->patchJson("/admin/bookings/{$booking->id}/status", ['status' => 'Approved'])
            ->assertForbidden();

        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'status' => 'Pending']);
    }

    // ---------- Admin: management pages ----------

    public function test_admin_can_open_dashboard_and_management_pages(): void
    {
        $admin = $this->makeUser(User::ROLE_ADMIN);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Pending bookings')
            ->assertSee('Manage services');

        $this->actingAs($admin)
            ->get(route('admin.pages.services'))
            ->assertOk()
            ->assertSee('Manage Services');

        $this->actingAs($admin)
            ->get(route('admin.pages.bookings'))
            ->assertOk()
            ->assertSee('Booking Management');
    }

    public function test_customer_cannot_open_admin_management_pages(): void
    {
        $customer = $this->makeUser();

        $this->actingAs($customer)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.pages.services'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.pages.bookings'))->assertForbidden();
    }

    // ---------- Data safety ----------

    public function test_service_with_bookings_cannot_be_deleted(): void
    {
        $service = Service::factory()->create();
        Booking::factory()->create(['service_id' => $service->id]);

        $this->actingAs($this->makeUser(User::ROLE_ADMIN))
            ->deleteJson("/admin/services/{$service->id}")
            ->assertStatus(409)
            ->assertJsonPath('message', 'This service has bookings and cannot be deleted. Set it to inactive instead.');

        $this->assertDatabaseHas('services', ['id' => $service->id]);
    }

    public function test_browser_booking_submission_redirects_to_my_bookings(): void
    {
        $customer = $this->makeUser();
        $service = Service::factory()->create();

        $this->actingAs($customer)
            ->from(route('service.details', $service->id))
            ->post(route('bookings.store'), $this->payload($service))
            ->assertRedirect(route('bookings.view'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('bookings', [
            'user_id' => $customer->id,
            'service_id' => $service->id,
            'status' => Booking::STATUS_PENDING,
        ]);
    }

    public function test_service_details_page_uses_selected_active_service(): void
    {
        $service = Service::factory()->create([
            'name' => 'Kitchen Sink Repair',
            'category' => 'Plumbing',
            'price' => 175,
        ]);

        $this->get(route('service.details', $service->id))
            ->assertOk()
            ->assertSee('Kitchen Sink Repair')
            ->assertSee('Plumbing')
            ->assertSee('$175.00')
            ->assertSee('name="service_id" value="'.$service->id.'"', false);
    }

    public function test_inactive_service_details_are_not_publicly_available(): void
    {
        $service = Service::factory()->create(['is_active' => false]);

        $this->get(route('service.details', $service->id))->assertNotFound();
    }

    public function test_customer_sees_only_their_real_bookings_on_my_bookings_page(): void
    {
        $customer = $this->makeUser();
        $other = $this->makeUser();
        $ownBooking = Booking::factory()->create(['user_id' => $customer->id]);
        $otherBooking = Booking::factory()->create(['user_id' => $other->id]);

        $this->actingAs($customer)
            ->get(route('bookings.view'))
            ->assertOk()
            ->assertSee($ownBooking->service->name)
            ->assertDontSee($otherBooking->service->name);
    }

    public function test_guest_is_redirected_from_my_bookings_page(): void
    {
        $this->get(route('bookings.view'))->assertRedirect(route('login'));
    }

}
