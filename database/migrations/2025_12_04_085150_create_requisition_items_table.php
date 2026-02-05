<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRequisitionItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    // database/migrations/xxxx_create_requisition_items_table.php
    public function up()
    {
        Schema::create('requisition_items', function (Blueprint $table) {
            $table->increments('id'); // int(11) unsigned auto increment
            $table->unsignedInteger('requisition_id'); // MUST MATCH parent table type

            $table->foreign('requisition_id')
                ->references('id')->on('requisitions')
                ->onDelete('cascade');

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
        Schema::dropIfExists('requisition_items');
    }
}
