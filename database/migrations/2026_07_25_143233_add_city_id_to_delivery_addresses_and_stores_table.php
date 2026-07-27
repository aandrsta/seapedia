<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('delivery_addresses', function (Blueprint $table) {
            $table->unsignedBigInteger('city_id')->nullable()->after('address');
        });

        Schema::table('stores', function (Blueprint $table) {
            $table->unsignedBigInteger('city_id')->nullable()->after('description');
        });
    }

    public function down(): void
    {
        Schema::table('delivery_addresses', function (Blueprint $table) {
            $table->dropColumn('city_id');
        });

        Schema::table('stores', function (Blueprint $table) {
            $table->dropColumn('city_id');
        });
    }
};
