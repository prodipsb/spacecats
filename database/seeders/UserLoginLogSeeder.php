<?php

namespace Database\Seeders;

use App\Models\LoginLog;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserLoginLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::factory()->count(50)->create();

        foreach($users as $user){
            LoginLog::factory(rand(3,10))->create([
                'user_id' => $user->id,
            ]);
        }
    }
}
