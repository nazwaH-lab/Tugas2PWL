<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        $kodeJurusan = '55201';
        $angkatanList = ['21', '22', '23', '24', '25'];

        foreach ($angkatanList as $angkatan) {
            for ($i = 1; $i <= 10; $i++) { // 10 tiap angkatan = total 50

                $urutan = str_pad($i, 3, '0', STR_PAD_LEFT);

                $npm = $kodeJurusan . $angkatan . $urutan;

                DB::table('users')->insert([
                    'npm' => $npm,
                    'username' => $faker->unique()->userName,
                    'first_name' => $faker->firstName,
                    'last_name' => $faker->lastName,
                    'email' => $faker->unique()->safeEmail,
                    'password' => Hash::make('12345678'),
                ]);
            }
        }
    }
}