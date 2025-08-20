<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->string('license_plate_numbers', 20)->comment('License plate numbers extracted from OCR');
            $table->string('license_plate_letters', 20)->comment('License plate Arabic letters extracted from OCR');
            $table->enum('visit_type', ['visitor', 'delivery', 'maintenance', 'other'])->comment('Type of visit');
            $table->string('unit_number', 50)->nullable()->comment('Unit number being visited');
            $table->string('unit_owner_name')->nullable()->comment('Name of unit owner');
            $table->string('driver_id_image_path', 500)->nullable()->comment('Path to driver ID image');
            $table->string('license_plate_image_path', 500)->nullable()->comment('Path to license plate image');
            $table->timestamp('entry_time')->comment('Vehicle entry timestamp');
            $table->timestamp('exit_time')->nullable()->comment('Vehicle exit timestamp');
            $table->foreignId('guard_id')->constrained('users')->onDelete('cascade')->comment('Guard who recorded the visit');
            $table->foreignId('gate_id')->constrained('gates')->onDelete('cascade')->comment('Gate used for entry');
            $table->enum('status', ['entered', 'exited'])->default('entered')->comment('Current visit status');
            $table->text('notes')->nullable()->comment('Additional notes about the visit');
            $table->timestamps();
            
            // Indexes for better query performance
            $table->index(['gate_id', 'status']);
            $table->index(['entry_time']);
            $table->index(['license_plate_numbers', 'license_plate_letters']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visits');
    }
};
