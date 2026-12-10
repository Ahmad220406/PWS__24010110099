# Tugas 1 & 2 – REST API Wilayah (City dan District)

- **Nama**: [Ahamd Pahrezi]
- **NIM**: [24010110099]

## Perhitungan Nomor Provinsi

Nomor provinsi = (dua digit terakhir NIM mod 38) + 1

- 99 mod 38 = 23 (karena 38 × 2 = 76 dan 99 − 76 = 23)
- Nomor provinsi = 23 + 1 = **24 → Kalimantan Utara** (kode wilayah 65)

## Menjalankan Project

```
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

## Endpoint City (awalan `/api`, header `Accept: application/json`)

| Method | URL | Keterangan | Status |
|---|---|---|---|
| GET | /cities | Daftar kota, paginasi 10, urut code | 200 |
| GET | /provinces/{province}/cities | Daftar kota di satu provinsi | 200 / 404 |
| GET | /cities/{city} | Detail kota + province | 200 / 404 |
| POST | /cities | Tambah kota | 201 / 422 |
| PUT / PATCH | /cities/{city} | Ubah kota | 200 / 422 |
| DELETE | /cities/{city} | Hapus kota (soft delete) | 204 / 409 |

## Endpoint District

| Method | URL | Keterangan | Status |
|---|---|---|---|
| GET | /districts | Daftar kecamatan, paginasi 10, urut code | 200 |
| GET | /cities/{city}/districts | Daftar kecamatan di satu kota | 200 / 404 |
| GET | /districts/{district} | Detail kecamatan + city | 200 / 404 |
| POST | /districts | Tambah kecamatan | 201 / 422 |
| PUT / PATCH | /districts/{district} | Ubah kecamatan | 200 / 422 |
| DELETE | /districts/{district} | Hapus kecamatan (soft delete) | 204 |

Aturan hapus: Province yang masih punya City dan City yang masih punya District ditolak dengan status 409.


catatan : Di bagaian Tugas city saya commit langsung semua karena saya kira,commitnya bertahap seperti City di commit 1 kali dan District 1 kali
