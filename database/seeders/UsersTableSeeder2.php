<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UsersTableSeeder2 extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 2. add more users
        $users = [
            [
                'username' => 'Felipe 2',
                'lastname' => 'Rodrigues 2',
                'active' => false
            ],
            [
                'username' => 'Felipe 3',
                'lastname' => 'Rodrigues 3',
                'active' => true
            ],
            [
                'username' => 'Felipe 4',
                'lastname' => 'Rodrigues 4',
                'active' => false
            ],
            [
                'username' => 'Fernandinho',
                'lastname' => 'Gabrielzinho',
                'active' => true
            ]
        ];

        DB::table('users')->insert($users);
    }
}
