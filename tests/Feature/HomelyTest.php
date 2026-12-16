<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class HomelyTest extends TestCase
{
    use RefreshDatabase;

    public function test_district_selection_filters_both_the_home_page_and_the_directory(): void
    {
        Service::factory()->create(['name' => 'Kadıköy plumber', 'areas' => ['Kadıköy']]);
        Service::factory()->create(['name' => 'Istanbul cleaner', 'areas' => ['All Istanbul']]);
        $this->get('/?district=Adalar')->assertOk()->assertSee('Istanbul cleaner')->assertDontSee('Kadıköy plumber');
        $this->get('/services')->assertOk()->assertDontSee('Kadıköy plumber');
        $this->get('/services?district=')->assertOk()->assertSee('Kadıköy plumber');
    }

    public function test_appointment_respects_district_and_preserves_the_booked_price(): void
    {
        $this->travelTo(now()->setDate(2027, 5, 10)->setTime(10, 0));
        $service = Service::factory()->create(['areas' => ['Adalar'], 'price' => 120]);
        $this->get(route('appointment', $service))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->get(route('appointment', $service))->assertOk()->assertSee('2027-05-11');
        $data = ['service_id' => $service->id, 'booking_date' => '2027-05-12', 'booking_time' => '11:30', 'address' => 'Test Street', 'price' => 1];
        $this->postJson('/bookings', $data + ['district' => 'Fatih'])->assertUnprocessable()->assertJsonValidationErrors('district');
        $this->postJson('/bookings', ['booking_date' => '2027-05-16', 'district' => 'Adalar'] + $data)->assertUnprocessable();
        $this->postJson('/bookings', $data + ['district' => 'Adalar'])->assertCreated();
        $service->update(['price' => 540]);
        $this->get(route('bookings.record', Booking::sole()))->assertOk()->assertSee('$120.00')->assertDontSee('$540.00');
    }

    public function test_only_the_customer_can_cancel_an_active_booking_with_24_hours_notice(): void
    {
        $this->travelTo(now()->setDate(2027, 5, 10)->setTime(8, 0));
        $booking = Booking::factory()->create(['booking_date' => '2027-05-11', 'booking_time' => '11:00', 'case_notes' => 'Internal text']);
        $url = route('bookings.cancel', $booking);
        $this->actingAs(User::factory()->create())->patch($url)->assertNotFound();
        $this->get(route('bookings.record', $booking))->assertNotFound();
        $this->actingAs($booking->user)->get(route('bookings.record', $booking))->assertOk()->assertDontSee('Internal text');
        $this->travel(1)->minute();
        $this->patch($url)->assertSessionHasErrors('booking');
        $this->travel(-1)->minute();
        $this->patch($url)->assertRedirect(route('bookings.view', ['tab' => 'cancelled']));
        $this->assertSame('Cancelled', $booking->refresh()->status);
        $this->patch($url)->assertSessionHasErrors('booking');
    }

    public function test_reserved_slot_is_blocked_until_the_booking_is_cancelled(): void
    {
        $this->travelTo(now()->setDate(2027, 5, 10)->setTime(8, 0));
        $service = Service::factory()->create();
        $customer = User::factory()->create();
        $data = ['service_id' => $service->id, 'booking_date' => '2027-05-12', 'booking_time' => '09:30', 'district' => 'Fatih', 'address' => 'Test Road'];
        $this->actingAs($customer)->postJson('/bookings', $data)->assertCreated();
        $second = User::factory()->create();
        $this->actingAs($second)->postJson('/bookings', $data)->assertUnprocessable()->assertJsonValidationErrors('booking_time');
        $this->get(route('appointment', $service))->assertOk()->assertSee(json_encode(['2027-05-12' => ['09:30']]));
        $this->actingAs($customer)->patch(route('bookings.cancel', Booking::sole()))->assertRedirect();
        $this->actingAs($second)->postJson('/bookings', $data)->assertCreated();
    }

    public function test_profile_and_favorites_are_saved_on_the_signed_in_account(): void
    {
        $user = User::factory()->create();
        $service = Service::factory()->create();
        $this->actingAs($user)->patch('/profile', ['name' => 'Customer One', 'email' => $user->email, 'district' => 'Fatih', 'role' => 'admin'])->assertSessionHasNoErrors();
        $this->assertTrue($user->refresh()->isCustomer());
        $this->assertSame('Fatih', $user->profile['district']);
        $this->post(route('favorite', $service))->assertRedirect();
        $this->get('/profile')->assertOk()->assertSee($service->name);
        $this->post(route('favorite', $service))->assertRedirect();
        $this->assertDatabaseCount('favorites', 0);
    }

    public function test_review_replacement_replies_and_likes_are_visible_on_the_service(): void
    {
        $service = Service::factory()->create();
        $this->actingAs(User::factory()->create());
        $this->post(route('reviews.store', $service), ['rating' => 6, 'body' => 'Test'])->assertSessionHasErrors('rating');
        $this->post(route('reviews.store', $service), ['rating' => 4, 'body' => 'Helpful'])->assertRedirect();
        $this->post(route('reviews.store', $service), ['rating' => 5, 'body' => 'Excellent <service>'])->assertRedirect();
        $this->assertSame('5.0', $service->refresh()->rating);
        $id = DB::table('reviews')->sole()->id;
        $this->actingAs(User::factory()->create())->post(route('reviews.reply', $id), ['body' => 'Thanks!'])->assertRedirect();
        $this->post(route('reviews.like', $id))->assertRedirect();
        $this->get(route('service.details', $service))->assertOk()->assertSee('Excellent <service>')->assertSee('Thanks!')->assertSee('Unlike');
        $this->post(route('reviews.like', $id))->assertRedirect();
        $this->assertDatabaseCount('review_likes', 0);
    }

    public function test_provider_approval_publishes_once_and_only_participants_see_the_chat(): void
    {
        $service = Service::factory()->create();
        $provider = User::factory()->create();
        $customer = User::factory()->create();
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $listing = ['name' => 'Garden specialist', 'category' => $service->category, 'price' => 90, 'experience' => 4, 'response_minutes' => 12,
            'languages' => ['TR', 'EN'], 'areas' => ['All Istanbul'], 'description' => 'Garden planning', 'status' => 'Approved'];
        $this->actingAs($provider)->post('/applications', $listing)->assertSessionHasNoErrors();
        $application = DB::table('provider_applications')->sole();
        $this->assertSame('Pending', $application->status);
        $this->assertDatabaseCount('services', 1);
        $url = route('admin.applications.decide', $application->id);
        $this->patch($url, ['status' => 'Approved'])->assertForbidden();
        $this->actingAs($admin)->get('/admin/applications')->assertOk()->assertSee('Garden planning');
        $this->patch($url, ['status' => 'Approved'])->assertRedirect();
        $this->patch($url, ['status' => 'Approved'])->assertNotFound();
        $published = Service::where('provider_id', $provider->id)->sole();
        $thread = route('messages', [$published, $customer->id]);
        $this->actingAs($customer)->post($thread, ['body' => 'My garden'])->assertRedirect($thread);
        $this->actingAs($provider)->get($thread)->assertOk()->assertSee('My garden');
        $this->post($thread, ['body' => 'Glad to help'])->assertRedirect($thread);
        $this->actingAs($customer)->get($thread)->assertOk()->assertSee('Glad to help');
        $this->actingAs(User::factory()->create())->get($thread)->assertNotFound();
        $this->post($thread, ['body' => 'Another message'])->assertNotFound();
    }
}
