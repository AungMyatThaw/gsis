<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class AcademicYearsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('academic_years')->delete();
        
        \DB::table('academic_years')->insert(array (
            0 => 
            array (
                'id' => 10,
                'year_name' => '2025-2026',
            ),
            1 => 
            array (
                'id' => 11,
                'year_name' => '2026-2027',
            ),
        ));
        
        
    }
}