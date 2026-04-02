<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DashboardSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Users
        DB::table('tb_user')->insert([
            [
                'nama_lengkap' => 'Admin Parkir',
                'username' => 'admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'status_aktif' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lengkap' => 'Budi Santoso',
                'username' => 'budi_owner',
                'password' => Hash::make('password'),
                'role' => 'owner',
                'status_aktif' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lengkap' => 'Rina Wijaya',
                'username' => 'rina_owner',
                'password' => Hash::make('password'),
                'role' => 'owner',
                'status_aktif' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lengkap' => 'Ahmad Junaidi',
                'username' => 'ahmad_petugas',
                'password' => Hash::make('password'),
                'role' => 'petugas',
                'status_aktif' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lengkap' => 'Siti Nurhaliza',
                'username' => 'siti_petugas',
                'password' => Hash::make('password'),
                'role' => 'petugas',
                'status_aktif' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Create Parking Areas
        DB::table('tb_area_parkir')->insert([
            [
                'nama_area' => 'Area A - Motor',
                'kapasitas' => 50,
                'terisi' => 35,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_area' => 'Area B - Mobil',
                'kapasitas' => 40,
                'terisi' => 28,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_area' => 'Area C - Mobil Premium',
                'kapasitas' => 20,
                'terisi' => 12,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Create Tariffs
        DB::table('tb_tarif')->insert([
            [
                'jenis_kendaraan' => 'motor',
                'tarif_per_jam' => 5000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'jenis_kendaraan' => 'mobil',
                'tarif_per_jam' => 10000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'jenis_kendaraan' => 'lainnya',
                'tarif_per_jam' => 15000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Create Vehicles for Owner 1 (Budi)
        DB::table('tb_kendaraan')->insert([
            [
                'plat_nomor' => 'B 1234 ABC',
                'jenis_kendaraan' => 'motor',
                'warna' => 'Hitam',
                'pemilik' => 'Budi Santoso',
                'id_user' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'plat_nomor' => 'B 5678 DEF',
                'jenis_kendaraan' => 'mobil',
                'warna' => 'Putih',
                'pemilik' => 'Budi Santoso',
                'id_user' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'plat_nomor' => 'B 9012 GHI',
                'jenis_kendaraan' => 'motor',
                'warna' => 'Merah',
                'pemilik' => 'Budi Santoso',
                'id_user' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Create Vehicles for Owner 2 (Rina)
        DB::table('tb_kendaraan')->insert([
            [
                'plat_nomor' => 'B 3456 JKL',
                'jenis_kendaraan' => 'mobil',
                'warna' => 'Biru',
                'pemilik' => 'Rina Wijaya',
                'id_user' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'plat_nomor' => 'B 7890 MNO',
                'jenis_kendaraan' => 'mobil',
                'warna' => 'Silver',
                'pemilik' => 'Rina Wijaya',
                'id_user' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Create Transactions for Budi (Owner)
        $transaksi = [
            [
                'id_kendaraan' => 1,
                'waktu_masuk' => now()->subDays(2)->setTime(8, 30),
                'waktu_keluar' => now()->subDays(2)->setTime(10, 15),
                'durasi_jam' => 2,
                'biaya_total' => 10000,
                'status' => 'keluar',
                'id_tarif' => 1,
                'id_user' => 4,
                'id_area' => 1,
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDays(2),
            ],
            [
                'id_kendaraan' => 2,
                'waktu_masuk' => now()->subDays(2)->setTime(9, 0),
                'waktu_keluar' => now()->subDays(2)->setTime(12, 30),
                'durasi_jam' => 4,
                'biaya_total' => 40000,
                'status' => 'keluar',
                'id_tarif' => 2,
                'id_user' => 4,
                'id_area' => 2,
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDays(2),
            ],
            [
                'id_kendaraan' => 3,
                'waktu_masuk' => now()->subDays(1)->setTime(7, 45),
                'waktu_keluar' => now()->subDays(1)->setTime(11, 20),
                'durasi_jam' => 4,
                'biaya_total' => 20000,
                'status' => 'keluar',
                'id_tarif' => 1,
                'id_user' => 4,
                'id_area' => 1,
                'created_at' => now()->subDays(1),
                'updated_at' => now()->subDays(1),
            ],
            [
                'id_kendaraan' => 1,
                'waktu_masuk' => now()->subDays(1)->setTime(13, 30),
                'waktu_keluar' => now()->subDays(1)->setTime(16, 45),
                'durasi_jam' => 3,
                'biaya_total' => 15000,
                'status' => 'keluar',
                'id_tarif' => 1,
                'id_user' => 4,
                'id_area' => 1,
                'created_at' => now()->subDays(1),
                'updated_at' => now()->subDays(1),
            ],
            [
                'id_kendaraan' => 2,
                'waktu_masuk' => now()->setTime(8, 0),
                'waktu_keluar' => now()->setTime(10, 30),
                'durasi_jam' => 3,
                'biaya_total' => 30000,
                'status' => 'keluar',
                'id_tarif' => 2,
                'id_user' => 4,
                'id_area' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_kendaraan' => 3,
                'waktu_masuk' => now()->setTime(9, 15),
                'waktu_keluar' => null,
                'durasi_jam' => null,
                'biaya_total' => null,
                'status' => 'masuk',
                'id_tarif' => 1,
                'id_user' => 5,
                'id_area' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('tb_transaksi')->insert($transaksi);

        // Create Transactions for Rina (Owner)
        DB::table('tb_transaksi')->insert([
            [
                'id_kendaraan' => 4,
                'waktu_masuk' => now()->subDays(3)->setTime(10, 0),
                'waktu_keluar' => now()->subDays(3)->setTime(14, 0),
                'durasi_jam' => 4,
                'biaya_total' => 40000,
                'status' => 'keluar',
                'id_tarif' => 2,
                'id_user' => 4,
                'id_area' => 2,
                'created_at' => now()->subDays(3),
                'updated_at' => now()->subDays(3),
            ],
            [
                'id_kendaraan' => 5,
                'waktu_masuk' => now()->subDays(2)->setTime(11, 30),
                'waktu_keluar' => now()->subDays(2)->setTime(15, 45),
                'durasi_jam' => 4,
                'biaya_total' => 40000,
                'status' => 'keluar',
                'id_tarif' => 2,
                'id_user' => 4,
                'id_area' => 3,
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDays(2),
            ],
            [
                'id_kendaraan' => 4,
                'waktu_masuk' => now()->setTime(12, 0),
                'waktu_keluar' => null,
                'durasi_jam' => null,
                'biaya_total' => null,
                'status' => 'masuk',
                'id_tarif' => 2,
                'id_user' => 5,
                'id_area' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
