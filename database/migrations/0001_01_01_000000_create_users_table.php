<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('users', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('email')->unique();
        $table->timestamp('email_verified_at')->nullable();
        $table->string('password');
        
        // Tambahkan ini untuk membedakan Supervisor dan Staff
        $table->enum('role', ['staff', 'supervisor'])->default('staff'); 
        
        $table->rememberToken();
        $table->timestamps();
    });
}
};
