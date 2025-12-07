<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Praktikum; // Pastikan ini sesuai nama Model Anda
use Faker\Factory as Faker;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Menggunakan library Faker untuk data otomatis
        $faker = Faker::create('id_ID'); // Pakai Bahasa Indonesia

        // Kita buat Array Mata Kuliah agar datanya masuk akal
        $matkul = ['PBO', 'PAW', 'Pengolahan Citra', 'Kecerdasan Buatan', 'Basis Data'];
        
        // Loop untuk membuat tepat 15 Data
        for ($i = 1; $i <= 15; $i++) {
            Praktikum::create([
                'nama'      => $faker->name,
                // Membuat NBI acak dengan awalan 14623...
                'nbi'       => '14623' . $faker->numerify('#####'), 
                'kelas'     => $faker->randomElement(['A', 'B', 'C', 'D']),
                'praktikum' => $faker->randomElement($matkul),
                'sesi'      => $faker->randomElement(['Pagi', 'Siang', 'Sore']),
            ]);
        }
    }
}