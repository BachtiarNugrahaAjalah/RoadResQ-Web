<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->string('report_code', 32)->unique();
            $table->foreignId('reporter_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('regency_id')->constrained('regencies')->restrictOnDelete();
            $table->foreignId('district_id')->constrained('districts')->restrictOnDelete();
            $table->string('district_detection_source', 20)->default('manual');
            $table->foreignId('infrastructure_category_id')->constrained('infrastructure_categories')->restrictOnDelete();
            $table->foreignId('damage_category_id')->constrained('damage_categories')->restrictOnDelete();
            $table->string('title', 200);
            $table->text('description');
            $table->string('urgency', 20)->nullable()->index();
            $table->string('status', 30)->default('menunggu_verifikasi')->index();
            $table->text('address')->nullable();
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->timestamp('archived_at')->nullable()->index();
            $table->foreignId('archived_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['status', 'archived_at']);
            $table->index(['regency_id', 'district_id']);
            $table->index('created_at');
        });

        Schema::create('report_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained('reports')->cascadeOnDelete();
            $table->foreignId('uploaded_by')->constrained('users')->restrictOnDelete();
            $table->string('image_type', 20); // initial | completion
            $table->string('file_path', 255);
            $table->string('mime_type', 50);
            $table->unsignedInteger('file_size');
            $table->timestamp('uploaded_at');
            $table->timestamps();

            $table->index(['report_id', 'image_type']);
        });

        Schema::create('report_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained('reports')->cascadeOnDelete();
            $table->foreignId('field_supervisor_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('recommended_supervisor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_override_district')->default(false);
            $table->foreignId('assigned_by_dinas_id')->constrained('users')->restrictOnDelete();
            $table->timestamp('assigned_at');
            $table->timestamp('ended_at')->nullable()->index();
            $table->foreignId('ended_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('end_reason')->nullable();
            $table->text('assignment_note')->nullable();
            $table->timestamps();

            $table->index(['field_supervisor_id', 'ended_at']);
            $table->index(['report_id', 'ended_at']);
        });

        // Enforce NFR-19: max 1 active assignment (ended_at IS NULL) per report
        $driver = DB::getDriverName();
        if (in_array($driver, ['pgsql', 'sqlite'], true)) {
            DB::statement('CREATE UNIQUE INDEX report_assignments_one_active_per_report ON report_assignments (report_id) WHERE ended_at IS NULL');
        }

        Schema::create('report_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained('reports')->cascadeOnDelete();
            $table->foreignId('actor_id')->constrained('users')->restrictOnDelete();
            $table->string('old_status', 30)->nullable();
            $table->string('new_status', 30);
            $table->text('public_note')->nullable();
            $table->text('internal_note')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['report_id', 'created_at']);
        });

        Schema::create('report_priority_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained('reports')->cascadeOnDelete();
            $table->foreignId('actor_id')->constrained('users')->restrictOnDelete();
            $table->string('old_urgency', 20)->nullable();
            $table->string('new_urgency', 20);
            $table->text('reason');
            $table->timestamp('created_at')->useCurrent();

            $table->index(['report_id', 'created_at']);
        });

        Schema::create('report_archive_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained('reports')->cascadeOnDelete();
            $table->foreignId('actor_id')->constrained('users')->restrictOnDelete();
            $table->string('action', 20); // archive | restore
            $table->text('reason');
            $table->timestamp('created_at')->useCurrent();

            $table->index(['report_id', 'created_at']);
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('report_id')->nullable()->constrained('reports')->nullOnDelete();
            $table->string('type', 50);
            $table->string('title', 200);
            $table->text('message');
            $table->timestamp('read_at')->nullable()->index();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['user_id', 'read_at', 'created_at']);
        });

        Schema::create('email_notification_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('report_id')->nullable()->constrained('reports')->nullOnDelete();
            $table->string('event_type', 50);
            $table->string('recipient_email', 255);
            $table->string('subject', 255);
            $table->text('body_preview')->nullable();
            $table->string('delivery_status', 20)->default('queued')->index(); // queued | sent | failed
            $table->unsignedSmallInteger('retry_count')->default(0);
            $table->text('error_message')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();

            $table->index(['delivery_status', 'created_at']);
        });

        Schema::create('system_configurations', function (Blueprint $table) {
            $table->id();
            $table->string('key', 100)->unique();
            $table->text('value')->nullable();
            $table->string('description', 255)->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('system_configurations');
        Schema::dropIfExists('email_notification_logs');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('report_archive_histories');
        Schema::dropIfExists('report_priority_histories');
        Schema::dropIfExists('report_status_histories');
        Schema::dropIfExists('report_assignments');
        Schema::dropIfExists('report_images');
        Schema::dropIfExists('reports');
    }
};
