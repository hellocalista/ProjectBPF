<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class CreatePenjualDummy extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = \Faker\Factory::create('id_ID');

        foreach(range(1, 10) as $index){
            DB::table('penjual')->insert([
                'nama_toko' => $faker->company,
                'nama_penjual'      => $faker->name,
                'noHp'             => $faker->phoneNumber,
                'alamat'            => $faker->address,
                'domisili'          => $faker->city,
                'tanggal_bergabung' => $faker->dateTimeBetween('-5 years')->format('Y-m-d'),
                'created_at'        => now(),
                'updated_at'        => now(),
            ]);
        }
    }
}
