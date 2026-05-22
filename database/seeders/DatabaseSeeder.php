<?php

namespace Database\Seeders;

use App\Models\ReporteTecnico;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
       ReporteTecnico::factory(5)->create(); // Crea 5 registros de ReporteTecnico utilizando la fábrica
    }
}
