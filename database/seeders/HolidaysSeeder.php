<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Holiday;

class HolidaysSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $holidays = [
            // 2025 Holidays
            ['name' => 'Republic Day', 'date' => '2025-01-26', 'type' => 'office', 'description' => 'National Holiday', 'year' => 2025],
            ['name' => 'Holi', 'date' => '2025-03-14', 'type' => 'office', 'description' => 'Festival of Colors', 'year' => 2025],
            ['name' => 'Good Friday', 'date' => '2025-04-18', 'type' => 'office', 'description' => 'Christian Holiday', 'year' => 2025],
            ['name' => 'Independence Day', 'date' => '2025-08-15', 'type' => 'office', 'description' => 'National Holiday', 'year' => 2025],
            ['name' => 'Gandhi Jayanti', 'date' => '2025-10-02', 'type' => 'office', 'description' => 'National Holiday', 'year' => 2025],
            ['name' => 'Dussehra', 'date' => '2025-10-12', 'type' => 'office', 'description' => 'Hindu Festival', 'year' => 2025],
            ['name' => 'Diwali', 'date' => '2025-10-31', 'type' => 'office', 'description' => 'Festival of Lights', 'year' => 2025],
            ['name' => 'Christmas', 'date' => '2025-12-25', 'type' => 'office', 'description' => 'Christian Holiday', 'year' => 2025],
            
            // Optional/Academic Holidays
            ['name' => 'Eid ul-Fitr', 'date' => '2025-03-31', 'type' => 'optional', 'description' => 'Islamic Festival', 'year' => 2025],
            ['name' => 'Eid ul-Adha', 'date' => '2025-06-07', 'type' => 'optional', 'description' => 'Islamic Festival', 'year' => 2025],
        ];

        foreach ($holidays as $holiday) {
            Holiday::create($holiday);
        }

        $this->command->info('Holidays seeded successfully!');
    }
}
