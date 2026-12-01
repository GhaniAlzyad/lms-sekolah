# 🎓 E-Learning ARROJA (LMS Multi-Unit MTs & MA)

**E-Learning ARROJA** adalah sistem manajemen pembelajaran (_Learning Management System_ / LMS) berbasis web yang dirancang khusus untuk memenuhi kebutuhan kegiatan belajar mengajar di lingkungan **Yayasan ARROJA** yang menaungi dua jenjang pendidikan sekaligus: **Madrasah Tsanawiyah (MTs)** dan **Madrasah Aliyah (MA)**.

Sistem ini dibangun dengan arsitektur yang sangat ringan, cepat, dan ramah terhadap perangkat berspesifikasi rendah maupun akses melalui _smartphone_ siswa.

---

## ✨ Fitur Utama

### 1. Arsitektur Multi-Unit & Multi-Role (Single Sign-On)

- **Satu Pintu Masuk:** Seluruh warga sekolah (Operator, Guru, Wali Kelas, dan Siswa) masuk melalui satu halaman login menggunakan **Nomor Induk (NISN / NUPTK / Username)**.
- **Dukungan Lintas Sekolah:** Guru yang mengajar di kedua jenjang (MTs dan MA) cukup menggunakan **1 akun** untuk mengelola seluruh kelas dan mata pelajaran yang diampu.

### 2. Hak Akses & Dashboard Terpadu

- **Operator / Admin Yayasan:**
    - Statistik ringkas jumlah guru, siswa MTs, siswa MA, rombongan belajar, dan mata pelajaran.
    - Manajemen Data Master penuh (**CRUD**): Data Guru, Data Kelas & Wali Kelas, Data Siswa (otomatis masuk rombel), serta Plotting Mata Pelajaran.
- **Guru Mata Pelajaran & Wali Kelas:**
    - Tampilan kartu kelas lintas unit (MTs & MA) beserta indikator tugas masuk yang belum dinilai.
    - **Fitur Wali Kelas Otomatis:** Guru yang ditunjuk sebagai Wali Kelas otomatis mendapatkan panel pemantauan khusus untuk kelas perwaliannya.
    - _(Dalam Pengembangan)_ Manajemen Materi ajar, Tugas dengan tenggat waktu (_deadline_), Penilaian, dan Presensi kelas.
- **Siswa (MTs & MA):**
    - Daftar tugas aktif (_To-Do List_) lengkap dengan status pengumpulan dan nilai.
    - Daftar mata pelajaran sesuai rombongan belajar masing-masing.

---

## 🛠️ Teknologi yang Digunakan (_Tech Stack_)

- **Backend:** PHP 8.x, Laravel Framework
- **Frontend:** Blade Templating, Bootstrap 5 (via CDN), Alpine.js (via CDN)
- **Database:** SQLite (Ringan, cepat, portabel, tanpa memerlukan servis database server terpisah)

---

## 🚀 Cara Instalasi di Komputer Lokal

1. **Clone repositori ini:**
    ```bash
    git clone [https://github.com/GhaniAlzyad/lms-sekolah.git](https://github.com/GhaniAlzyad/lms-sekolah.git)
    cd lms-sekolah
    ```
2. Instal dependensi PHP menggunakan Composer:
    ```bash
    composer install
    ```
3. Salin file konfigurasi .env dan generate application key:
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```
4. Pastikan konfigurasi database di file .env menggunakan SQLite:
   DB_CONNECTION=sqlite
   SESSION_DRIVER=database
   SESSION_ENCRYPT=true
   CACHE_STORE=database

5. Jalankan migrasi database beserta data awal (seeder):
    ```bash
    php artisan migrate:fresh --seed
    ```
6. Jalankan server lokal:
    ```bash
    php artisan optimize:clear
    php artisan serve
    ```

Akses aplikasi melalui browser di alamat http://127.0.0.1:8000.

## 🔑 Akun Uji Coba (Default Seeder)

Setelah menjalankan perintah --seed, kamu dapat langsung menguji sistem menggunakan kredensial berikut (kata sandi untuk semua akun: password123):
Peran (Role),Nomor Induk / Username,Keterangan Akses
Admin Yayasan,admin,Kelola data master unit MTs & MA
Guru (MTs & MA),19980101,Mengampu mapel di MTs & MA + Wali Kelas X-IPA-1
Siswa MTs,1001,Siswa unit MTs (Kelas VII-A)
Siswa MA,2001,Siswa unit MA (Kelas X-IPA-1)

🗺️ Peta Jalan Pengembangan (Roadmap)
[x] Autentikasi Multi-Role berbasis Nomor Induk (NISN/NUPTK)

[x] Dashboard terpisah untuk Admin, Guru (Lintas Unit & Wali Kelas), dan Siswa

[x] Modul CRUD Data Master Admin (Guru, Kelas, Siswa, Plotting Mapel)

[x] Ruang Kelas Guru: Posting Materi (YouTube/Drive), Tugas, & Penilaian

[x] Ruang Kelas Siswa: Akses Materi & Pengumpulan Tugas

[x] Modul Presensi Siswa & Rekapitulasi Wali Kelas

[x] Modul Ujian Berbasis Komputer (CBT)

## 👨‍💻 Pengembang

Dikembangkan oleh Ghani Al-Zyad — Mahasiswa Sistem Informasi, Fakultas Ilmu Komputer Institut Teknologi Garut (ITG) & Pendidik di Lingkungan Yayasan ARROJA.
