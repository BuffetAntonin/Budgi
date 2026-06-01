<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('exceptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expense_id')->nullable()->constrained('expenses')->onDelete('cascade');
            $table->foreignId('income_id')->nullable()->constrained('incomes')->onDelete('cascade');
            $table->string('name', 100);
            $table->text('description')->nullable();
            $table->decimal('new_amount', 10, 2);
            $table->date('start_date');
            $table->date('end_date')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('exceptions');
    }
};