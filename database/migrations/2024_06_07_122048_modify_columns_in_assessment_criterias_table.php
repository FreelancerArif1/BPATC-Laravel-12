<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyColumnsInAssessmentCriteriasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('assessment_criterias', function (Blueprint $table) {
            $table->string('company_id')->nullable()->change();
            $table->string('ancestor_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('assessment_criterias', function (Blueprint $table) {
            $table->string('company_id')->nullable(false)->change();
            $table->string('ancestor_id')->nullable(false)->change();
        });
    }
}
