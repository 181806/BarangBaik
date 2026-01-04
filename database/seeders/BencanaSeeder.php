<?php

namespace Database\Seeders;
use App\Models\Bencana;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BencanaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Bencana::create([
            'bencana' => 'Banjir',
            'lokasi' => 'Sumatera',
            'deskripsi' => 'Banjir besar yang melanda wilayah Sumatera.',
            'gambar_bencana' => 'assets/img/banjir.jpg',
        ]);

        Bencana::create([
            'bencana' => 'Erupsi',
            'lokasi' => 'Semeru',
            'deskripsi' => 'Erupsi gunung berapi Semeru.',
            'gambar_bencana' => 'assets/img/erupsi.jpg',
        ]);

        Bencana::create([
            'bencana' => 'Gempa',
            'lokasi' => 'Nias',
            'deskripsi' => 'Gempa Buma yang terjadi di Nias.',
            'gambar_bencana' =>'assets/img/gempa.jpg',
        ]);
    }
}
