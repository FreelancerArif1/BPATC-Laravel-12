<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJobCustomOptionsSetupTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('job_custom_options_setup', function (Blueprint $table) {
            $table->id();
            $table->string('year');
            $table->string('ancestor_custom_option_code');+
            $table->string('custom_option_code');
            $table->string('custom_option_values');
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
        Schema::dropIfExists('job_custom_options_setup');
    }
}
