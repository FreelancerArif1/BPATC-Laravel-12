<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssessmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('assessments', function (Blueprint $table) {
            $table->id();
            $table->string('company_id')->nullable();
            $table->string('ancestor_id')->nullable();
            $table->string('workflow_id')->nullable();
            $table->string('job_id')->nullable();
            $table->string('name')->nullable();
            $table->string('description')->nullable();
            $table->text('reviewers')->nullable();
            $table->integer('has_criteria')->nullable();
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
        Schema::dropIfExists('assessments');
    }
}
