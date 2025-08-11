<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(){

        DB::table('users')->insert([
            'user_name' => 'Bouare',
            'name' => Str::random(4),
            'email' => Str::random(4).'@v',
            'role_id' => '1',
            'password' => Hash::make('12345678'),
        ]);
        
    }
}
