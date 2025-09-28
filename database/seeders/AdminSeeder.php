<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $admins = [
            [
                'username' => 'admin1',
                'password' => Hash::make('madiun123'),
                'name' => 'Admin Ambulance 1',
                'gps_active' => false,
            ],
            [
                'username' => 'admin2',
                'password' => Hash::make('madiun123'),
                'name' => 'Admin Ambulance 2',
                'gps_active' => false,
            ],
            [
                'username' => 'admin3',
                'password' => Hash::make('madiun123'),
                'name' => 'Admin Ambulance 3',
                'gps_active' => false,
            ],
        ];

        foreach ($admins as $admin) {
            DB::table('admins')->insert($admin);
        }
    }
}