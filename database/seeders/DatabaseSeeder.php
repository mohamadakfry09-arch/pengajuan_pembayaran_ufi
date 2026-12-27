<?php

namespace Database\Seeders;

use App\Models\Bank;
use App\Models\JenisTransaksi;
use App\Models\KasKecil;
use App\Models\Pengajuan;
use App\Models\PengajuanDetail;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Data User: Admin & Staff
        $admin = User::create([
            'nama' => 'Administrator',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        $staff = User::create([
            'nama' => 'Imelda',
            'username' => 'imelda',
            'password' => Hash::make('staff123'),
            'role' => 'staff',
        ]);

        // 2. Data Bank
        $banks = [
            [
                'nama_bank' => 'BCA',
                'no_rekening' => '1234567890',
                'atas_nama' => 'PT Universal Furniture',
            ],
            [
                'nama_bank' => 'BRI',
                'no_rekening' => '9876543210',
                'atas_nama' => 'PT Universal Furniture',
            ],
            [
                'nama_bank' => 'Mandiri',
                'no_rekening' => '1122334455',
                'atas_nama' => 'PT Universal Furniture',
            ],
            [
                'nama_bank' => 'BNI',
                'no_rekening' => '5566778899',
                'atas_nama' => 'PT Universal Furniture',
            ],
        ];

        foreach ($banks as $bank) {
            Bank::create($bank);
        }

        // 3. Data Jenis Transaksi
        $jenisTransaksis = [
            [
                'kode' => '901234567890',
                'nama_jenis' => 'Cash In Advance',
                'nominal_default' => 2500000.00,
            ],
            [
                'kode' => '901234567891',
                'nama_jenis' => 'Delivery Order',
                'nominal_default' => 1750000.00,
            ],
            [
                'kode' => '901234567892',
                'nama_jenis' => 'Settlement',
                'nominal_default' => 3800000.00,
            ],
            [
                'kode' => '901234567893',
                'nama_jenis' => 'Other',
                'nominal_default' => 1000000.00,
            ],
        ];

        foreach ($jenisTransaksis as $jt) {
            JenisTransaksi::create($jt);
        }

        // 4. Data Kas Kecil (Imprest Fund System)
        KasKecil::create([
            'periode' => 'September 2026',
            'dana_imprest' => 25000000.00,
            'saldo_awal' => 25000000.00,
            'keterangan' => 'Kas Kecil Operasional PT Universal Furniture Industries - Periode September 2026',
        ]);

        // 5. Data Pengajuan Pembayaran (Dibiarkan kosong agar diisi manual oleh user/staff)
    }
}
