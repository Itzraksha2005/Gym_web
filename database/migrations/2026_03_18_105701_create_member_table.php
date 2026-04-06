<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('member', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('plan');
            $table->string('phone');
            $table->string('join_date');
            $table->string('expiry_date');
            $table->string('trainer_id')->nullable();
            $table->string('password')->nullable();
            $table->enum('role',['self_added','admin_added']);
            $table->enum('status', ['active', 'inactive', 'expired']);
            $table->timestamps();
        
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('member');
    }
};
