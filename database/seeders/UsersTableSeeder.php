<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {


        \DB::table('users')->delete();

        \DB::table('users')->insert(array(
            0 =>
            array(
                'id' => 1,
                'name' => 'Ashmoonstar',
                'password' => '$2y$12$sFOhjSJYjgnP7ZL1JuiLl.tbUwxDbhCxdEdPL/6uy56zq5vK239gK',
                'email' => 'ashmoonstar3021@gmail.com',
                'phone' => '097983822730979',
                'role' => 'super_admin',
                'remember_token' => NULL,
                'created_at' => '2026-12-18 09:05:00',
                'updated_at' => '2026-12-18 09:36:53',
            ),
            1 =>
            array(
                'id' => 3,
                'name' => 'Ash Moo',
                'password' => 'dflksdjflkjfklsdjfksjdfkdjfsjldkfjslfkjsdgkjsrkoeu534u5i3u5oiusjlkfjs',
                'email' => NULL,
                'phone' => '677567657756434',
                'role' => 'page_admin',
                'remember_token' => NULL,
                'created_at' => '2026-12-18 09:11:05',
                'updated_at' => '2026-12-18 09:37:57',
            ),
            2 =>
            array(
                'id' => 4,
                'name' => 'sfdfsdf',
                'password' => '5464656456456',
                'email' => NULL,
                'phone' => '677567677756',
                'role' => 'page_admin',
                'remember_token' => NULL,
                'created_at' => '2026-12-18 09:31:50',
                'updated_at' => '2026-12-18 09:31:50',
            ),
            3 =>
            array(
                'id' => 5,
                'name' => 'Ashmoonstar',
                'password' => 'dgdfgdfgd',
                'email' => NULL,
                'phone' => '454345345',
                'role' => 'page_admin',
                'remember_token' => NULL,
                'created_at' => '2026-12-18 09:33:02',
                'updated_at' => '2026-12-18 09:37:51',
            ),
            4 =>
            array(
                'id' => 6,
                'name' => 'AshAshAshAshAshAshAshAshAshAshAshAshAshAshhAshAshAsh',
                'password' => 'rgdfgsdfgdfgdfg',
                'email' => NULL,
                'phone' => '09797894729847',
                'role' => 'page_admin',
                'remember_token' => NULL,
                'created_at' => '2026-12-18 09:33:20',
                'updated_at' => '2026-12-21 03:42:53',
            ),
            5 =>
            array(
                'id' => 7,
                'name' => '9ihujkjhffffffffffffffffffffffffffffffffffffkkkkkkkkkkkkkkkkkk',
                'password' => '$2y$12$nRRsfsfprjLNe6xY4JszxO8t9v9OSi2FCnGsbut8JbECoHvCkd7oe',
                'email' => 'nyeinmaung30AsMoonAshMoonAsMoonAshMoon21@gmail.com',
                'phone' => '454545656456',
                'role' => 'super_admin',
                'remember_token' => NULL,
                'created_at' => '2026-12-18 09:34:57',
                'updated_at' => '2026-12-18 09:46:40',
            ),
            6 =>
            array(
                'id' => 10,
                'name' => 'Ash',
                'password' => '$2y$12$3Qh7KUuhkyBOL2Smjr08suFXNlGi85e4vAH9B/O/XYoNRCoHrLS/O',
                'email' => 'nyeinmaung3021@gmail.com',
                'phone' => '09123456',
                'role' => 'super_admin',
                'remember_token' => NULL,
                'created_at' => '2026-12-21 03:41:37',
                'updated_at' => '2026-12-23 05:27:50',
            ),
            7 =>
            array(
                'id' => 11,
                'name' => 'ashmoon-page-admin',
                'password' => '$2y$12$dyDKxYjNTZ2770j1TIJTY..wsWvtX8DdE0Y0yNk84f0K1A57cszJ.',
                'email' => NULL,
                'phone' => '09123456789',
                'role' => 'page_admin',
                'remember_token' => NULL,
                'created_at' => '2026-12-23 08:47:03',
                'updated_at' => '2026-12-23 08:47:03',
            ),
        ));
    }
}
