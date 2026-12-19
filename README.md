# 🎫 Hotaru Helpdesk

Aplikasi **Helpdesk Ticketing System** berbasis **Laravel 12** dan **MySQL** yang dikembangkan untuk membantu pengelolaan laporan permasalahan IT, penanganan tiket, serta pemantauan progres penyelesaian masalah.

Proyek ini dibuat untuk memenuhi tugas Ujian Akhir Semester (UAS), dengan studi kasus organisasi **Hotaru Tech Systems**.

Aplikasi memiliki tiga jenis akses, yaitu **Administrator, Staff, dan User**, dengan hak akses serta fitur yang berbeda sesuai peran masing-masing.

## ✨ Fitur Aplikasi

### 🛡️ Administrator
- Login dan logout administrator.
- Melihat dan mengelola seluruh tiket.
- Mengatur prioritas tiket.
- Menugaskan tiket kepada staff.
- Mengubah status dan memantau progres tiket.
- Membalas percakapan dan menambahkan catatan internal.
- Mengelola akun pengguna.
- Membuat dan mengelola akun staff.
- Menambahkan, mengubah, mengaktifkan, menonaktifkan, dan menghapus kategori tiket.
- Mengelola profil dan mengganti password.

### 🧑‍💻 Staff
- Login dan logout staff.
- Melihat tiket yang ditugaskan kepadanya dan tiket yang dibuat sendiri.
- Membuat tiket baru.
- Mengatur prioritas saat membuat tiket sendiri.
- Memperbarui status tiket yang ditugaskan.
- Membalas percakapan tiket.
- Menambahkan catatan internal.
- Melihat riwayat penanganan tiket.
- Mengelola profil dan mengganti password.

### 👤 User
- Registrasi akun dan login.
- Membuat tiket laporan permasalahan IT.
- Melihat daftar tiket milik sendiri.
- Melihat detail dan status tiket.
- Membalas percakapan selama tiket masih aktif.
- Memantau progres penanganan laporan.
- Mengelola profil dan mengganti password.

## 🎟️ Status Tiket

Setiap tiket memiliki status untuk menunjukkan progres penanganannya:

| Status | Keterangan |
|---|---|
| Open | Tiket baru dibuat dan menunggu penanganan. |
| Pending | Tiket menunggu informasi atau tindakan lebih lanjut. |
| In Progress | Tiket sedang ditangani oleh staff. |
| Resolved | Permasalahan telah diselesaikan. |
| Closed | Tiket telah selesai dan ditutup. |

## 🗂️ Kategori Tiket

Tiket dapat dikelompokkan berdasarkan kategori permasalahan:

- Hardware
- Software
- Network
- Account

Administrator dapat mengelola kategori yang tersedia di dalam sistem.

## 🛠️ Teknologi yang Digunakan

- **Framework:** Laravel 12
- **Bahasa Pemrograman:** PHP 8.2
- **Database:** MySQL
- **Web Server (Local):** XAMPP
- **Code Editor:** Visual Studio Code
- **Frontend:** HTML, CSS, JavaScript
- **Dependency Manager:** Composer dan NPM
- **Hosting:** Dewaweb

## 📋 Persyaratan Instalasi

Pastikan perangkat memiliki:

- PHP 8.2 atau versi yang kompatibel dengan Laravel 12.
- Composer.
- Node.js dan NPM.
- MySQL.
- XAMPP atau lingkungan server lokal lainnya.
- Web Browser.

## 🚀 Cara Instalasi dan Menjalankan Aplikasi Secara Lokal

### 1. Clone Repository

Buka CMD atau terminal, kemudian jalankan:

```bash
git clone https://github.com/Ry076/hotaru-helpdesk.git
```

Masuk ke folder proyek:

```bash
cd hotaru-helpdesk
```

### 2. Instal Dependencies

Instal dependency Laravel:

```bash
composer install
```

Instal dependency frontend:

```bash
npm install
```

### 3. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

Kemudian sesuaikan konfigurasi database pada file `.env`:

```env
APP_NAME="Hotaru Helpdesk"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hotaru_helpdesk
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan konfigurasi database dengan lingkungan lokal masing-masing.

### 4. Buat Database

1. Jalankan Apache dan MySQL melalui XAMPP.
2. Buka `http://localhost/phpmyadmin`.
3. Buat database dengan nama `hotaru_helpdesk`.

### 5. Generate Application Key

Jalankan perintah berikut:

```bash
php artisan key:generate
```

### 6. Jalankan Migration dan Seeder

```bash
php artisan migrate --seed
```

Perintah ini akan membuat struktur database dan menjalankan seeder yang tersedia di dalam proyek.

### 7. Build Frontend Assets

```bash
npm run build
```

### 8. Jalankan Aplikasi

```bash
php artisan serve
```

Buka browser dan akses:

`http://127.0.0.1:8000/`

## 🔐 Akun Login Demo

Berikut akun demo yang tersedia untuk pengujian sistem:

| Role | Username | Password |
|---|---|---|
| Administrator | `admin` | `admin` |
| Staff | `staff01` | `staff123` |

User dapat membuat akun melalui halaman registrasi.

**Catatan:** Akun demo hanya untuk pengujian. Jangan menggunakan password demo untuk lingkungan produksi atau hosting publik.

## 📸 Preview Aplikasi

Screenshot aplikasi dapat ditambahkan pada bagian ini untuk memperlihatkan tampilan setiap halaman utama.

Contoh struktur folder screenshot:

```text
docs/
└── images/
    ├── admin-dashboard.png
    ├── staff-dashboard.png
    ├── user-dashboard.png
    └── ticket-management.png
```

Setelah screenshot tersedia, tampilkan menggunakan format berikut:

```markdown
### Dashboard Administrator
![Admin Dashboard](docs/images/admin-dashboard.png)

### Dashboard Staff
![Staff Dashboard](docs/images/staff-dashboard.png)

### Dashboard User
![User Dashboard](docs/images/user-dashboard.png)

### Ticket Management
![Ticket Management](docs/images/ticket-management.png)
```

## 🌐 Deployment ke Hosting

Selain dijalankan secara lokal, Hotaru Helpdesk juga dipersiapkan untuk di-deploy ke hosting agar dapat diakses melalui internet.

Platform hosting yang digunakan dalam proyek ini adalah **Dewaweb**.

Secara umum, tahapan deployment meliputi:

1. Menyiapkan layanan hosting dan domain.
2. Mengunggah source code proyek ke server hosting.
3. Mengatur konfigurasi PHP dan environment (`.env`) pada server.
4. Membuat database MySQL melalui panel hosting.
5. Menghubungkan aplikasi dengan database hosting.
6. Menjalankan migration database.
7. Memastikan document root website mengarah ke folder `public` Laravel.
8. Memastikan konfigurasi storage, permission, dan frontend assets telah sesuai.
9. Melakukan pengujian aplikasi melalui domain website.

Konfigurasi deployment akan disesuaikan dengan layanan dan panel hosting Dewaweb yang digunakan.

## 🗄️ Database

Aplikasi menggunakan MySQL sebagai sistem penyimpanan data.

Database digunakan untuk mengelola beberapa data utama, antara lain:

- **Users:** Menyimpan data akun administrator, staff, dan user.
- **Tickets:** Menyimpan laporan dan informasi tiket.
- **Categories:** Menyimpan kategori permasalahan.
- **Priorities:** Menyimpan tingkat prioritas tiket.
- **Ticket Replies:** Menyimpan percakapan dan catatan internal.
- **Assignments:** Menyimpan informasi penugasan tiket kepada staff.
- **Ticket Status Histories:** Menyimpan riwayat perubahan status tiket.

## 📝 Catatan

- Pastikan Apache dan MySQL aktif sebelum menjalankan aplikasi secara lokal.
- File `.env` tidak disertakan dalam repository. Buat file tersebut dari `.env.example`.
- Folder `vendor` tidak disertakan. Jalankan `composer install` untuk membuatnya kembali.
- Folder `node_modules` tidak disertakan. Jalankan `npm install` untuk memasang dependency frontend.
- Jangan mengunggah file `.env`, password database, atau informasi rahasia lainnya ke repository publik.
- Akun staff dibuat melalui administrator.
- Catatan internal hanya dapat dilihat oleh administrator dan staff.
- User hanya dapat membalas tiket selama tiket masih aktif.
- Proyek ini dikembangkan untuk keperluan pembelajaran dan tugas akademik UAS.

---

**Hotaru Helpdesk — Laravel 12**  
*Hotaru Tech Systems*