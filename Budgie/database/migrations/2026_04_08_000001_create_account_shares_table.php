<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('account_shares', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_id')->constrained('accounts')->onDelete('cascade');
            $table->foreignId('viewer_user_id')->constrained('users')->onDelete('cascade');
            $table->enum('permission_level', ['READ_ONLY','EDIT'])->default('READ_ONLY');
            
            // L'index unique de ton SQL
            $table->unique(['account_id', 'viewer_user_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('account_shares');
    }
};