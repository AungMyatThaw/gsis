<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ClassesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {


        \DB::table('classes')->delete();

        \DB::table('classes')->insert(array(
            0 =>
            array(
                'id' => 12,
                'grade' => 'Preschool',
            ),
            1 =>
            array(
                'id' => 13,
                'grade' => 'Primary-1',
            ),
            2 =>
            array(
                'id' => 14,
                'grade' => 'Primary-2',
            ),
            3 =>
            array(
                'id' => 15,
                'grade' => 'Primary-3',
            ),
            4 =>
            array(
                'id' => 16,
                'grade' => 'Primary-4',
            ),
            5 =>
            array(
                'id' => 17,
                'grade' => 'Primary-5',
            ),
            6 =>
            array(
                'id' => 18,
                'grade' => 'Primary-6',
            ),
            7 =>
            array(
                'id' => 19,
                'grade' => 'Secondary-1',
            ),
            8 =>
            array(
                'id' => 20,
                'grade' => 'Secondary-2',
            ),
            9 =>
            array(
                'id' => 21,
                'grade' => 'Secondary-3',
            ),
            10 =>
            array(
                'id' => 22,
                'grade' => 'Pre-IGCSE',
            ),
            11 =>
            array(
                'id' => 23,
                'grade' => 'IGCSE O Level',
            ),
        ));
    }
}
