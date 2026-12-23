<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class StudentsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('students')->delete();
        
        \DB::table('students')->insert(array (
            0 => 
            array (
                'id' => 9,
                'name' => 'Aamon',
                'password' => '12345678',
                'phone' => '0912345678',
                'dob' => '2000-01-01',
                'address' => 'Ahlone',
                'created_at' => '2026-12-17 09:23:33',
                'updated_at' => '2026-12-17 09:23:33',
            ),
            1 => 
            array (
                'id' => 10,
                'name' => 'Balmond',
                'password' => '1234567',
                'phone' => '0988373832',
                'dob' => '2002-01-02',
                'address' => 'Bahan',
                'created_at' => '2026-12-17 09:24:25',
                'updated_at' => '2026-12-17 09:24:25',
            ),
            2 => 
            array (
                'id' => 11,
                'name' => 'Cecillian',
                'password' => '1234567',
                'phone' => '0987487383',
                'dob' => '2003-03-12',
                'address' => 'Cocokyun',
                'created_at' => '2026-12-17 09:25:14',
                'updated_at' => '2026-12-17 09:25:14',
            ),
            3 => 
            array (
                'id' => 12,
                'name' => 'Alucard',
                'password' => '434343434',
                'phone' => '09433434354',
                'dob' => '2008-06-17',
            'address' => 'Dagon Myothit (East)',
                'created_at' => '2026-12-17 09:38:32',
                'updated_at' => '2026-12-17 09:38:32',
            ),
            4 => 
            array (
                'id' => 13,
                'name' => 'Dyrroth',
                'password' => '3434343434',
                'phone' => '09543434334',
                'dob' => '2026-12-10',
                'address' => 'Dawbon',
                'created_at' => '2026-12-17 09:58:45',
                'updated_at' => '2026-12-17 09:58:45',
            ),
            5 => 
            array (
                'id' => 14,
                'name' => 'Einstein',
                'password' => '4535454',
                'phone' => '0964544545',
                'dob' => '1978-07-05',
                'address' => 'Hlaing',
                'created_at' => '2026-12-17 09:59:36',
                'updated_at' => '2026-12-17 09:59:36',
            ),
            6 => 
            array (
                'id' => 15,
                'name' => 'Franco',
                'password' => '5455454',
                'phone' => '09798382656',
                'dob' => '2026-12-02',
                'address' => 'Insein',
                'created_at' => '2026-12-17 10:00:07',
                'updated_at' => '2026-12-17 10:00:07',
            ),
            7 => 
            array (
                'id' => 16,
                'name' => 'Gusion',
                'password' => '5345344535',
                'phone' => '09798382273',
                'dob' => '2026-12-10',
                'address' => 'Kamayut',
                'created_at' => '2026-12-17 10:01:24',
                'updated_at' => '2026-12-17 10:01:24',
            ),
            8 => 
            array (
                'id' => 17,
                'name' => 'Hanabi',
                'password' => '534554545',
                'phone' => '09798382254',
                'dob' => '2026-12-16',
                'address' => 'Mingaladon',
                'created_at' => '2026-12-17 10:02:15',
                'updated_at' => '2026-12-17 10:02:15',
            ),
            9 => 
            array (
                'id' => 18,
                'name' => 'Irithel',
                'password' => '455534',
                'phone' => '0979835454',
                'dob' => '2026-12-15',
                'address' => 'Thanlyin',
                'created_at' => '2026-12-17 10:03:00',
                'updated_at' => '2026-12-17 10:03:00',
            ),
            10 => 
            array (
                'id' => 19,
                'name' => 'Johnson Johnson  Johnson Johnson',
                'password' => '34356534545345454545454545435353454345345435345',
                'phone' => '09798382434',
                'dob' => '2026-12-14',
                'address' => 'Thingangyun',
                'created_at' => '2026-12-17 10:03:31',
                'updated_at' => '2026-12-18 04:28:25',
            ),
        ));
        
        
    }
}