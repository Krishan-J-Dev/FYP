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
       Schema::create('ai_chat_logs', function (Blueprint $table) {
        $table->id('chat_id');
        $table->unsignedBigInteger('user_id')->nullable(); 
        $table->string('session_token', 100)->index(); 
        $table->enum('vehicle_category', ['Bike', 'Three-Wheeler', 'Car', 'Lorry'])->default('Car');
        $table->enum('sender', ['user', 'ai']);
        $table->text('message');
        $table->boolean('needs_mechanic')->default(false);
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_chat_logs');
    }
};
