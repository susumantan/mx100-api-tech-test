# MX100 Technical Test

## 1. Database Schema
![Database ERD](ERD.png)

## 2. Panduan Instalasi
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

## 3. Dokumentasi API
Seluruh endpoint didokumentasikan melalui Postman.
- **File Koleksi**: [mx100-api](mx100-api.postman_collection.json)
