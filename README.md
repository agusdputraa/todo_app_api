# Todo App API

Proyek ini adalah **Backend API RESTful** untuk aplikasi Todo List yang dibangun menggunakan **Laravel**. Aplikasi ini menyediakan otentikasi yang aman dan operasi CRUD lengkap untuk mengelola tugas.

## 🚀 Fitur

-   **Otentikasi**: Registrasi Pengguna, Login, dan Logout yang aman menggunakan **Laravel Sanctum**.
-   **Operasi CRUD**: Membuat, Membaca, Memperbarui, dan Menghapus Todo.
-   **Pembaruan Parsial**: Mengubah status penyelesaian (toggle) atau memperbarui field tertentu.
-   **Penyaringan (Filtering)**: Menyaring todo berdasarkan status (`pending`, `completed`).
-   **Pengurutan (Sorting)**: Otomatis diurutkan berdasarkan tenggat waktu (due date) dan waktu pembuatan.
-   **Validasi Data**: Validasi yang kuat untuk semua input.

## 🛠️ Teknologi yang Digunakan

-   **Framework**: Laravel 12
-   **Bahasa**: PHP 8.2+
-   **Database**: MySQL
-   **Otentikasi**: Laravel Sanctum (Berbasis Token)

---

## ⚙️ Instalasi

Ikuti langkah-langkah berikut untuk menjalankan proyek ini secara lokal:

1.  **Clone Repositori**
    ```bash
    git clone https://github.com/usernameanda/todo-app.git
    cd todo-app
    ```

2.  **Instal Dependensi**
    ```bash
    composer install
    ```

3.  **Pengaturan Environment**
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4.  **Konfigurasi Database**
    Perbarui file `.env` Anda dengan kredensial database Anda:
    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=todo_app
    DB_USERNAME=root
    DB_PASSWORD=
    ```

5.  **Jalankan Migrasi**
    ```bash
    php artisan migrate
    ```

6.  **Jalankan Aplikasi**
    ```bash
    php artisan serve
    ```
    API akan dapat diakses di `http://localhost:8000`.

---

## 📚 Dokumentasi API

### 🔐 Otentikasi

#### 1. Registrasi (Register)
Membuat akun pengguna baru.
**POST** `/api/register`
![Register](public/POST%20Register.png)

#### 2. Masuk (Login)
Otentikasi dan mendapatkan token API.
**POST** `/api/login`
![Login](public/POST%20Login.png)

#### 3. Keluar (Logout)
Menghapus validitas token saat ini.
**POST** `/api/logout`
*(Memerlukan Token Bearer)*
![Logout](public/POST%20Logout.png)

---

### 📝 Manajemen Todo
*Semua endpoint Todo memerlukan Token Bearer yang valid.*

#### 1. Ambil Semua Todo
Mengambil daftar semua todo milik pengguna yang sedang login.
**GET** `/api/todos`
![Get All](public/GET%20All%20Todo.png)

#### 2. Filter Todo
Menyaring berdasarkan status (`pending` atau `completed`).
**GET** `/api/todos?status=pending`
![Filter Pending](public/GET%20Todo%20Pending.png)

**GET** `/api/todos?status=completed`
![Filter Completed](public/GET%20Todo%20Completed.png)

#### 3. Buat Todo Baru
Menambahkan tugas baru.
**POST** `/api/todos`
![Create](public/Create%20Todo.png)

#### 4. Detail Todo
Mengambil detail dari satu todo spesifik.
**GET** `/api/todos/{id}`
![Get Single](public/GET%20Single%20Todo.png)

#### 5. Perbarui Todo
Memperbarui detail todo. Gunakan `_method: PUT` jika mengirim via Form Data, atau gunakan Raw JSON.
**PUT** `/api/todos/{id}`
![Update](public/PUT%20Update%20Todo.png)

#### 6. Toggle Status
Cara cepat mengubah status todo antara selesai dan belum selesai.
**PATCH** `/api/todos/{id}/toggle`
![Toggle](public/PATCH%20Update%20Toggle%20Todo.png)

#### 7. Hapus Todo
Menghapus tugas secara permanen.
**DELETE** `/api/todos/{id}`
![Delete](public/DELETE%20Todo.png)
