<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MasterFacilitySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('master_facilities')->truncate();

        $facilities = [
            'Kasur',
            'Lemari',
            'Meja Belajar',
            'AC',
            'Water Heater',
            'Wi-Fi',
            'TV Kabel'
        ];

        foreach ($facilities as $name) {
            DB::table('master_facilities')->insert([
                'name' => $name,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}