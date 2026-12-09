<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\ProjectMembership;
use App\Models\ProjectProfile;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Project::updateOrCreate(
            ['id' => Project::SAKAN],
            ['code' => 'sakancheck', 'name_ar' => 'السكن الآمن', 'status' => 'active']
        );

        foreach (['renter' => 'باحث عن سكن', 'owner' => 'مالك', 'inspector' => 'مفتش', 'admin' => 'إدارة'] as $code => $name) {
            Role::updateOrCreate(
                ['project_id' => Project::SAKAN, 'role_code' => $code],
                ['role_name_ar' => $name]
            );
        }

        $accounts = [
            ['محمود حسن', 'demo@sakancheck.test', '+201000000007', 'renter', ['university' => 'جامعة المنصورة', 'faculty' => 'كلية الهندسة']],
            ['أحمد السيد', 'owner@sakancheck.test', '+201000000004', 'owner', ['owner_area' => 'حي الجامعة، المنصورة', 'owner_units' => 2]],
        ];

        foreach ($accounts as [$name, $email, $phone, $role, $profile]) {
            $user = User::updateOrCreate(['email' => $email], [
                'full_name' => $name,
                'phone' => $phone,
                'password_hash' => Hash::make('Sakan@2026'),
                'account_status' => 'active',
                'email_verified_at' => now(),
            ]);

            $roleId = Role::where('project_id', Project::SAKAN)->where('role_code', $role)->value('id');
            $user->roles()->syncWithoutDetaching([$roleId]);

            ProjectMembership::updateOrCreate(
                ['project_id' => Project::SAKAN, 'user_id' => $user->id],
                ['membership_status' => 'active', 'approved_at' => now()]
            );

            ProjectProfile::updateOrCreate(
                ['project_id' => Project::SAKAN, 'user_id' => $user->id],
                ['profile_data' => $profile]
            );
        }

        $this->command?->info('حسابات التجربة: demo@sakancheck.test و owner@sakancheck.test — كلمة المرور Sakan@2026');
    }
}
