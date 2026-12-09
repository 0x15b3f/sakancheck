<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Contract;
use App\Models\Inspection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\Concerns\MakesUsers;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    use MakesUsers, RefreshDatabase;

    private function dates(int $start = 20, int $end = 120): array
    {
        return [
            'booking_start' => Carbon::today()->addDays($start)->toDateString(),
            'booking_end' => Carbon::today()->addDays($end)->toDateString(),
            'occupants' => 2,
            'notes' => 'طلب اختبار',
        ];
    }

    public function test_renter_can_request_a_booking(): void
    {
        $owner = $this->makeUser('owner');
        $renter = $this->makeUser('renter');
        $property = $this->makeProperty($owner);

        $this->actingAs($renter)
            ->post("/properties/{$property->id}/book", $this->dates())
            ->assertRedirect('/dashboard');

        $this->assertDatabaseHas('sakan_bookings', [
            'property_id' => $property->id,
            'renter_id' => $renter->id,
            'booking_status' => 'requested',
            'occupants' => 2,
        ]);
    }

    public function test_overlapping_booking_is_rejected(): void
    {
        $owner = $this->makeUser('owner');
        $renterA = $this->makeUser('renter');
        $renterB = $this->makeUser('renter');
        $property = $this->makeProperty($owner);

        $this->actingAs($renterA)->post("/properties/{$property->id}/book", $this->dates(20, 120));

        $this->actingAs($renterB)
            ->post("/properties/{$property->id}/book", $this->dates(60, 150))
            ->assertSessionHasErrors('booking_start');

        $this->assertSame(1, Booking::count());
    }

    public function test_non_overlapping_booking_is_accepted(): void
    {
        $owner = $this->makeUser('owner');
        $renterA = $this->makeUser('renter');
        $renterB = $this->makeUser('renter');
        $property = $this->makeProperty($owner);

        $this->actingAs($renterA)->post("/properties/{$property->id}/book", $this->dates(20, 60));
        $this->actingAs($renterB)->post("/properties/{$property->id}/book", $this->dates(90, 150));

        $this->assertSame(2, Booking::count());
    }

    public function test_occupants_above_capacity_are_rejected(): void
    {
        $owner = $this->makeUser('owner');
        $renter = $this->makeUser('renter');
        $property = $this->makeProperty($owner, ['capacity' => 2]);

        $this->actingAs($renter)
            ->post("/properties/{$property->id}/book", array_merge($this->dates(), ['occupants' => 5]))
            ->assertSessionHasErrors('occupants');

        $this->assertSame(0, Booking::count());
    }

    public function test_unpublished_property_cannot_be_booked(): void
    {
        $owner = $this->makeUser('owner');
        $renter = $this->makeUser('renter');
        $property = $this->makeProperty($owner, ['property_status' => 'pending_review', 'published_at' => null]);

        $this->actingAs($renter)
            ->post("/properties/{$property->id}/book", $this->dates())
            ->assertSessionHasErrors('property');
    }

    public function test_owner_can_approve_only_his_own_booking(): void
    {
        $owner = $this->makeUser('owner');
        $otherOwner = $this->makeUser('owner');
        $renter = $this->makeUser('renter');
        $property = $this->makeProperty($owner);

        $this->actingAs($renter)->post("/properties/{$property->id}/book", $this->dates());
        $booking = Booking::firstOrFail();

        $this->actingAs($otherOwner)
            ->post("/owner/bookings/{$booking->id}/decision", ['decision' => 'approve'])
            ->assertForbidden();

        $this->actingAs($owner)
            ->post("/owner/bookings/{$booking->id}/decision", ['decision' => 'approve'])
            ->assertRedirect();

        $this->assertSame('owner_approved', $booking->fresh()->booking_status);
    }

    public function test_admin_confirms_after_owner_approval_and_contract_becomes_active_after_both_signatures(): void
    {
        $owner = $this->makeUser('owner');
        $renter = $this->makeUser('renter');
        $admin = $this->makeUser('admin');
        $property = $this->makeProperty($owner);

        $this->actingAs($renter)->post("/properties/{$property->id}/book", $this->dates());
        $booking = Booking::firstOrFail();

        $this->actingAs($admin)
            ->post("/admin/bookings/{$booking->id}/decision", ['decision' => 'confirm'])
            ->assertForbidden();

        $this->actingAs($owner)->post("/owner/bookings/{$booking->id}/decision", ['decision' => 'approve']);

        $this->actingAs($admin)
            ->post("/admin/bookings/{$booking->id}/decision", ['decision' => 'confirm'])
            ->assertRedirect();

        $this->assertSame('confirmed', $booking->fresh()->booking_status);

        $this->actingAs($owner)->post("/owner/bookings/{$booking->id}/contract", ['deposit' => 2400]);
        $contract = Contract::firstOrFail();
        $this->assertSame('pending_signature', $contract->contract_status);

        $this->actingAs($renter)->post("/contracts/{$contract->id}/sign");
        $this->assertSame('pending_signature', $contract->fresh()->contract_status);

        $this->actingAs($owner)->post("/contracts/{$contract->id}/sign");
        $this->assertSame('active', $contract->fresh()->contract_status);
        $this->assertSame('rented', $property->fresh()->property_status);
    }

    public function test_admin_cannot_publish_without_completed_inspection(): void
    {
        $owner = $this->makeUser('owner');
        $admin = $this->makeUser('admin');
        $property = $this->makeProperty($owner, ['property_status' => 'pending_review', 'published_at' => null]);

        $this->actingAs($admin)
            ->post("/admin/properties/{$property->id}/decision", ['decision' => 'approve'])
            ->assertSessionHasErrors('decision');

        $this->assertSame('pending_review', $property->fresh()->property_status);
    }

    public function test_admin_publishes_after_inspection_is_completed(): void
    {
        $owner = $this->makeUser('owner');
        $admin = $this->makeUser('admin');
        $inspector = $this->makeUser('inspector');
        $property = $this->makeProperty($owner, ['property_status' => 'pending_review', 'published_at' => null]);

        Inspection::create([
            'property_id' => $property->id,
            'inspector_id' => $inspector->id,
            'inspection_status' => 'completed',
            'completed_at' => now(),
            'score' => 90,
            'report' => 'الوحدة مطابقة لقائمة الفحص.',
        ]);

        $this->actingAs($admin)
            ->post("/admin/properties/{$property->id}/decision", ['decision' => 'approve'])
            ->assertRedirect();

        $property->refresh();
        $this->assertSame('published', $property->property_status);
        $this->assertNotNull($property->verified_at);
    }

    public function test_review_requires_confirmed_booking_and_is_hidden_until_published(): void
    {
        $owner = $this->makeUser('owner');
        $renter = $this->makeUser('renter');
        $admin = $this->makeUser('admin');
        $property = $this->makeProperty($owner);

        $this->actingAs($renter)->post("/properties/{$property->id}/book", $this->dates());
        $booking = Booking::firstOrFail();

        $this->actingAs($renter)
            ->post("/bookings/{$booking->id}/review", ['rating' => 5, 'comment' => 'ممتاز'])
            ->assertForbidden();

        $booking->update(['booking_status' => 'confirmed']);

        $this->actingAs($renter)
            ->post("/bookings/{$booking->id}/review", ['rating' => 5, 'comment' => 'سكن هادئ ونظيف'])
            ->assertRedirect();

        $this->assertDatabaseHas('sakan_reviews', ['property_id' => $property->id, 'review_status' => 'pending']);
        $this->get("/properties/{$property->id}")->assertDontSee('سكن هادئ ونظيف');

        $review = \App\Models\Review::firstOrFail();
        $this->actingAs($admin)->post("/admin/reviews/{$review->id}/decision", ['decision' => 'publish']);

        $this->get("/properties/{$property->id}")->assertSee('سكن هادئ ونظيف');
    }

    public function test_listing_shows_only_published_properties(): void
    {
        $owner = $this->makeUser('owner');
        $this->makeProperty($owner, ['title' => 'وحدة منشورة للاختبار']);
        $this->makeProperty($owner, ['title' => 'وحدة قيد المراجعة', 'property_status' => 'pending_review', 'published_at' => null]);

        $this->get('/properties')->assertSee('وحدة منشورة للاختبار')->assertDontSee('وحدة قيد المراجعة');
    }
}
