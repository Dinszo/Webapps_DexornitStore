# Manual Fix MySQL Permission (Laragon)

## Problem
MySQL tidak mengizinkan koneksi dari root user dengan error:
```
ERROR 1130 (HY000): Host 'localhost' is not allowed to connect to this MySQL server
```

## Solusi 1: Reset MySQL via Laragon Menu (EASIEST)

### Langkah:
1. **Buka Laragon**
2. **Klik kanan pada icon Laragon** di system tray
3. **Pilih: MySQL → Version → Reload**
4. Atau **Stop MySQL** kemudian **Start MySQL** lagi
5. **Test koneksi** dengan akses: http://127.0.0.1:8000/test-db-connection

## Solusi 2: Akses MySQL via HeidiSQL (Laragon Built-in)

Laragon biasanya sudah include HeidiSQL untuk manage database.

### Langkah:
1. **Buka Laragon**
2. **Klik kanan icon Laragon** → Database → HeidiSQL
3. Atau **Klik menu "Database"** di Laragon window
4. **Session Manager** akan terbuka
5. **Pilih session yang sudah ada** (biasanya "Laragon MySQL")
6. **Klik "Open"**
7. Jika berhasil masuk, jalankan query berikut:

```sql
-- Check existing users
SELECT User, Host FROM mysql.user WHERE User = 'root';

-- Grant all privileges
GRANT ALL PRIVILEGES ON *.* TO 'root'@'localhost' WITH GRANT OPTION;
GRANT ALL PRIVILEGES ON *.* TO 'root'@'127.0.0.1' WITH GRANT OPTION;
GRANT ALL PRIVILEGES ON *.* TO 'root'@'%' WITH GRANT OPTION;

FLUSH PRIVILEGES;

-- Test
SELECT 'MySQL Permission Fixed!' AS Status;
```

8. **Close HeidiSQL**
9. **Test koneksi Laravel**: http://127.0.0.1:8000/test-db-connection

## Solusi 3: Create New MySQL User

Jika Anda bisa akses MySQL dengan user lain (misal: admin, dexornit, dll), buat user baru:

### Via HeidiSQL:
1. Buka HeidiSQL (dari Laragon)
2. Login dengan user yang bisa connect
3. Jalankan query:

```sql
-- Create new user for Laravel
CREATE USER 'laravel'@'localhost' IDENTIFIED BY 'laravel123';
CREATE USER 'laravel'@'127.0.0.1' IDENTIFIED BY 'laravel123';

-- Grant privileges
GRANT ALL PRIVILEGES ON `dexo-store`.* TO 'laravel'@'localhost';
GRANT ALL PRIVILEGES ON `dexo-store`.* TO 'laravel'@'127.0.0.1';

FLUSH PRIVILEGES;
```

4. Update `.env`:
```env
DB_USERNAME=laravel
DB_PASSWORD=laravel123
```

5. Clear config:
```bash
php artisan config:clear
```

6. Test: http://127.0.0.1:8000/test-db-connection

## Solusi 4: Reinstall MySQL via Laragon

Jika semua gagal:

1. **Backup database dulu!**
   - Export database `dexo-store` via HeidiSQL atau phpMyAdmin
   
2. **Stop MySQL di Laragon**

3. **Rename folder MySQL lama** (backup):
   ```
   D:\Software\laragon\bin\mysql\mysql-8.4.3-winx64
   → D:\Software\laragon\bin\mysql\mysql-8.4.3-winx64.bak
   ```

4. **Download MySQL baru via Laragon**:
   - Klik kanan Laragon → MySQL → Version → Download another version
   - Pilih MySQL 8.0.x (yang stable)

5. **Install dan start MySQL baru**

6. **Restore database dari backup**

## Solusi 5: Use Different Database (SQLite) - Temporary

Jika Anda ingin test aplikasi sementara tanpa fix MySQL:

### Update `.env`:
```env
DB_CONNECTION=sqlite
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=dexo-store
# DB_USERNAME=root
# DB_PASSWORD=
```

### Create SQLite database:
```bash
php artisan config:clear
touch database/database.sqlite
php artisan migrate:fresh --seed
```

Tapi ini hanya untuk testing, production sebaiknya tetap pakai MySQL.

## Verification

Setelah fix, test dengan:

1. **CLI Test:**
   ```bash
   php artisan config:clear
   php artisan db:show
   ```

2. **Web Test:**
   ```
   http://127.0.0.1:8000/test-db-connection
   ```

3. **Application Test:**
   - Login ke aplikasi
   - Buka halaman order
   - Cek apakah data muncul

## Recommended Solution

**Saya rekomendasikan Solusi 2 (HeidiSQL)** karena:
- ✅ Laragon sudah include HeidiSQL
- ✅ Paling mudah dan cepat
- ✅ GUI friendly
- ✅ Tidak perlu install tools tambahan

Jika HeidiSQL session juga error, gunakan **Solusi 1 (Reload MySQL)**.

## After Fix

Setelah MySQL terkoneksi:

1. ✅ Test: http://127.0.0.1:8000/test-db-connection
2. ✅ Jalankan: `php artisan delivery:fix-content` (optional)
3. ✅ Test order baru dengan qty > 1
4. ✅ Verify detail akun muncul

## Need Help?

Jika semua solusi gagal, kemungkinan:
- MySQL configuration file (`my.ini`) perlu diedit
- Port 3306 digunakan service lain
- MySQL service tidak start dengan benar

Share screenshot error atau log MySQL untuk troubleshooting lebih lanjut.
