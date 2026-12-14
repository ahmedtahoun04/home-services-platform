<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\HomelyNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_only_their_own_notifications(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $user->notify(new HomelyNotification('Your booking', 'Booking confirmed.', route('bookings.view'), 'booking'));
        $otherUser->notify(new HomelyNotification('Private update', 'This belongs to another user.', route('bookings.view')));

        $this->actingAs($user)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('Your booking')
            ->assertDontSee('Private update');
    }

    public function test_user_can_mark_one_of_their_notifications_as_read(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $user->notify(new HomelyNotification('Booking update', 'Your booking was approved.', route('bookings.view')));
        $otherUser->notify(new HomelyNotification('Other update', 'Private notification.', route('bookings.view')));

        $notification = $user->notifications()->firstOrFail();

        $this->actingAs($user)
            ->post(route('notifications.read', $notification->id))
            ->assertRedirect(route('bookings.view'));

        $this->assertNotNull($user->notifications()->whereKey($notification->id)->firstOrFail()->read_at);
        $this->assertNull($otherUser->notifications()->firstOrFail()->read_at);
    }

    public function test_user_cannot_mark_another_users_notification_as_read(): void
    {
        $owner = User::factory()->create();
        $visitor = User::factory()->create();
        $owner->notify(new HomelyNotification('Private update', 'Private.', route('bookings.view')));
        $notification = $owner->notifications()->firstOrFail();

        $this->actingAs($visitor)
            ->post(route('notifications.read', $notification->id))
            ->assertNotFound();

        $this->assertNull($notification->fresh()->read_at);
    }

    public function test_external_notification_destination_falls_back_to_notifications_page(): void
    {
        $user = User::factory()->create();
        $user->notify(new HomelyNotification('Suspicious update', 'Do not leave this site.', 'https://evil.example/phishing'));
        $notification = $user->notifications()->firstOrFail();

        $this->actingAs($user)
            ->post(route('notifications.read', $notification->id))
            ->assertRedirect(route('notifications.index'));

        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_user_can_mark_all_their_notifications_as_read_without_affecting_others(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $user->notify(new HomelyNotification('First update', 'First.', route('bookings.view')));
        $user->notify(new HomelyNotification('Second update', 'Second.', route('bookings.view')));
        $otherUser->notify(new HomelyNotification('Private update', 'Private.', route('bookings.view')));

        $this->actingAs($user)
            ->post(route('notifications.read-all'))
            ->assertRedirect();

        $this->assertSame(0, $user->unreadNotifications()->count());
        $this->assertSame(1, $otherUser->unreadNotifications()->count());
    }

    public function test_guest_cannot_access_notifications(): void
    {
        $this->get(route('notifications.index'))->assertRedirect(route('login'));
    }
}
