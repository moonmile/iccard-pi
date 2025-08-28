<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $users = [
            [
                'name' => '田中太郎',
                'email' => 'tanaka@example.com',
                'email_verified_at' => $now,
                'password' => Hash::make('password123'),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => '佐藤花子',
                'email' => 'sato@example.com',
                'email_verified_at' => $now,
                'password' => Hash::make('password123'),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => '鈴木一郎',
                'email' => 'suzuki@example.com',
                'email_verified_at' => $now,
                'password' => Hash::make('password123'),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => '高橋美咲',
                'email' => 'takahashi@example.com',
                'email_verified_at' => $now,
                'password' => Hash::make('password123'),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => '伊藤健太',
                'email' => 'ito@example.com',
                'email_verified_at' => null, // 未認証ユーザー
                'password' => Hash::make('password123'),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => '増田智明',
                'email' => 'masuda@example.com',
                'email_verified_at' => $now,
                'password' => Hash::make('password123'),
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        foreach ($users as $user) {
            DB::table('users')->insert($user);
        }
    }
}
