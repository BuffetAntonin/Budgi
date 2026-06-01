<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('email', 255)->unique();
            $table->string('password_hash', 255); // Remplacé password par password_hash
            $table->enum('subscription_plan', ['FREE', 'PREMIUM'])->default('FREE'); // Remplacé string par enum
            $table->enum('role', ['USER', 'ADMIN'])->default('USER'); // Remplacé string par enum
            $table->dateTime('created_at')->useCurrent(); // Remplacé timestamps() pour n'avoir que created_at
        });
    }

    public function down()
    {
        Schema::dropIfExists('users');
    }
}