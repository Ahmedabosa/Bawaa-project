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
        Schema::create('gates', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Gate name in Arabic');
            $table->string('location')->nullable()->comment('Gate location description');
            $table->foreignId('complex_id')->constrained('complexes')->onDelete('cascade');
            $table->boolean('is_active')->default(true)->comment('Gate active status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gates');
    }
};
