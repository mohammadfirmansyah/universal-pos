# UniversalPOS - Point of Sales Application

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-563D7C?style=for-the-badge&logo=bootstrap&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-000000?style=for-the-badge&logo=mysql&logoColor=white)

UniversalPOS adalah aplikasi kasir modern yang responsif dan universal, dirancang untuk membantu pengelolaan bisnis Anda dengan efisien. Aplikasi ini dibangun dengan teknologi web terkini untuk memastikan performa yang cepat dan pengalaman pengguna yang optimal.

![Dashboard Screenshot](docs/dashboard.png)

## Fitur Unggulan

-   **Dynamic Search:** Pencarian produk yang cepat dan dinamis.
-   **Print Struk Thermal:** Dukungan cetak struk belanja langsung ke printer thermal.
-   **Share WhatsApp:** Kirim notifikasi transaksi langsung ke WhatsApp pelanggan.
-   **Laporan Harian:** Rekapitulasi transaksi dan pendapatan harian secara otomatis.
-   **Manajemen Stok:** Pantau ketersediaan barang dengan mudah.

## Tech Stack

-   **Backend:** Laravel 11
-   **Database:** MySQL
-   **Frontend:** Bootstrap 5, TomSelect, Chart.js

## Panduan Instalasi (Step-by-Step)

Ikuti langkah-langkah berikut untuk menjalankan aplikasi di lingkungan lokal Anda (Laragon/XAMPP):

1.  **Clone Repository**
    ```bash
    git clone https://github.com/username/universal-pos.git
    cd universal-pos
    ```

2.  **Install Dependencies**
    ```bash
    composer install
    npm install && npm run build
    ```

3.  **Setup Environment**
    Salin file konfigurasi `.env`.
    ```bash
    cp .env.example .env
    ```
    Sesuaikan konfigurasi database di file `.env` (DB_DATABASE, DB_USERNAME, DB_PASSWORD).

4.  **Generate Key**
    ```bash
    php artisan key:generate
    ```

5.  **Migrate & Seed Database**
    ```bash
    php artisan migrate --seed
    ```

6.  **Jalankan Aplikasi**
    Jika menggunakan Laragon, aplikasi biasanya sudah bisa diakses melalui `http://universal-pos.test`. Jika menggunakan `php artisan serve`, akses melalui `http://localhost:8000`.

## Default Login

Gunakan akun berikut untuk masuk pertama kali:

-   **Username:** `admin` or `admin@example.com`
-   **Password:** `password`

## Lisensi

[MIT](https://opensource.org/licenses/MIT)
