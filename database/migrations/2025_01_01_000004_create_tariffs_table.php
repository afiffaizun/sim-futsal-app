<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tariffs', function (Blueprint $table) {
            $table->id();
            $table->string('day_type', 10);
            $table->string('time_type', 10);
            $table->unsignedInteger('price');
            $table->timestamps();
            $table->unique(['day_type', 'time_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tariffs');
    }
};
