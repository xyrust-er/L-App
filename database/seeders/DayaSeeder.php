<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Daya;

class DayaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Daya::create(['daya' => '900 VA', 'tarif_per_kwh' => 1352]);
        Daya::create(['daya' => '1300 VA', 'tarif_per_kwh' => 1445]);
        Daya::create(['daya' => '2200 VA', 'tarif_per_kwh' => 1445]);
    }
}
