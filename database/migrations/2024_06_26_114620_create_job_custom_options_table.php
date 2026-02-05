<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJobCustomOptionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('job_custom_options', function (Blueprint $table) {
            $table->id();
            // references setup on custtom_option_id upon custom_options table
            $table->unsignedBigInteger('custtom_option_id');
            $table->foreign('custtom_option_id')->references('id')->on('custom_options');
            $table->string('custtom_option_code');
            $table->string('custtom_option_values');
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
        Schema::dropIfExists('job_custom_options');
    }
}
