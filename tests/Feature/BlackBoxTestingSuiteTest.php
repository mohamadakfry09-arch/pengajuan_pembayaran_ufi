<?php

namespace Tests\Feature;

use App\Models\Bank;
use App\Models\JenisTransaksi;
use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BlackBoxTestingSuiteTest extends TestCase
{
    use RefreshDatabase;

    private User $staff;
    private User $otherStaff;
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->staff = User::create([
            'nama' => 'Staff Uji 1',
            'username' => 'staff1',
            'password' => bcrypt('password123'),
            'role' => 'staff',
        ]);

        $this->otherStaff = User::create([
            'nama' => 'Staff Uji 2',
            'username' => 'staff2',
            'password' => bcrypt('password123'),
            'role' => 'staff',
        ]);

        $this->admin = User::create([
            'nama' => 'Admin Uji',
            'username' => 'admin1',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ]);
    }

    public function test_step_a_admin_middleware_blocks_staff_and_allows_admin(): void
    {
        $p = Pengajuan::create([
            'no_pengajuan' => 'UFI-2026-0001',
            'jenis' => 'Online',
            'tanggal' => '2026-12-27',
            'kode_transaksi' => 'TRX01',
            'nominal' => 500000,
            'status' => 'Menunggu',
            'user_id' => $this->staff->id,
        ]);

        // Staff blocked (403)
        $this->actingAs($this->staff)->get('/master/bank')->assertStatus(403);
        $this->actingAs($this->staff)->get('/master/jenis-transaksi')->assertStatus(403);
        $this->actingAs($this->staff)->post("/pengajuan/{$p->id}/proses")->assertStatus(403);
        $this->actingAs($this->staff)->post("/pengajuan/{$p->id}/approve")->assertStatus(403);
        $this->actingAs($this->staff)->post("/pengajuan/{$p->id}/reject", ['catatan_admin' => 'Alasan test'])->assertStatus(403);

        // Admin allowed (200 / 302)
        $this->actingAs($this->admin)->get('/master/bank')->assertStatus(200);
        $this->actingAs($this->admin)->get('/master/jenis-transaksi')->assertStatus(200);
        $this->actingAs($this->admin)->post("/pengajuan/{$p->id}/proses")->assertRedirect();
        $this->actingAs($this->admin)->post("/pengajuan/{$p->id}/approve")->assertRedirect();
        $this->actingAs($this->admin)->post("/pengajuan/{$p->id}/reject", ['catatan_admin' => 'Berkas kurang'])->assertRedirect();
    }

    public function test_bb01_to_bb10_core_scenarios(): void
    {
        // BB-01: Login Staff kredensial benar
        $this->post('/login', ['username' => 'staff1', 'password' => 'password123'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($this->staff);
        $this->get('/dashboard')->assertStatus(200);
        $this->post('/logout')->assertRedirect(route('login'));

        // BB-02: Login Staff kredensial salah
        $this->post('/login', ['username' => 'staff1', 'password' => 'salah'])
            ->assertSessionHasErrors([
                'username' => 'Username atau password yang Anda masukkan salah.',
            ]);
        $this->assertGuest();

        // BB-03: Staff kirim pengajuan pembayaran
        JenisTransaksi::create(['kode' => 'TRX01', 'nama_jenis' => 'Pembayaran Bahan', 'nominal_default' => 1000000]);
        $this->actingAs($this->staff)->post('/pengajuan', [
            'jenis' => 'Online',
            'tanggal' => '2026-12-27',
            'kode_transaksi' => 'TRX01',
            'items' => [
                ['no_po' => 'PO-001', 'pick_up_drop' => 'Drop', 'keterangan' => 'Rotan', 'ekspedisi' => 'JNE', 'metode' => 'Transfer', 'kode_transaksi' => 'TRX01', 'nominal' => 1000000],
            ],
        ])->assertRedirect(route('pengajuan.index'));

        $p = Pengajuan::firstOrFail();
        $this->assertEquals('Menunggu', $p->status);
        $this->actingAs($this->staff)->get('/pengajuan')->assertStatus(200)->assertSee($p->no_pengajuan);

        // BB-04: Admin buka dashboard & detail pengajuan (KF-02 Admin)
        $this->actingAs($this->admin)->get('/dashboard')->assertStatus(200);
        $this->actingAs($this->admin)->get("/pengajuan/{$p->id}")->assertStatus(200)->assertSee($p->no_pengajuan);

        // BB-05: Admin verifikasi (Proses)
        $this->actingAs($this->admin)->post("/pengajuan/{$p->id}/proses")->assertRedirect();
        $this->assertEquals('Diproses', $p->fresh()->status);

        // BB-06: Admin ubah status Selesai
        $this->actingAs($this->admin)->post("/pengajuan/{$p->id}/approve")->assertRedirect();
        $this->assertEquals('Selesai', $p->fresh()->status);

        // BB-07: Admin tambah data bank
        $this->actingAs($this->admin)->post('/master/bank', [
            'nama_bank' => 'BCA',
            'no_rekening' => '1234567890',
            'atas_nama' => 'PT Universal Furniture Industries',
        ])->assertRedirect(route('master.bank'));
        $this->assertDatabaseHas('banks', ['nama_bank' => 'BCA', 'no_rekening' => '1234567890']);

        // BB-08: Admin tambah kode jenis transaksi
        $this->actingAs($this->admin)->post('/master/jenis-transaksi', [
            'kode' => 'TRX02',
            'nama_jenis' => 'Ongkos Kirim',
            'nominal_default' => 250000,
        ])->assertRedirect(route('master.jenis-transaksi'));
        $this->assertDatabaseHas('jenis_transaksis', ['kode' => 'TRX02']);
        $this->actingAs($this->staff)->get('/pengajuan/create')->assertStatus(200)->assertSee('TRX02');

        // BB-09: Admin pilih periode laporan rekapitulasi
        $this->actingAs($this->admin)->get('/laporan?start_date=2026-12-01&end_date=2026-12-31')
            ->assertStatus(200)
            ->assertSee($p->no_pengajuan);

        // BB-10: Logout
        $this->actingAs($this->admin)->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_bb11_to_bb15_additional_scenarios(): void
    {
        // BB-11: Validasi form kosong
        $this->actingAs($this->staff)->post('/pengajuan', [])
            ->assertSessionHasErrors(['jenis', 'tanggal', 'kode_transaksi', 'items']);

        // Buat 2 pengajuan untuk BB-12..BB-15
        $p1 = Pengajuan::create([
            'no_pengajuan' => 'UFI-2026-0101',
            'jenis' => 'Offline',
            'tanggal' => '2026-12-27',
            'kode_transaksi' => 'TRX01',
            'nominal' => 300000,
            'status' => 'Menunggu',
            'user_id' => $this->staff->id,
        ]);
        $p1->details()->create(['no_po' => 'PO-CARI-99', 'nominal' => 300000]);

        $p2 = Pengajuan::create([
            'no_pengajuan' => 'UFI-2026-0199',
            'jenis' => 'Online',
            'tanggal' => '2026-12-27',
            'kode_transaksi' => 'TRX01',
            'nominal' => 150000,
            'status' => 'Selesai',
            'user_id' => $this->staff->id,
        ]);
        $p2->details()->create(['no_po' => 'PO-LAIN-00', 'nominal' => 150000]);

        // BB-12: Pencarian & filter status
        $this->actingAs($this->staff)->get('/pengajuan?search=PO-CARI-99&status=Menunggu')
            ->assertStatus(200)
            ->assertSee('UFI-2026-0101')
            ->assertDontSee('UFI-2026-0199');

        // BB-13: Penolakan Admin + Revisi Staff
        $this->actingAs($this->admin)->post("/pengajuan/{$p1->id}/reject", ['catatan_admin' => 'Nominal PO tidak sesuai'])
            ->assertRedirect();
        $this->assertEquals('Ditolak', $p1->fresh()->status);

        $this->actingAs($this->staff)->get("/pengajuan/{$p1->id}/edit")->assertStatus(200);
        $this->actingAs($this->staff)->put("/pengajuan/{$p1->id}", [
            'jenis' => 'Offline',
            'tanggal' => '2026-12-27',
            'kode_transaksi' => 'TRX01',
            'items' => [
                ['no_po' => 'PO-CARI-99', 'nominal' => 350000],
            ],
        ])->assertRedirect(route('pengajuan.show', $p1->id));
        $this->assertEquals('Menunggu', $p1->fresh()->status);

        // BB-14: Pembatasan akses Staff ke pengajuan Staff lain & menu Admin
        $pOther = Pengajuan::create([
            'no_pengajuan' => 'UFI-2026-0102',
            'jenis' => 'Online',
            'tanggal' => '2026-12-27',
            'kode_transaksi' => 'TRX01',
            'nominal' => 450000,
            'status' => 'Selesai',
            'user_id' => $this->otherStaff->id,
        ]);
        $this->actingAs($this->staff)->get("/pengajuan/{$pOther->id}")->assertStatus(403);
        $this->actingAs($this->staff)->get("/pengajuan/{$pOther->id}/edit")->assertStatus(403);
        $this->actingAs($this->staff)->get('/master/bank')->assertStatus(403);

        // BB-15: Riwayat status & cetak bukti pengajuan disetujui
        $this->actingAs($this->admin)->post("/pengajuan/{$p1->id}/approve")->assertRedirect();
        $this->actingAs($this->staff)->get("/pengajuan/{$p1->id}")
            ->assertStatus(200)
            ->assertSee('Ditolak')
            ->assertSee('Disetujui');
        $this->actingAs($this->staff)->get("/pengajuan/{$p1->id}/cetak")->assertStatus(200);
    }

    public function test_bb16_to_bb21_upload_and_crud_scenarios(): void
    {
        Storage::fake('local');
        JenisTransaksi::create(['kode' => 'TRX01', 'nama_jenis' => 'Pembayaran Bahan', 'nominal_default' => 1000000]);

        // BB-16: Unggah dokumen pendukung berhasil (PDF/JPG/PNG <= 2 MB) & file lama tetap ada saat edit tanpa upload baru
        $pdf = UploadedFile::fake()->create('invoice_contoh.pdf', 500, 'application/pdf');
        $this->actingAs($this->staff)->post('/pengajuan', [
            'jenis' => 'Online',
            'tanggal' => '2026-12-27',
            'kode_transaksi' => 'TRX01',
            'dokumen_pendukung' => $pdf,
            'items' => [['no_po' => 'PO-UP-01', 'nominal' => 750000]],
        ])->assertRedirect(route('pengajuan.index'));

        $pUp = Pengajuan::whereHas('details', fn ($q) => $q->where('no_po', 'PO-UP-01'))->firstOrFail();
        $this->assertNotNull($pUp->dokumen_pendukung);
        Storage::disk('local')->assertExists($pUp->dokumen_pendukung);
        $this->actingAs($this->staff)->get("/pengajuan/{$pUp->id}/dokumen")->assertStatus(200);
        $this->actingAs($this->admin)->get("/pengajuan/{$pUp->id}/dokumen")->assertStatus(200);

        // Tolak agar bisa diedit tanpa upload baru -> file lama tetap ada
        $this->actingAs($this->admin)->post("/pengajuan/{$pUp->id}/reject", ['catatan_admin' => 'Perbaiki nominal']);
        $oldPath = $pUp->dokumen_pendukung;
        $this->actingAs($this->staff)->put("/pengajuan/{$pUp->id}", [
            'jenis' => 'Online',
            'tanggal' => '2026-12-27',
            'kode_transaksi' => 'TRX01',
            'items' => [['no_po' => 'PO-UP-01', 'nominal' => 800000]],
        ])->assertRedirect(route('pengajuan.show', $pUp->id));
        $this->assertEquals($oldPath, $pUp->fresh()->dokumen_pendukung);

        // BB-17: Format salah (.txt) atau ukuran > 2 MB ditolak
        $badType = UploadedFile::fake()->create('script.txt', 100, 'text/plain');
        $this->actingAs($this->staff)->post('/pengajuan', [
            'jenis' => 'Online',
            'tanggal' => '2026-12-27',
            'kode_transaksi' => 'TRX01',
            'dokumen_pendukung' => $badType,
            'items' => [['no_po' => 'PO-BAD-1', 'nominal' => 100000]],
        ])->assertSessionHasErrors(['dokumen_pendukung']);

        $tooBig = UploadedFile::fake()->create('besar.pdf', 2500, 'application/pdf');
        $this->actingAs($this->staff)->post('/pengajuan', [
            'jenis' => 'Online',
            'tanggal' => '2026-12-27',
            'kode_transaksi' => 'TRX01',
            'dokumen_pendukung' => $tooBig,
            'items' => [['no_po' => 'PO-BAD-2', 'nominal' => 100000]],
        ])->assertSessionHasErrors(['dokumen_pendukung']);

        // BB-18: Staff lain ditolak membuka file dokumen pendukung (403)
        $this->actingAs($this->otherStaff)->get("/pengajuan/{$pUp->id}/dokumen")->assertStatus(403);

        // BB-19: Ubah dan hapus data bank oleh Admin
        $bank = Bank::create(['nama_bank' => 'BRI', 'no_rekening' => '111222333', 'atas_nama' => 'PT UFI']);
        $this->actingAs($this->admin)->put("/master/bank/{$bank->id}", [
            'nama_bank' => 'BRI Syariah',
            'no_rekening' => '999888777',
            'atas_nama' => 'PT Universal Furniture Industries',
        ])->assertRedirect(route('master.bank'));
        $this->assertDatabaseHas('banks', ['id' => $bank->id, 'nama_bank' => 'BRI Syariah']);
        $this->actingAs($this->admin)->delete("/master/bank/{$bank->id}")->assertRedirect(route('master.bank'));
        $this->assertDatabaseMissing('banks', ['id' => $bank->id]);

        // BB-20: Ubah dan hapus kode jenis transaksi oleh Admin
        $jt = JenisTransaksi::create(['kode' => 'TRX99', 'nama_jenis' => 'Biaya Uji', 'nominal_default' => 50000]);
        $this->actingAs($this->admin)->put("/master/jenis-transaksi/{$jt->id}", [
            'kode' => 'TRX99',
            'nama_jenis' => 'Biaya Uji Revisi',
            'nominal_default' => 75000,
        ])->assertRedirect(route('master.jenis-transaksi'));
        $this->assertDatabaseHas('jenis_transaksis', ['id' => $jt->id, 'nama_jenis' => 'Biaya Uji Revisi']);
        $this->actingAs($this->admin)->delete("/master/jenis-transaksi/{$jt->id}")->assertRedirect(route('master.jenis-transaksi'));
        $this->assertDatabaseMissing('jenis_transaksis', ['id' => $jt->id]);

        // BB-21: Cetak laporan rekapitulasi Staff dan Admin
        $this->actingAs($this->staff)->get('/laporan/cetak?start_date=2026-12-01&end_date=2026-12-31')->assertStatus(200);
        $this->actingAs($this->admin)->get('/laporan/cetak?start_date=2026-12-01&end_date=2026-12-31')->assertStatus(200);
    }
}
