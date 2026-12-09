# Fresh Consultant - Custom WordPress Theme

Custom WordPress theme untuk website **Fresh Consultant (PT Fresh Galang Mandiri)**. Theme ini dikembangkan untuk menghadirkan website company profile dan platform informasi pelatihan dengan tampilan responsif, pengelolaan konten dinamis, serta fitur pendaftaran pelatihan.

Repository ini merupakan hasil pengembangan custom theme WordPress berdasarkan referensi desain yang diberikan. Fokus pengembangan mencakup implementasi layout, pengelolaan data pelatihan, halaman detail, formulir pendaftaran, dan optimasi pengalaman pengguna.

**Repository:** https://github.com/fanhdt/fresh-consultant-wordpress-theme

---

## 1. Features

### Website Interface
- Custom header dan navigasi menggunakan WordPress Menu.
- Dropdown menu untuk navigasi kategori pelatihan.
- Responsive navigation dengan hamburger menu.
- Search form pada header.
- Custom hero section dengan gambar dan teks yang dapat diatur melalui Customizer.
- Footer dengan informasi perusahaan, navigasi, kontak, logo sertifikasi, dan media sosial.
- Responsive layout untuk desktop, tablet, dan mobile.
- Scroll-based animation dan transisi antarelemen.

### Training Management
- Custom Post Type untuk data pelatihan.
- Custom taxonomy untuk kategori pelatihan.
- Pengelolaan informasi pelatihan melalui WordPress Dashboard.
- Dynamic training cards.
- Search dan filter pelatihan.
- Filter berdasarkan kategori, metode, lokasi, dan informasi lainnya yang tersedia.
- Sorting berdasarkan judul.
- Pagination untuk daftar pelatihan.
- Halaman detail pelatihan dengan informasi dinamis.
- Accordion untuk kelompok materi pelatihan.
- Informasi persyaratan, fasilitas, metode pembelajaran, dan jadwal pelatihan.
- Related training section.
- Fitur duplikasi satu atau beberapa data pelatihan.

### Training Registration
- Formulir pendaftaran dengan tiga tahapan.
- Pemilihan pelatihan dari data yang tersedia.
- Input jumlah peserta dan informasi perusahaan.
- Input data penanggung jawab.
- Review data sebelum dikirim.
- Validasi input dan nonce.
- Penyimpanan data pendaftaran melalui Custom Post Type terpisah.
- Halaman konfirmasi setelah pendaftaran berhasil.
- Ilustrasi PNG transparan untuk panel visual halaman pendaftaran.

### Customizer
Beberapa bagian website dapat dikonfigurasi melalui **Appearance → Customize**, antara lain:

- Hero image dan hero text.
- Header CTA.
- Informasi perusahaan dan kontak.
- Logo registrasi dan sertifikasi.
- URL media sosial.
- Gambar panel halaman pendaftaran.
- Pengaturan slug halaman pelatihan dan kategori.

---

## 2. Technology Stack

| Technology | Usage |
|---|---|
| WordPress | CMS dan theme platform |
| PHP | Theme logic, template, dan WordPress integration |
| HTML5 | Struktur halaman |
| CSS3 | Styling, responsive layout, dan animation |
| JavaScript | Interaksi dan dynamic UI |
| WordPress Custom Post Type | Pengelolaan data pelatihan dan pendaftaran |
| WordPress Customizer | Pengaturan tampilan dan informasi website |
| Ionicons | Icon interface |
| Google Fonts (Montserrat) | Typography |

Tidak memerlukan proses build frontend khusus. Theme menggunakan PHP, CSS, dan JavaScript secara langsung.

---

## 3. Project Structure

```text
fresh-consultant-wordpress-theme/
│
├── assets/
│   └── js/
│       └── main.js
│
├── inc/
│   ├── duplicate.php
│   ├── functions-footer-additions.php
│   ├── helpers.php
│   ├── migrate-legacy-names.php
│   ├── post-types.php
│   ├── registration.php
│   └── training.php
│
├── template-parts/
│   ├── training-card.php
│   └── training-section.php
│
├── footer.php
├── front-page.php
├── functions.php
├── header.php
├── index.php
├── page-registration.php
├── single-fc_training.php
└── style.css
```

### File Responsibilities

- `functions.php` — Inisialisasi theme, pemanggilan modul, registrasi asset, dan konfigurasi theme.
- `inc/helpers.php` — Konstanta, helper, default settings, dan fungsi yang digunakan kembali.
- `inc/post-types.php` — Registrasi Custom Post Type dan taxonomy.
- `inc/training.php` — Field informasi pelatihan dan pengelolaan metadata.
- `inc/registration.php` — Field, validasi, dan proses penyimpanan pendaftaran.
- `inc/duplicate.php` — Fitur duplikasi data pelatihan.
- `header.php` — Header dan navigasi utama.
- `footer.php` — Footer website.
- `front-page.php` — Homepage.
- `single-fc_training.php` — Halaman detail pelatihan.
- `page-registration.php` — Template halaman pendaftaran.
- `template-parts/training-card.php` — Komponen kartu pelatihan.
- `template-parts/training-section.php` — Section daftar pelatihan.
- `assets/js/main.js` — Interaksi frontend dan animasi.
- `style.css` — Styling utama theme.

---

## 4. Installation

### Requirements

- WordPress installation.
- PHP 7.4 atau lebih baru.
- Web server yang mendukung WordPress.
- MySQL atau MariaDB.

### Install Theme

1. Clone repository:

   ```bash
   git clone https://github.com/fanhdt/fresh-consultant-wordpress-theme.git
   ```

2. Pindahkan folder theme ke:

   ```text
   wp-content/themes/
   ```

3. Buka WordPress Dashboard.
4. Masuk ke **Appearance → Themes**.
5. Aktifkan theme **Fresh Consultant**.

Alternatifnya, folder repository dapat diunggah melalui WordPress Dashboard menggunakan ZIP.

### Initial Configuration

Setelah theme diaktifkan:

1. Buka **Settings → Permalinks** dan pilih struktur permalink yang diinginkan, misalnya Post name.
2. Simpan perubahan permalink.
3. Buka **Appearance → Customize** untuk mengatur informasi website.
4. Atur logo melalui Site Identity.
5. Atur menu melalui **Appearance → Menus**:
   - Primary Menu untuk navigasi header.
   - Footer Menu untuk navigasi footer.
6. Buat halaman **Pendaftaran**, kemudian pilih template **Training Registration** dan publikasikan.
7. Atur homepage sebagai halaman depan jika menggunakan pengaturan static front page.

---

## 5. Managing Training Content

Data pelatihan dikelola melalui menu **Pelatihan** pada WordPress Dashboard.

### Creating a Training

Saat menambahkan pelatihan, isi beberapa bagian berikut:

| Field | Description |
|---|---|
| Title | Nama atau judul pelatihan |
| Content | Deskripsi lengkap pelatihan |
| Excerpt | Ringkasan singkat untuk kebutuhan konten |
| Featured Image | Gambar utama yang digunakan pada kartu dan halaman detail |
| Category | Kategori pelatihan |
| Metode Pelatihan | Online atau Offline |
| Sertifikasi | Bersertifikat atau Non Sertifikasi |
| Lokasi | Lokasi penyelenggaraan |
| Tanggal Pelatihan | Tanggal mulai pelatihan |
| Tanggal Selesai | Opsional, jika pelatihan berlangsung beberapa hari |
| Durasi | Lama pelatihan |
| Harga | Informasi biaya pelatihan |

### Training Card Content

Training card mengambil informasi dari data pelatihan yang telah dimasukkan.

Informasi yang ditampilkan meliputi:

- Featured image.
- Badge metode pelatihan.
- Judul pelatihan.
- Kategori dan lokasi.
- Tanggal pelatihan.

**Tips mengisi konten kartu:**

- Gunakan judul yang singkat, jelas, dan menggambarkan jenis pelatihan.
- Gunakan gambar utama yang relevan dengan bidang pelatihan.
- Pilih kategori yang sesuai agar proses filtering lebih akurat.
- Isi lokasi dan tanggal dengan benar karena informasi tersebut digunakan pada tampilan kartu.
- Pastikan metode pelatihan telah dipilih.

### Training Detail Content

Halaman detail mengambil informasi tambahan dari custom fields:

| Field | Description |
|---|---|
| Keterangan Singkat | Highlight di bawah judul |
| Modul yang Dipelajari | Materi pembelajaran yang dikelompokkan |
| Persyaratan Peserta | Persyaratan mengikuti pelatihan |
| Fasilitas | Fasilitas yang diperoleh peserta |
| Training Method | Metode pembelajaran |
| Jadwal Tersedia | Jadwal pelaksanaan pelatihan |

Untuk **Modul yang Dipelajari**, gunakan tanda `#` untuk membuat kelompok materi.

Contoh:

```text
# Kelompok Dasar
Pengenalan Keselamatan dan Kesehatan Kerja
Peraturan Perundang-Undangan K3

# Kelompok Penunjang
Upaya Penyelamatan dalam Keadaan Darurat
Praktik Keselamatan Kerja
```

Untuk persyaratan, fasilitas, dan training method, tuliskan satu item pada setiap baris.

Untuk jadwal, gunakan format:

```text
Tanggal | Tempat | Kota
```

Contoh:

```text
12 - 18 Agustus 2026 | Hotel Contoh | Yogyakarta
```

---

## 6. Managing Registration

Data pendaftaran disimpan menggunakan Custom Post Type tersendiri dan dapat dilihat melalui menu **Data Pendaftaran** di WordPress Dashboard.

Formulir pendaftaran memiliki tiga tahapan:

1. **Informasi Pelatihan**
   - Judul pelatihan.
   - Jumlah peserta.
   - Nama perusahaan.

2. **Data Penanggung Jawab**
   - Nama lengkap.
   - Email.
   - Nomor telepon.
   - Jabatan.
   - Pesan tambahan (opsional).

3. **Konfirmasi Data**
   - Menampilkan ringkasan data sebelum pendaftaran dikirim.

Proses penyimpanan menggunakan validasi server-side, WordPress nonce, sanitasi input, dan penyimpanan data secara terpisah dari konten pelatihan.

---

## 7. Development Process & Contributions

Project ini dikembangkan melalui kombinasi implementasi mandiri dan pemanfaatan AI sebagai development assistant. AI digunakan untuk mempercepat pekerjaan tertentu, sedangkan perancangan, pengambilan keputusan, integrasi, penyesuaian, dan pengujian tetap dilakukan oleh developer.

### 7.1 Developer Contributions (Independent Work)

Beberapa bagian utama yang dikerjakan dan dikembangkan secara mandiri oleh developer:

**Project Setup & WordPress Configuration**
- Menyiapkan lingkungan pengembangan WordPress secara lokal menggunakan Laragon.
- Mengonfigurasi database, virtual host, dan local development domain.
- Membuat dan mengaktifkan custom WordPress theme.
- Mengatur navigasi utama dan footer melalui WordPress Menu.
- Mengonfigurasi halaman, permalink, serta template yang digunakan oleh website.

**UI Structure & Component Development**
- Menganalisis referensi desain dan menerjemahkannya menjadi struktur halaman website.
- Menentukan susunan layout dan hierarki konten setiap halaman.
- Membuat struktur awal komponen dan template untuk kebutuhan website.
- Mengembangkan struktur komponen yang dapat digunakan kembali, termasuk training card dan training section.
- Menyesuaikan struktur HTML dan PHP dengan kebutuhan WordPress.

**Code Organization & Reusability**
- Mengembangkan kembali boilerplate awal agar lebih sesuai dengan kebutuhan project.
- Memisahkan fungsi berdasarkan tanggung jawabnya ke dalam beberapa file di direktori `inc/`.
- Mengelompokkan helper, pengelolaan pelatihan, registrasi, dan fitur tambahan agar lebih terorganisasi.
- Menyesuaikan pemanggilan fungsi antarfile dan integrasinya dengan template WordPress.

**UI Implementation & Visual Refinement**
- Mengimplementasikan struktur visual halaman berdasarkan desain referensi.
- Menentukan komposisi layout, ukuran elemen, hierarki visual, dan struktur konten.
- Mengembangkan styling awal untuk komponen dan halaman.
- Melakukan penyesuaian tampilan secara bertahap dengan membandingkan hasil implementasi terhadap referensi desain.
- Melakukan pengecekan tampilan pada beberapa ukuran layar.

**WordPress Content Management**
- Mengintegrasikan data pelatihan dengan WordPress melalui Custom Post Type dan taxonomy.
- Mengembangkan alur pengelolaan konten pelatihan melalui Dashboard.
- Menyiapkan struktur data agar informasi pelatihan dapat digunakan kembali pada kartu, halaman detail, dan formulir pendaftaran.
- Mengintegrasikan template halaman dengan data WordPress yang tersimpan.

**Integration & Testing**
- Mengintegrasikan template PHP, stylesheet, JavaScript, dan data WordPress.
- Menguji navigasi antarhalaman, detail pelatihan, serta alur pendaftaran.
- Melakukan debugging terhadap masalah permalink, template, dan integrasi halaman.
- Memeriksa hasil implementasi secara langsung melalui browser dan melakukan perbaikan berdasarkan hasil pengujian.

### 7.2 AI-Assisted Development

AI digunakan sebagai alat bantu untuk mempercepat beberapa bagian implementasi dan meningkatkan kualitas kode.

**Initial Boilerplate**

AI membantu menyusun boilerplate awal untuk struktur theme dan template halaman, termasuk homepage, daftar pelatihan, detail pelatihan, dan pendaftaran.

Boilerplate tersebut kemudian ditinjau, dimodifikasi, dan dikembangkan kembali oleh developer agar sesuai dengan kebutuhan project.

**CSS Optimization**

Developer membuat struktur komponen dan styling awal. AI kemudian membantu:
- Mengoptimalkan CSS yang repetitif.
- Menyederhanakan aturan styling.
- Menyempurnakan responsive layout.
- Menjaga konsistensi styling antarhalaman dan komponen.

Hasil optimasi tetap ditinjau dan disesuaikan secara manual.

**JavaScript Assistance**

AI membantu implementasi dan optimasi beberapa interaksi frontend, seperti:
- Hamburger menu untuk navigasi mobile.
- Animate on scroll.
- Interaksi formulir pendaftaran bertahap.
- Interaksi filtering dan sorting daftar pelatihan.
- Beberapa interaksi pada halaman detail pelatihan.

Kode JavaScript kemudian diintegrasikan dan diuji bersama struktur halaman.

**Illustration & Content Assistance**

AI digunakan untuk:
- Membuat ilustrasi karakter pekerja profesional menggunakan tablet dalam format PNG transparan tanpa teks untuk panel visual halaman pendaftaran.
- Membantu menyusun dan menyempurnakan deskripsi singkat pelatihan untuk kebutuhan training card.
- Membantu menyusun keterangan materi dan informasi pelatihan pada halaman detail.

Konten dan aset visual disesuaikan kembali dengan kebutuhan website.

**Code Review & Audit**

AI digunakan sebagai alat bantu audit untuk meninjau:
- Struktur dan keterbacaan kode.
- Konsistensi pemisahan fungsi.
- Penggunaan fungsi WordPress.
- Validasi dan sanitasi input.
- Escaping output.
- Penggunaan nonce pada proses formulir.
- Potensi masalah kompatibilitas dan pemeliharaan.
- Konsistensi tampilan dan interaksi frontend.
- Penyempurnaan penulisan Readme.md ini

Rekomendasi hasil audit ditinjau dan dievaluasi kembali sebelum diterapkan.

### 7.3 Developer Responsibility

Meskipun AI digunakan dalam beberapa tahapan, developer tetap bertanggung jawab terhadap keseluruhan hasil implementasi, termasuk:

- Menentukan kebutuhan dan arah pengembangan website.
- Memilih pendekatan implementasi yang sesuai dengan WordPress.
- Meninjau dan memahami kode yang dihasilkan atau dioptimalkan AI.
- Memodifikasi kode agar sesuai dengan struktur project.
- Mengintegrasikan seluruh komponen dan fitur.
- Menguji hasil implementasi dan memperbaiki masalah yang ditemukan.

AI berperan sebagai alat bantu pengembangan, bukan sebagai pengganti proses analisis, implementasi, dan pengambilan keputusan teknis oleh developer.


## 8. Development Notes

Beberapa hal yang perlu diperhatikan selama pengembangan:

- Jangan mengubah identifier Custom Post Type atau meta key tanpa memperhatikan data yang sudah tersimpan.
- Perubahan pada struktur URL atau slug pelatihan perlu diuji kembali.
- Pastikan halaman dengan template `Training Registration` sudah dipublikasikan.
- Pastikan menu Primary dan Footer telah ditetapkan melalui WordPress Dashboard.
- Gambar hero, logo, ilustrasi, dan sertifikasi dapat diatur melalui Media Library dan Customizer.
- Google Fonts dan Ionicons menggunakan resource eksternal sehingga memerlukan koneksi internet untuk memuat resource tersebut.

Theme ini masih dapat dikembangkan lebih lanjut sesuai kebutuhan website dan penyempurnaan desain.

---

## 9. Author

**Developer:** Mochamad Irfan Hidayat

**GitHub:** https://github.com/fanhdt

**Project:** Fresh Consultant WordPress Theme

---

*Developed as a custom WordPress theme with a focus on reusable code structure, dynamic content management, responsive interface, and practical training registration workflow.*
