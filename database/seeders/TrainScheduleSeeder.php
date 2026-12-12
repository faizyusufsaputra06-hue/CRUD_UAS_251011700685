<?php

namespace Database\Seeders;

use App\Models\TrainSchedule;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class TrainScheduleSeeder extends Seeder
{
    public function run(): void
    {
        if (TrainSchedule::query()->exists()) {
            return;
        }

        $hasFareColumn = Schema::hasColumn('train_schedules', 'fare');

        $rows = [
            ['Ratangga 01', 'bundaran-hi.jpg', 'Bundaran HI', 'Dukuh Atas BNI', '05:10', '05:13'],
            ['Ratangga 02', 'dukuh-atas.jpg', 'Dukuh Atas BNI', 'Istora Mandiri', '05:18', '05:24'],
            ['Ratangga 03', 'setiabudi.jpg', 'Setiabudi Astra', 'Blok M BCA', '05:25', '05:38'],
            ['Ratangga 04', 'senayan.jpg', 'Senayan Mastercard', 'ASEAN', '05:33', '05:38'],
            ['Ratangga 05', 'blok-m.jpg', 'Blok M BCA', 'Fatmawati Indomaret', '05:42', '05:52'],
            ['Ratangga 06', 'fatmawati.jpg', 'Fatmawati Indomaret', 'Lebak Bulus', '05:58', '06:05'],
        ];

        foreach ($rows as [$name, $image, $origin, $destination, $departure, $arrival]) {
            $payload = [
                'train_name' => $name,
                'image_path' => $image,
                'origin_station' => $origin,
                'destination_station' => $destination,
                'departure_time' => $departure,
                'arrival_time' => $arrival,
            ];

            if ($hasFareColumn) {
                $payload['fare'] = TrainSchedule::lookupOfficialFare($origin, $destination);
            }

            TrainSchedule::create($payload);
        }
    }
}
