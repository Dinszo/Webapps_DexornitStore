# Fix: Detail Akun Tidak Muncul Ketika Order > 1

## Masalah
Ketika order memiliki lebih dari 1 item atau quantity > 1, detail akun digital (email, username, password, license code) tidak tertampilkan di halaman detail order customer.

## Penyebab
Ada 2 masalah yang ditemukan:

### 1. Bug di `DeliveryService.php`
Logika penyimpanan `delivery_content` menggunakan conditional yang hanya menyimpan field tertentu berdasarkan `account_type`:
- Jika `account_type` = `credentials`: hanya simpan email, username, password
- Jika `account_type` = `license`: hanya simpan license_code

Ini menyebabkan data tidak lengkap tersimpan.

### 2. Order Lama
Order yang sudah ada sebelum perbaikan memiliki `delivery_content` yang tidak lengkap dan perlu diperbaiki.

## Solusi

### File Yang Diubah:

#### 1. `app/Services/DeliveryService.php`
**Perubahan:** Method `assignDigitalStocksToOrder()` sekarang menyimpan **semua field** terlepas dari `account_type`.

```php
// SEBELUM (SALAH):
$stockData = [
    'id' => $stock->id,
    'account_type' => $stock->account_type,
];

if ($stock->account_type === 'credentials') {
    $stockData['email'] = $stock->email;
    $stockData['username'] = $stock->username;
    $stockData['password'] = $stock->password;
}

if ($stock->account_type === 'license') {
    $stockData['license_code'] = $stock->license_code;
}

// SETELAH (BENAR):
$stockData = [
    'id' => $stock->id,
    'account_type' => $stock->account_type,
    'email' => $stock->email,
    'username' => $stock->username,
    'password' => $stock->password,
    'license_code' => $stock->license_code,
    'notes' => $stock->notes,
];
```

#### 2. `app/Http/Controllers/Customer/CustomerOrderController.php`
**Perubahan:** 
- Menambahkan logging untuk debugging
- Memperbaiki logika fallback ke `item.digitalStocks` jika `delivery_content` kosong

#### 3. `app/Console/Commands/FixDeliveryContent.php` (BARU)
Command artisan untuk memperbaiki `delivery_content` yang sudah ada di database.

## Cara Mengatasi

### Langkah 1: Clear Cache
```bash
cd d:\Laravel\WebApps-Dexornit
php artisan view:clear
php artisan config:clear
php artisan cache:clear
```

### Langkah 2: Fix Database Connection
Error `Host 'localhost' is not allowed to connect to this MySQL server` menunjukkan masalah koneksi database.

**Solusi:**
1. Buka file `.env`
2. Ubah `DB_HOST=localhost` menjadi `DB_HOST=127.0.0.1`
3. Atau sesuaikan dengan host MySQL Anda

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dexo-store
DB_USERNAME=root
DB_PASSWORD=your_password
```

4. Jalankan:
```bash
php artisan config:clear
```

### Langkah 3: Perbaiki Order Lama
Setelah database terhubung, jalankan command untuk memperbaiki delivery_content order lama:

```bash
# Perbaiki semua delivery
php artisan delivery:fix-content

# Atau perbaiki order tertentu
php artisan delivery:fix-content --order-number=ORD-20260610-12345
```

### Langkah 4: Test Order Baru
1. Buat order baru dengan quantity > 1
2. Lakukan pembayaran
3. Cek halaman detail order
4. Detail akun seharusnya sudah muncul

### Langkah 5: Debug Jika Masih Error
Jika masih ada masalah, cek log:

```bash
tail -100 storage/logs/laravel.log
```

Cari entry dengan keyword "Order delivery content" untuk melihat:
- `raw_delivery_content`: Data dari database
- `normalized_delivery_content`: Data yang sudah diproses
- `items_count`: Jumlah items

## Testing

### Test Case 1: Order Baru
1. Buat order dengan 1 produk, quantity 3
2. Bayar order
3. Cek detail order → harus tampil 3 akun

### Test Case 2: Order dengan Multiple Items
1. Buat order dengan 2 produk berbeda, masing-masing quantity 2
2. Bayar order
3. Cek detail order → harus tampil 4 akun (2 + 2)

### Test Case 3: Order Lama
1. Jalankan `php artisan delivery:fix-content`
2. Cek order lama yang sudah completed
3. Detail akun seharusnya sudah muncul

## Fallback Mechanism
Jika `delivery_content` kosong atau tidak valid, sistem akan otomatis fallback ke data dari relasi `item.digitalStocks` di database. Ini memastikan bahwa order lama tetap bisa ditampilkan meskipun belum menjalankan fix command.

## Notes
- Order **BARU** (dibuat setelah fix) akan otomatis memiliki data lengkap
- Order **LAMA** perlu menjalankan command `delivery:fix-content`
- View tidak perlu diubah karena sudah memiliki logika untuk menampilkan semua field
- Field yang `null` akan diabaikan otomatis oleh view

## Verification
Setelah fix, silakan cek apakah:
- ✅ Order baru dengan qty > 1 menampilkan semua detail akun
- ✅ Order lama setelah fix menampilkan semua detail akun
- ✅ Field email, username, password, license_code tampil sesuai account_type
- ✅ Tidak ada error 500 saat akses halaman detail order
