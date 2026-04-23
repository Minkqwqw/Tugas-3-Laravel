# Tugas 3 Laravel - REST API

Tugas ini berfokus pada migrasi aplikasi Laravel dari Web-based (dengan View/Blade) menjadi REST API. Seluruh routing telah dipindahkan ke `routes/api.php` dan output data disajikan dalam format JSON.

## Fitur Utama
- **REST API Books**: Menampilkan daftar buku beserta relasi author-nya.
- **REST API Authors**: Menampilkan daftar seluruh penulis.
- **JSON Response**: Menggunakan format response standard API.
- **No Views**: Menghapus file view untuk fokus pada pengembangan backend.

## Persiapan
1. Clone repository ini.
2. Jalankan `composer install`.
3. Lakukan konfigurasi `.env` dan jalankan `php artisan migrate --seed`.
4. Jalankan server dengan `php artisan serve`.

## Dokumentasi API & Testing (Postman)

### 1. Get All Books
- **Endpoint**: `GET /api/books`
- **Deskripsi**: Mengambil semua data buku.
- **Preview 200 OK**:
![Preview Books](img/books.png)

### 2. Get All Authors
- **Endpoint**: `GET /api/authors`
- **Deskripsi**: Mengambil semua data penulis.
- **Preview 200 OK**:
![Preview Authors](img/authors.png)

## Struktur Folder Penting
- `app/Http/Controllers/BookController.php`: Logic API untuk Buku.
- `app/Http/Controllers/AuthorController.php`: Logic API untuk Author.
- `routes/api.php`: Definisi endpoint API.