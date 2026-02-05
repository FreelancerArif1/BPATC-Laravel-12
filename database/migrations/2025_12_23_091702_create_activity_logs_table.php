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
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->integer('parent_id')->nullable();
            $table->string('requisition_id')->nullable();
            $table->string('requisition_type')->nullable();
            $table->string('item_ids')->nullable();
            $table->string('category_ids')->nullable();
            $table->string('user_id')->nullable();
            $table->string('action_by')->nullable();
            $table->string('created_by')->nullable();
            $table->string('previous_status')->nullable();
            $table->string('current_status')->nullable();
            $table->string('previous_condition')->nullable();
            $table->string('current_condition')->nullable();
            $table->string('previous_product_holder')->nullable();
            $table->string('current_product_holder')->nullable();
            $table->string('description')->nullable();
            $table->integer('workflow_setup_id')->nullable();
            $table->integer('total_qty')->nullable();
            $table->integer('total_price')->nullable();
            $table->timestamp('action_time')->useCurrent();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
