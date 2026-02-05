<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user', function (Blueprint $table) {
            $table->id();
            $table->string('phone')->length(100)->nullable();
            $table->string('email');
            $table->string('name');
            $table->text('user_name')->nullable();
            $table->string('gender')->length(50);
            $table->string('region')->nullable();
            $table->string('country')->nullable();
            $table->string('state')->nullable();
            $table->string('city')->nullable();
            $table->text('address')->nullable();
            // foreign key setup 
            $table->unsignedBigInteger('role');
            $table->foreign('id')->references('role')->on('user');

            $table->text('password');
            $table->text('visible_password')->nullable();
            $table->longText('profile_image')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->unsignedInteger('status')->default(4);
            $table->string('otp')->nullable();
            $table->timestamp('otp_expiry');
            $table->timestamp('deleted_at')->nullable();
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
        Schema::dropIfExists('user');
    }
}
