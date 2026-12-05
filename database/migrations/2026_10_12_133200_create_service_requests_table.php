<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_requests', function (Blueprint $table) {
            $table->id('request_id');
            
            // Connected User and Provider
            $table->foreignId('user_id')->constrained('users', 'user_id')->onDelete('cascade');
            $table->foreignId('provider_id')->nullable()->constrained('users', 'user_id')->onDelete('set null');
            
            // Vehicle Details
            $table->string('vehicle_type');        // e.g., Car, Bike, Van
            $table->string('vehicle_brand_model'); // e.g., Toyota Corolla
            
            // Breakdown Service Details
            $table->enum('service_type', ['mechanic', 'tow_service']);
            $table->string('issue_type');          // e.g., Engine failure, Flat tire
            $table->text('issue_description')->nullable();
            
            // GPS Location
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->text('location_address')->nullable();
            
            // Request Status Lifecycle
            $table->enum('status', ['pending', 'accepted', 'en_route', 'arrived', 'in_progress', 'completed', 'cancelled'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_requests');
    }
};