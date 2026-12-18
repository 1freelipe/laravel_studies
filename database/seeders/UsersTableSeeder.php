<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. add users directly
        // DB::table('users')->insert([
        //     'username' => 'Felipe',
        //     'lastname' => 'Rodrigues',
        //     'active' => true,
        // ]);


        // // 2. add more users
        // $users = [
        //     [
        //         'username' => 'Felipe 2',
        //         'lastname' => 'Rodrigues 2',
        //         'active' => false
        //     ],
        //     [
        //         'username' => 'Felipe 3',
        //         'lastname' => 'Rodrigues 3',
        //         'active' => true
        //     ],
        //     [
        //         'username' => 'Felipe 4',
        //         'lastname' => 'Rodrigues 4',
        //         'active' => false
        //     ],
        //     [
        //         'username' => 'Fernandinho',
        //         'lastname' => 'Gabrielzinho',
        //         'active' => true
        //     ]
        // ];

        // DB::table('users')->insert($users);

        // 3. add users with random data
        $users = [];
            for($index = 0; $index < 10; $index++) {
                $users[] = [
                    'username' => Str::random(10),
                    'lastname' => Str::random(10),
                    'active' => (bool) rand(0,1)
                ];
            }
        DB::table('users')->insert($users);
    }


}
