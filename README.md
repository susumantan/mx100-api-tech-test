# MX100 Technical Test

Techincal test menggunakan **Laravel 13** dan **PostgreSQL** database.

## 1. Database Schema

![Database ERD](ERD.png)

## 2. Panduan Instalasi

#### 0. Setup Database (Opsional)

Pada file `compose.yml` pada root direktori yang dapat digunakan untuk membuat database secara cepat menggunakan docker.

```bash
docker compose up -d
```

Namun apabila anda memiliki database sendiri, maka jangan lupa untuk memasukkan konfigurasi ke `.env` pada step nomor 3.

#### 1. Install dependencies

```bash
composer install
```

#### 2. Konfigurasi Environment

Salin file `.env.example` menjadi `.env` dan sesuaikan konfigurasi.

#### 3. App Key Generation

Gunakan command dibawah untuk mendapatkan App Key

```bash
php artisan key:generate
```

#### 4. Migrasi & Seed Data

```bash
php artisan migrate:fresh --seed
```

#### 5. Menjalankan Aplikasi

Gunakan command dibawah untuk mengaktifkan server lokal:

```bash
php artisan serve
```

## 3. Dokumentasi API

Seluruh endpoint didokumentasikan melalui Postman.

- **File Koleksi**: [mx100-api](mx100-API-Documentation.postman_collection.json)
