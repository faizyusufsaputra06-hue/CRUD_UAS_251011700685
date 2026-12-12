<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('train_schedules')) {
            return;
        }

        Schema::create('train_schedules', function (Blueprint $table): void {
            $table->id();
            $table->string('train_name', 100);
            $table->string('image_path', 255);
            $table->string('origin_station', 120);
            $table->string('destination_station', 120);
            $table->time('departure_time');
            $table->time('arrival_time');
            $table->timestamps();
            $table->index(['departure_time', 'origin_station', 'destination_station']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('train_schedules');
    }
};
