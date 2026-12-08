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

## Penjelasan Penggunaan AI & Peran Kandidat

Sesuai ketentuan teknis tes, saya menyampaikan secara jujur dan transparan bagaimana AI digunakan dalam pengerjaan proyek ini:

### Bagian yang Dikerjakan oleh AI (Penulisan Kode & Implementasi)
Sebagian besar penulisan kode (PHP, HTML, CSS, dan JavaScript) dalam proyek ini dihasilkan dengan bantuan AI (*AI coding assistant*), meliputi:
1. **Struktur & Kode Tema WordPress**: pembuatan file template (`front-page.php`, `single-pelatihan.php`, `page-pendaftaran.php`, `header.php`, `footer.php`, `search.php`, `404.php`), pemisahan modul di `inc/` dan `template-parts/`, serta konfigurasi `blueprint.json` dan `docker-compose.yml`.
2. **Backend WordPress**: implementasi *Custom Post Types* (`pelatihan`, `pendaftaran`), 4 *Custom Taxonomies*, *Native Meta Boxes*, panel *WordPress Customizer*, endpoint AJAX (`wp_ajax` / `wp_ajax_nopriv`) dengan proteksi CSRF Nonce & validasi server-side, serta generator data demo (`demo-seeder.php`).
3. **Styling & Interaktivitas Frontend**: penulisan CSS modular responsif (`assets/css/`), animasi & transisi (Hero Carousel, Skeleton Shimmer, Reading Progress Bar, validasi *shake*, *countdown toast*), serta skrip JavaScript (`assets/js/`) untuk AJAX filter/pagination, akordeon kurikulum, pilih jadwal interaktif, dan form 3 langkah ber-auto-save.
4. **Pengolahan Aset & Dokumentasi Awal**: ekstraksi logo/badge dari gambar mockup referensi, penyiapan foto pelengkap carousel, dan penyusunan dokumentasi awal.

### Peran Saya (Review, Arahan Teknis, & Pengawalan AI)
Dalam seluruh proses pengembangan, saya bertindak aktif **mengarahkan, mereview, menguji, dan mengawal AI** di setiap tahap agar hasilnya tepat sasaran dan sesuai kebutuhan proyek:
1. **Menentukan Arah Arsitektur & Lingkungan Pengembangan**:
   - Memulai dengan diskusi perencanaan terlebih dahulu sebelum kode ditulis, menyepakati stack standar WordPress (PHP, HTML5, CSS3, Vanilla JS) tanpa ketergantungan plugin eksternal, serta memilih **WordPress Playground via Node.js** sebagai lingkungan pengujian lokal.
   - Memeriksa kesesuaian identitas brand pada desain referensi (*Fresh Consultant / PT Fresh Galang Mandiri*) dengan konteks soal tes, serta mengawal perbaikan typo yang ada pada desain referensi (`Lengkapi date` → `Lengkapi data`, `nama peruhsaan` → `nama perusahaan`) dan perapian kelompok kurikulum (*Kelompok Dasar*, *Kelompok Inti*, *Kelompok Penunjang*).
2. **Mengawal Ruang Lingkup Fitur & Keputusan Produk**:
   - Menyetujui dan merancang alur lanjutan **Langkah 2 (Data Pemohon / PIC)** dan **Langkah 3 (Preferensi Jadwal & Konfirmasi)** pada formulir pendaftaran yang belum tersedia pada mockup.
   - Menghentikan perubahan langsung sebelum disepakati (*review-first workflow*) ketika merencanakan fitur nilai tambah: memilih fitur UX yang relevan (poin 1–11 seperti *Skeleton Shimmer*, *Active Filter Chips*, *URL Sync*, *Reading Progress Bar*, *Pilih Jadwal Interaktif*, *Auto-Save Draft*, *Copy Kode Referensi*) dan secara sadar **menolak** fitur yang berada di luar kebutuhan inti (*Export CSV* admin).
   - Mengusulkan langsung penambahan **Hero Carousel 3 slide** pada bagian *Program Pelatihan* di halaman Beranda agar tampilan awal lebih dinamis dan menarik.
   - Mengusulkan langsung penambahan kontrol **selector jumlah tampilan per halaman (`10`, `12`, `15`, `20` / halaman)** beserta indikator rentang (`1–10 / 45 program`, dst.) dan memperluas data demo menjadi 90 program agar seluruh opsi pagination dapat diuji nyata.
3. **Review Kualitas Kode, Pengujian, & Evaluasi Arsitektur**:
   - Meninjau hasil implementasi langsung pada kode dan tampilan (desktop & mobile), mengawal perbaikan bug visual (threshold *scroll-reveal*, gradien panel kiri halaman pendaftaran, pencegahan *horizontal overflow* di mobile), serta memastikan nol error PHP dan semua endpoint AJAX bekerja dengan validasi & proteksi CSRF yang benar.
   - Melakukan evaluasi jujur terhadap arsitektur kode (modular prosedural dengan pemisahan tanggung jawab yang bersih) dan memastikan seluruh riwayat pengembangan tercatat bertahap di Git sebelum publikasi ke GitHub.
