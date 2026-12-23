<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class EnrollmentsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {


        \DB::table('enrollments')->delete();

        \DB::table('enrollments')->insert(array(
            0 =>
            array(
                'id' => 9,
                'student_id' => 9,
                'academic_year_id' => 11,
                'class_id' => 23,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            1 =>
            array(
                'id' => 10,
                'student_id' => 10,
                'academic_year_id' => 10,
                'class_id' => 23,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            2 =>
            array(
                'id' => 11,
                'student_id' => 11,
                'academic_year_id' => 10,
                'class_id' => 13,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            3 =>
            array(
                'id' => 12,
                'student_id' => 12,
                'academic_year_id' => 10,
                'class_id' => 23,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            4 =>
            array(
                'id' => 13,
                'student_id' => 13,
                'academic_year_id' => 10,
                'class_id' => 18,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            5 =>
            array(
                'id' => 14,
                'student_id' => 14,
                'academic_year_id' => 10,
                'class_id' => 14,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            6 =>
            array(
                'id' => 15,
                'student_id' => 15,
                'academic_year_id' => 11,
                'class_id' => 17,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            7 =>
            array(
                'id' => 16,
                'student_id' => 16,
                'academic_year_id' => 11,
                'class_id' => 23,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            8 =>
            array(
                'id' => 17,
                'student_id' => 17,
                'academic_year_id' => 10,
                'class_id' => 16,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            9 =>
            array(
                'id' => 18,
                'student_id' => 18,
                'academic_year_id' => 11,
                'class_id' => 19,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            10 =>
            array(
                'id' => 19,
                'student_id' => 19,
                'academic_year_id' => 11,
                'class_id' => 18,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
        ));
    }
}
