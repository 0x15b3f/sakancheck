<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MakesUsers;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use MakesUsers, RefreshDatabase;

    public function test_guest_is_redirected_from_account_pages(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/owner')->assertRedirect('/login');
    }

    public function test_registration_creates_renter_with_role_and_profile(): void
    {
        $this->bootSakan();

        $response = $this->post('/register', [
            'role' => 'renter',
            'full_name' => 'محمود حسن علي',
            'email' => 'new.renter@sakancheck.test',
            'phone' => '01012345678',
            'university' => 'جامعة المنصورة',
            'faculty' => 'كلية الهندسة',
            'study_year' => 'السنة الثالثة',
            'preferred_city' => 'المنصورة',
            'housing_type' => 'شقة كاملة',
            'password' => 'Sakan@2026',
            'password_confirmation' => 'Sakan@2026',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        $user = User::where('email', 'new.renter@sakancheck.test')->firstOrFail();
        $this->assertSame('+201012345678', $user->phone);
        $this->assertSame('renter', $user->roleCode());
        $this->assertSame('جامعة المنصورة', $user->profileData()['university']);
        $this->assertTrue(password_verify('Sakan@2026', $user->password_hash));
    }

    public function test_registration_rejects_weak_password_and_bad_phone(): void
    {
        $this->bootSakan();

        $this->post('/register', [
            'role' => 'owner',
            'full_name' => 'سارة محمود',
            'email' => 'weak@sakancheck.test',
            'phone' => '01012345678',
            'owner_area' => 'حي الجامعة',
            'owner_units' => 2,
            'password' => 'weakpass',
            'password_confirmation' => 'weakpass',
        ])->assertSessionHasErrors('password');

        $this->post('/register', [
            'role' => 'owner',
            'full_name' => 'سارة محمود',
            'email' => 'badphone@sakancheck.test',
            'phone' => '12345',
            'owner_area' => 'حي الجامعة',
            'owner_units' => 2,
            'password' => 'Sakan@2026',
            'password_confirmation' => 'Sakan@2026',
        ])->assertSessionHasErrors('phone');

        $this->assertGuest();
    }

    public function test_login_works_and_header_shows_name(): void
    {
        $user = $this->makeUser('renter', ['full_name' => 'محمود حسن']);

        $this->post('/login', ['email' => $user->email, 'password' => 'Sakan@2026'])
            ->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);
        $this->get('/dashboard')->assertSee('محمود حسن');
    }

    public function test_login_fails_with_wrong_password(): void
    {
        $user = $this->makeUser('renter');

        $this->post('/login', ['email' => $user->email, 'password' => 'wrong-pass'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_suspended_account_cannot_login(): void
    {
        $user = $this->makeUser('renter', ['account_status' => 'suspended']);

        $this->post('/login', ['email' => $user->email, 'password' => 'Sakan@2026'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_password_reset_token_changes_the_password(): void
    {
        $user = $this->makeUser('renter');

        $this->post('/forgot-password', ['email' => $user->email]);
        $link = session('reset_link');
        $this->assertNotEmpty($link);

        $token = basename(parse_url($link, PHP_URL_PATH));

        $this->post('/reset-password', [
            'email' => $user->email,
            'token' => $token,
            'password' => 'NewSakan@2026',
            'password_confirmation' => 'NewSakan@2026',
        ])->assertRedirect('/login');

        $this->post('/login', ['email' => $user->email, 'password' => 'NewSakan@2026'])
            ->assertRedirect('/dashboard');
        $this->assertAuthenticated();
    }
}
