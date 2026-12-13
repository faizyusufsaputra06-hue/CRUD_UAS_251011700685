<?php

namespace Database\Seeders;

use App\Models\TrainSchedule;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class TrainScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $hasFareColumn = Schema::hasColumn('train_schedules', 'fare');

        // 13 perjalanan oleh 6 rangkaian Ratangga, satu foto stasiun asal per perjalanan.
        $rows = [
            ['Ratangga 01', 'bundaran-hi.jpg', 'Bundaran HI', 'Dukuh Atas BNI', '05:10', '05:13'],
            ['Ratangga 02', 'dukuh-atas.jpg', 'Dukuh Atas BNI', 'Istora Mandiri', '05:18', '05:24'],
            ['Ratangga 03', 'setiabudi.jpg', 'Setiabudi Astra', 'Blok M BCA', '05:25', '05:38'],
            ['Ratangga 04', 'senayan.jpg', 'Senayan Mastercard', 'ASEAN', '05:33', '05:38'],
            ['Ratangga 05', 'blok-m.jpg', 'Blok M BCA', 'Fatmawati Indomaret', '05:42', '05:52'],
            ['Ratangga 06', 'fatmawati.jpg', 'Fatmawati Indomaret', 'Lebak Bulus', '05:58', '06:05'],
            ['Ratangga 07', 'bendungan-hilir.jpg', 'Bendungan Hilir', 'Blok M BCA', '06:05', '06:17'],
            ['Ratangga 08', 'istora-mandiri.jpg', 'Istora Mandiri', 'Lebak Bulus', '06:12', '06:34'],
            ['Ratangga 09', 'asean.jpg', 'ASEAN', 'Cipete Raya', '06:20', '06:29'],
            ['Ratangga 10', 'blok-a.jpg', 'Blok A', 'Lebak Bulus', '06:28', '06:42'],
            ['Ratangga 11', 'haji-nawi.jpg', 'Haji Nawi', 'Bundaran HI', '06:35', '06:58'],
            ['Ratangga 12', 'cipete-raya.jpg', 'Cipete Raya', 'Lebak Bulus', '06:44', '06:50'],
            ['Ratangga 13', 'lebak-bulus.jpg', 'Lebak Bulus', 'Bundaran HI', '06:50', '07:20'],
        ];

        foreach ($rows as [$name, $image, $origin, $destination, $departure, $arrival]) {
            $payload = [
                'train_name' => $name,
                'image_path' => $image,
                'destination_station' => $destination,
                'arrival_time' => $arrival,
            ];

            if ($hasFareColumn) {
                $payload['fare'] = TrainSchedule::lookupOfficialFare($origin, $destination);
            }

            // Kunci: stasiun asal + jam berangkat. Mengganti nama kereta memperbarui baris yang sama, tidak membuat baru.
            TrainSchedule::updateOrCreate(
                ['origin_station' => $origin, 'departure_time' => $departure],
                $payload
            );
        }
    }
}