# HASIL PENGUJIAN BLACK BOX QA — 13 SKENARIO LANJUTAN

Pengujian dijalankan menggunakan Laravel Feature Test (`tests/Feature/BlackBoxQA13SkenarioTest.php`) pada database uji terpisah **`ufi_test`** (`--env=testing`, `DatabaseTransactions` rollback).

## Ringkasan Hasil

- **Total Skenario Dieksekusi:** 13
- **Valid:** 10
- **Tidak Valid:** 3

## Tabel Hasil Pengujian

| No | Fitur | Skenario | Data Masukan | Hasil Diharapkan | Hasil Aktual | Status | Bukti |
| :-: | --- | --- | --- | --- | --- | :-: | --- |
| 1 | Login | Login Admin dengan password salah | `username='admin', password='[SENSOR]'` | Ditolak dan tampil pesan error | HTTP 302, guest=true, pesan='Username atau password yang Anda masukkan salah.' | **Valid** | `docs/qa_execution_log.json` (2026-12-12 07:45:16) |
| 2 | Login | Login dengan username/password kosong | `username='', password=''` | Form tertahan dengan peringatan kolom wajib | HTTP 302, errors=["Username wajib diisi.","Password wajib diisi."] | **Valid** | `docs/qa_execution_log.json` (2026-12-12 07:45:16) |
| 3 | Pengajuan Pembayaran | Kirim pengajuan tanpa tanggal dan rincian item PO | `jenis='Offline', tanggal='', items=[]` | Ditolak dan kolom wajib ditandai | HTTP 302, field error=tanggal, items | **Valid** | `docs/qa_execution_log.json` (2026-12-12 07:45:16) |
| 4 | Pengajuan Pembayaran | Input nominal 0 atau -50000 | `items[0][nominal]=0 dan items[0][nominal]=-50000` | Nominal 0 dan -50000 ditolak | Nominal 0: DITERIMA/tersimpan (bug validasi min:0); Nominal -50000: ditolak (HTTP 302, error items.0.nominal) | **Tidak Valid** | `docs/qa_execution_log.json` (2026-12-12 07:45:16) |
| 5 | Pengajuan Pembayaran | Input nominal non-numerik ("abc") | `items[0][nominal]='abc'` | Ditolak atau input dibatasi angka | HTTP 302, ditolak pada field=items.0.nominal | **Valid** | `docs/qa_execution_log.json` (2026-12-12 07:45:16) |
| 6 | Pengajuan Pembayaran | Input Nomor PO duplikat | `no_po='PO-DUP-999' dikirim 2 kali` | Peringatan duplikasi atau tercatat sesuai aturan bisnis | HTTP 302, sistem tidak memiliki validasi unik sehingga 2 baris PO duplikat tercatat tanpa peringatan | **Valid** | `docs/qa_execution_log.json` (2026-12-12 07:45:16) |
| 7 | Pengajuan Pembayaran | Pengajuan Tunai Offline (Pick Up/Drop, TIKI/GOSEND) | `jenis='Offline', pick_up_drop='PICK UP', ekspedisi='TIKI', nominal=250000` | Tersimpan dengan kategori Offline | Tersimpan no_pengajuan=0101-2026, jenis=Offline, ekspedisi=TIKI, status=Menunggu | **Valid** | `docs/qa_execution_log.json` (2026-12-12 07:45:16) |
| 8 | Pengajuan Pembayaran | Pengajuan Tunai Online | `jenis='Online', no_po='PO-ONL-001', nominal=300000` | Tersimpan dengan kategori Online dan status Menunggu Verifikasi | Tersimpan no_pengajuan=0101-2026, jenis=Online, status_db='Menunggu' | **Valid** | `docs/qa_execution_log.json` (2026-12-12 07:45:16) |
| 9 | Pencarian Data | Pencarian kata kunci tidak ada ("ZZZZ-9999") | `GET /pengajuan?search=ZZZZ-9999` | Pesan data tidak ditemukan tanpa error | HTTP 200, tampil pesan 'Tidak Ada Data Pengajuan / Tidak ditemukan pengajuan dengan kriteria pencarian tersebut.'=ya | **Valid** | `docs/qa_execution_log.json` (2026-12-12 07:45:16) |
| 10 | Filter Status | Filter "Menunggu Verifikasi" saat data = 0 | `GET /pengajuan?status=Menunggu (0 baris di ufi_test)` | Daftar kosong dengan keterangan informatif | HTTP 200, tampil daftar kosong informatif=ya | **Valid** | `docs/qa_execution_log.json` (2026-12-12 07:45:16) |
| 11 | Kontrol Akses (RBAC) | Staff mengakses URL Data Bank, Kode Jenis Transaksi, dan aksi verifikasi | `Sesi Staff: GET /master/bank, GET /master/jenis-transaksi, POST /pengajuan/{id}/proses` | Akses diblokir (HTTP 403) | GET /master/bank -> HTTP 200; GET /master/jenis-transaksi -> HTTP 200; POST /pengajuan/14/proses -> HTTP 302 (status DB berubah menjadi 'Diproses') | **Tidak Valid** | `docs/qa_execution_log.json` (2026-12-12 07:45:16) |
| 12 | Verifikasi Admin | Admin memverifikasi pengajuan Menunggu Verifikasi | `Sesi Admin: POST /pengajuan/15/proses` | Status menjadi Proses Pembayaran (Diproses) dan terlihat di sisi Staff | HTTP 302, status DB='Diproses', tampil di daftar Staff=ya | **Valid** | `docs/qa_execution_log.json` (2026-12-12 07:45:17) |
| 13 | Transisi Status | Ubah status tidak sesuai urutan (Menunggu -> Selesai, lalu Selesai -> Diproses) | `POST /approve pada status Menunggu; lalu POST /proses pada status Selesai` | Transisi melanggar urutan ditolak | Menunggu -> /approve: status menjadi 'Selesai' (HTTP 302); Selesai -> /proses: status berbalik menjadi 'Diproses' (HTTP 302) | **Tidak Valid** | `docs/qa_execution_log.json` (2026-12-12 07:45:17) |

## Daftar Bug yang Ditemukan (Belum Diperbaiki — Mode Read-Only Kode Aplikasi)

1. **Bug Validasi Nominal Nol (Skenario 4):** Pada `PengajuanController::store` dan `update`, aturan `items.*.nominal` menggunakan `required|numeric|min:0` sehingga nominal `0` diterima dan tersimpan ke basis data. *Usulan perbaikan:* ubah menjadi `required|numeric|gt:0`.
2. **Bug Kontrol Akses RBAC Rute Admin (Skenario 11):** Pada `routes/web.php`, `MasterDataController`, dan `PengajuanController` (`proses`, `approve`, `reject`), tidak terdapat *middleware* atau pemeriksaan peran `isAdmin()`. Pengguna berstatus `staff` dapat mengakses `GET /master/bank`, `GET /master/jenis-transaksi`, dan mengeksekusi `POST /pengajuan/{id}/proses` (HTTP 200/302). *Usulan perbaikan:* tambahkan middleware peran `admin` pada grup rute `/master/*` dan pemeriksaan `if (!Auth::user()->isAdmin()) abort(403);` pada aksi verifikasi/approval.
3. **Bug Guard Transisi Status (Skenario 13):** Pada `PengajuanController::proses` dan `approve`, tidak ada validasi status saat ini sebelum mengubah status. Akibatnya, pengajuan berstatus `Menunggu` dapat langsung diubah menjadi `Selesai`, dan pengajuan `Selesai` dapat dibalikkan menjadi `Diproses`. *Usulan perbaikan:* tambahkan validasi status awal (`Menunggu` -> `Diproses` saja; `Diproses` -> `Selesai` saja).

## Konfirmasi Integritas Database Utama dan `.env`

- **Database utama (`db_universal_furniture`):** Tidak tersentuh; seluruh pengujian dijalankan pada database `ufi_test` (terverifikasi `DB::connection()->getDatabaseName() === "ufi_test"` di `setUp()`).
- **File `.env` asli:** Tidak diubah; konfigurasi uji diisolasi pada `.env.testing`.
- **Status Git:** Proyek `C:\laragon\www\pengajuan_pembayaran_ufi` bukan repositori Git (`not a git repository`).
- **Lokasi Backup:** Salinan proyek di `C:\laragon\www\backup\pengajuan_pembayaran_ufi_backup\` dan dump database utama di `C:\laragon\www\backup\db_universal_furniture_backup.sql`.