<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssessmentCriteriasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('assessment_criterias', function (Blueprint $table) {
            $table->id();
            $table->string('company_id');
            $table->string('ancestor_id');
            $table->string('assessment_id');
            $table->string('workflow_id');
            $table->string('job_id');
            $table->string('name');
            $table->string('total_marks');
            $table->string('passing_marks');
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
        Schema::dropIfExists('assessment_criterias');
    }
}
