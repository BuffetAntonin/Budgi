<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_id')->constrained('accounts')->onDelete('cascade');
            $table->string('short_name', 100);
            $table->text('description')->nullable();
            $table->decimal('amount', 10, 2);
            $table->boolean('is_recurring')->default(0);
            $table->integer('recurrence_months')->nullable();
            $table->date('start_date');
            $table->date('end_date')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('expenses');
    }
};