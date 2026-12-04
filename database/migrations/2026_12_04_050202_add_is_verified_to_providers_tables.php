<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mechanics', function (Blueprint $table) {
            if (!Schema::hasColumn('mechanics', 'is_verified')) {
                $table->boolean('is_verified')->default(false)->after('rating');
            }
        });

        Schema::table('tow_services', function (Blueprint $table) {
            if (!Schema::hasColumn('tow_services', 'is_verified')) {
                $table->boolean('is_verified')->default(false)->after('rating');
            }
        });
    }

    public function down(): void
    {
        Schema::table('mechanics', function (Blueprint $table) {
            $table->dropColumn('is_verified');
        });

        Schema::table('tow_services', function (Blueprint $table) {
            $table->dropColumn('is_verified');
        });
    }
};