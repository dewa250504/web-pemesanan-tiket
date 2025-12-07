<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class PraktikumSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID'); 

        // ==========================================
        // BAGIAN 1: GENERATE 15 DATA PRAKTIKAN (MAHASISWA)
        // ==========================================
        for ($i = 1; $i <= 15; $i++) {
            DB::table('praktikums')->insert([
                // Data Mahasiswa
                'nama' => $faker->name,
                'nbi' => $faker->unique()->numerify('146#########'), 
                'kelas' => $faker->randomElement(['A', 'B', 'C', 'D']),
                'praktikum' => $faker->randomElement(['Pemrograman Web', 'Struktur Data', 'Jaringan Komputer']),
                'sesi' => $faker->randomElement(['Pagi', 'Siang', 'Sore']),
                
                // Data Tiket 
                'hp' => null,
                'alamat' => null,
                'lokasi' => null,
                'bank' => null,
                'jenis_tiket' => null,
                'harga' => null,
                'status' => 'Belum Bayar',
                'bukti_bayar' => null,
                
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // ==========================================
        // BAGIAN 2: GENERATE 15 RIWAYAT PEMESANAN TIKET BROMO
        // ==========================================
        for ($i = 1; $i <= 15; $i++) {
            
            $jenis = $faker->randomElement(['Reguler', 'VIP']);
            $harga = ($jenis == 'VIP') ? 80000 : 50000;

            DB::table('praktikums')->insert([
                // Data Mahasiswa 
                'nbi' => '-',
                'kelas' => '-',
                'praktikum' => 'Tiket Bromo', 
                'sesi' => '-',

          
                'nama' => $faker->name,
                'hp' => $faker->phoneNumber,
                'alamat' => $faker->address,
                'lokasi' => $faker->randomElement(['Bukit Cinta', 'Bukit Kangkong', 'Sabana']),
                'bank' => $faker->randomElement(['BCA', 'Mandiri', 'BNI']),
                'jenis_tiket' => $jenis,
                'harga' => $harga,
                'status' => $faker->randomElement(['Lunas', 'Belum Bayar']),
                'bukti_bayar' => null,

                'created_at' => $faker->dateTimeBetween('-1 month', 'now'), // Tanggal acak 1 bulan terakhir
                'updated_at' => now(),
            ]);
        }
    }
}