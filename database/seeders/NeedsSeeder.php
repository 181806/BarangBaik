<?php

namespace Database\Seeders;
use App\Models\Needs;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NeedsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Needs::create([
            'id_bencana' => '1',
            'needs_name' => 'Beras',
        ]);
        Needs::create([
            'id_bencana' => '2',
            'needs_name' => 'Selimut',
        ]);
        Needs::create([
            'id_bencana' => '3',
            'needs_name' => 'Beras',
        ]);

    }
}
