<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MakesUsers;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use MakesUsers, RefreshDatabase;

    public function test_renter_cannot_open_admin_or_owner_pages(): void
    {
        $renter = $this->makeUser('renter');

        $this->actingAs($renter)->get('/admin')->assertForbidden();
        $this->actingAs($renter)->get('/owner')->assertForbidden();
        $this->actingAs($renter)->get('/inspector')->assertForbidden();
        $this->actingAs($renter)->get('/dashboard')->assertOk();
    }

    public function test_owner_cannot_open_renter_dashboard(): void
    {
        $owner = $this->makeUser('owner');

        $this->actingAs($owner)->get('/dashboard')->assertForbidden();
        $this->actingAs($owner)->get('/owner')->assertOk();
    }

    public function test_inspector_and_admin_see_their_dashboards(): void
    {
        $this->actingAs($this->makeUser('inspector'))->get('/inspector')->assertOk();
        $this->actingAs($this->makeUser('admin'))->get('/admin')->assertOk();
    }

    public function test_suspended_user_is_logged_out_of_account_pages(): void
    {
        $user = $this->makeUser('renter', ['account_status' => 'suspended']);

        $this->actingAs($user)->get('/dashboard')->assertRedirect('/login');
        $this->assertGuest();
    }
}
