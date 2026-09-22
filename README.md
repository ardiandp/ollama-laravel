# ABC Local AI Assistant

Chatbot AI lokal untuk **Toko ABC** yang menjawab pertanyaan seputar produk, harga, stok, dan artikel menggunakan pengetahuan yang tersimpan di database.

Dibangun dengan **Laravel 13 + MySQL + Ollama + Qwen2.5:1.5b**. Retrieval pengetahuan menggunakan pencarian kata kunci MySQL (bukan vector/semantic search).

## Fitur

- Chat UI di halaman `/chat` dan **widget chat** di pojok kanan bawah halaman depan `/` (Blade + vanilla JavaScript + Fetch API)
- Halaman depan `/`: menampilkan produk & artikel terbaru, lengkap dengan halaman `/produk` dan `/artikel` (pagination)
- Endpoint API `POST /api/chat` dengan validasi input
- Pencarian pengetahuan otomatis (Products & Articles) sebelum dipanggil ke LLM
- Sistem prompt yang melarang model mengarang harga/stok/spesifikasi produk
- Riwayat chat tersimpan di database (`chat_histories`)
- `session_id` disimpan di `localStorage` dan dipakai ulang
- Health check Ollama: `GET /api/health/ollama`
- Panel admin `/admin`: CRUD Produk, CRUD Artikel, viewer riwayat chat, dashboard status Ollama, dengan login sederhana (session)
- Penanganan error aman: 422 (validasi), 503 (AI service tidak tersedia), 500 (error server)

## Teknologi & Versi

| Komponen | Versi / Konfigurasi |
|---|---|
| PHP | 8.3+ (direkomendasikan 8.3.x, wajib ada ekstensi `pdo_mysql` dan `pdo_sqlite`) |
| Laravel Framework | ^13.17 |
| Database | MySQL 8 |
| LLM Runtime | Ollama |
| Model | `qwen2.5:1.5b` |
| UI | Blade + vanilla JavaScript (tanpa React/Vue/Inertia) |

> **Penting:** Untuk menjalankan test (yang memakai SQLite in-memory), gunakan PHP yang punya ekstensi `pdo_sqlite`. Misalnya di Laragon: `C:\laragon\bin\php\8.3.28\php.exe artisan test`.

## Prasyarat

- [PHP](https://php.net) `8.3+` dengan ekstensi `pdo_mysql` (dan `pdo_sqlite` untuk test)
- [Composer](https://getcomposer.org) 2.x
- [MySQL](https://www.mysql.com) 8.x (misal via Laragon/XAMPP)
- [Ollama](https://ollama.com/download)

## Instalasi

```sh
# 1. Clone / salin project lalu masuk ke direktori project
cd ollama-laravel

# 2. Install dependency
composer install

# 3. Buat file .env dari contoh
cp .env.example .env

# 4. Generate application key
php artisan key:generate

# 5. Sesuaikan konfigurasi di .env
#    DB_CONNECTION=mysql
#    DB_HOST=127.0.0.1
#    DB_PORT=3306
#    DB_DATABASE=ollama_laravel
#    DB_USERNAME=root
#    DB_PASSWORD=

# 6. Jalankan migration + seeder (buat MySQL database terlebih dahulu jika perlu)
php artisan migrate:fresh --seed
```

### Instalasi Ollama & Model

```sh
# Install Ollama terlebih dahulu dari https://ollama.com/download
# lalu pastikan server Ollama berjalan (default http://127.0.0.1:11434)

ollama --version        # cek instalasi
ollama pull qwen2.5:1.5b
ollama list             # pastikan model tersedia
ollama run qwen2.5:1.5b # uji coba manual
```

## Konfigurasi Lingkungan

Tambahkan/isi di `.env`:

```env
APP_NAME=ABC Local AI Assistant

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ollama_laravel
DB_USERNAME=root
DB_PASSWORD=

OLLAMA_URL=http://127.0.0.1:11434
OLLAMA_MODEL=qwen2.5:1.5b
OLLAMA_TIMEOUT=120
```

Nilai Ollama juga bisa diubah di `config/services.php` (bagian `ollama`). Jangan hard-code URL/model di controller.

## Menjalankan Aplikasi

```sh
php artisan serve
```

Buka http://127.0.0.1:8000/ di browser.

## Halaman Depan

`/` adalah halaman landing Toko ABC:

- **Produk Unggulan** (maks 8 produk aktif terbaru) dan **Artikel Terbaru** (maks 3 artikel) sebagai card
- Tombol **Lihat Semua** menuju halaman lengkap:
  - `/produk` — daftar semua produk aktif (12 per halaman)
  - `/artikel` — daftar semua artikel published (12 per halaman)
- **Widget chat** di pojok kanan bawah (partial `resources/views/chat/_widget.blade.php`):
  - Tombol **Chat** untuk buka/tutup panel (show/hide)
  - Saat dibuka, munculkan sapaan *"Halo! Selamat datang di Toko ABC. Ada yang bisa kami bantu?"*
  - Pengunjung bisa langsung bertanya ke AI memakai endpoint `/api/chat` yang sama dengan halaman `/chat` (riwayat tetep tersimpan di `chat_histories`)
- Halaman `/chat` (full-screen) tetap tersedia untuk mode layar penuh

## Panel Admin

Akses panel admin untuk mengelola data yang dipakai oleh AI.

### Login

Buka http://127.0.0.1:8000/admin/login

Kredensial default (user yang dibuat oleh `DatabaseSeeder`):

- Email: `test@example.com`
- Password: `password`

Buat/isi user login lewat seeder atau tabel `users` (password di-hash otomatis oleh cast `hashed` pada model `User`).

### Halaman

| Halaman | URL |
|---|---|
| Dashboard (statistik + status Ollama) | `/admin` |
| Index Produk | `/admin/products` |
| Tambah Produk | `/admin/products/create` |
| Edit Produk | `/admin/products/{id}/edit` |
| Index Artikel | `/admin/articles` |
| Tambah Artikel | `/admin/articles/create` |
| Edit Artikel | `/admin/articles/{id}/edit` |
| Riwayat Chat | `/admin/chat-histories` |
| Detail Riwayat Chat | `/admin/chat-histories/{session_id}` |

Fitur admin:

- **Produk** dan **Artikel**: tambah, lihat, ubah, hapus, pencarian, `slug` dibuat otomatis dan dijamin unik, status aktif/published via checkbox. Gunakan middleware `auth` — semua halaman di bawah `/admin` mengharuskan login.
- **Riwayat Chat**: daftar sesi (session_id, pesan terakhir, jumlah pesan, waktu), lihat detail lengkap (pesan user/assistant, konteks yang dikirim ke AI, model, response time), dan hapus per sesi.

## API

### `POST /api/chat`

Request:

```json
{
  "message": "Apakah ada laptop ASUS di bawah 10 juta?",
  "session_id": "opsional-uuid"
}
```

Validasi:
- `message`: wajib, string, min 2, max 2000 karakter
- `session_id`: opsional, string, max 100 karakter

Jika `session_id` tidak dikirim, server membuat UUID baru dan mengembalikannya.

Respons sukses (200):

```json
{
  "success": true,
  "session_id": "uuid",
  "answer": "Ya. ASUS Vivobook 15 tersedia dengan harga Rp8.500.000 dan stok 10 unit.",
  "response_time_ms": 1500
}
```

Error:
- `422` — validasi gagal
- `503` — AI service (Ollama) tidak tersedia atau model tidak ditemukan
- `500` — error server tak terduga

### `GET /api/health/ollama`

```json
{ "success": true, "ollama": true, "model": "qwen2.5:1.5b" }
```

## Menjalankan Test

```sh
php artisan test
```

Skema database untuk test memakai SQLite in-memory (diatur di `phpunit.xml`).

> Gunakan PHP dengan `pdo_sqlite`. Contoh Laragon:
> `C:\laragon\bin\php\8.3.28\php.exe artisan test`

Coverage test (43 test):
- Model Product, Article, ChatHistory bisa dibuat
- `POST /api/chat` menolak message kosong / terlalu pendek (422)
- OllamaService bisa di-fake dengan `Http::fake`
- KnowledgeSearchService menemukan produk/artikel, mengabaikan produk non-aktif & artikel unpublished
- Chat sukses menyimpan ChatHistory
- Gagal koneksi Ollama → HTTP 503
- Halaman `/chat` tampil
- Halaman depan: `/` menampilkan produk/artikel aktif-published + sapaan widget chat, empty state, `/produk`, `/artikel`
- Auth admin: redirect saat belum login, login sukses/gagal, logout
- CRUD produk & artikel (list, create, update, delete, validasi, slug unik)
- Riwayat chat: index, detail, delete, 404

## Struktur Project

```
app/
├── Http/Controllers/
│   ├── ChatController.php
│   ├── HomeController.php          # halaman depan /, /produk, /artikel
│   └── Admin/
│       ├── AuthController.php
│       ├── DashboardController.php
│       ├── ProductController.php
│       ├── ArticleController.php
│       └── ChatHistoryController.php
├── Http/Requests/Admin/       # Store/Update Product & Article
├── Models/
│   ├── Product.php
│   ├── Article.php
│   └── ChatHistory.php
├── Services/
│   ├── OllamaService.php
│   └── KnowledgeSearchService.php
└── Exceptions/
    └── OllamaUnavailableException.php

config/services.php            # konfigurasi ollama (baca dari .env)
database/migrations/           # tabel products, articles, chat_histories
database/seeders/              # ProductSeeder, ArticleSeeder, DatabaseSeeder
resources/views/chat/          # index.blade.php (UI full-screen) + _widget.blade.php (widget pojok kanan bawah)
resources/views/home/          # index.blade.php (landing), products.blade.php, articles.blade.php, _styles.blade.php
resources/views/partials/      # pagination.blade.php (dipakai admin & halaman publik)
resources/views/admin/         # login, layout, dashboard, products/, articles/, chat-histories/
routes/api.php                 # POST /api/chat, GET /api/health/ollama
routes/web.php                 # GET /, /produk, /artikel, /chat + rute admin (login, dashboard, CRUD, riwayat)
```

Pemisahan tanggung jawab:
- `ChatController` → orkestrasi chat
- `KnowledgeSearchService` → pencarian database (tidak memanggil Ollama)
- `OllamaService` → komunikasi HTTP ke Ollama (tidak query database)
- `App\Http\Controllers\Admin\*` → manajemen data & riwayat (dilindungi `middleware('auth')`)

## Code Style

```sh
# Periksa penulisan kode dengan Laravel Pint
php vendor/bin/pint --test

# Perbaiki otomatis
php vendor/bin/pint
```

## Roadmap (belum diimplementasikan)

- **Fase 2:** Conversation memory (dari `chat_histories`)
- **Fase 3:** Streaming response (SSE)
- **Fase 4:** Semantic RAG (embeddings + vector database)
- ~~**Fase 5:** Admin dashboard (CRUD produk/artikel, viewer riwayat)~~ — sudah diimplementasikan
- **Fase 6:** Authentication & admin role (mis. role-based access / multi-user admin)
- **Fase 7:** Production hardening (rate limiting, queue, monitoring)

## Catatan Keamanan

- Ollama hanya bind ke localhost; jangan expose port 11434 ke publik
- Jangan commit `.env`; rahasia hanya di `.env`
- Endpoint chat memvalidasi input (maks 2000 karakter)
- Error internal tidak ditampilkan ke browser; dicatat di log server

## Lisensi

Proyek ini open-source, menggunakan [MIT license](https://opensource.org/licenses/MIT).