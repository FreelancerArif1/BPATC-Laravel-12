<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('printing_prices', function (Blueprint $table) {
            $table->increments('id');

            $table->string('uuid', 32)->unique();

            $table->double('page_size_a5_price');
            $table->double('page_size_a4_price');
            $table->double('page_size_a3_price');
            $table->double('page_size_letter_price');

            $table->double('black_and_white_price');
            $table->double('colored_price');

            $table->double('single_side_price');
            $table->double('double_side_price');

            $table->string('anchestor_id')->nullable();

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('printing_prices');
    }
};
