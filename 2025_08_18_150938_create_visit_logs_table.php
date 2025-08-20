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
        Schema::create('visit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visit_id')->constrained('visits')->onDelete('cascade')->comment('Related visit record');
            $table->enum('action', ['entry', 'exit', 'update'])->comment('Action performed on the visit');
            $table->foreignId('performed_by')->constrained('users')->onDelete('cascade')->comment('User who performed the action');
            $table->timestamp('timestamp')->comment('When the action was performed');
            $table->json('details')->nullable()->comment('Additional details about the action');
            $table->timestamps();
            
            // Indexes for better query performance
            $table->index(['visit_id', 'timestamp']);
            $table->index(['performed_by']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visit_logs');
    }
};
