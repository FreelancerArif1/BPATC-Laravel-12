<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCustomOptionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('custom_options', function (Blueprint $table) {
            $table->id();
            $table->string('value', 256)->nullable();
            $table->text('name')->nullable();
            $table->string('alternate_name', 256)->nullable();
            $table->string('year')->nullable();
            // $table->string('ancestor_id', 40)->nullable();
            // to make self table relation
            $table->unsignedBigInteger('ancestor_id');
            $table->foreign('ancestor_id')->references('id')->on('custom_options');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('custom_options');
    }
}
