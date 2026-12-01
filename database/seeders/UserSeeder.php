<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name'       => 'Super Admin',
                'email'      => 'admin@example.com',
                'role'       => 'admin',
                'is_active'  => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Operator Satu',
                'email'      => 'operator1@example.com',
                'role'       => 'operator',
                'is_active'  => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Operator 2',
                'email'      => 'Operator2@example.com',
                'role'       => 'operator',
                'is_active'  => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Operator 3',
                'email'      => 'Operator3@example.com',
                'role'       => 'operator',
                'is_active'  => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Operator 4',
                'email'      => 'Operator4@example.com',
                'role'       => 'operator',
                'is_active'  => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Operator 5',
                'email'      => 'Operator5@example.com',
                'role'       => 'operator',
                'is_active'  => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],

        [
                'name'       => 'User 1',
                'email'      => 'User1@example.com',
                'role'       => 'user',
                'is_active'  => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
             [
                'name'       => 'User 2',
                'email'      => 'User2@example.com',
                'role'       => 'user',
                'is_active'  => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
             [
                'name'       => 'User 3',
                'email'      => 'User3@example.com',
                'role'       => 'user3',
                'is_active'  => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
             [
                'name'       => 'User 4',
                'email'      => 'User4@example.com',
                'role'       => 'user',
                'is_active'  => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
             [
                'name'       => 'User 5',
                'email'      => 'User5@example.com',
                'role'       => 'user',
                'is_active'  => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
             [
                'name'       => 'User 6',
                'email'      => 'User6@example.com',
                'role'       => 'user',
                'is_active'  => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
             [
                'name'       => 'User 7',
                'email'      => 'User7@example.com',
                'role'       => 'user',
                'is_active'  => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
             [
                'name'       => 'User 8',
                'email'      => 'User8@example.com',
                'role'       => 'user',
                'is_active'  => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
             [
                'name'       => 'User 9',
                'email'      => 'User9@example.com',
                'role'       => 'user',
                'is_active'  => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
             [
                'name'       => 'User 10',
                'email'      => 'User10@example.com',
                'role'       => 'user',
                'is_active'  => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
             [
                'name'       => 'User 11',
                'email'      => 'User11@example.com',
                'role'       => 'user',
                'is_active'  => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
             [
                'name'       => 'User 12',
                'email'      => 'User12@example.com',
                'role'       => 'user',
                'is_active'  => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
             [
                'name'       => 'User 13',
                'email'      => 'User13@example.com',
                'role'       => 'user',
                'is_active'  => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
             [
                'name'       => 'User 14',
                'email'      => 'User14@example.com',
                'role'       => 'user',
                'is_active'  => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
             [
                'name'       => 'User 15',
                'email'      => 'User15@example.com',
                'role'       => 'user',
                'is_active'  => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
             [
                'name'       => 'User 16',
                'email'      => 'User16@example.com',
                'role'       => 'user',
                'is_active'  => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
             [
                'name'       => 'User 17',
                'email'      => 'User17@example.com',
                'role'       => 'user',
                'is_active'  => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
             [
                'name'       => 'User 18',
                'email'      => 'User18@example.com',
                'role'       => 'user',
                'is_active'  => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
             [
                'name'       => 'User 19',
                'email'      => 'User19@example.com',
                'role'       => 'user',
                'is_active'  => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
             [
                'name'       => 'User 20',
                'email'      => 'User20@example.com',
                'role'       => 'user',
                'is_active'  => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}
