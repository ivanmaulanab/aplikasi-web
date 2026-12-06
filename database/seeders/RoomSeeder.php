<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = [
            [
                'name' => 'Lab Komputer 1',
                'capacity' => 40,
                'location' => 'Gedung Teknik Lt. 2',
                'facilities' => '40 PC, Proyektor, AC, WiFi',
                'description' => 'Laboratorium praktikum pemrograman dan komputasi.',
                'is_available' => true,
            ],
            [
                'name' => 'Ruang Seminar Utama',
                'capacity' => 80,
                'location' => 'Gedung Utama Lt. 1',
                'facilities' => 'Proyektor, Sound System, 2 Mic Wireless, AC',
                'description' => 'Ruang seminar akademik, kuliah tamu, dan sidang organisasi.',
                'is_available' => true,
            ],
            [
                'name' => 'Ruang Rapat Fakultas',
                'capacity' => 24,
                'location' => 'Gedung Dekanat Lt. 2',
                'facilities' => 'Smart TV, Papan Tulis, AC, Konferensi Video',
                'description' => 'Ruang rapat koordinasi dosen, staf, dan panitia kegiatan.',
                'is_available' => true,
            ],
        ];

        foreach ($rooms as $room) {
            Room::firstOrCreate(
                ['name' => $room['name']],
                $room
            );
        }
    }
}
