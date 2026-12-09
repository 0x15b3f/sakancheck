<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Contract;
use App\Models\Inspection;
use App\Models\Payment;
use App\Models\Project;
use App\Models\ProjectMembership;
use App\Models\ProjectProfile;
use App\Models\AuditLog;
use App\Models\Notification;
use App\Models\Property;
use App\Models\Review;
use App\Models\Role;
use App\Models\University;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Project::updateOrCreate(['id' => Project::SAKAN], ['code' => 'sakancheck', 'name_ar' => 'سكن تشيك', 'status' => 'active']);

        $roles = [
            'renter' => 'باحث عن سكن',
            'owner' => 'مالك',
            'inspector' => 'مفتش',
            'admin' => 'إدارة',
        ];
        foreach ($roles as $code => $name) {
            Role::updateOrCreate(['project_id' => Project::SAKAN, 'role_code' => $code], ['role_name_ar' => $name]);
        }

        $universities = [
            ['جامعة المنصورة', 'المنصورة', 'الدقهلية'],
            ['جامعة القاهرة', 'الجيزة', 'الجيزة'],
            ['جامعة عين شمس', 'القاهرة', 'القاهرة'],
            ['جامعة الإسكندرية', 'الإسكندرية', 'الإسكندرية'],
            ['جامعة طنطا', 'طنطا', 'الغربية'],
            ['جامعة الزقازيق', 'الزقازيق', 'الشرقية'],
        ];
        foreach ($universities as [$name, $city, $gov]) {
            University::updateOrCreate(['name_ar' => $name], ['city' => $city, 'governorate' => $gov]);
        }

        $makeUser = function (string $name, string $email, string $phone, string $role, array $profile = [], string $status = 'active') {
            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'full_name' => $name,
                    'phone' => $phone,
                    'password_hash' => Hash::make('Sakan@2026'),
                    'account_status' => $status,
                    'email_verified_at' => now(),
                ]
            );
            $user->roles()->syncWithoutDetaching([Role::where('project_id', Project::SAKAN)->where('role_code', $role)->value('id')]);
            ProjectMembership::updateOrCreate(
                ['project_id' => Project::SAKAN, 'user_id' => $user->id],
                ['membership_status' => 'active', 'approved_at' => now()]
            );
            ProjectProfile::updateOrCreate(
                ['project_id' => Project::SAKAN, 'user_id' => $user->id],
                ['profile_data' => $profile]
            );

            return $user;
        };

        $admin = $makeUser('إدارة السكن الآمن', 'admin@sakancheck.test', '+201000000001', 'admin');
        $inspector1 = $makeUser('مفتش المعاينة ١', 'inspector@sakancheck.test', '+201000000002', 'inspector');
        $inspector2 = $makeUser('مفتش المعاينة ٢', 'inspector2@sakancheck.test', '+201000000003', 'inspector');
        $owner1 = $makeUser('أحمد السيد', 'owner@sakancheck.test', '+201000000004', 'owner', ['owner_area' => 'حي الجامعة، المنصورة', 'owner_units' => 3]);
        $owner2 = $makeUser('سارة محمود', 'owner2@sakancheck.test', '+201000000005', 'owner', ['owner_area' => 'المشاية، المنصورة', 'owner_units' => 2]);
        $owner3 = $makeUser('محمد عادل', 'owner3@sakancheck.test', '+201000000006', 'owner', ['owner_area' => 'توريل، المنصورة', 'owner_units' => 1]);
        $renter1 = $makeUser('محمود حسن', 'demo@sakancheck.test', '+201000000007', 'renter', ['university' => 'جامعة المنصورة', 'faculty' => 'كلية الهندسة', 'study_year' => 'السنة الثالثة', 'preferred_city' => 'المنصورة', 'housing_type' => 'شقة كاملة']);
        $renter2 = $makeUser('منة الله رمضان', 'renter2@sakancheck.test', '+201000000008', 'renter', ['university' => 'جامعة المنصورة', 'faculty' => 'كلية الطب', 'study_year' => 'السنة الثانية', 'preferred_city' => 'المنصورة', 'housing_type' => 'غرفة في شقة مشتركة']);
        $renter3 = $makeUser('يوسف عاطف', 'renter3@sakancheck.test', '+201000000009', 'renter', ['university' => 'جامعة طنطا', 'faculty' => 'كلية التجارة', 'study_year' => 'السنة الرابعة', 'preferred_city' => 'طنطا', 'housing_type' => 'استوديو']);

        $man = University::where('name_ar', 'جامعة المنصورة')->first();
        $tanta = University::where('name_ar', 'جامعة طنطا')->first();

        $properties = [
            ['owner' => $owner1, 'title' => 'شقة طلابية بالقرب من جامعة المنصورة', 'area' => 'حي الجامعة', 'gov' => 'الدقهلية', 'rent' => 2400, 'rooms' => 3, 'baths' => 1, 'cap' => 4, 'aud' => 'students', 'uni' => $man, 'img' => 'apt-living.jpg', 'services' => 'إنترنت، تكييف، مطبخ', 'status' => 'published'],
            ['owner' => $owner3, 'title' => 'غرفة مفروشة في سكن مشترك', 'area' => 'توريل', 'gov' => 'الدقهلية', 'rent' => 1800, 'rooms' => 2, 'baths' => 1, 'cap' => 3, 'aud' => 'students', 'uni' => $man, 'img' => 'apt-shared-bedroom.jpg', 'services' => 'إنترنت، غسالة', 'status' => 'published'],
            ['owner' => $owner2, 'title' => 'شقة حديثة مفروشة بالكامل', 'area' => 'المشاية', 'gov' => 'الدقهلية', 'rent' => 3200, 'rooms' => 3, 'baths' => 2, 'cap' => 5, 'aud' => 'female_students', 'uni' => $man, 'img' => 'apt-bedroom-study.jpg', 'services' => 'تكييف، إنترنت، مصعد', 'status' => 'published'],
            ['owner' => $owner1, 'title' => 'سكن هادئ قريب من المواصلات', 'area' => 'جديلة', 'gov' => 'الدقهلية', 'rent' => 2100, 'rooms' => 2, 'baths' => 1, 'cap' => 3, 'aud' => 'students', 'uni' => $man, 'img' => 'apt-kitchen.jpg', 'services' => 'إنترنت، مطبخ', 'status' => 'published'],
            ['owner' => $owner2, 'title' => 'استوديو مفروش للطالبات', 'area' => 'طلخا', 'gov' => 'الدقهلية', 'rent' => 2600, 'rooms' => 1, 'baths' => 1, 'cap' => 2, 'aud' => 'female_students', 'uni' => $man, 'img' => 'apt-bedroom-study.jpg', 'services' => 'تكييف، إنترنت', 'status' => 'published'],
            ['owner' => $owner3, 'title' => 'شقة قريبة من جامعة طنطا', 'area' => 'شارع البحر', 'gov' => 'الغربية', 'rent' => 1900, 'rooms' => 2, 'baths' => 1, 'cap' => 3, 'aud' => 'students', 'uni' => $tanta, 'img' => 'apt-living.jpg', 'services' => 'إنترنت، مطبخ', 'status' => 'published'],
            ['owner' => $owner1, 'title' => 'شقة قيد المراجعة بحي الجامعة', 'area' => 'حي الجامعة', 'gov' => 'الدقهلية', 'rent' => 2300, 'rooms' => 2, 'baths' => 1, 'cap' => 3, 'aud' => 'students', 'uni' => $man, 'img' => 'apt-kitchen.jpg', 'services' => 'إنترنت', 'status' => 'pending_review'],
            ['owner' => $owner3, 'title' => 'وحدة مرفوضة لعدم اجتياز الفحص', 'area' => 'المشاية', 'gov' => 'الدقهلية', 'rent' => 1500, 'rooms' => 2, 'baths' => 1, 'cap' => 3, 'aud' => 'students', 'uni' => $man, 'img' => 'apt-shared-bedroom.jpg', 'services' => 'غسالة', 'status' => 'rejected'],
        ];

        foreach ($properties as $row) {
            $property = Property::updateOrCreate(
                ['title' => $row['title']],
                [
                    'owner_id' => $row['owner']->id,
                    'property_type' => $row['rooms'] === 1 ? 'studio' : 'apartment',
                    'governorate' => $row['gov'],
                    'area' => $row['area'],
                    'address' => $row['area'].'، '.$row['gov'],
                    'monthly_rent' => $row['rent'],
                    'bedrooms' => $row['rooms'],
                    'bathrooms' => $row['baths'],
                    'capacity' => $row['cap'],
                    'audience' => $row['aud'],
                    'university_id' => $row['uni']?->id,
                    'cover_image' => $row['img'],
                    'services' => $row['services'],
                    'description' => 'وحدة سكنية معتمدة من فريق السكن الآمن بعد معاينة ميدانية تشمل الكهرباء والسباكة والأثاث وعناصر الأمان.',
                    'property_status' => $row['status'],
                    'published_at' => $row['status'] === 'published' ? now()->subDays(12) : null,
                    'verified_at' => $row['status'] === 'published' ? now()->subDays(14) : null,
                ]
            );

            if (in_array($row['status'], ['published', 'pending_review'], true)) {
                Inspection::updateOrCreate(
                    ['property_id' => $property->id, 'inspection_status' => 'completed'],
                    [
                        'inspector_id' => $inspector1->id,
                        'inspection_date' => now()->subDays(15),
                        'completed_at' => now()->subDays(14),
                        'score' => 88,
                        'report' => 'تم فحص الكهرباء والسباكة والأثاث والتهوية وعناصر الأمان، والوحدة مطابقة لقائمة الفحص.',
                        'electricity_ok' => true,
                        'plumbing_ok' => true,
                        'furniture_ok' => true,
                        'safety_ok' => true,
                    ]
                );
            }
        }

        $published = Property::where('property_status', 'published')->orderBy('id')->get();
        $p1 = $published[0];
        $p2 = $published[1];
        $p3 = $published[2];

        $bookingConfirmed = Booking::updateOrCreate(
            ['property_id' => $p1->id, 'renter_id' => $renter1->id],
            [
                'booking_start' => Carbon::today()->addDays(10),
                'booking_end' => Carbon::today()->addMonths(4),
                'booking_status' => 'confirmed',
                'occupants' => 1,
                'notes' => 'طلب سكن للفصل الدراسي القادم.',
                'owner_decision_at' => now()->subDays(6),
                'admin_decision_at' => now()->subDays(5),
                'decided_by' => $admin->id,
            ]
        );

        Booking::updateOrCreate(
            ['property_id' => $p2->id, 'renter_id' => $renter2->id],
            [
                'booking_start' => Carbon::today()->addDays(20),
                'booking_end' => Carbon::today()->addMonths(3),
                'booking_status' => 'requested',
                'occupants' => 1,
                'notes' => 'أفضل غرفة قريبة من الجامعة.',
            ]
        );

        Booking::updateOrCreate(
            ['property_id' => $p3->id, 'renter_id' => $renter3->id],
            [
                'booking_start' => Carbon::today()->addDays(15),
                'booking_end' => Carbon::today()->addMonths(2),
                'booking_status' => 'owner_approved',
                'occupants' => 2,
                'owner_decision_at' => now()->subDay(),
                'decided_by' => $owner2->id,
            ]
        );

        $contract = Contract::updateOrCreate(
            ['booking_id' => $bookingConfirmed->id],
            [
                'contract_number' => 'SC-'.now()->format('Y').'-'.str_pad((string) $bookingConfirmed->id, 5, '0', STR_PAD_LEFT),
                'monthly_rent' => $p1->monthly_rent,
                'deposit' => 2400,
                'start_date' => $bookingConfirmed->booking_start->toDateString(),
                'end_date' => $bookingConfirmed->booking_end->toDateString(),
                'contract_status' => 'active',
                'renter_signed_at' => now()->subDays(4),
                'owner_signed_at' => now()->subDays(4),
                'terms' => 'يلتزم الطرفان بشروط الحجز المعتمدة من إدارة المنصة، والتأمين يُرد بعد انتهاء العقد بحالة الوحدة.',
            ]
        );

        foreach ([['paid', -1], ['due', 20], ['due', 50]] as $i => [$status, $offset]) {
            Payment::updateOrCreate(
                ['contract_id' => $contract->id, 'due_date' => Carbon::today()->addDays($offset)->toDateString()],
                [
                    'amount' => $p1->monthly_rent,
                    'method' => $i === 0 ? 'bank_transfer' : 'cash',
                    'payment_status' => $status,
                    'paid_at' => $status === 'paid' ? now()->subDays(2) : null,
                    'reference' => $status === 'paid' ? 'TRX-1024' : null,
                ]
            );
        }

        Review::updateOrCreate(
            ['property_id' => $p1->id, 'renter_id' => $renter2->id],
            ['booking_id' => null, 'rating' => 5, 'comment' => 'الوحدة مطابقة للوصف والمعاينة، والتعامل مع المالك كان واضحًا.', 'review_status' => 'published']
        );
        Review::updateOrCreate(
            ['property_id' => $p2->id, 'renter_id' => $renter3->id],
            ['booking_id' => null, 'rating' => 4, 'comment' => 'قريبة من المواصلات، والإنترنت مستقر.', 'review_status' => 'published']
        );
        Review::updateOrCreate(
            ['property_id' => $p3->id, 'renter_id' => $renter1->id],
            ['booking_id' => null, 'rating' => 5, 'comment' => 'سكن هادئ ومناسب للمراجعة.', 'review_status' => 'pending']
        );

        foreach ([
            ['property', $p1->id, 'admin_approve', ['status' => 'pending_review'], ['status' => 'published'], 6],
            ['property', $p2->id, 'admin_approve', ['status' => 'pending_review'], ['status' => 'published'], 12],
            ['booking', $bookingConfirmed->id, 'admin_confirm', ['status' => 'owner_approved'], ['status' => 'confirmed'], 4],
            ['contract', $contract->id, 'created', null, ['number' => $contract->contract_number], 3],
            ['user', $renter2->id, 'admin_active', ['status' => 'pending'], ['status' => 'active'], 20],
        ] as [$entityType, $entityId, $action, $old, $new, $daysAgo]) {
            AuditLog::create([
                'project_id' => Project::SAKAN,
                'actor_user_id' => $admin->id,
                'entity_type' => $entityType,
                'entity_id' => $entityId,
                'action' => $action,
                'old_values' => $old,
                'new_values' => $new,
                'ip_address' => '127.0.0.1',
                'created_at' => now()->subDays($daysAgo),
            ]);
        }

        foreach ([
            [$owner1, 'طلب حجز جديد على «'.$p1->title.'»', 'أرسل محمود حسن طلب حجز بانتظار قرارك.'],
            [$renter1, 'تمت الموافقة على طلب الحجز', 'وافق المالك على طلبك، وهو الآن بانتظار اعتماد الإدارة.'],
            [$renter1, 'عقد جديد بانتظار توقيعك', 'أنشأ المالك العقد '.$contract->contract_number.' لحجز «'.$p1->title.'».'],
            [$admin, 'تقرير معاينة جديد بانتظار المراجعة', 'الوحدة «'.$p2->title.'» جاهزة لقرار الاعتماد.'],
        ] as [$user, $title, $body]) {
            Notification::firstOrCreate(
                ['user_id' => $user->id, 'title' => $title],
                ['project_id' => Project::SAKAN, 'body' => $body]
            );
        }

        $this->command?->info('تم تجهيز بيانات السكن الآمن: '.User::count().' مستخدم، '.Property::count().' وحدة، '.Booking::count().' حجز.');
    }
}
