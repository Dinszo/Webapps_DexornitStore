# Langkah Debugging

## 1. Clear Cache
```bash
php artisan view:clear
php artisan config:clear
php artisan cache:clear
```

## 2. Akses Halaman Order
Buka halaman detail order yang bermasalah (yang memiliki quantity > 1)

## 3. Cek Log
```bash
tail -n 100 storage/logs/laravel.log
```

Atau buka file `storage/logs/laravel.log` dan cari entry terbaru dengan keyword "Order delivery content"

## 4. Analisis Output Log
Log akan menampilkan:
- `order_number`: Nomor order
- `delivery_exists`: Apakah delivery record ada
- `raw_delivery_content`: Data mentah dari database
- `normalized_delivery_content`: Data yang sudah dinormalisasi
- `items_count`: Jumlah items dalam order

## Yang Perlu Dicek:
1. Apakah `raw_delivery_content` berisi array digital_stocks yang lengkap?
2. Apakah `normalized_delivery_content` berisi data akun (email, username, password)?
3. Jika kedua-duanya kosong, berarti masalah ada di database atau proses delivery

## 5. Test Order Baru
Buat order baru dengan quantity > 1, bayar, dan cek apakah detail akun muncul
