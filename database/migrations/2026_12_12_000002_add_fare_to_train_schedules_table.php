<?php

use App\Models\TrainSchedule;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('train_schedules')) {
            return;
        }

        if (! Schema::hasColumn('train_schedules', 'fare')) {
            Schema::table('train_schedules', function (Blueprint $table): void {
                $table->unsignedInteger('fare')->nullable()->after('arrival_time');
            });
        }

        DB::table('train_schedules')
            ->select(['id', 'origin_station', 'destination_station'])
            ->orderBy('id')
            ->get()
            ->each(function (object $row): void {
                $fare = TrainSchedule::lookupOfficialFare((string) $row->origin_station, (string) $row->destination_station);
                if ($fare !== null) {
                    DB::table('train_schedules')->where('id', $row->id)->update(['fare' => $fare]);
                }
            });
    }

    public function down(): void
    {
        Schema::table('train_schedules', function (Blueprint $table): void {
            $table->dropColumn('fare');
        });
    }
};
