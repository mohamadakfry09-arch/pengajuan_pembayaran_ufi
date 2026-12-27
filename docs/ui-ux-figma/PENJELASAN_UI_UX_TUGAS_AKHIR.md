# Dokumentasi Desain UI/UX Sistem Pengajuan & Verifikasi Pembayaran Supplier
**PT Universal Furniture Industries (UFI)**

Dokumen ini disusun untuk kebutuhan **Tugas Akhir / Skripsi (BAB III Perancangan Antarmuka & BAB IV Implementasi)** serta menyediakan aset desain antarmuka yang **dapat diedit langsung di Figma**.

---

## 1. Struktur Folder & Penyesuaian Aset Gambar

Seluruh file desain UI/UX telah disesuaikan dengan tema visual asli sistem (*Enterprise White & Maroon* `#881337`) serta menggunakan aset gambar dari folder sistem `public/images/` (`logo.png`, `logo-white.png`, dan `outdoor_furniture_hero.png`):

| Folder / File | Kegunaan |
| :--- | :--- |
| `docs/ui-ux-figma/svg/` | Berisi **9 file SVG terstruktur (1440×900 px)** dengan layer grup bernama (`Sidebar`, `Topbar`, `Hero_Banner`, `KPI_Stat_Cards`, `Data_Table`, dll.) yang **100% dapat diedit di Figma**. |
| `docs/ui-ux-figma/gambar/` | Berisi **9 file gambar PNG resolusi tinggi (2880×1800 px / Retina 2x)** yang siap langsung dimasukkan ke dalam dokumen Microsoft Word / LaTeX Tugas Akhir. |
| `public/images/` | Folder aset gambar asli aplikasi Laravel (logo perusahaan & foto *hero outdoor furniture*) yang disematkan ke dalam desain UI/UX. |

### Cara Mengedit UI/UX di Figma
1. Buka aplikasi **Figma** (Desktop atau Web) dan buat *Design File* baru.
2. Buka folder `docs/ui-ux-figma/svg/`.
3. **Drag & Drop** (seret dan lepas) file `.svg` yang ingin diedit ke dalam kanvas Figma.
4. Figma akan otomatis mengonversi file SVG tersebut menjadi **Frame `1440 × 900`** lengkap dengan *layer* vektor, warna, kartu, tombol, dan teks yang **bisa diubah langsung** (ganti teks, ubah warna `#881337`, geser komponen, atau ekspor ulang).

---

## 2. Penjelasan Gambar UI/UX Satu per Satu (Untuk Tugas Akhir)

### Gambar 1: Halaman Login (`01_halaman_login.png` / `01_halaman_login.svg`)
* **Tujuan:** Menjadi gerbang autentikasi pengguna (*Staff Procurement* dan *Administrator Finance*) sebelum mengakses sistem.
* **Tata Letak & Komponen:**
  * **Panel Kiri (Visual Banner):** Menampilkan foto produk unggulan perusahaan (`outdoor_furniture_hero.png`) dengan lapisan *gradient* gelap, logo putih perusahaan (`logo-white.png`), judul sistem, dan deskripsi singkat platform.
  * **Panel Kanan (Formulir Login):** Berisi badge `PORTAL INTERNAL UFI`, judul sambutan, input **Alamat Email**, input **Kata Sandi** (dilengkapi tombol *Lihat*), kotak centang *Ingat sesi masuk saya*, serta tombol aksi utama **Masuk ke Sistem** berwarna maroon (`#881337`).
* **Kesesuaian Sistem:** Mengacu pada `resources/views/auth/login.blade.php`.

---

### Gambar 2: Dashboard Administrator / Finance (`02_dashboard_administrator.png` / `02_dashboard_administrator.svg`)
* **Tujuan:** Memberikan ringkasan eksekutif kepada Administrator/Finance untuk memantau seluruh aktivitas pengajuan pembayaran supplier secara *real-time*.
* **Tata Letak & Komponen:**
  * **Sidebar & Topbar:** Navigasi utama lengkap dengan menu **Dashboard**, **Data Pengajuan**, **Proses Pembayaran** (dengan *badge* jumlah antrean), kelompok **Master Data** (*Data Bank* & *Kode Jenis Transaksi*), serta **Laporan Rekapitulasi** dan **Profil Pengguna**.
  * **Hero Banner:** Kartu ucapan selamat datang dengan tombol cepat **Verifikasi Pengajuan →**.
  * **4 Kartu Statistik (KPI):** Menampilkan *Total Pengajuan*, *Menunggu Verifikasi*, *Disetujui (Bulan Ini)* beserta akumulasi nominal, dan *Ditolak / Revisi*.
  * **Visualisasi Grafik:** Grafik batang **Tren Pengajuan Pembayaran (6 Bulan Terakhir)** dan grafik donat **Distribusi Status**.
  * **Tabel Pengajuan Terbaru:** Daftar ringkas pengajuan yang menunggu tinjauan beserta tombol **Detail**.
* **Kesesuaian Sistem:** Mengacu pada `resources/views/dashboard.blade.php` (role `admin`).

---

### Gambar 3: Dashboard Staff / Procurement (`03_dashboard_staff.png` / `03_dashboard_staff.svg`)
* **Tujuan:** Memudahkan Staff Procurement untuk segera membuat pengajuan baru dan memantau status pengajuan miliknya sendiri.
* **Tata Letak & Komponen:**
  * **Sidebar Khusus Staff:** Menampilkan menu *Dashboard*, *Pengajuan Pembayaran*, *Data Pengajuan*, *Proses Pembayaran*, *Cetak Laporan*, *Laporan Rekapitulasi*, dan *Profil Pengguna* (menu Master Data disembunyikan sesuai hak akses).
  * **Hero Banner Staff:** Dilengkapi tombol aksi utama **+ Buat Pengajuan Baru**.
  * **4 Kartu Ringkasan Staff:** *Pengajuan Saya*, *Menunggu Review*, *Sedang Diproses*, dan *Telah Disetujui*.
  * **Tabel Riwayat Pengajuan Saya:** Menampilkan daftar pengajuan milik staff terkait beserta tombol **Detail** dan **Cetak**.
* **Kesesuaian Sistem:** Mengacu pada `resources/views/dashboard.blade.php` (role `staff`).

---

### Gambar 4: Halaman Daftar Pengajuan Pembayaran (`04_daftar_pengajuan.png` / `04_daftar_pengajuan.svg`)
* **Tujuan:** Menyediakan halaman manajemen terpusat untuk mencari, menyaring, dan menelusuri seluruh data pengajuan pembayaran.
* **Tata Letak & Komponen:**
  * **Header Halaman:** Judul halaman dan tombol **+ Buat Pengajuan**.
  * **Filter & Search Bar:** Kolom pencarian bebas (nomor pengajuan, supplier, keterangan), *dropdown* filter **Status** (*Draft, Pending, Diproses, Disetujui, Ditolak*), filter **Periode Bulan**, dan tombol **Terapkan**.
  * **Tabel Data Pengajuan:** Menampilkan kolom *No. Pengajuan* (font monospace), *Tanggal*, *Supplier & Bank*, *Pemohon*, *Nominal*, *Status* (badge warna semantik), serta tombol aksi **Detail** dan **Cetak**.
  * **Pagination:** Navigasi halaman di bagian bawah tabel.
* **Kesesuaian Sistem:** Mengacu pada `resources/views/pengajuan/index.blade.php`.

---

### Gambar 5: Formulir Buat Pengajuan Pembayaran (`05_form_buat_pengajuan.png` / `05_form_buat_pengajuan.svg`)
* **Tujuan:** Memfasilitasi Staff untuk menginput data pengajuan pembayaran supplier secara terstruktur dan valid.
* **Tata Letak & Komponen:**
  * **Identitas Pengajuan:** *Nomor Pengajuan* (otomatis) dan *Tanggal Pengajuan*.
  * **Data Transaksi & Rekening:** Input *Nama Supplier/Vendor*, pilihan *Kode Jenis Transaksi*, pilihan *Bank Tujuan*, *Nomor Rekening Tujuan*, *Atas Nama Rekening*, *Nominal Pembayaran (IDR)*, dan *Nomor Invoice/PO*.
  * **Keterangan & Upload Lampiran:** Area teks keterangan keperluan pembayaran serta area *drag-and-drop* untuk mengunggah dokumen pendukung (Invoice / Faktur Pajak / Surat Jalan dalam format PDF/JPG/PNG).
  * **Tombol Aksi Bawah:** *Kembali*, *Simpan Draft*, dan *Kirim Pengajuan →*.
* **Kesesuaian Sistem:** Mengacu pada `resources/views/pengajuan/create.blade.php`.

---

### Gambar 6: Halaman Detail & Verifikasi Pengajuan (`06_detail_verifikasi_pengajuan.png` / `06_detail_verifikasi_pengajuan.svg`)
* **Tujuan:** Menampilkan rincian lengkap satu transaksi pengajuan sekaligus menjadi antarmuka bagi Admin Finance untuk melakukan verifikasi dan persetujuan.
* **Tata Letak & Komponen:**
  * **Kartu Informasi Detail (Kiri Atas):** Menampilkan kode pengajuan, badge status, tombol **Cetak Bukti**, rincian supplier, rekening bank tujuan, nominal, keterangan, serta kotak pratinjau **Lampiran Dokumen** (*Lihat Dokumen*).
  * **Timeline Verifikasi (Kiri Bawah):** Jejak kronologis status pengajuan dari pembuatan oleh staff hingga proses verifikasi finance.
  * **Panel Verifikasi Finance (Kanan):** Kolom *Catatan Verifikasi / Alasan Penolakan* dan 3 tombol keputusan: **Setujui Pengajuan** (hijau), **Tandai Sedang Diproses** (maroon), dan **Tolak / Kembalikan** (merah).
* **Kesesuaian Sistem:** Mengacu pada `resources/views/pengajuan/show.blade.php`.

---

### Gambar 7: Halaman Laporan & Rekapitulasi Pembayaran (`07_laporan_rekapitulasi.png` / `07_laporan_rekapitulasi.svg`)
* **Tujuan:** Menyajikan rekapitulasi transaksi pembayaran berdasarkan rentang waktu tertentu dan menyediakan fitur cetak laporan resmi.
* **Tata Letak & Komponen:**
  * **Filter Periode Laporan:** Pilihan *Tanggal Mulai*, *Tanggal Akhir*, *Status Pengajuan*, *Jenis Transaksi*, serta tombol **Filter Data** dan **Cetak Laporan PDF**.
  * **4 Kartu Ringkasan Keuangan:** *Total Transaksi*, *Total Disetujui*, *Dalam Proses*, dan *Rata-rata Nominal*.
  * **Tabel Rekapitulasi & Baris Total:** Menampilkan daftar rincian transaksi pada periode terpilih diakhiri dengan baris **Total Akumulasi Periode Terpilih**.
* **Kesesuaian Sistem:** Mengacu pada `resources/views/laporan/index.blade.php`.

---

### Gambar 8: Halaman Master Data Bank & Jenis Transaksi (`08_master_data_bank_transaksi.png` / `08_master_data_bank_transaksi.svg`)
* **Tujuan:** Mengelola data referensi utama sistem (daftar bank transfer dan kode jenis transaksi) yang hanya dapat diakses oleh Administrator.
* **Tata Letak & Komponen:**
  * **Panel Kiri (Master Data Bank):** Tabel daftar kode bank, nama bank (BCA, Mandiri, BNI, BRI, dll.), status *Aktif/Nonaktif*, tombol **+ Tambah Bank**, serta aksi **Edit** dan **Hapus**.
  * **Panel Kanan (Master Kode Jenis Transaksi):** Tabel daftar kode kategori (`BB-01`, `FN-01`, `PK-01`, dll.), nama jenis transaksi, status, tombol **+ Tambah Jenis**, serta aksi **Edit** dan **Hapus**.
* **Kesesuaian Sistem:** Mengacu pada `resources/views/master/bank/index.blade.php` dan `resources/views/master/jenis_transaksi/index.blade.php`.

---

### Gambar 9: Halaman Pengaturan Profil Pengguna (`09_pengaturan_profil.png` / `09_pengaturan_profil.svg`)
* **Tujuan:** Memungkinkan setiap pengguna (Admin maupun Staff) mengelola informasi akun pribadi dan memperbarui kata sandi demi keamanan akses.
* **Tata Letak & Komponen:**
  * **Kartu Ringkasan Profil (Kiri):** Menampilkan avatar inisial, nama lengkap, email, badge role & departemen (`STAFF • PROCUREMENT`), status akun, tanggal bergabung, dan jumlah total pengajuan.
  * **Formulir Pengaturan Akun & Keamanan (Kanan):** Input pembaruan *Nama Lengkap*, *Alamat Email*, *Kata Sandi Saat Ini*, *Kata Sandi Baru*, *Konfirmasi Kata Sandi Baru*, dan tombol **Simpan Perubahan**.
* **Kesesuaian Sistem:** Mengacu pada `resources/views/profile/index.blade.php`.
