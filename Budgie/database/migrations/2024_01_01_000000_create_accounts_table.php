<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccountsTable extends Migration
{
    public function up()
    {
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('short_name', 50);
            $table->text('description')->nullable();
            $table->date('creation_date');
            $table->decimal('interest_rate', 5, 2)->default(0.00)->nullable();
            $table->decimal('tax_rate', 5, 2)->default(0.00)->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('accounts');
    }
}