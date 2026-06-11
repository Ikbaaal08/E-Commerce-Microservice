# Obsidian E-Commerce Microservices (Laravel 12)

Proyek E-Commerce berbasis arsitektur **Microservices** menggunakan **Laravel 12** untuk pemenuhan mata kuliah **Sistem Data Terdistribusi**. Sistem ini mendemonstrasikan pemisahan database terisolasi (*Database-per-Service*), otentikasi terpusat (JWT), orkestrasi transaksi lintas-layanan sinkronus via HTTP REST API, serta implementasi *thread-safe stock management*.

---

## 1. Project Overview

Proyek ini bertujuan untuk mensimulasikan sistem e-commerce skala produksi dengan memecah fungsionalitas monolitik menjadi empat layanan kecil terdistribusi yang berdiri sendiri (*independent services*). Setiap layanan memiliki tanggung jawab spesifik dan mengelola databasenya sendiri secara mandiri.

**Tujuan Penerapan Arsitektur Microservices:**
*   **Decoupling Database**: Menghindari titik kegagalan tunggal (*single point of failure*) pada database bersama serta menghilangkan ketergantungan erat (*tight coupling*) pada skema tabel antar modul.
*   **Scale Independently**: Setiap layanan dapat ditingkatkan kapasitasnya (*scaled*) secara independen berdasarkan beban komputasinya masing-masing (misal: Cart Service menggunakan caching cepat, sementara Order Service memprioritaskan konsistensi transaksi).
*   **Fault Tolerance**: Jika salah satu layanan mengalami gangguan (misal: Cart Service mati), pengguna tetap dapat menjelajah katalog produk di Product Service.

---

## 2. System Architecture

Berikut adalah bagan alur arsitektur komunikasi sinkronus antarlayanan berbasis REST API:

```
                       +-----------------------------+
                       |       Client / Browser      |
                       +-----------------------------+
                                      |
                                      | HTTP Requests (Port 8004 / Web UI)
                                      v
       +--------------------------------------------------------------+
       |                  Web Portal (Product Service)                |
       +--------------------------------------------------------------+
         /            |                     |                     \
    (Port 8001)  (Port 8004)           (Port 8002)           (Port 8003)
        /             |                     |                     \
       v              v                     v                      v
+------------+  +------------+        +------------+        +------------+
|    Auth    |  |  Product   |        |    Cart    |        |   Order    |
|  Service   |  |  Service   |        |  Service   |        |  Service   |
+------------+  +------------+        +------------+        +------------+
      |               |                     |                     |
      v               v                     v                     v
  [auth_db]     [product_db]            [cart_db]             [order_db]
      ^               ^                     ^                     |
      |               |                     |                     |
      |               +-- HTTP Stock Check -+                     |
      |               |                                           |
      |               +-- HTTP Stock Reduce ----------------------+
      |               |                                           |
      +-- JWT Verify -+-------------------- JWT Verify -----------+
      |                                                           |
      +------------------------------------ HTTP Get & Clear Cart +
```

---

## 3. Services

Sistem ini terdiri atas empat layanan berikut:

| Nama Service | Port | Database | Tanggung Jawab |
| :--- | :---: | :---: | :--- |
| **Auth Service** | `8001` | `auth_db` | Registrasi pengguna, login, penanganan dan pengeluaran token JWT, serta verifikasi token internal. |
| **Product Service**| `8004` | `product_db` | Manajemen katalog produk, pengelolaan kategori, pencarian produk, serta pengurangan stok *thread-safe*. |
| **Cart Service** | `8002` | `cart_db` | Manajemen keranjang belanja pengguna, validasi status barang, dan kuantitas produk ke katalog. |
| **Order Service** | `8003` | `order_db` | Orkestrasi alur checkout pembelian, pembuatan invoice, dan perekaman riwayat transaksi. |

---

## 4. Database Per Service

Sesuai kaidah sistem terdistribusi, **tidak ada join tabel fisik lintas database**. Semua asosiasi relasi diselesaikan secara logis di level aplikasi menggunakan identitas ID yang unik.

| Database | Tabel Utama | Kolom Kunci / Relasi Logis |
| :--- | :--- | :--- |
| **`auth_db`** | `users` | `id` (PK), `email` (Unique) |
| **`product_db`**| `products`<br>`categories` | `products.id` (PK), `products.category_id` (FK ke `categories.id`) |
| **`cart_db`** | `cart_items` | `id` (PK), `user_id` (Logical FK to `auth_db.users.id`), `product_id` (Logical FK to `product_db.products.id`) |
| **`order_db`**| `orders`<br>`order_items` | `orders.id` (PK), `orders.user_id` (Logical FK), `order_items.order_id` (FK), `order_items.product_id` (Logical FK), `order_items.price` & `product_name` (Snapshot data) |

---

## 5. API Endpoints

### Auth Service (Port: 8001)
*   `POST /api/register` - Pendaftaran user baru (Public).
*   `POST /api/login` - Autentikasi user & generate JWT token (Public).
*   `POST /api/logout` - Hapus/invalida token JWT aktif (Protected).
*   `GET /api/me` - Menampilkan profil user saat ini (Protected).
*   `POST /api/verify` - Verifikasi validitas token (Internal).

### Product Service (Port: 8004)
*   `GET /api/products` - List katalog produk dengan filter dan search (Public).
*   `GET /api/products/{id}` - Detail produk (Public).
*   `POST /api/products` - Menambah produk baru (Admin).
*   `PUT /api/products/{id}` - Mengupdate data produk (Admin).
*   `DELETE /api/products/{id}` - Menghapus produk (Admin).
*   `POST /api/categories` - Menambah kategori baru (Admin).
*   `POST /api/products/validate-stock` - Mengurangi stok produk massal secara aman (Internal).

### Cart Service (Port: 8002)
*   `GET /api/cart` - Mengambil seluruh item keranjang belanja user aktif (Protected).
*   `POST /api/cart` - Menambah produk baru / kuantitas ke keranjang (Protected).
*   `PUT /api/cart/{productId}` - Mengupdate kuantitas belanjaan (Protected).
*   `DELETE /api/cart/{productId}` - Menghapus produk dari keranjang (Protected).
*   `DELETE /api/cart` - Mengosongkan keranjang belanja user (Protected / Internal).

### Order Service (Port: 8003)
*   `GET /api/orders` - Mengambil riwayat transaksi user aktif (Protected).
*   `GET /api/orders/{id}` - Melihat detail invoice pesanan tertentu (Protected).
*   `POST /api/orders` - Melakukan checkout pembelian (Protected).

---

## 6. Technology Stack

*   **Core Framework**: Laravel 12
*   **Database Management**: MySQL / MariaDB (Database-per-Service)
*   **Frontend Templating**: Laravel Blade
*   **Styling (CSS)**: Tailwind CSS (Premium Dark Mode & Glassmorphism)
*   **Client Interactivity**: Alpine.js (State management keranjang & navigasi)
*   **Otentikasi**: JWT (JSON Web Token via `tymon/jwt-auth`)
*   **Komunikasi**: HTTP Client (Guzzle HTTP Wrapper)

---

## 7. Cara Menjalankan Proyek

Pastikan Anda telah menginstal **PHP >= 8.3**, **Composer**, **Node.js**, dan server **MySQL** di lokal komputer Anda.

### Langkah 1: Clone Proyek
```bash
git clone <repository-url> E-Commerce
cd E-Commerce
```

### Langkah 2: Setup Database MySQL
Buka MySQL CLI atau PhpMyAdmin Anda, lalu buat empat database terpisah:
```sql
CREATE DATABASE auth_db;
CREATE DATABASE product_db;
CREATE DATABASE cart_db;
CREATE DATABASE order_db;
```

### Langkah 3: Konfigurasi .env & Install Dependencies di Setiap Service

Buka terminal terpisah untuk masing-masing folder service, lalu jalankan perintah berikut:

#### **A. Konfigurasi Auth Service (Port 8001)**
```bash
cd auth-service
copy .env.example .env
# Sesuaikan koneksi DB_DATABASE=auth_db di file .env Anda
composer install
php artisan key:generate
php artisan jwt:secret --force
php artisan migrate
```

#### **B. Konfigurasi Product Service (Port 8004)**
```bash
cd ../product-service
copy .env.example .env
# Sesuaikan koneksi DB_DATABASE=product_db di file .env Anda
composer install
php artisan key:generate
php artisan migrate
```

#### **C. Konfigurasi Cart Service (Port 8002)**
```bash
cd ../cart-service
copy .env.example .env
# Sesuaikan koneksi DB_DATABASE=cart_db di file .env Anda
composer install
php artisan key:generate
php artisan migrate
```

#### **D. Konfigurasi Order Service (Port 8003)**
```bash
cd ../order-service
copy .env.example .env
# Sesuaikan koneksi DB_DATABASE=order_db di file .env Anda
composer install
php artisan key:generate
php artisan migrate
```

### Langkah 4: Menjalankan Seluruh Service

Jalankan perintah serve pada setiap terminal service dengan port yang ditentukan:

*   **Terminal Auth Service**:
    ```bash
    cd auth-service && php artisan serve --port=8001
    ```
*   **Terminal Cart Service**:
    ```bash
    cd cart-service && php artisan serve --port=8002
    ```
*   **Terminal Order Service**:
    ```bash
    cd order-service && php artisan serve --port=8003
    ```
*   **Terminal Product Service**:
    ```bash
    cd product-service && php artisan serve --port=8004
    ```

Buka browser Anda dan akses **`http://localhost:8004/`** untuk mengakses antarmuka portal e-commerce premium Obsidian.

---

## 8. Distributed System Concept

Proyek ini menerapkan konsep fundamental sistem terdistribusi:

1.  **Database Per Service**: Setiap service memiliki kontrol penuh atas skema databasenya sendiri. Keuntungannya adalah mengurangi ketergantungan skema data. Jika `product_db` mengubah tipe data kolom deskripsi, layanan `order_service` tidak akan terkena dampak (*no migration deadlock*).
2.  **REST API Communication**: Komunikasi sinkron terjadi secara teratur menggunakan REST API lewat protokol HTTP. Penggunaan API memastikan interaksi antarlayanan memiliki kontrak data yang jelas berbasis JSON.
3.  **Loose Coupling**: Setiap layanan tidak mengetahui secara detail fungsionalitas internal layanan lainnya, mereka hanya peduli terhadap input dan output API. Ini mempermudah maintenance program secara mandiri.
4.  **Independent Deployment**: Karena berjalan pada port yang berbeda dan memiliki modul tersendiri, setiap service dapat di-deploy ke server/container (misal: Docker & Kubernetes) yang terpisah tanpa harus mematikan service lain.

---

## 9. Checkout Flow

Berikut adalah alur komunikasi sekuensial sinkron saat proses Checkout terjadi:

```
User            Order Service         Cart Service         Product Service        Order Database
 |                    |                    |                      |                      |
 |--- POST /orders -->|                    |                      |                      |
 |    (Checkout)      |                    |                      |                      |
 |                    |--- GET /cart ----->|                      |                      |
 |                    |    (Fetch items)   |                      |                      |
 |                    |<-- HTTP 200 -------|                      |                      |
 |                    |    (Cart details)  |                      |                      |
 |                    |                    |                      |                      |
 |                    |---------------------- GET /products/{id} >|                      |
 |                    |                       (Fetch stock & info)|                      |
 |                    |<--------------------- HTTP 200 -----------|                      |
 |                    |                       (Validate stock)    |                      |
 |                    |                    |                      |                      |
 |                    |--- (Start Transaction) ----------------------------------------->|
 |                    |                                                                  |
 |                    |--- Save Order & Items ------------------------------------------>|
 |                    |                                                                  |
 |                    |---------------------- POST /products/validate-stock ------------>|
 |                    |                       (Bulk reduce stock)                        |
 |                    |<--------------------- HTTP 200 (Reduced) -----------------------|
 |                    |                    |                      |                      |
 |                    |--- DELETE /cart -->|                      |                      |
 |                    |    (Clear cart)    |                      |                      |
 |                    |<-- HTTP 200 -------|                      |                      |
 |                    |                    |                      |                      |
 |                    |--- (Commit Transaction) ---------------------------------------->|
 |                    |                    |                      |                      |
 |<-- 201 Created ----|                    |                      |                      |
 |    (Invoice)       |                    |                      |                      |
```

---

## 10. Screenshots Section

Sediakan screenshot visual dari Obsidian Store di bawah ini setelah Anda menjalankan proyek secara lokal:

### A. Landing Page & Hero Section
*Masukkan screenshot beranda toko Anda di sini (mockup/image)*
`[Placeholder: Screenshot Home / Hero Section]`

### B. Katalog Produk & Filter
*Masukkan screenshot halaman list katalog produk Anda di sini*
`[Placeholder: Screenshot Katalog Produk]`

### C. Slide-out Cart Panel & Checkout
*Masukkan screenshot panel keranjang belanja dan form checkout di sini*
`[Placeholder: Screenshot Checkout & Cart]`

### D. Riwayat Transaksi & Invoice
*Masukkan screenshot invoice belanjaan di sini*
`[Placeholder: Screenshot Invoice Transaksi]`

---

## 11. Future Development

Beberapa ide pengembangan lanjutan untuk mendukung fungsionalitas sistem terdistribusi yang lebih kompleks:
1.  **Asynchronous Messaging (RabbitMQ / Apache Kafka)**: Mengubah alur pengurangan stok dan pengosongan keranjang belanja dari sinkron HTTP menjadi asinkron berbasis event (*Event-Driven Architecture*). Hal ini berguna untuk meningkatkan performa checkout saat *flash sale*.
2.  **API Gateway (Kong / Ocelot)**: Menerapkan gerbang API tunggal agar client tidak perlu mengakses port service yang berbeda secara langsung.
3.  **Distributed Tracing (Jaeger / Zipkin)**: Melacak jejak request HTTP antar microservice untuk mempermudah pencarian bug/bottleneck latensi pada jaringan terdistribusi.
