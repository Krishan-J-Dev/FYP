<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('service_requests', function (Blueprint $table) {
            $table->unsignedBigInteger('mechanic_id')->nullable()->after('user_id');
            $table->unsignedBigInteger('tow_id')->nullable()->after('mechanic_id');

            $table->foreign('mechanic_id')->references('mechanic_id')->on('mechanics')->onDelete('set null');
            $table->foreign('tow_id')->references('tow_id')->on('tow_services')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('service_requests', function (Blueprint $table) {
            $table->dropForeign(['mechanic_id']);
            $table->dropForeign(['tow_id']);
            $table->dropColumn(['mechanic_id', 'tow_id']);
        });
    }
};