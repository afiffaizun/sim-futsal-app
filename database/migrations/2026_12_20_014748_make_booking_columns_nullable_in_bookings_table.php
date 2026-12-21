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
        Schema::table('bookings', function (Blueprint $table) {
            $table->unsignedBigInteger('field_id')->nullable()->change();
            $table->date('booking_date')->nullable()->change();
            $table->unsignedTinyInteger('start_hour')->nullable()->change();
            $table->unsignedTinyInteger('end_hour')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->unsignedBigInteger('field_id')->nullable(false)->change();
            $table->date('booking_date')->nullable(false)->change();
            $table->unsignedTinyInteger('start_hour')->nullable(false)->change();
            $table->unsignedTinyInteger('end_hour')->nullable(false)->change();
        });
    }
};
