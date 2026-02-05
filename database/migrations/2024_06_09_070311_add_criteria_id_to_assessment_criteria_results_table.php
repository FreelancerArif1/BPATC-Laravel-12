<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCriteriaIdToAssessmentCriteriaResultsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('assessment_criteria_results', function (Blueprint $table) {
            $table->string('criteria_id')->after('assessment_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('assessment_criteria_results', function (Blueprint $table) {
            $table->dropColumn('criteria_id');
        });
    }
}
