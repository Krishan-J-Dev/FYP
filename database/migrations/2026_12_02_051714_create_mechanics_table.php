<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mechanics', function (Blueprint $table) {
            $table->id('mechanic_id');
            $table->unsignedBigInteger('user_id'); // Links to users table
            $table->string('name');
            $table->string('email')->unique();
            $table->string('contact_number', 20);
            $table->string('location')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->string('specialization')->nullable(); // Engine, Electrical, Tire, etc.
            $table->decimal('rating', 3, 2)->default(0.00);
            $table->timestamps();

            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mechanics');
    }
};