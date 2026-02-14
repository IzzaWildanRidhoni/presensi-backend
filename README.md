# SISTEM PRESENSI KARYAWAN - BACKEND LARAVEL

Backend untuk aplikasi presensi karyawan dengan fitur:
- Manajemen Karyawan (CRUD)
- Laporan Presensi
- Pengaturan Geofencing (lokasi kantor)
- API untuk Mobile App (Check In/Out dengan GPS & Foto)

## INSTALASI

### 1. Clone atau Download Project
```bash
cd presensi-backend
```

### 2. Install Dependencies
```bash
composer install
```

### 3. Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Konfigurasi Database
Edit file `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=presensi_db
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Buat Database
Buat database baru dengan nama `presensi_db` di MySQL/phpMyAdmin

### 6. Jalankan Migration & Seeder
```bash
php artisan migrate
php artisan db:seed
```

### 7. Buat Storage Link (untuk upload foto)
```bash
php artisan storage:link
```

### 8. Buat Admin Filament
```bash
php artisan make:filament-user
```
Masukkan:
- Name: Admin
- Email: admin@example.com
- Password: password (terserah Anda)

### 9. Jalankan Server
```bash
php artisan serve
```

## AKSES APLIKASI

### Admin Panel (Filament)
- URL: http://localhost:8000/admin
- Login dengan user yang dibuat di step 8

### API Endpoint
Base URL: http://localhost:8000/api

## DATA DUMMY

Setelah running seeder, tersedia:

### Karyawan:
1. **John Doe**
   - Email: john@example.com
   - Password: password
   - NIP: EMP001

2. **Jane Smith**
   - Email: jane@example.com
   - Password: password
   - NIP: EMP002

3. **Bob Wilson**
   - Email: bob@example.com
   - Password: password
   - NIP: EMP003

### Lokasi Kantor:
- Nama: Kantor Pusat Jakarta
- Latitude: -6.200000
- Longitude: 106.816666
- Radius: 100 meter

## API DOCUMENTATION

### 1. Login
**Endpoint:** `POST /api/login`

**Request:**
```json
{
  "email": "john@example.com",
  "password": "password"
}
```

**Response:**
```json
{
  "message": "Login berhasil",
  "token": "1|xxxxxxxxxxxxx",
  "employee": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "nip": "EMP001",
    "position": "Staff IT",
    "department": "IT",
    "photo": null
  }
}
```

### 2. Get Profile
**Endpoint:** `GET /api/profile`

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
  "employee": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "nip": "EMP001",
    "position": "Staff IT",
    "department": "IT",
    "phone": "081234567890",
    "photo": null
  }
}
```

### 3. Get Office Location
**Endpoint:** `GET /api/office-location`

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
  "office_location": {
    "id": 1,
    "name": "Kantor Pusat Jakarta",
    "latitude": -6.2,
    "longitude": 106.816666,
    "radius": 100,
    "work_start_time": "08:00:00",
    "work_end_time": "17:00:00"
  }
}
```

### 4. Check In (Absen Masuk)
**Endpoint:** `POST /api/check-in`

**Headers:**
```
Authorization: Bearer {token}
Content-Type: multipart/form-data
```

**Request (Form Data):**
- latitude: -6.200050 (double)
- longitude: 106.816700 (double)
- photo: [file] (image/jpeg, max 2MB)

**Response:**
```json
{
  "message": "Check in berhasil",
  "attendance": {
    "id": 1,
    "date": "2025-02-14",
    "check_in": "2025-02-14 08:15:00",
    "status": "hadir",
    "distance": "15.5 meter"
  }
}
```

### 5. Check Out (Absen Pulang)
**Endpoint:** `POST /api/check-out`

**Headers:**
```
Authorization: Bearer {token}
Content-Type: multipart/form-data
```

**Request (Form Data):**
- latitude: -6.200050 (double)
- longitude: 106.816700 (double)
- photo: [file] (image/jpeg, max 2MB)

**Response:**
```json
{
  "message": "Check out berhasil",
  "attendance": {
    "id": 1,
    "date": "2025-02-14",
    "check_in": "2025-02-14 08:15:00",
    "check_out": "2025-02-14 17:05:00",
    "status": "hadir",
    "distance": "18.2 meter"
  }
}
```

### 6. Get Today Status
**Endpoint:** `GET /api/attendance/today`

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
  "has_checked_in": true,
  "has_checked_out": false,
  "attendance": {
    "check_in": "08:15:00",
    "check_out": null,
    "status": "hadir"
  },
  "office_hours": {
    "work_start_time": "08:00:00",
    "work_end_time": "17:00:00"
  }
}
```

### 7. Get Attendance History
**Endpoint:** `GET /api/attendance/history`

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
  "attendances": [
    {
      "id": 1,
      "date": "2025-02-14",
      "check_in": "08:15:00",
      "check_out": "17:05:00",
      "status": "hadir",
      "check_in_photo": "http://localhost:8000/storage/attendance-photos/xxx.jpg",
      "check_out_photo": "http://localhost:8000/storage/attendance-photos/yyy.jpg"
    }
  ]
}
```

### 8. Logout
**Endpoint:** `POST /api/logout`

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
  "message": "Logout berhasil"
}
```

## FITUR ADMIN PANEL

### 1. Manajemen Karyawan
- Tambah, Edit, Hapus karyawan
- Upload foto karyawan
- Set status aktif/non-aktif
- Filter berdasarkan status

### 2. Laporan Presensi
- Lihat semua data presensi
- Filter berdasarkan karyawan
- Filter berdasarkan tanggal
- Filter berdasarkan status (hadir/telat/izin/sakit/alpha)
- Lihat foto check in/out
- Lihat koordinat GPS

### 3. Pengaturan Lokasi Kantor
- Tambah multiple lokasi kantor
- Set koordinat GPS & radius
- Set jam kerja
- Aktifkan/nonaktifkan lokasi

## CARA KERJA GEOFENCING

1. Karyawan melakukan check in/out dari mobile app
2. App mengirim koordinat GPS ke API
3. Backend menghitung jarak antara koordinat karyawan dengan koordinat kantor
4. Jika jarak > radius yang ditentukan, absen ditolak
5. Jika jarak <= radius, absen berhasil

**Formula Jarak:**
Menggunakan Haversine Formula untuk menghitung jarak antara 2 titik koordinat GPS.

## TESTING API

Gunakan tools seperti:
- **Postman**: Import collection
- **Thunder Client**: VS Code extension
- **Insomnia**: REST client

Contoh test di Postman:
1. Login dulu → dapatkan token
2. Copy token ke Header Authorization
3. Test endpoint lainnya

## STRUKTUR FILE PROJECT

```
app/
├── Http/Controllers/Api/
│   ├── AuthController.php       # API Login/Logout/Profile
│   └── AttendanceController.php # API Presensi
├── Filament/Resources/
│   ├── EmployeeResource.php     # Admin CRUD Karyawan
│   ├── AttendanceResource.php   # Admin Laporan Presensi
│   └── OfficeLocationResource.php # Admin Setting Lokasi
└── Models/
    ├── Employee.php
    ├── Attendance.php
    └── OfficeLocation.php

database/
└── migrations/
    ├── create_employees_table.php
    ├── create_attendances_table.php
    └── create_office_locations_table.php

routes/
└── api.php                       # API Routes
```

## TIPS DEVELOPMENT

### Update Koordinat Kantor Sesuai Lokasi Anda:
1. Buka Google Maps
2. Klik kanan pada lokasi → pilih koordinat
3. Copy Latitude & Longitude
4. Masukkan di Admin Panel > Lokasi Kantor

### Test Geofencing:
- Gunakan GPS faker di Android emulator
- Atau test langsung di device fisik
- Set radius lebih besar (500m) untuk testing awal

### Upload Foto:
- Max size: 2MB
- Format: JPG, PNG
- Disimpan di: storage/app/public/attendance-photos/

## TROUBLESHOOTING

### Error "Storage link not found"
```bash
php artisan storage:link
```

### Error "CORS"
Pastikan file `config/cors.php` sudah benar

### Error "Unauthenticated"
Token sudah expired atau tidak valid, login ulang

### Foto tidak muncul
Pastikan sudah jalankan `php artisan storage:link`

## NEXT STEPS

Untuk Mobile App:
1. Build Android app dengan Flutter/React Native
2. Implementasi GPS & Camera
3. Integrate dengan API ini
4. Testing di device fisik

## SUPPORT

Jika ada pertanyaan:
- Cek dokumentasi Laravel: https://laravel.com/docs
- Cek dokumentasi Filament: https://filamentphp.com/docs
- Cek dokumentasi Sanctum: https://laravel.com/docs/sanctum

Selamat belajar! 🚀