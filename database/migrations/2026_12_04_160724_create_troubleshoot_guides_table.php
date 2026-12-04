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
        Schema::create('troubleshoot_guides', function (Blueprint $table) {
        $table->id('guide_id');
        $table->enum('vehicle_category', ['Bike', 'Three-Wheeler', 'Car', 'Lorry']);
        $table->string('title');
        $table->string('difficulty')->default('Easy (5-10 mins)');
        $table->text('symptoms');
        $table->text('steps'); 
        $table->string('tools_needed')->nullable();
        $table->string('video_url')->nullable();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('troubleshoot_guides');
    }
};
