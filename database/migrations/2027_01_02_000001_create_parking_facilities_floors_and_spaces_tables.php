<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parking_facilities', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 120)->unique();
            $table->string('timezone', 64)->default('UTC');
            $table->boolean('is_active')->default(true);
            $table->timestampsTz();
        });

        Schema::create('parking_floors', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('facility_id')->constrained('parking_facilities')->restrictOnDelete();
            $table->smallInteger('floor_number');
            $table->string('name', 80);
            $table->timestampsTz();

            $table->unique(['facility_id', 'floor_number']);
        });

        DB::statement(
            'ALTER TABLE parking_floors
             ADD CONSTRAINT parking_floors_floor_number_positive
             CHECK (floor_number > 0)'
        );

        Schema::create('parking_spaces', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('floor_id')->constrained('parking_floors')->restrictOnDelete();
            $table->string('code', 32);
            $table->string('space_type', 24)->default('standard');
            $table->string('status', 24)->default('available');
            $table->boolean('is_active')->default(true);
            $table->timestampsTz();

            $table->unique(['floor_id', 'code']);
            $table->index(['floor_id', 'is_active', 'status'], 'parking_spaces_allocation_idx');
        });

        DB::statement(
            "ALTER TABLE parking_spaces
             ADD CONSTRAINT parking_spaces_space_type_check
             CHECK (space_type IN ('standard', 'accessible', 'ev', 'motorcycle'))"
        );

        DB::statement(
            "ALTER TABLE parking_spaces
             ADD CONSTRAINT parking_spaces_status_check
             CHECK (status IN ('available', 'occupied', 'out_of_service'))"
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('parking_spaces');
        Schema::dropIfExists('parking_floors');
        Schema::dropIfExists('parking_facilities');
    }
};
