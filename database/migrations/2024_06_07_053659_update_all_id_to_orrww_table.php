<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateAllIdToOrrwwTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */

    // made changes in the to check if the id column exists then perform operation
    public function up()
    {
        // Wrap each schema change in a check to ensure the column exists
        Schema::table('job_outcomes', function (Blueprint $table) {
            if (Schema::hasColumn('job_outcomes', 'id')) {
                $table->string('id')->change();
            }
        });

        Schema::table('job_reviewers', function (Blueprint $table) {
            if (Schema::hasColumn('job_reviewers', 'id')) {
                $table->string('id')->change();
            }
        });

        Schema::table('ratings', function (Blueprint $table) {
            if (Schema::hasColumn('ratings', 'id')) {
                $table->string('id')->change();
            }
        });

        Schema::table('workflows', function (Blueprint $table) {
            if (Schema::hasColumn('workflows', 'id')) {
                $table->string('id')->change();
            }
        });

        Schema::table('workflow_setups', function (Blueprint $table) {
            if (Schema::hasColumn('workflow_setups', 'id')) {
                $table->string('id')->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Wrap each schema change in a check to ensure the column exists
        Schema::table('job_outcomes', function (Blueprint $table) {
            if (Schema::hasColumn('job_outcomes', 'id')) {
                $table->bigIncrements('id')->change();
            }
        });

        Schema::table('job_reviewers', function (Blueprint $table) {
            if (Schema::hasColumn('job_reviewers', 'id')) {
                $table->bigIncrements('id')->change();
            }
        });

        Schema::table('ratings', function (Blueprint $table) {
            if (Schema::hasColumn('ratings', 'id')) {
                $table->bigIncrements('id')->change();
            }
        });

        Schema::table('workflows', function (Blueprint $table) {
            if (Schema::hasColumn('workflows', 'id')) {
                $table->bigIncrements('id')->change();
            }
        });

        Schema::table('workflow_setups', function (Blueprint $table) {
            if (Schema::hasColumn('workflow_setups', 'id')) {
                $table->bigIncrements('id')->change();
            }
        });
    }
}
