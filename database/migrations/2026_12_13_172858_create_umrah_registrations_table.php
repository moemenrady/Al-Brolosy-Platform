<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('umrah_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('registration_code', 32)->unique();
            $table->string('full_name');
            $table->string('phone', 20)->unique();
            $table->string('national_id', 14)->unique();
            $table->string('governorate', 80);
            $table->string('city', 100)->nullable();
            $table->unsignedTinyInteger('age')->nullable();
            $table->string('gender', 16)->nullable();
            $table->boolean('has_valid_passport')->default(false);
            $table->text('notes')->nullable();

            // Multi-layer device lock (one registration per device)
            $table->string('device_token', 128)->index();
            $table->string('device_fingerprint', 128)->nullable()->index();
            $table->string('ip_address', 45)->nullable()->index();
            $table->text('user_agent')->nullable();

            // Raffle management
            $table->string('status', 24)->default('qualified')->index(); // qualified, pending, winner, excluded
            $table->boolean('is_winner')->default(false)->index();
            $table->timestamp('won_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('umrah_registrations');
    }
};
