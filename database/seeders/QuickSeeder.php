<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AcademicYear;
use App\Models\Semester;

class QuickSeeder extends Seeder
{
    public function run(): void
    {
        $year = AcademicYear::firstOrCreate([
            'name' => '2025/2026',
            'start_date' => '2025-07-01',
            'end_date' => '2026-06-30'
        ]);
        
        Semester::firstOrCreate([
            'academic_year_id' => $year->id,
            'name' => 'ganjil',
            'start_date' => '2025-07-01',
            'end_date' => '2025-12-31',
            'is_active' => true
        ]);
    }
}
