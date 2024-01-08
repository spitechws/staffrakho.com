<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SQLSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Country/State/City
        $sqlFilePath = base_path('sql/country-state-city.sql');
        $sqlContent = file_get_contents($sqlFilePath);
        DB::unprepared($sqlContent);

        //Email Templates
        $sqlFilePath = base_path('sql/email_template.sql');
        $sqlContent = file_get_contents($sqlFilePath);
        DB::unprepared($sqlContent);
    }
}
