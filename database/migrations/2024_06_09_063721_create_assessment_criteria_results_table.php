<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssessmentCriteriaResultsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('assessment_criteria_results', function (Blueprint $table) {
            $table->id();
            $table->string('job_id')->nullable();
            $table->string('workflow_id')->nullable();
            $table->string('assessment_id')->nullable();
            $table->string('reviewer_id')->nullable();
            $table->string('participant_id')->nullable();
            $table->string('mark')->nullable();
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
        Schema::dropIfExists('assessment_criteria_results');
    }
}
