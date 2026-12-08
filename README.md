# Fresh Consultant — Custom WordPress Theme

Tema WordPress kustom dan responsif untuk **PT Fresh Galang Mandiri (Fresh Consultant)** — dibangun sebagai bagian dari Technical Test posisi **Fullstack Website Developer – PT Arena Wisata Mandiri**.

Tema ini dikembangkan dengan pendekatan **Zero External Plugin Dependency** (seluruh *Custom Post Type*, *Taxonomies*, *Meta Boxes*, *Customizer*, *AJAX Handler*, dan *Demo Seeder* berjalan native menggunakan WordPress API), sehingga reviewer dapat langsung mengaktifkan dan menguji seluruh fitur tanpa perlu menginstal plugin tambahan.

---

## Fitur Utama & Nilai Tambah

### 1. Halaman Katalog Program Pelatihan (`front-page.php` / `archive-pelatihan.php`)
- **Interactive 3-Slide Hero Carousel**: carousel interaktif pada banner *Program Pelatihan* dengan transisi crossfade, efek *Ken Burns* halus, *auto-play* 6 detik (*pause on hover* & *tab hidden*), indikator progress bar + counter (`01 / 03`), kontrol panah, navigasi keyboard, dan *touch swipe* mobile (dapat dikustomisasi lewat WordPress Customizer).
- **Header Transparan → Solid Sticky**: header transparan berlogo putih di atas hero yang bertransisi mulus menjadi header solid putih berlogo biru saat halaman di-scroll.
- **Pencarian & Filter AJAX Real-Time**: pencarian kata kunci (*debounce*), 5 filter dropdown (*Kategori*, *Metode*, *Sertifikasi*, *Lokasi*, *Urutkan*), **Skeleton Shimmer Loading Cards**, **Active Filter Chips** (hapus filter satuan), **URL Query Sync** (`history.replaceState` agar filter tahan refresh/share link), dan **animasi stagger** pada kartu hasil filter.
- **2 Section Independen & Pilihan Jumlah per Halaman (`10 / 12 / 15 / 20`)**: **Sertifikasi** (latar putih) dan **Non Sertifikasi** (latar biru muda `#E8EEF8` dengan ornamen kurva dekoratif), masing-masing dilengkapi counter rentang (contoh: `1–12 / 45 program`), dropdown selector **Tampilkan (`10`, `12`, `15`, `20` per halaman)**, serta **pagination AJAX independen** dengan dukungan ellipsis & ringkasan halaman.

### 2. Halaman Detail Program Pelatihan (`single-pelatihan.php`)
- **Reading Progress Bar, Breadcrumb & SEO Schema**: indikator progres baca tipis di bawah header, navigasi breadcrumb, dekorasi grid arsitektural pada bingkai foto hero, serta **JSON-LD Schema.org `Course`** otomatis untuk SEO teknis.
- **Sticky Sub-Navigation Tabs + Scroll-Spy**: navigasi otomatis menyorot tab aktif (`Overview`, `Kurikulum`, `Persyaratan`, `Fasilitas`, `Training Method`, `Jadwal`) saat pengguna men-scroll halaman.
- **Kurikulum Akordeon Interaktif**: modul pelatihan per kelompok lengkap dengan ringkasan otomatis (*Jumlah Kelompok · Jumlah Modul · Total JP*) dan tombol **Tutup Semua / Buka Semua**.
- **Pilih Jadwal Interaktif**: tombol **Pilih Jadwal** pada setiap baris tabel jadwal yang otomatis menyorot baris pilihan, mengisi kolom *Pesan* pada Quick Form kanan, melakukan *smooth scroll* ke form dengan efek *pulse highlight*, dan menampilkan toast notifikasi.
- **Sticky Quick Registration Form**: formulir pendaftaran cepat dengan *Judul Pelatihan* auto-prefill, validasi real-time (ikon centang valid & animasi *shake* saat invalid) + validasi server-side (`HTTP 422`), perlindungan CSRF Nonce + Honeypot, notifikasi inline & toast ber-countdown progress bar, serta penyimpanan otomatis ke database WordPress.
- **Pelatihan Terkait & Back-to-Top**: 3 program pelatihan relevan di bagian bawah halaman dan tombol melayang **Kembali ke Atas** di seluruh halaman.

### 3. Halaman Pendaftaran Pelatihan Multi-Step 3 Langkah (`page-pendaftaran.php`)
- **Wizard 3 Langkah dengan Clickable Progress Stepper**:
  1. **Langkah 1 — Kebutuhan Pelatihan**: Judul Pelatihan (*datalist autocomplete* dari database pelatihan & dukungan query `?pelatihan=...`), Jumlah Peserta, dan Nama Perusahaan (`*`).
  2. **Langkah 2 — Data Pemohon / PIC**: Nama Lengkap (`*`), Jabatan/Divisi, Email (`*`), dan No. HP/WhatsApp (`*`).
  3. **Langkah 3 — Preferensi Jadwal & Konfirmasi**: Metode Pelatihan, Rencana Tanggal, Kota/Lokasi, Catatan Tambahan, serta **Ringkasan Data Live** sebelum dikirim.
- **Auto-Save Draft (`localStorage`)**: isian formulir tersimpan sementara secara otomatis agar data tidak hilang jika halaman tidak sengaja dimuat ulang (dan dibersihkan otomatis saat pendaftaran terkirim).
- **Success State Interaktif**: ikon centang beranimasi *pop & ring burst*, kode referensi unik (`FC-...`), dan tombol **Salin Kode Referensi** ke clipboard.

### 4. Backend WordPress Fullstack (WP Admin)
- **CPT `pelatihan`** + 4 Taksonomi (`kategori_pelatihan`, `metode_pelatihan`, `jenis_sertifikasi`, `lokasi_pelatihan`).
- **Native Custom Meta Boxes** untuk mengedit jadwal, badge sertifikat, kurikulum akordeon, persyaratan, fasilitas, metode training, dan tabel jadwal langsung dari editor WP Admin.
- **CPT `pendaftaran`**: seluruh pendaftar dari Form Cepat Detail maupun Form 3 Langkah otomatis tersimpan di menu **Pendaftaran** pada WP Admin lengkap dengan kolom kustom (*Perusahaan*, *Program Pelatihan*, *Kontak*, *Sumber Form*) dan panel rincian pendaftar.
- **WordPress Customizer (`Appearance > Customize > Pengaturan Fresh Consultant`)**: memudahkan pengubahan teks/gambar Hero, CTA Header, alamat perusahaan, kontak, copyright, dan link sosial media Footer.
- **Auto-Seeder Demo Data (`Appearance > Demo Data Tema`)**: secara otomatis mengisi 90 program pelatihan realistis (45 Sertifikasi + 45 Non Sertifikasi), seluruh taksonomi, halaman `/pendaftaran/`, dan halaman pendukung (`Tentang Kami`, `Artikel`, `Aktivitas`, `Kontak`) saat tema diaktifkan.

---

## Struktur Direktori

```text
.
├── fresh-consultant/              # Folder Tema WordPress (siap pasang di wp-content/themes/)
│   ├── style.css                  # Metadata resmi tema WordPress
│   ├── functions.php              # Theme setup, enqueue kondisional, & module loader
│   ├── screenshot.png             # Preview tema di WP Admin (1200x900)
│   ├── header.php                 # Header dinamis, mobile drawer, & modal pencarian global
│   ├── footer.php                 # Footer navy gelap, badge ALPK3 & ISO, kontak, & toast container
│   ├── front-page.php             # Halaman Katalog Program Pelatihan (Design 1.1)
│   ├── archive-pelatihan.php      # Arsip CPT pelatihan
│   ├── single-pelatihan.php       # Halaman Detail Pelatihan (Design 1.2)
│   ├── page-pendaftaran.php       # Halaman Pendaftaran Multi-Step 3 Langkah (Design 1.3)
│   ├── page.php / search.php / 404.php / index.php
│   ├── inc/
│   │   ├── custom-post-types.php  # Registrasi CPT 'pelatihan' & 'pendaftaran' + Taxonomies
│   │   ├── meta-boxes.php         # Native WP Meta Boxes & parser kurikulum/jadwal
│   │   ├── ajax-handlers.php      # Endpoint AJAX filter/pagination & form registration
│   │   ├── customizer.php         # Panel WordPress Customizer
│   │   ├── demo-seeder.php        # Generator data demo otomatis & utilitas WP Admin
│   │   └── template-helpers.php   # Helper URL, fallback menu, & pustaka ikon SVG
│   ├── template-parts/
│   │   ├── training-card.php      # Komponen kartu pelatihan horizontal
│   │   └── pagination.php         # Komponen pagination bulat
│   └── assets/
│       ├── css/                   # variables.css, base.css, layout.css, catalog.css, detail.css, registration.css
│       ├── js/                    # main.js, catalog.js, detail.js, registration.js
│       └── images/                # Logo transparan, foto hero & pelatihan, badge ALPK3 & ISO
├── blueprint.json                 # Konfigurasi otomatis WordPress Playground
├── package.json                   # Script npm untuk menjalankan WordPress Playground
├── docker-compose.yml             # Opsi alternatif menjalankan WordPress via Docker
└── README.md
```

---

## Cara Instalasi & Menjalankan Proyek

Anda dapat memilih salah satu dari **3 metode** di bawah ini:

### Opsi 1: Tercepat dengan WordPress Playground (Node.js — Tanpa Install PHP/MySQL)
Prasyarat: **Node.js >= 20** terpasang.

1. Clone repository ini:
   ```bash
   git clone <URL-REPOSITORY-GITHUB>
   cd <nama-folder-repo>
   ```
2. Jalankan WordPress lokal secara otomatis (tema `fresh-consultant`, permalink, dan 30 data demo akan langsung aktif melalui `blueprint.json`):
   ```bash
   npm run dev
   ```
   *(Catatan Windows PowerShell jika eksekusi skrip `.ps1` dibatasi, gunakan: `npm.cmd run dev`)*
3. Buka browser dan akses:
   - **Halaman Katalog**: `http://127.0.0.1:9400/`
   - **Contoh Halaman Detail**: `http://127.0.0.1:9400/pelatihan/pembinaan-sertifikasi-tkbt-tingkat-2-kemnaker-ri/`
   - **Halaman Pendaftaran 3 Langkah**: `http://127.0.0.1:9400/pendaftaran/`
   - **WP Admin (cek Data Pendaftaran & CPT Pelatihan)**: `http://127.0.0.1:9400/wp-admin/` (sudah login otomatis)

### Opsi 2: Instalasi Manual ke WordPress Eksisting (XAMPP / Laragon / LocalWP / Hosting)
1. Salin folder `fresh-consultant/` ke dalam direktori `wp-content/themes/fresh-consultant/` pada instalasi WordPress Anda (atau compress folder `fresh-consultant/` menjadi `.zip` lalu unggah lewat **Appearance > Themes > Add New > Upload Theme**).
2. Aktifkan tema **Fresh Consultant** melalui **Appearance > Themes**.
3. Saat tema diaktifkan, data demo pelatihan (Sertifikasi & Non Sertifikasi) dan halaman `/pendaftaran/` akan otomatis dibuat. Jika ingin menjalankan ulang generator data demo, buka **Appearance > Demo Data Tema** lalu klik tombol **Generate / Lengkapi Demo Data Sekarang**.
4. Pastikan struktur permalink diatur ke **Post name** di **Settings > Permalinks** agar tautan `/pelatihan/...` dan `/pendaftaran/` berjalan optimal.

### Opsi 3: Menjalankan dengan Docker Compose
Prasyarat: **Docker Desktop** aktif.

```bash
docker compose up -d
```
Buka `http://localhost:8080`, selesaikan wizard instalasi awal WordPress (1 menit), lalu aktifkan tema **Fresh Consultant** di **Appearance > Themes** dan atur **Settings > Permalinks → Post name**.

---

## Penjelasan Penggunaan AI & Perbaikan Mandiri

Sesuai ketentuan teknis tes, berikut penjelasan transparan mengenai bagian yang dibantu oleh AI dan bagian yang ditinjau, disesuaikan, serta diperbaiki secara mandiri:

### Bagian yang Dibantu AI
1. **Perancangan & Scaffolding Awal Tema WordPress**: penyusunan struktur file modular tema (`functions.php`, pemisahan `inc/`, `template-parts/`, dan pemuatan kondisional CSS/JS per halaman).
2. **Boilerplate Backend WordPress**: pembuatan kerangka registrasi *Custom Post Type* (`pelatihan`, `pendaftaran`), 4 *Custom Taxonomies*, *Native Meta Boxes*, panel *Customizer*, serta endpoint `wp_ajax` / `wp_ajax_nopriv`.
3. **Penyusunan CSS Modular & JavaScript Awal**: token warna/spacing (`variables.css`), struktur komponen kartu horizontal, logika transisi langkah wizard, dan generator data demo (`demo-seeder.php`).

### Bagian yang Ditinjau, Diperbaiki, & Disesuaikan Sendiri
1. **Perancangan Alur Langkah 2 & Langkah 3 pada Formulir Pendaftaran**: desain referensi hanya menampilkan *Langkah 1 dari 3* (`Informasi Pelatihan`). Saya merancang alur lanjutan yang logis dan konsisten secara visual untuk *Langkah 2 (Data Pemohon / PIC)* serta *Langkah 3 (Preferensi Jadwal, Catatan, & Ringkasan Data Live)* hingga tampilan konfirmasi kode referensi setelah submit.
2. **Audit & Perbaikan Detail Mockup**:
   - Memperbaiki typo teks yang ada di referensi desain (`Lengkapi date secara bertahap` → `Lengkapi data secara bertahap`, `Masukkan nama peruhsaan` → `Masukkan nama perusahaan`).
   - Merapikan penamaan grup kurikulum TKBT dari dua grup duplikat `Kelompok Dasar` menjadi hierarki standar `Kelompok Dasar`, `Kelompok Inti`, dan `Kelompok Penunjang`.
   - Menyiapkan aset logo transparan (varian putih & biru), badge footer (*ALPK3 Indonesia*, *ISO 9001:2015*, *ISO 45001:2018*), serta penyesuaian kode warna langsung dari desain (`#1D4EA3`, `#E8EEF8`, `#000D27`, `#141B34`, `#22C55E`).
3. **Verifikasi Visual, Perbaikan Responsif, & Uji End-to-End**:
   - **Perbaikan `IntersectionObserver` scroll-reveal (`assets/js/main.js`)**: menyesuaikan `threshold` dan `rootMargin` (`0px 0px 80px 0px`) setelah hasil render layar 1200×900 menunjukkan baris kartu pertama di tepi bawah viewport terlambat tampil.
   - **Penyelarasan Gradien Panel Kiri Pendaftaran (`assets/css/registration.css`)**: menghapus `min-height: 100vh` berlebih yang menimbulkan ruang kosong vertikal dan memperhalus gradien transisi antara panel navy atas dan foto pekerja agar menyatu mulus.
   - **Perbaikan Overflow Mobile (`assets/css/base.css`, `catalog.css`)**: menambahkan `overflow-x: clip` serta `min-width: 0` dan `overflow-wrap: break-word` pada judul hero agar tidak terjadi pergeseran horizontal di layar sempit.
   - **Pengujian Fungsional & Keamanan Endpoint**: menguji langsung di WordPress lokal untuk memastikan nol error PHP pada seluruh rute, proteksi CSRF mengembalikan `HTTP 403` jika nonce tidak valid, validasi server-side mengembalikan `HTTP 422` untuk input tidak lengkap, filter/search/pagination AJAX mengembalikan jumlah data yang akurat, serta kedua formulir berhasil menyimpan record baru ke CPT `pendaftaran` di WP Admin.
4. **Peningkatan Nilai Tambah UX & Interaktivitas**:
   - Menambahkan **Hero Carousel 3 slide** pada halaman Beranda lengkap dengan dukungan kustomisasi di WordPress Customizer, *pause on hover*, *touch swipe*, dan indikator progress bar.
   - Menambahkan **Skeleton Shimmer Loading Cards**, **Active Filter Chips**, **URL Query Sync**, **Reading Progress Bar**, **Pilih Jadwal Interaktif**, **Auto-Save Draft (`localStorage`)**, animasi validasi *shake*, *countdown toast*, **Copy Kode Referensi**, serta **JSON-LD Schema.org `Course`** tanpa mengubah konsistensi visual terhadap desain referensi.
