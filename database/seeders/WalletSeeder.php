<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WalletSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::query()
        ->whereDoesntHave('wallet')
        ->chunkById(100, function ($users) {
            foreach ($users as $user) {
                \App\Models\Wallet::firstOrCreate(['user_id' => $user->id]);
            }
        });
    }
}
