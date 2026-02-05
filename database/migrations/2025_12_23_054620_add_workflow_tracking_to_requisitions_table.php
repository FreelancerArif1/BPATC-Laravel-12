<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('requisitions', function (Blueprint $table) {
            $table->unsignedSmallInteger('current_step')->default(1)->after('is_approved');
            $table->unsignedSmallInteger('total_steps')->default(0)->after('current_step');
            $table->string('current_step_name', 100)->nullable()->after('total_steps');
            $table->string('current_step_roles', 255)->nullable()->after('current_step_name');
        });
    }

    public function down()
    {
        Schema::table('requisitions', function (Blueprint $table) {
            $table->dropColumn([
                'current_step',
                'total_steps',
                'current_step_name',
                'current_step_roles'
            ]);
        });
    }
};