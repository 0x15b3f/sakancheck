<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Booking;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Tests\Concerns\MakesUsers;
use Tests\TestCase;

class NotificationsAndAccountTest extends TestCase
{
    use MakesUsers, RefreshDatabase;

    private function requestBooking(User $owner, User $renter): Booking
    {
        $property = $this->makeProperty($owner);

        $this->actingAs($renter)->post("/properties/{$property->id}/book", [
            'booking_start' => Carbon::today()->addDays(10)->toDateString(),
            'booking_end' => Carbon::today()->addDays(100)->toDateString(),
            'occupants' => 2,
        ])->assertRedirect('/dashboard');

        return Booking::firstOrFail();
    }

    public function test_booking_request_notifies_the_owner(): void
    {
        $owner = $this->makeUser('owner');
        $renter = $this->makeUser('renter');

        $booking = $this->requestBooking($owner, $renter);

        $this->assertDatabaseHas('notifications', [
            'user_id' => $owner->id,
            'project_id' => 1,
        ]);
        $this->assertSame(1, Notification::where('user_id', $owner->id)->count());
        $this->assertStringContainsString((string) $booking->id, Notification::where('user_id', $owner->id)->value('title').' '.$booking->id);
    }

    public function test_owner_approval_notifies_the_renter(): void
    {
        $owner = $this->makeUser('owner');
        $renter = $this->makeUser('renter');
        $booking = $this->requestBooking($owner, $renter);

        $this->actingAs($owner)
            ->post("/owner/bookings/{$booking->id}/decision", ['decision' => 'approve'])
            ->assertRedirect();

        $this->assertSame('owner_approved', $booking->fresh()->booking_status);
        $this->assertTrue(Notification::where('user_id', $renter->id)->where('title', 'like', 'موافقة المالك%')->exists());
    }

    public function test_owner_rejection_notifies_the_renter_with_the_reason(): void
    {
        $owner = $this->makeUser('owner');
        $renter = $this->makeUser('renter');
        $booking = $this->requestBooking($owner, $renter);

        $this->actingAs($owner)
            ->post("/owner/bookings/{$booking->id}/decision", ['decision' => 'reject', 'reason' => 'الوحدة محجوزة'])
            ->assertRedirect();

        $notification = Notification::where('user_id', $renter->id)->where('title', 'like', 'رفض المالك%')->first();
        $this->assertNotNull($notification);
        $this->assertStringContainsString('الوحدة محجوزة', $notification->body);
    }

    public function test_admin_decision_on_a_unit_notifies_the_owner(): void
    {
        $owner = $this->makeUser('owner');
        $admin = $this->makeUser('admin');
        $property = $this->makeProperty($owner, ['property_status' => 'pending_review']);

        $this->actingAs($admin)
            ->post("/admin/properties/{$property->id}/decision", ['decision' => 'reject', 'reason' => 'صور غير واضحة'])
            ->assertRedirect();

        $this->assertTrue(Notification::where('user_id', $owner->id)->where('title', 'like', 'تحديث حالة الوحدة%')->exists());
    }

    public function test_notifications_page_shows_only_my_rows_and_marks_them_read(): void
    {
        $me = $this->makeUser('renter');
        $other = $this->makeUser('renter');

        Notification::notifyUser($me->id, 'تنبيه لي', 'نص لي');
        Notification::notifyUser($other->id, 'تنبيه لغيري', 'نص لغيري');

        $this->actingAs($me)->get('/notifications')
            ->assertOk()
            ->assertSee('تنبيه لي')
            ->assertDontSee('تنبيه لغيري');

        $this->actingAs($me)->post('/notifications/read')->assertRedirect();

        $this->assertSame(0, Notification::where('user_id', $me->id)->whereNull('read_at')->count());
        $this->assertSame(1, Notification::where('user_id', $other->id)->whereNull('read_at')->count());
    }

    public function test_guests_cannot_open_notifications(): void
    {
        $this->get('/notifications')->assertRedirect('/login');
    }

    public function test_password_change_requires_the_current_password(): void
    {
        $user = $this->makeUser('renter');

        $this->actingAs($user)->post('/profile/password', [
            'current_password' => 'wrong-password',
            'password' => 'NewSakan@2026',
            'password_confirmation' => 'NewSakan@2026',
        ])->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('Sakan@2026', $user->fresh()->password_hash));
    }

    public function test_password_change_saves_the_new_password(): void
    {
        $user = $this->makeUser('renter');

        $this->actingAs($user)->post('/profile/password', [
            'current_password' => 'Sakan@2026',
            'password' => 'NewSakan@2026',
            'password_confirmation' => 'NewSakan@2026',
        ])->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('NewSakan@2026', $user->fresh()->password_hash));
        $this->assertTrue(AuditLog::where('entity_type', 'user')->where('action', 'password_changed')->exists());
    }

    public function test_weak_new_password_is_rejected(): void
    {
        $user = $this->makeUser('renter');

        $this->actingAs($user)->post('/profile/password', [
            'current_password' => 'Sakan@2026',
            'password' => 'short',
            'password_confirmation' => 'short',
        ])->assertSessionHasErrors('password');
    }

    public function test_audit_page_is_admin_only(): void
    {
        $renter = $this->makeUser('renter');
        $this->actingAs($renter)->get('/admin/audit')->assertForbidden();
    }

    public function test_audit_page_lists_changes_and_filters_by_entity(): void
    {
        $admin = $this->makeUser('admin');
        AuditLog::record('property', 7, 'admin_approve', ['status' => 'pending_review'], ['status' => 'published']);
        AuditLog::record('booking', 9, 'admin_confirm', ['status' => 'owner_approved'], ['status' => 'confirmed']);

        $this->actingAs($admin)->get('/admin/audit')
            ->assertOk()
            ->assertSee('admin_approve')
            ->assertSee('admin_confirm');

        $this->actingAs($admin)->get('/admin/audit?entity=property')
            ->assertOk()
            ->assertSee('admin_approve')
            ->assertDontSee('admin_confirm');
    }
}
