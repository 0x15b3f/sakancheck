<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * مخطط السكن الآمن.
 * الجداول المشتركة والثلاثة الخاصة بالمشروع (sakan_properties / sakan_bookings / sakan_inspections)
 * مأخوذة من ملف 04_SakanCheck.sql. الجداول المضافة بعد ذلك موسومة «إضافة»:
 * الجامعات، العقود، المدفوعات، التقييمات، والمفضلة — لأن ملف قاعدة البيانات لا يغطيها.
 */
return new class extends Migration
{
    public function up(): void
    {
        // ===== الجداول المشتركة كما في ملف قاعدة البيانات =====
        Schema::create('projects', function (Blueprint $table) {
            $table->tinyIncrements('id');
            $table->string('code', 30)->unique();
            $table->string('name_ar', 100);
            $table->enum('status', ['active', 'deferred', 'planned'])->default('active');
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('full_name', 180);
            $table->string('email', 190)->unique();
            $table->string('phone', 25)->nullable()->index();
            $table->string('password_hash', 255);
            $table->enum('account_status', ['pending', 'active', 'suspended', 'rejected'])->default('pending')->index();
            $table->dateTime('email_verified_at')->nullable();
            $table->dateTime('last_login_at')->nullable();
            $table->timestamps();
        });

        Schema::create('roles', function (Blueprint $table) {
            $table->smallIncrements('id');
            $table->unsignedTinyInteger('project_id');
            $table->string('role_code', 40);
            $table->string('role_name_ar', 100);
            $table->unique(['project_id', 'role_code']);
            $table->foreign('project_id')->references('id')->on('projects');
        });

        Schema::create('user_roles', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id');
            $table->unsignedSmallInteger('role_id');
            $table->timestamp('assigned_at')->useCurrent();
            $table->primary(['user_id', 'role_id']);
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('role_id')->references('id')->on('roles');
        });

        Schema::create('project_memberships', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('project_id');
            $table->unsignedBigInteger('user_id');
            $table->enum('membership_status', ['pending', 'active', 'suspended', 'rejected'])->default('pending');
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->dateTime('approved_at')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->unique(['project_id', 'user_id']);
            $table->foreign('project_id')->references('id')->on('projects');
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('approved_by')->references('id')->on('users');
        });

        Schema::create('project_user_profiles', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('project_id');
            $table->unsignedBigInteger('user_id');
            $table->json('profile_data')->nullable();
            $table->timestamps();
            $table->unique(['project_id', 'user_id']);
            $table->foreign('project_id')->references('id')->on('projects');
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('project_id');
            $table->unsignedBigInteger('user_id');
            $table->string('title', 180);
            $table->text('body');
            $table->dateTime('read_at')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['user_id', 'read_at']);
            $table->foreign('project_id')->references('id')->on('projects');
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('project_id');
            $table->unsignedBigInteger('actor_user_id')->nullable();
            $table->string('entity_type', 80);
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->string('action', 80);
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['project_id', 'entity_type', 'entity_id']);
            $table->foreign('project_id')->references('id')->on('projects');
            $table->foreign('actor_user_id')->references('id')->on('users')->setNullOnDelete();
        });

        // ===== إضافة: الجامعات (يحتاجها تسجيل الطالب والبحث القريب من الجامعة) =====
        Schema::create('sakan_universities', function (Blueprint $table) {
            $table->id();
            $table->string('name_ar', 160)->unique();
            $table->string('city', 100);
            $table->string('governorate', 100);
            $table->timestamps();
        });

        // ===== الوحدات (من الملف + أعمدة العرض: السعة، الخدمات، الفئة، الجامعة، الصورة) =====
        Schema::create('sakan_properties', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id');
            $table->string('title', 180);
            $table->enum('property_type', ['apartment', 'room', 'studio', 'other'])->default('apartment');
            $table->string('governorate', 100);
            $table->string('area', 120);
            $table->text('address')->nullable();
            $table->decimal('monthly_rent', 12, 2)->nullable();
            $table->unsignedTinyInteger('bedrooms')->nullable();
            $table->unsignedTinyInteger('bathrooms')->nullable();
            $table->enum('property_status', ['draft', 'pending_review', 'published', 'reserved', 'rented', 'rejected', 'archived'])->default('pending_review');
            $table->text('description')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['property_status', 'governorate', 'area', 'monthly_rent'], 'idx_sakan_search');
            $table->foreign('owner_id')->references('id')->on('users');

            $table->unsignedTinyInteger('capacity')->default(1);
            $table->string('services', 255)->nullable();
            $table->enum('audience', ['students', 'female_students', 'all'])->default('students');
            $table->unsignedBigInteger('university_id')->nullable();
            $table->string('cover_image', 120)->nullable();
            $table->dateTime('published_at')->nullable();
            $table->dateTime('verified_at')->nullable();
            $table->foreign('university_id')->references('id')->on('sakan_universities')->nullOnDelete();
        });

        // ===== طلبات الحجز (من الملف + عدد المقيمين وقرارات المالك والإدارة) =====
        Schema::create('sakan_bookings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('property_id');
            $table->unsignedBigInteger('renter_id');
            $table->dateTime('booking_start');
            $table->dateTime('booking_end');
            $table->enum('booking_status', ['requested', 'owner_approved', 'confirmed', 'rejected', 'cancelled', 'completed'])->default('requested');
            $table->text('notes')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['property_id', 'booking_start', 'booking_end', 'booking_status'], 'idx_sakan_booking_conflict');
            $table->foreign('property_id')->references('id')->on('sakan_properties');
            $table->foreign('renter_id')->references('id')->on('users');

            $table->unsignedTinyInteger('occupants')->default(1);
            $table->dateTime('owner_decision_at')->nullable();
            $table->dateTime('admin_decision_at')->nullable();
            $table->unsignedBigInteger('decided_by')->nullable();
            $table->string('rejection_reason', 255)->nullable();
            $table->foreign('decided_by')->references('id')->on('users')->nullOnDelete();
        });

        // ===== المعاينات (من الملف) =====
        Schema::create('sakan_inspections', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('property_id');
            $table->unsignedBigInteger('booking_id')->nullable();
            $table->unsignedBigInteger('inspector_id')->nullable();
            $table->enum('inspection_status', ['requested', 'scheduled', 'in_progress', 'completed', 'cancelled'])->default('requested');
            $table->dateTime('inspection_date')->nullable();
            $table->decimal('score', 5, 2)->nullable();
            $table->text('report')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->foreign('property_id')->references('id')->on('sakan_properties');
            $table->foreign('booking_id')->references('id')->on('sakan_bookings');
            $table->foreign('inspector_id')->references('id')->on('users');

            $table->boolean('electricity_ok')->nullable();
            $table->boolean('plumbing_ok')->nullable();
            $table->boolean('furniture_ok')->nullable();
            $table->boolean('safety_ok')->nullable();
            $table->dateTime('completed_at')->nullable();
        });

        // ===== إضافة: العقود =====
        Schema::create('sakan_contracts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('booking_id')->unique();
            $table->string('contract_number', 40)->unique();
            $table->decimal('monthly_rent', 12, 2);
            $table->decimal('deposit', 12, 2)->default(0);
            $table->date('start_date');
            $table->date('end_date');
            $table->enum('contract_status', ['draft', 'pending_signature', 'active', 'ended', 'cancelled'])->default('draft');
            $table->dateTime('renter_signed_at')->nullable();
            $table->dateTime('owner_signed_at')->nullable();
            $table->text('terms')->nullable();
            $table->timestamps();
            $table->foreign('booking_id')->references('id')->on('sakan_bookings')->cascadeOnDelete();
        });

        // ===== إضافة: المدفوعات =====
        Schema::create('sakan_payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('contract_id');
            $table->decimal('amount', 12, 2);
            $table->enum('method', ['cash', 'bank_transfer', 'wallet'])->default('cash');
            $table->enum('payment_status', ['due', 'paid', 'overdue', 'refunded'])->default('due');
            $table->date('due_date');
            $table->dateTime('paid_at')->nullable();
            $table->string('reference', 80)->nullable();
            $table->timestamps();
            $table->foreign('contract_id')->references('id')->on('sakan_contracts')->cascadeOnDelete();
        });

        // ===== إضافة: التقييمات =====
        Schema::create('sakan_reviews', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('property_id');
            $table->unsignedBigInteger('renter_id');
            $table->unsignedBigInteger('booking_id')->nullable();
            $table->unsignedTinyInteger('rating');
            $table->text('comment')->nullable();
            $table->enum('review_status', ['pending', 'published', 'rejected'])->default('pending');
            $table->timestamps();
            $table->unique(['property_id', 'renter_id']);
            $table->foreign('property_id')->references('id')->on('sakan_properties')->cascadeOnDelete();
            $table->foreign('renter_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('booking_id')->references('id')->on('sakan_bookings')->nullOnDelete();
        });

        // ===== إضافة: المفضلة =====
        Schema::create('sakan_favorites', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('property_id');
            $table->unsignedBigInteger('user_id');
            $table->timestamp('created_at')->useCurrent();
            $table->unique(['property_id', 'user_id']);
            $table->foreign('property_id')->references('id')->on('sakan_properties')->cascadeOnDelete();
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        foreach ([
            'sakan_favorites', 'sakan_reviews', 'sakan_payments', 'sakan_contracts',
            'sakan_inspections', 'sakan_bookings', 'sakan_properties', 'sakan_universities',
            'audit_logs', 'notifications', 'project_user_profiles', 'project_memberships',
            'user_roles', 'roles', 'users', 'projects',
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
