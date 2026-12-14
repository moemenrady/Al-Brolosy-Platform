<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('top_achiever_employees', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('department')->index();
            $table->string('job_title')->nullable();
            $table->string('branch')->nullable();
            $table->string('photo_path')->nullable();
            $table->unsignedTinyInteger('manual_rank')->nullable()->index();
            $table->unsignedInteger('votes_count')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('top_achiever_votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')
                ->constrained('top_achiever_employees')
                ->cascadeOnDelete();
            $table->string('department')->index();
            $table->string('device_token', 100)->index();
            $table->string('device_fingerprint', 128)->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();

            $table->unique(['department', 'device_token'], 'ta_votes_dept_token_unique');
        });

        (new \Database\Seeders\TopAchieverEmployeesSeeder())->run();
    }

    public function down(): void
    {
        Schema::dropIfExists('top_achiever_votes');
        Schema::dropIfExists('top_achiever_employees');
    }
};
