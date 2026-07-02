# Testing Guide - Fix Detail Akun Order

## ✅ Perubahan Yang Sudah Dilakukan

### 1. **app/Services/DeliveryService.php**
- Method `assignDigitalStocksToOrder()` sekarang menyimpan **SEMUA field** (email, username, password, license_code, notes)
- Order baru akan memiliki data lengkap di `delivery_content`

### 2. **app/Http/Controllers/Customer/CustomerOrderController.php**
- Method `buildDeliveryContent()` diperbaiki dengan fallback mechanism
- Jika `delivery_content` kosong/tidak lengkap, otomatis fallback ke relasi `item.digitalStocks`
- Order lama tetap bisa ditampilkan tanpa perlu fix command

### 3. **app/Console/Commands/FixDeliveryContent.php** (Optional)
- Command untuk memperbaiki order lama (jika MySQL sudah terkoneksi)

## 📋 Langkah Testing

### Step 1: Test Database Connection (Web)

Akses URL berikut di browser:
```
http://127.0.0.1:8000/test-db-connection
```

**Expected Result:**
```json
{
  "status": "success",
  "message": "Database connection successful",
  "database": "dexo-store",
  "stats": {
    "total_orders": 10,
    "completed_orders": 5,
    "deliveries": 5
  }
}
```

✅ **Jika berhasil** → Database web app terkoneksi dengan baik (masalah MySQL hanya di CLI)
❌ **Jika error** → Ada masalah koneksi database, lihat `FIX_MYSQL_CONNECTION.md`

### Step 2: Test Order Lama (Existing Completed Orders)

1. Login sebagai customer yang punya order completed
2. Buka menu "Pesanan Saya" atau "Riwayat Pesanan"
3. Klik order yang sudah **completed** (berwarna hijau)
4. Scroll ke bagian "🎁 Produk Digital"

**Expected Result:**
- Detail akun **HARUS MUNCUL** (email, username, password, atau license code)
- Jika ada 3 quantity, harus muncul 3 akun
- Jika ada 2 produk berbeda @ 2 qty, harus muncul 4 akun total

**Jika TIDAK muncul:**
- Cek `storage/logs/laravel.log` untuk error
- Pastikan digital stocks ada di database dengan status 'sold' atau 'reserved'
- Pastikan `order_item_id` di digital_stocks terisi dengan benar

### Step 3: Test Order Baru (Most Important)

**Scenario A: Single Product, Multiple Quantity**
1. Login sebagai customer
2. Buat order: 1 produk, quantity = 3
3. Lakukan pembayaran (metode apapun)
4. Tunggu hingga status berubah menjadi "Completed"
5. Buka detail order
6. Cek bagian "🎁 Produk Digital"

**Expected Result:**
- Harus muncul **3 akun** dengan detail lengkap
- Setiap akun harus punya email/username, password (jika credentials)
- Atau license code (jika license type)

**Scenario B: Multiple Products, Multiple Quantity**
1. Buat order: 
   - Produk A, quantity = 2
   - Produk B, quantity = 2
2. Bayar dan tunggu completed
3. Cek detail order

**Expected Result:**
- Harus muncul 2 section (untuk Produk A dan Produk B)
- Produk A: 2 akun
- Produk B: 2 akun
- Total: 4 akun dengan detail lengkap

### Step 4: Verify Delivery Content (Optional - For Debugging)

Jika Anda bisa akses database (via phpMyAdmin, HeidiSQL, dll):

```sql
-- Lihat order completed terakhir
SELECT o.order_number, o.status, o.created_at, d.delivery_content
FROM orders o
LEFT JOIN deliveries d ON d.order_id = o.id
WHERE o.status = 'completed'
ORDER BY o.created_at DESC
LIMIT 5;
```

**Check delivery_content:**
- Harus berupa JSON array
- Setiap item harus punya `digital_stocks` array
- Setiap stock harus punya field: email, username, password, license_code (meski ada yang null)

**Contoh delivery_content yang BENAR:**
```json
[
  {
    "order_item_id": 1,
    "product_name": "Netflix Premium",
    "variant_name": "1 Month",
    "quantity": 2,
    "digital_stocks": [
      {
        "id": 10,
        "account_type": "credentials",
        "email": "user1@example.com",
        "username": "user1",
        "password": "pass123",
        "license_code": null,
        "notes": null
      },
      {
        "id": 11,
        "account_type": "credentials",
        "email": "user2@example.com",
        "username": "user2",
        "password": "pass456",
        "license_code": null,
        "notes": null
      }
    ]
  }
]
```

**Contoh delivery_content yang SALAH (order lama):**
```json
[
  {
    "order_item_id": 1,
    "product_name": "Netflix Premium",
    "variant_name": "1 Month",
    "quantity": 2,
    "digital_stocks": [
      {
        "id": 10,
        "account_type": "credentials",
        "email": "user1@example.com",
        "username": "user1",
        "password": "pass123"
        // license_code, notes TIDAK ADA (ini yang menyebabkan masalah lama)
      }
    ]
  }
]
```

## 🐛 Troubleshooting

### Problem: Detail akun TIDAK muncul sama sekali

**Solution:**
1. Cek log: `storage/logs/laravel.log`
2. Pastikan order status = 'completed'
3. Pastikan ada delivery record untuk order tersebut
4. Pastikan digital stocks ada di database dengan status 'sold' atau 'reserved'

### Problem: Muncul pesan "Data akun belum tersedia"

**Solution:**
Ini berarti:
- `delivery_content` kosong ATAU
- Relasi `item.digitalStocks` tidak menemukan stock dengan status 'sold'/'reserved'

Check database:
```sql
SELECT ds.* 
FROM digital_stocks ds
JOIN order_items oi ON oi.id = ds.order_item_id
JOIN orders o ON o.id = oi.order_id
WHERE o.order_number = 'ORD-20260610-XXXXX';
```

### Problem: Hanya muncul SEBAGIAN akun (misal: 1 dari 3)

**Solution:**
- Cek `delivery_content` apakah hanya berisi 1 stock
- Cek database apakah ada 3 stock dengan `order_item_id` yang sama
- Pastikan semua stock status = 'sold' atau 'reserved'

### Problem: Error 500 saat akses detail order

**Solution:**
1. Cek log error
2. Kemungkinan ada masalah di relationship (variant/product null)
3. Atau ada field yang expected array tapi dapat string

## ✅ Success Criteria

Dinyatakan **BERHASIL** jika:
1. ✅ Order baru dengan qty > 1 menampilkan semua detail akun
2. ✅ Order lama (completed) menampilkan detail akun
3. ✅ Field email, username, password tampil untuk account_type = credentials
4. ✅ Field license_code tampil untuk account_type = license
5. ✅ Tidak ada error 500 saat akses halaman detail order
6. ✅ Test route `/test-db-connection` return success

## 📞 Next Steps

Setelah testing:

1. **Jika SEMUA test PASSED:**
   - Hapus route `/test-db-connection` dari `routes/web.php` (untuk security)
   - Monitoring production untuk memastikan tidak ada issue baru
   - DONE! ✅

2. **Jika ada test yang FAILED:**
   - Screenshot error yang muncul
   - Copy error dari `storage/logs/laravel.log`
   - Share untuk analisis lebih lanjut

## 🔒 Security Note

Setelah selesai testing, HAPUS route test dari `web.php`:
```php
// Hapus route ini setelah testing
Route::get('/test-db-connection', function () { ... });
```

Atau tambahkan middleware admin:
```php
Route::get('/test-db-connection', function () { 
    // ...
})->middleware(['auth', 'admin']);
```
