<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 30)->default('masyarakat')->after('password')->index();
            $table->foreignId('district_id')->nullable()->after('role')->constrained('districts')->nullOnDelete();
            $table->boolean('is_active')->default(true)->after('district_id')->index();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('district_id');
            $table->dropColumn(['role', 'is_active']);
        });
    }
};
