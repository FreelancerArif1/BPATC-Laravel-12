<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DeleteAndRenameTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::dropIfExists('workflows');

        // Rename the 'workflow_setups' table to 'workflows'
        Schema::table('workflow_setups', function (Blueprint $table) {
            Schema::rename('workflow_setups', 'workflows');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Rename the 'workflows' table back to 'workflow_setups'
        Schema::table('workflows', function (Blueprint $table) {
            Schema::rename('workflows', 'workflow_setups');
        });

        // Recreate the 'workflows' table if needed
        Schema::create('workflows', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            // Add other columns as needed
        });
    }
}
