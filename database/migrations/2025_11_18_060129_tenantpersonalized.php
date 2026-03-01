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
        Schema::table('tenants', function (Blueprint $table) {
            // Add personalization fields
            $table->integer('preferred_room_price')
                ->nullable()
                ->after('profilePicUrl');

            $table->string('preferred_location', 255)
                ->nullable()
                ->after('preferred_room_price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->dropColumn([
                'preferred_room_price',
                'preferred_location'
            ]);
        });
    }
};
