<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class UserIccardTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $userIccards = [
            [
                'user_id' => 1, // 田中太郎
                'iccard_uid' => '01234567890ABCDEF',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'user_id' => 2, // 佐藤花子
                'iccard_uid' => 'FEDCBA0987654321',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'user_id' => 3, // 鈴木一郎
                'iccard_uid' => 'ABCDEF1234567890',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'user_id' => 4, // 高橋美咲
                'iccard_uid' => '1234ABCD5678EFGH',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            // 伊藤健太（user_id: 5）はIC-Cardを登録していないユーザー

            [
                'user_id' => 6, // 増田智明
                'iccard_uid' => '011054008513BA04', // nanaco
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'user_id' => 6, // 増田智明
                'iccard_uid' => '01010410800BE828', // suica
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        foreach ($userIccards as $userIccard) {
            DB::table('user_iccard')->insert($userIccard);
        }
    }
}
