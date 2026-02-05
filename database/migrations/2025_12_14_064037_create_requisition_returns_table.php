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
        Schema::create('requisition_returns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('requisition_id')->constrained('requisitions')->onDelete('cascade');
            $table->foreignId('equipment_approved_id')->constrained('equipments_approveds')->onDelete('cascade');

            $table->integer('return_quantity');
            $table->enum('condition', ['good', 'damaged', 'lost'])->default('good');
            $table->text('remarks')->nullable();
            $table->string('photo_path')->nullable(); // Optional: photo of returned item

            $table->foreignId('returned_by')->nullable()->constrained('users');
            $table->timestamp('returned_at')->useCurrent();

            $table->timestamps();

            // Prevent duplicate returns for same approved item in one requisition
            $table->unique(['requisition_id', 'equipment_approved_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('requisition_returns');
    }
};
