# ZarGames (Laravel)

Toko game berlisensi berbasis **Laravel 11 + MySQL + Tailwind CSS**. Setiap key diverifikasi, dikirim instan, dan menjadi milik pengguna selamanya. Aplikasi menyediakan storefront, keranjang, checkout simulasi yang menerbitkan license key, koleksi pribadi, serta panel admin (CRUD game + statistik).

## Pembuat

- **Nama:** Ezar Rifaldi Ghozy
- **Kelas:** 07TPLP022

## Fitur

- Landing page (featured, deals, genre, new arrivals) dengan cover prosedural
- Katalog dengan filter genre/platform, pencarian, dan pengurutan
- Detail game, add to cart, buy now
- Keranjang berbasis session
- Checkout simulasi: membuat order `paid`, `order_items`, dan license key di tabel `library`
- Halaman koleksi dengan license key
- Autentikasi (login/register/logout) + role admin
- Panel admin: statistik, tambah/edit/hapus game
- Multi-bahasa EN/ID via session

## Stack

| Lapisan | Pilihan |
|---------|---------|
| Framework | Laravel 11 (PHP 8.2+) |
| Database | MySQL 8.x |
| Auth | Session guard bawaan Laravel |
| Frontend | Tailwind CSS (compiled) + GSAP |

## Kebutuhan

- PHP >= 8.2 dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`
- Composer 2
- MySQL 8.x (mis. via Laragon)

## Instalasi

```bash
# 1. Install dependency
composer install

# 2. Salin environment & generate key
cp .env.example .env
php artisan key:generate

# 3. Sesuaikan kredensial database di .env
#    DB_DATABASE=zargames_laravel
#    DB_USERNAME=root
#    DB_PASSWORD=

# 4. Buat database kosong (mis. via phpMyAdmin/Laragon)
#    CREATE DATABASE zargames_laravel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# 5. Jalankan migrasi + seeder
php artisan migrate --seed

# 6. Jalankan server lokal
php artisan serve
# atau akses via Laragon: http://localhost/zargames-laravel/public
```

Seeder akan membuat 12 game, satu akun admin, dan satu akun user demo.

## Akun Login Contoh

| Role | Email | Password |
|------|-------|----------|
| Admin | `admin@zargames.test` | `admin123` |
| User | `user@zargames.test` | `user1234` |

Admin dapat mengakses `/admin`. User dapat membeli game, melihat koleksi, dan menyalin license key di `/library`.

## Struktur Penting

```
app/
  Http/Controllers/       Home, Catalog, Game, Cart, Checkout, Library, Auth, Language
  Http/Controllers/Admin/ Dashboard, Game (CRUD)
  Http/Middleware/        EnsureAdmin
  Models/                 User, Game, Order, OrderItem, LibraryItem
  Support/helpers.php     rupiah(), cover_style(), cart_count()
database/
  migrations/             users, cache, jobs, games, orders, order_items, library
  seeders/                DatabaseSeeder, UserSeeder, GameSeeder
lang/
  en/app.php, id/app.php  i18n
resources/views/          Blade: layouts, partials, home, catalog, game, cart, checkout, library, auth, admin
routes/web.php
public/assets/            CSS, JS, fonts (hasil salin dari proyek asli)
```

## Database

Skema dibuat lewat **migrations** dan data awal lewat **seeders**, sehingga cukup:

```bash
php artisan migrate --seed
```

Jika perlu reset:

```bash
php artisan migrate:fresh --seed
```

## Catatan

- `vendor/` dan `.env` sengaja tidak disertakan.
- Checkout bersifat simulasi; tidak ada pembayaran nyata yang diproses.
- Asset statis disalin dari proyek asli ke `public/assets/`. Jika ingin membangun ulang Tailwind, gunakan `tools/tailwindcss.exe` dari proyek asli dengan `assets/css/input.css`.
