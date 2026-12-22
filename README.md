# Inventaris IT

Aplikasi web untuk mencatat perangkat IT (komputer, printer, router) dan riwayat perbaikannya.
Ini proyek latihan pribadi. Semua datanya fiktif.

![Dashboard dengan jumlah perangkat dan perbaikan terbaru](docs/dashboard.jpg)

![Daftar perangkat dengan pencarian dan filter](docs/perangkat.jpg)

## Teknologi

- **Frontend:** Vue 3 (Composition API), TypeScript, Pinia, Vue Router, Tailwind CSS
- **Backend:** Laravel 13, Sanctum, PostgreSQL

## Fitur

- Login dengan dua peran. Admin mengelola data perangkat, admin dan teknisi mencatat perbaikan.
- Pencarian dan filter perangkat yang tersimpan di URL.
- Ekspor daftar perangkat ke CSV sesuai filter yang aktif.
- Status perangkat berubah otomatis mengikuti perbaikannya.
- Dashboard: jumlah per status, perbaikan terbaru, dan perangkat yang paling sering rusak.

## Menjalankan di laptop

Perlu Docker dan Node.js.

```sh
cp backend/.env.example backend/.env
docker compose run --rm api composer install
docker compose run --rm api php artisan key:generate
docker compose up -d
docker compose exec api php artisan migrate --seed

cd frontend
npm install
npm run dev
```

Buka http://127.0.0.1:5173. Akun demo: `admin@contoh.test` dan `teknisi@contoh.test`,
password keduanya `password`. Akun ini hanya untuk pengembangan di laptop.

## Tes

```sh
docker compose exec api php artisan test
cd frontend && npm test
```
