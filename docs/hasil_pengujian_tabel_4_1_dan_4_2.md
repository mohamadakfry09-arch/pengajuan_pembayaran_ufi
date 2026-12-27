# Laporan Hasil Pengujian Black Box Testing Sistem Pengajuan Pembayaran PT UFI

Dokumen ini disusun sebagai bahan dokumentasi pengujian perangkat lunak (**BAB IV**) menggunakan metode *Black Box Testing* terhadap Sistem Pengajuan Pembayaran PT Universal Furniture Industries (UFI). Seluruh skenario uji (**BB-01 s.d. BB-15**) telah diverifikasi secara otomatis melalui Laravel Feature Test pada berkas `tests/Feature/BlackBoxTestingSuiteTest.php`.

---

## 1. Identitas dan Lingkungan Pengujian

| Komponen | Keterangan |
| --- | --- |
| **Nama Sistem** | Sistem Informasi Pengajuan Pembayaran PT UFI |
| **Metode Pengujian** | *Black Box Testing* (Pengujian Fungsional, Validasi Input, dan *Role-Based Access Control*) |
| **Perangkat Pengujian** | Laravel Feature Test (PHPUnit) |
| **Versi Runtime** | PHP `8.5.11` / Laravel Framework `12.69.2` |
| **Basis Data Pengujian** | SQLite in-memory (`:memory:`) dengan trait `RefreshDatabase` |
| **Tanggal Eksekusi** | 27 Desember 2026 |
| **Perintah Eksekusi** | `php artisan test --filter=BlackBoxTestingSuiteTest` |
| **Ringkasan Eksekusi** | `3 passed (67 assertions)` dalam durasi `1.11s` |

---

## 2. Matriks Cakupan Pengujian (*Traceability Matrix*)

| Kode | Fitur | Rute / Endpoint Terkait | Controller & Method | Peran Penguji |
| :-: | --- | --- | --- | --- |
| BB-01 | Login (Positif) | `POST /login`, `GET /dashboard` | `AuthController@login`, `DashboardController@index` | Staff |
| BB-02 | Login (Negatif) | `POST /login` | `AuthController@login` | Guest / Staff |
| BB-03 | Pengajuan Pembayaran | `POST /pengajuan`, `GET /pengajuan` | `PengajuanController@store`, `PengajuanController@index` | Staff |
| BB-04 | Detail Verifikasi | `GET /pengajuan/{id}` | `PengajuanController@show` | Admin |
| BB-05 | Verifikasi Proses | `POST /pengajuan/{id}/proses` | `PengajuanController@proses` | Admin |
| BB-06 | Penyelesaian (Approve) | `POST /pengajuan/{id}/approve` | `PengajuanController@approve` | Admin |
| BB-07 | Master Data Bank | `POST /master/bank`, `GET /master/bank` | `MasterDataController@bankStore`, `bankIndex` | Admin |
| BB-08 | Master Kode Transaksi | `POST /master/jenis-transaksi`, `GET /pengajuan/create` | `MasterDataController@jenisTransaksiStore`, `PengajuanController@create` | Admin & Staff |
| BB-09 | Laporan Rekapitulasi | `GET /laporan` | `LaporanController@index` | Admin |
| BB-10 | Logout | `POST /logout` | `AuthController@logout` | Admin / Staff |
| BB-11 | Validasi Form Kosong | `POST /pengajuan` | `PengajuanController@store` | Staff |
| BB-12 | Pencarian & Filter | `GET /pengajuan?search=...&status=...` | `PengajuanController@index` | Staff |
| BB-13 | Penolakan & Revisi | `POST /pengajuan/{id}/reject`, `GET /pengajuan/{id}/edit`, `PUT /pengajuan/{id}` | `PengajuanController@reject`, `edit`, `update` | Admin & Staff |
| BB-14 | Pembatasan Akses (RBAC) | `GET /pengajuan/{id}`, `GET /pengajuan/{id}/edit`, `GET /master/bank`, `POST /pengajuan/{id}/proses` | `AdminMiddleware`, `PengajuanController@show`, `edit` | Staff |
| BB-15 | Riwayat & Cetak Bukti | `GET /pengajuan/{id}`, `GET /pengajuan/{id}/cetak` | `PengajuanController@show`, `PengajuanController@cetak` | Staff |

---

## 3. Tabel 4.1 Hasil Pengujian Black Box Testing (Dokumentasi Laporan Magang)

| No. | Kode Pengujian | Fitur | Skenario Pengujian | Data Masukan | Hasil yang Diharapkan | Hasil Aktual | Status |
| :-: | :-: | --- | --- | --- | --- | --- | :-: |
| 1 | BB-01 | Login | Login Staff dengan kredensial benar. | `username='staff1'`, `password='password123'` | Login berhasil dan tampil dashboard sesuai hak akses. | `POST /login` mengembalikan redirect (`HTTP 302`) ke `/dashboard`, sesi terautentikasi sebagai `staff1`, dan `GET /dashboard` merespons `HTTP 200`. | **Valid** |
| 2 | BB-02 | Login | Login Staff dengan kredensial salah. | `username='staff1'`, `password='salah'` | Sistem menolak login dan tampilkan pesan tidak sesuai. | Sistem menolak autentikasi (`assertGuest`), tetap di halaman login dengan pesan error pada field `username`: *"Username atau password yang Anda masukkan salah."* | **Valid** |
| 3 | BB-03 | Pengajuan | Staff mengirim pengajuan pembayaran. | `jenis='Online'`, `tanggal='2026-12-27'`, `kode_transaksi='TRX01'`, `items[0]=['no_po'=>'PO-001', 'pick_up_drop'=>'Drop', 'keterangan'=>'Rotan', 'ekspedisi'=>'JNE', 'metode'=>'Transfer', 'nominal'=>1000000]` | Data tersimpan dan tampil di halaman Data Pengajuan. | `POST /pengajuan` redirect (`HTTP 302`) ke `/pengajuan`, tersimpan di tabel `pengajuans` dengan status `Menunggu`, dan nomor pengajuan tampil pada `GET /pengajuan` (`HTTP 200`). | **Valid** |
| 4 | BB-04 | Verifikasi | Admin membuka data pengajuan. | Akses `GET /pengajuan/{id}` milik Staff. | Menampilkan detail pengajuan untuk diperiksa Admin. | `GET /pengajuan/{id}` mengembalikan `HTTP 200` dan menampilkan nomor pengajuan beserta rincian item transaksi. | **Valid** |
| 5 | BB-05 | Verifikasi | Admin melakukan verifikasi pengajuan. | Eksekusi `POST /pengajuan/{id}/proses`. | Hasil verifikasi tersimpan dan status diperbarui. | Redirect berhasil (`HTTP 302`), status pada tabel `pengajuans` berubah dari `Menunggu` menjadi `Diproses`, dan riwayat tercatat di `pengajuan_histories`. | **Valid** |
| 6 | BB-06 | Monitoring | Admin mengubah status menjadi Selesai. | Eksekusi `POST /pengajuan/{id}/approve`. | Status menjadi Selesai dan tampil pada data pengajuan. | Redirect berhasil (`HTTP 302`), status pada tabel `pengajuans` berubah menjadi `Selesai` beserta timestamp `approved_at`. | **Valid** |
| 7 | BB-07 | Data Bank | Admin menambahkan data rekening bank. | `nama_bank='BCA'`, `no_rekening='1234567890'`, `atas_nama='PT Universal Furniture Industries'` | Data bank tersimpan dan tampil pada daftar Data Bank. | `POST /master/bank` redirect (`HTTP 302`) ke `/master/bank` dan baris data tersimpan pada tabel `banks`. | **Valid** |
| 8 | BB-08 | Kode Transaksi | Admin menambahkan kode jenis transaksi. | `kode='TRX02'`, `nama_jenis='Ongkos Kirim'`, `nominal_default=250000` | Data tersimpan dan tersedia untuk form pengajuan. | `POST /master/jenis-transaksi` redirect (`HTTP 302`) ke `/master/jenis-transaksi`, tersimpan di tabel `jenis_transaksis`, dan kode `TRX02` muncul pada `GET /pengajuan/create` (`HTTP 200`). | **Valid** |
| 9 | BB-09 | Laporan | Admin memilih periode laporan rekapitulasi. | `GET /laporan?start_date=2026-12-01&end_date=2026-12-31` | Tampil jumlah, total nominal, dan status penyelesaian. | `GET /laporan` mengembalikan `HTTP 200` dan menampilkan rekapitulasi pengajuan pada rentang tanggal yang dipilih. | **Valid** |
| 10 | BB-10 | Logout | Pengguna menekan tombol logout. | Eksekusi `POST /logout`. | Sesi berakhir dan diarahkan kembali ke halaman login. | Redirect (`HTTP 302`) ke `/login`, sesi diinvalidasi, dan status pengguna kembali guest (`assertGuest`). | **Valid** |

---

## 4. Tabel 4.2 Hasil Pengujian Skenario Tambahan (BB-11 s.d. BB-15)

| No. | Kode | Fitur | Skenario Uji Tambahan | Data Masukan | Hasil yang Diharapkan | Hasil Aktual | Status |
| :-: | :-: | --- | --- | --- | --- | --- | :-: |
| 1 | BB-11 | Validasi Form | Mengirim formulir pengajuan dengan kolom wajib kosong. | `POST /pengajuan` dengan payload kosong (`[]`). | Sistem menolak penyimpanan dan menampilkan pesan validasi. | Penyimpanan dibatalkan (`HTTP 302` kembali ke form) dan sesi mengembalikan error validasi pada 4 field wajib: `jenis`, `tanggal`, `kode_transaksi`, dan `items`. | **Valid** |
| 2 | BB-12 | Pencarian & Filter | Mencari nomor PO/pengajuan dan memfilter status. | `GET /pengajuan?search=PO-CARI-99&status=Menunggu` (data uji: `UFI-2026-0101` status `Menunggu` dengan PO `PO-CARI-99`, serta `UFI-2026-0199` status `Selesai` dengan PO `PO-LAIN-00`). | Daftar hanya menampilkan pengajuan yang sesuai kriteria. | `GET /pengajuan` mengembalikan `HTTP 200`, menampilkan `UFI-2026-0101`, dan tidak menampilkan `UFI-2026-0199`. | **Valid** |
| 3 | BB-13 | Penolakan & Revisi | Admin menolak dengan alasan; Staff mengedit pengajuan ditolak. | Admin mengirim `POST /pengajuan/{id}/reject` dengan `catatan_admin='Nominal PO tidak sesuai'`; Staff membuka `GET /pengajuan/{id}/edit` lalu mengirim `PUT /pengajuan/{id}` dengan `nominal=350000`. | Status menjadi Ditolak lalu kembali Menunggu setelah revisi. | Status berubah menjadi `Ditolak` setelah aksi Admin; halaman edit Staff terbuka (`HTTP 200`), dan setelah `PUT` dikirim, redirect ke `/pengajuan/{id}` serta status kembali menjadi `Menunggu`. | **Valid** |
| 4 | BB-14 | Pembatasan Akses | Staff mencoba mengakses pengajuan milik Staff lain atau menu Admin. | Staff 1 mengakses `GET /pengajuan/{id_staff2}`, `GET /pengajuan/{id_staff2}/edit`, `GET /master/bank`, `GET /master/jenis-transaksi`, dan `POST /pengajuan/{id}/proses`. | Sistem membatasi akses sesuai hak peran pengguna. | Seluruh percobaan akses lintas pemilik maupun menu/aksi khusus Admin ditolak oleh sistem dengan respons `HTTP 403 Forbidden`. | **Valid** |
| 5 | BB-15 | Riwayat & Cetak | Melihat riwayat perubahan status dan mencetak bukti pengajuan disetujui. | Setelah Admin menyetujui (`POST /pengajuan/{id}/approve`), Staff membuka `GET /pengajuan/{id}` dan `GET /pengajuan/{id}/cetak`. | Riwayat berurutan tampil dan bukti pembayaran tercetak. | `GET /pengajuan/{id}` mengembalikan `HTTP 200` dengan riwayat `Ditolak` dan `Disetujui`, serta `GET /pengajuan/{id}/cetak` mengembalikan `HTTP 200` (tampilan siap cetak). | **Valid** |

---

## 5. Rincian Spesifikasi Kasus Uji (*Test Case Specification*)

### A. Skenario Inti (BB-01 s.d. BB-10)

1. **BB-01 — Login Staff Kredensial Benar**
   - **Prasyarat:** Akun Staff `staff1` terdaftar dengan role `staff`.
   - **Langkah Uji:** Kirim `POST /login` dengan `username='staff1'` dan `password='password123'`, lalu akses `GET /dashboard`.
   - **Verifikasi:** Redirect ke `/dashboard`, `assertAuthenticatedAs($staff)`, dan `GET /dashboard` berstatus `200`.

2. **BB-02 — Login Staff Kredensial Salah**
   - **Prasyarat:** Pengguna belum login (guest).
   - **Langkah Uji:** Kirim `POST /login` dengan `username='staff1'` dan `password='salah'`.
   - **Verifikasi:** Sesi memiliki error pada `username` berisi `"Username atau password yang Anda masukkan salah."` dan pengguna tetap berstatus guest.

3. **BB-03 — Pengiriman Pengajuan Pembayaran oleh Staff**
   - **Prasyarat:** Staff sudah login dan master kode transaksi `TRX01` tersedia.
   - **Langkah Uji:** Kirim `POST /pengajuan` dengan data lengkap (1 item PO `PO-001` nominal `1.000.000`), lalu buka `GET /pengajuan`.
   - **Verifikasi:** Redirect ke `/pengajuan`, data tersimpan dengan status awal `Menunggu`, dan nomor pengajuan tampil di daftar pengajuan.

4. **BB-04 — Pembukaan Detail Pengajuan oleh Admin**
   - **Prasyarat:** Terdapat pengajuan dari Staff dan Admin sudah login.
   - **Langkah Uji:** Admin mengakses `GET /pengajuan/{id}`.
   - **Verifikasi:** Respons `HTTP 200` dan nomor pengajuan tampil pada halaman detail.

5. **BB-05 — Verifikasi Pengajuan oleh Admin (Menunggu ke Diproses)**
   - **Prasyarat:** Pengajuan berstatus `Menunggu` dan Admin sudah login.
   - **Langkah Uji:** Admin mengirim `POST /pengajuan/{id}/proses`.
   - **Verifikasi:** Redirect berhasil dan nilai kolom `status` pada database berubah menjadi `Diproses`.

6. **BB-06 — Penyelesaian Pengajuan oleh Admin (Diproses ke Selesai)**
   - **Prasyarat:** Pengajuan berstatus `Diproses` dan Admin sudah login.
   - **Langkah Uji:** Admin mengirim `POST /pengajuan/{id}/approve`.
   - **Verifikasi:** Redirect berhasil dan nilai kolom `status` pada database berubah menjadi `Selesai`.

7. **BB-07 — Penambahan Data Rekening Bank oleh Admin**
   - **Prasyarat:** Admin sudah login.
   - **Langkah Uji:** Admin mengirim `POST /master/bank` dengan data Bank BCA.
   - **Verifikasi:** Redirect ke `/master/bank` dan data `BCA` (`1234567890`) tersimpan di tabel `banks`.

8. **BB-08 — Penambahan Kode Jenis Transaksi oleh Admin**
   - **Prasyarat:** Admin sudah login.
   - **Langkah Uji:** Admin mengirim `POST /master/jenis-transaksi` dengan kode `TRX02`, lalu Staff membuka `GET /pengajuan/create`.
   - **Verifikasi:** Data tersimpan di tabel `jenis_transaksis` dan kode `TRX02` tersedia di halaman formulir pengajuan (`HTTP 200`).

9. **BB-09 — Filter Periode Laporan Rekapitulasi**
   - **Prasyarat:** Admin sudah login dan terdapat data pengajuan pada Desember 2026.
   - **Langkah Uji:** Admin mengakses `GET /laporan?start_date=2026-12-01&end_date=2026-12-31`.
   - **Verifikasi:** Respons `HTTP 200` dan nomor pengajuan pada periode tersebut tampil di laporan.

10. **BB-10 — Logout Pengguna**
    - **Prasyarat:** Pengguna (Admin/Staff) dalam keadaan login.
    - **Langkah Uji:** Kirim `POST /logout`.
    - **Verifikasi:** Redirect ke `/login` dan sesi berakhir (`assertGuest`).

### B. Skenario Tambahan (BB-11 s.d. BB-15)

11. **BB-11 — Validasi Formulir Pengajuan Kosong**
    - **Prasyarat:** Staff sudah login.
    - **Langkah Uji:** Kirim `POST /pengajuan` dengan array kosong `[]`.
    - **Verifikasi:** Sesi mengembalikan error validasi pada `jenis`, `tanggal`, `kode_transaksi`, dan `items`.

12. **BB-12 — Pencarian Nomor PO dan Filter Status**
    - **Prasyarat:** Terdapat 2 pengajuan (`UFI-2026-0101` berstatus `Menunggu` dengan `PO-CARI-99`, dan `UFI-2026-0199` berstatus `Selesai` dengan `PO-LAIN-00`).
    - **Langkah Uji:** Staff mengakses `GET /pengajuan?search=PO-CARI-99&status=Menunggu`.
    - **Verifikasi:** Halaman menampilkan `UFI-2026-0101` dan tidak menampilkan `UFI-2026-0199`.

13. **BB-13 — Penolakan Admin dan Revisi Pengajuan oleh Staff**
    - **Prasyarat:** Pengajuan berstatus `Menunggu`.
    - **Langkah Uji:** Admin mengirim `POST /pengajuan/{id}/reject` dengan alasan penolakan, lalu Staff membuka `GET /pengajuan/{id}/edit` dan mengirim `PUT /pengajuan/{id}` dengan nominal baru `350000`.
    - **Verifikasi:** Status menjadi `Ditolak` setelah aksi Admin, dan kembali menjadi `Menunggu` setelah Staff mengirim revisi.

14. **BB-14 — Pembatasan Akses (*Role-Based Access Control* & Kepemilikan Data)**
    - **Prasyarat:** Terdapat pengajuan milik Staff 2 (`otherStaff`) dan rute khusus Admin (`/master/bank`, `/master/jenis-transaksi`, `/pengajuan/{id}/proses`, `/approve`, `/reject`).
    - **Langkah Uji:** Staff 1 mencoba mengakses detail/edit pengajuan milik Staff 2 serta seluruh rute khusus Admin.
    - **Verifikasi:** Sistem menolak seluruh permintaan tidak sah dengan status `HTTP 403`.

15. **BB-15 — Riwayat Perubahan Status dan Cetak Bukti Disetujui**
    - **Prasyarat:** Pengajuan pernah ditolak, direvisi, lalu disetujui (`approve`) oleh Admin.
    - **Langkah Uji:** Staff mengakses `GET /pengajuan/{id}` dan `GET /pengajuan/{id}/cetak`.
    - **Verifikasi:** Halaman detail menampilkan riwayat `Ditolak` dan `Disetujui` (`HTTP 200`), serta rute cetak bukti pembayaran merespons `HTTP 200`.

---

## 6. Rekapitulasi dan Kesimpulan Hasil Pengujian

| Kategori Pengujian | Jumlah Skenario | Status Valid | Status Tidak Valid | Persentase Keberhasilan |
| --- | :-: | :-: | :-: | :-: |
| Skenario Inti Dokumentasi Laporan (BB-01 s.d. BB-10) | 10 | 10 | 0 | 100% |
| Skenario Tambahan Fungsional & Keamanan (BB-11 s.d. BB-15) | 5 | 5 | 0 | 100% |
| **Total Keseluruhan** | **15** | **15** | **0** | **100%** |

Perhitungan persentase keberhasilan:

$$\text{Persentase Keberhasilan} = \frac{15}{15} \times 100\% = 100\%$$

**Kesimpulan:** Berdasarkan hasil pengujian *Black Box Testing* terhadap 15 skenario uji (BB-01 s.d. BB-15), seluruh fungsi utama, validasi masukan, pencarian dan filter, alur penolakan serta revisi, pembatasan hak akses (*RBAC*), hingga riwayat dan pencetakan bukti pembayaran berjalan sesuai rancangan kebutuhan sistem dengan tingkat keberhasilan **100% (Valid)**.
