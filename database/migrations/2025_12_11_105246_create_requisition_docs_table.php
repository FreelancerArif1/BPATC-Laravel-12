<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_xx_xx_create_requisition_docs_table.php
    public function up()
    {
        Schema::create('requisition_docs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('requisition_id')->constrained('requisitions')->cascadeOnDelete();
            $table->string('file_path');
            $table->decimal('total_price', 16, 2);

            $table->string('original_name')->nullable();
            $table->integer('pages')->nullable();
            $table->enum('paper_size', ['A4', 'A3', 'Letter'])->default('A4');
            $table->boolean('is_color')->default(false);
            $table->boolean('is_double_sided')->default(false);
            $table->text('instructions')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('requisition_docs');
    }
};
