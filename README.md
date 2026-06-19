# TarungIsu 🇮🇩 - Platform Gamifikasi Prediksi Isu Sosial & Politik

<div align="center">
  <img src="public/images/logo.png" alt="TarungIsu Logo" width="200" style="margin-bottom: 20px;">
</div>

**TarungIsu** adalah sebuah aplikasi simulasi *prediction market* berbasis poin gamifikasi (Hype Coins - HC) yang difokuskan pada isu-isu sosial, politik, dan tren terkini di Indonesia. Platform ini dirancang untuk mewadahi opini publik secara interaktif dengan antarmuka bergaya *trading terminal* (TradingView Aesthetic), tanpa melanggar hukum perjudian yang berlaku di Indonesia.

---

## 📑 Daftar Isi

1. [Fitur Utama](#-fitur-utama)
2. [Tangkapan Layar (Screenshots)](#-tangkapan-layar-screenshots)
3. [Mekanika Sistem (Cara Kerja)](#-mekanika-sistem-cara-kerja)
4. [Arsitektur & Tech Stack](#-arsitektur--tech-stack)
5. [Struktur Database](#-struktur-database)
6. [Kerangka Kepatuhan Hukum (Legal Compliance)](#-kerangka-kepatuhan-hukum-legal-compliance)
7. [Instalasi & Setup Lokal](#-instalasi--setup-lokal)
8. [Struktur Folder Penting](#-struktur-folder-penting)
9. [Roadmap Pengembangan](#-roadmap-pengembangan)

---

## 📸 Tangkapan Layar (Screenshots)

### Dasbor Utama & Ringkasan Pasar
![Dashboard Utama](docs/images/dashboard-1.png)
*Tampilan Dashboard dengan grafik performa Index TarungIsu dan deretan volume pasar tertinggi.*

### Pasar Aktif (Active Markets)
![Daftar Pasar](docs/images/dashboard-2.png)
*Daftar pasar-pasar aktif dengan tampilan kartu bergaya terminal Degen/Crypto.*

### Ruang Perdagangan (Trading Room) & Trollbox
![Trading Room](docs/images/trading-room.png)
*Ruang transaksi tempat pengguna melihat sentimen grafik (YES/NO) dan berinteraksi di Trollbox chat.*

### Papan Peringkat (Leaderboard)
![Leaderboard](docs/images/leaderboard.png)
*Menampilkan perolehan tertinggi dari Top Gainers / King of Vibes.*

---

## ⚡ Fitur Utama

### 1. Pasar Prediksi (Prediction Market)
*   **Automated Market Maker (AMM):** Menggunakan sistem algoritma likuiditas proporsional yang dinamis. Harga kontrak "YES" dan "NO" berfluktuasi antara 1¢ hingga 99¢ berdasarkan *supply* dan *demand* dari opini pengguna.
*   **TradingView Aesthetic:** Tampilan antarmuka dilengkapi dengan grafik *Lightweight Charts* interaktif, indikator order book sederhana, dan desain bergaya *Dark Mode / Degen UI*.

### 2. Live Trollbox (Obrolan Real-Time)
*   Setiap isu/pasar memiliki *room chat* independen.
*   Dibangun di atas **Laravel Reverb / Pusher** (opsional) atau di-*fallback* menggunakan Livewire Polling untuk interaksi instan tanpa me-*refresh* halaman.

### 3. Leaderboard & Portfolio (Dompet Virtual)
*   **Portfolio:** Dasbor untuk melacak total *Hype Coins* (HC), nilai portofolio berjalan, riwayat transaksi (Deposit, Buy, Sell, Reward), dan daftar posisi aktif.
*   **Leaderboard:** Menampilkan *Top Gainers* atau pengguna dengan prediksi paling akurat di platform.

### 4. Reward Store (Toko Penukaran)
*   Karena penarikan dana tunai dilarang, Hype Coins dapat ditukarkan dengan **merchandise, voucher, atau hadiah fisik** yang dikelola oleh Admin.

### 5. Admin Dashboard
*   **Manajemen Pasar:** Membuat isu baru, menentukan batas waktu (*end time*), dan menentukan hasil akhir (Resolve Market ke YES atau NO).
*   **Distribusi Hadiah:** Algoritma penyelesaian (*resolve*) akan secara otomatis mendistribusikan *payout* HC kepada pengguna yang menebak dengan benar dan mencatat transaksi kerugian bagi yang salah.

---

## ⚙️ Mekanika Sistem (Cara Kerja)

Sistem *pricing* di TarungIsu terinspirasi dari model pasar *Pari-Mutuel* dan *AMM* dasar:
1. **Harga Awal (Genesis Price):** Secara default, opsi YES dan NO diluncurkan dengan peluang 50/50 (50¢).
2. **Pembelian (Buy):** Saat pengguna membeli saham "YES", dana (*Hype Coins*) dimasukkan ke dalam `pool_yes`. Sistem kemudian mengkalkulasi ulang rasio `pool_yes` berbanding `pool_no` untuk menciptakan harga baru.
3. **Penjualan (Sell):** Pengguna dapat melikuidasi posisinya sebelum isu ditutup untuk merealisasikan profit (Take Profit) atau meminimalisir kerugian (Cut Loss).
4. **Penyelesaian (Resolution):** Ketika Admin meresolusi isu sebagai **YES**, semua pemegang saham YES akan dibayar senilai `1 HC` per saham. Pemegang saham NO akan kehilangan nilai investasinya.

---

## 🛠️ Arsitektur & Tech Stack

TarungIsu dibangun dengan *stack* TALL modern:

*   **Backend:** [Laravel 11](https://laravel.com) - Framework PHP untuk *business logic*, keamanan, dan manajemen database.
*   **Frontend:** [Livewire 3](https://livewire.laravel.com/) - Untuk interaktivitas komponen reaktif berbasis PHP tanpa menulis kode JavaScript yang berat.
*   **Interaktivitas UI:** [Alpine.js](https://alpinejs.dev/) - Untuk manipulasi DOM ringan (seperti *dropdown, modal, toaster notification*).
*   **Styling:** [Tailwind CSS 3](https://tailwindcss.com/) - Memanfaatkan *Custom CSS Variables* (ex: `--color-tv-bg`, `--color-degen-bull`) untuk *theming* instan.
*   **Charting:** [Lightweight Charts](https://tradingview.github.io/lightweight-charts/) by TradingView.

---

## 🗄️ Struktur Database

Terdapat beberapa entitas (Tabel) inti di aplikasi ini:

*   `users`: Menyimpan data autentikasi, status Admin, dan saldo *Hype Coins* (`hype_coins`).
*   `markets`: Menyimpan data isu/pertanyaan, *pool liquidity* (Yes/No), status aktif/resolved, harga saat ini, dan rujukan sumber berita (`reference_url`).
*   `positions`: Menyimpan status kepemilikan saham seorang pengguna dalam suatu *market* tertentu.
*   `transactions`: Mencatat rekam jejak keluar-masuknya Hype Coins (Buy, Sell, Deposit, Reward Payout).
*   `market_price_histories`: Data *time-series* untuk merender grafik TradingView secara historis.
*   `chat_messages`: Rekam jejak percakapan Trollbox.
*   `reward_items`: Katalog *merchandise* yang bisa ditukar di Store.

---

## ⚖️ Kerangka Kepatuhan Hukum (Legal Compliance)

TarungIsu dirancang secara cermat untuk mematuhi regulasi ketat di Indonesia:

1.  **Bebas Perjudian (Sesuai Pasal 303 KUHP)**
    *   Platform ini diklasifikasikan sebagai **Casual Gaming / Arcade**, BUKAN platform judi online.
    *   Sistem bersifat satu arah (*One-Way Point System*): Hype Coins yang telah dibeli **TIDAK DAPAT** ditarik (*withdraw*), dicairkan, atau diuangkan kembali menjadi Rupiah.
    *   Insentif pemenang disalurkan melalui sistem *Reward Store* (penukaran poin menjadi hadiah barang).
2.  **Anti-Hoax & Kepatuhan UU ITE**
    *   Tidak ada isu yang bersifat opini liar. Setiap isu/pasar **wajib diparafrase menjadi kalimat tanya (Apakah...?)**.
    *   Setiap isu **wajib** mencantumkan "Sumber Berita Resmi" (Tautan langsung ke media massa terdaftar seperti Kompas, Detik, CNN). Ini memastikan platform beroperasi berdasarkan fakta dan peristiwa ril, bukan penyebaran kabar bohong/fitnah.
3.  **Yurisdiksi Keuangan Tertutup (Di Luar OJK / Bappebti)**
    *   Karena tidak memperdagangkan kontrak berjangka komoditas ril, sekuritas, atau aset kripto eksternal, platform ini beroperasi murni sebagai agregator opini publik yang digamifikasi.

*(Silakan baca dokumentasi lengkap di rute `/terms` yang terdapat di aplikasi).*

---

## 🚀 Instalasi & Setup Lokal

Ikuti langkah-langkah di bawah ini untuk menjalankan aplikasi di *local environment*:

### Prasyarat:
* PHP 8.2 atau lebih baru
* Composer 2.x
* Node.js 20.x & NPM
* MySQL / MariaDB / SQLite

### Langkah-langkah:

1.  **Kloning Repositori**
    ```bash
    git clone https://github.com/your-username/tarungisu.git
    cd tarungisu
    ```

2.  **Install Dependensi Backend & Frontend**
    ```bash
    composer install
    npm install
    ```

3.  **Konfigurasi Environment**
    Salin file environment default:
    ```bash
    cp .env.example .env
    ```
    Buka `.env`, pastikan kredensial database (contoh: SQLite atau MySQL) sudah sesuai.

4.  **Generate App Key**
    ```bash
    php artisan key:generate
    ```

5.  **Migrasi Database dan Data Awal (Seeding)**
    Sangat disarankan menjalankan *seed* untuk mengisi data isu-isu demo (terkait Politik/Demo), akun Admin, dan *dummy history* untuk merender grafik.
    ```bash
    php artisan migrate:fresh --seed
    ```

6.  **Compile Assets (Tailwind CSS)**
    ```bash
    npm run build
    # atau npm run dev untuk live-reloading saat development
    ```

7.  **Jalankan Server Lokal**
    ```bash
    php artisan serve
    ```
    Aplikasi dapat diakses di `http://localhost:8000`.

### Kredensial Admin Default
Jika *Seeder* dijalankan, Anda bisa masuk menggunakan:
*   **Email:** `admin@tarungisu.com`
*   **Password:** `password`

---

## 📁 Struktur Folder Penting

Bagi para kontributor, berikut adalah letak *file-file* inti aplikasi:
*   `app/Livewire/`: Seluruh kontroler komponen reaktif (Dashboard, TradingRoom, Profile, Store).
*   `app/Services/MarketService.php`: Layanan utama *backend* yang menangani logika rumit seperti *Buy, Sell, Resolusi, dan Kalkulasi Harga AMM*.
*   `resources/views/livewire/`: Semua kerangka UI *Blade* dan *Tailwind*.
*   `resources/css/app.css`: Definisi *CSS Custom Properties* untuk tema UI bergaya terminal.
*   `database/seeders/DatabaseSeeder.php`: Direktori tempat isu-isu awal (*Genesis Data*) dideskripsikan.

---

## 🗺️ Roadmap Pengembangan

*   [ ] Integrasi **Laravel Reverb** untuk WebSockets (Trollbox Real-time murni tanpa Polling).
*   [ ] Sistem **Copy Trade** untuk mengikuti pergerakan *Top Gainers*.
*   [ ] Halaman **Profile Publik** (`/u/{username}`) untuk membagikan rasio kemenangan (Win Rate).
*   [ ] Integrasi *Payment Gateway* (Midtrans/Xendit) untuk pembelian Hype Coins otomatis.
*   [ ] Implementasi sistem *Oracle* otomatis untuk memecahkan hasil resolusi pasar tanpa intervensi Admin (menggunakan API berita / AI).

---

## 📜 Lisensi & Atribusi

Proyek ini dibuat untuk tujuan *Proof of Concept* (PoC) mengenai gamifikasi opini publik yang mematuhi batasan regulasi Indonesia. Didistribusikan di bawah [MIT License](https://opensource.org/licenses/MIT).
