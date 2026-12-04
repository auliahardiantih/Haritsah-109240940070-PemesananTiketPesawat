<?php

namespace Database\Seeders;

use App\Models\Penerbangan;
use Illuminate\Database\Seeder;

class PenerbanganSeeder extends Seeders
{
    public function run(): void
    {
        $data = [
            [
                'kode_penerbangan' => 'GA-404',
                'maskapai' => 'Garuda Nusantara',
                'asal' => 'Jakarta (CGK)',
                'tujuan' => 'Denpasar (DPS)',
                'kota_tujuan' => 'Bali',
                'waktu_berangkat' => '2026-12-05 07:30:00',
                'waktu_tiba' => '2026-12-05 10:20:00',
                'harga' => 1150000,
                'sisa_kursi' => 24,
                'gambar_destinasi' => 'images/destinasi/bali.jpg',
                'aksen_warna' => 'sky',
            ],
            [
                'kode_penerbangan' => 'JT-650',
                'maskapai' => 'Lombok Air',
                'asal' => 'Jakarta (CGK)',
                'tujuan' => 'Praya (LOP)',
                'kota_tujuan' => 'Lombok',
                'waktu_berangkat' => '2026-12-06 09:00:00',
                'waktu_tiba' => '2026-12-06 12:05:00',
                'harga' => 980000,
                'sisa_kursi' => 18,
                'gambar_destinasi' => 'images/destinasi/lombok.jpg',
                'aksen_warna' => 'amber',
            ],
            [
                'kode_penerbangan' => 'QG-128',
                'maskapai' => 'Citra Terbang',
                'asal' => 'Jakarta (CGK)',
                'tujuan' => 'Yogyakarta (YIA)',
                'kota_tujuan' => 'Yogyakarta',
                'waktu_berangkat' => '2026-12-07 13:15:00',
                'waktu_tiba' => '2026-12-07 14:35:00',
                'harga' => 640000,
                'sisa_kursi' => 31,
                'gambar_destinasi' => 'images/destinasi/yogyakarta.jpg',
                'aksen_warna' => 'emerald',
            ],
            [
                'kode_penerbangan' => 'IU-712',
                'maskapai' => 'Komodo Sky',
                'asal' => 'Surabaya (SUB)',
                'tujuan' => 'Labuan Bajo (LBJ)',
                'kota_tujuan' => 'Labuan Bajo',
                'waktu_berangkat' => '2026-12-08 06:45:00',
                'waktu_tiba' => '2026-12-08 08:25:00',
                'harga' => 1390000,
                'sisa_kursi' => 12,
                'gambar_destinasi' => 'images/destinasi/labuanbajo.jpg',
                'aksen_warna' => 'rose',
            ],
        ];

        foreach ($data as $item) {
            Penerbangan::create($item);
        }
    }
}