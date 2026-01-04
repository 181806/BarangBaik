<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use App\Models\Produk;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class produkseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('produk')->insert ([[
        Produk::create([
        'id_user' => 1,
        'id_bencana' => 2,
        'nama_produk' => 'Selimut',
        'deskripsi_produk' => 'Selimut hangat untuk korban bencana',
        'jumlah_produk' => 120,
        'gambar_produk' => 'assets/img/selimut.jpg',
        ]),

        ]
        
    ]);
    }
}
