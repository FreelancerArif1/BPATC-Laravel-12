<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('requisition_replacements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('requisition_id')->constrained()->cascadeOnDelete();
            $table->foreignId('equipment_approved_id')->constrained()->cascadeOnDelete();
            $table->integer('quantity');
            $table->enum('condition', ['excellent', 'good', 'average', 'damaged']);
            $table->string('status')->default('pending'); // pending, approved, issued, rejected
            $table->foreignId('new_equipment_issued_id')->nullable(); // filled by admin later
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('requisition_replacements');
    }
};
