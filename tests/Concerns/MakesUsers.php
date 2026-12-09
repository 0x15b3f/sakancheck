<?php

namespace Tests\Concerns;

use App\Models\Project;
use App\Models\ProjectMembership;
use App\Models\ProjectProfile;
use App\Models\Property;
use App\Models\Role;
use App\Models\University;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

trait MakesUsers
{
    protected function bootSakan(): void
    {
        Project::firstOrCreate(['id' => Project::SAKAN], ['code' => 'sakancheck', 'name_ar' => 'سكن تشيك', 'status' => 'active']);

        foreach (['renter' => 'باحث عن سكن', 'owner' => 'مالك', 'inspector' => 'مفتش', 'admin' => 'إدارة'] as $code => $name) {
            Role::firstOrCreate(['project_id' => Project::SAKAN, 'role_code' => $code], ['role_name_ar' => $name]);
        }
    }

    protected function makeUser(string $role, array $attributes = [], array $profile = []): User
    {
        $this->bootSakan();

        $user = User::create(array_merge([
            'full_name' => 'مستخدم '.$role,
            'email' => $role.'-'.uniqid().'@sakancheck.test',
            'phone' => '+2010000000'.random_int(10, 99),
            'password_hash' => Hash::make('Sakan@2026'),
            'account_status' => 'active',
        ], $attributes));

        $user->roles()->attach(Role::where('project_id', Project::SAKAN)->where('role_code', $role)->value('id'));

        ProjectMembership::create([
            'project_id' => Project::SAKAN,
            'user_id' => $user->id,
            'membership_status' => 'active',
            'approved_at' => now(),
        ]);

        ProjectProfile::create([
            'project_id' => Project::SAKAN,
            'user_id' => $user->id,
            'profile_data' => $profile,
        ]);

        return $user;
    }

    protected function makeProperty(User $owner, array $attributes = []): Property
    {
        return Property::create(array_merge([
            'owner_id' => $owner->id,
            'title' => 'شقة اختبار قريبة من الجامعة',
            'property_type' => 'apartment',
            'governorate' => 'الدقهلية',
            'area' => 'حي الجامعة',
            'monthly_rent' => 2400,
            'bedrooms' => 2,
            'bathrooms' => 1,
            'capacity' => 3,
            'audience' => 'students',
            'property_status' => 'published',
            'published_at' => now(),
        ], $attributes));
    }

    protected function makeUniversity(): University
    {
        return University::create(['name_ar' => 'جامعة المنصورة', 'city' => 'المنصورة', 'governorate' => 'الدقهلية']);
    }
}
