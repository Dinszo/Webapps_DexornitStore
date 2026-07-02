# Database Seeding Guide - Wanseven E-commerce

Panduan lengkap untuk seeding database dengan data dummy.

## 📋 Available Seeders

### 1. **UserSeeder**
Membuat dummy users untuk testing:
- **Admin**: `admin@wanseven.com` / `password` (role: admin)
- **Customer**: `customer@dexornit.store` / `password` (role: customer)

### 2. **ProductSeeder**
Membuat 8 produk digital dengan variants:
- Netflix Premium (3 variants)
- Spotify Premium (2 variants)
- YouTube Premium (2 variants)
- Canva Pro (2 variants)
- ChatGPT Plus (1 variant)
- Top-Up ML (3 variants) - Gaming product
- Valorant VP (2 variants) - Gaming product
- Adobe Creative Cloud (1 variant)

### 3. **DigitalStockSeeder** ⭐ (NEW)
Membuat dummy digital stock untuk setiap product variant:

| Product | Variant | Stock Count | Type |
|---------|---------|-------------|------|
| Netflix Premium | 1 Bulan Sharing | 10 | Credentials |
| Netflix Premium | 3 Bulan Sharing | 10 | Credentials |
| Netflix Premium | Private Account | 3 | Credentials |
| Spotify Premium | Individual 1 Bulan | 15 | Credentials |
| Spotify Premium | Family 1 Bulan | 15 | Credentials |
| YouTube Premium | 1 Bulan | 12 | Credentials |
| YouTube Premium | 3 Bulan | 12 | Credentials |
| Canva Pro | 1 Bulan | 20 | Credentials |
| Canva Pro | 3 Bulan | 20 | Credentials |
| ChatGPT Plus | 1 Bulan | 5 | Credentials |
| Adobe CC | 1 Tahun | 3 | License |
| Top-Up ML | All variants | 0 | On-demand |
| Valorant VP | All variants | 0 | On-demand |

**Total Stock Generated: ~125 digital accounts/licenses**

---

## 🚀 Seeding Commands

### **Full Database Reset + Seed**
```bash
# Reset semua table dan run semua seeder
php artisan migrate:fresh --seed
```

### **Seed Specific Seeder**
```bash
# Hanya jalankan UserSeeder
php artisan db:seed --class=UserSeeder

# Hanya jalankan ProductSeeder
php artisan db:seed --class=ProductSeeder

# Hanya jalankan DigitalStockSeeder
php artisan db:seed --class=DigitalStockSeeder
```

### **Run All Seeders (tanpa reset database)**
```bash
php artisan db:seed
```

---

## 📊 Stock Data Structure

### **Credentials Type (Netflix, Spotify, YouTube, Canva, ChatGPT)**
```php
[
    'account_type' => 'credentials',
    'email' => 'netflix1@dummy.com',
    'password' => 'Pass7403',
    'username' => null,
    'license_code' => null,
    'notes' => 'Shared account - Profile slot 2',
    'status' => 'available',
]
```

### **License Type (Adobe)**
```php
[
    'account_type' => 'license',
    'email' => null,
    'password' => null,
    'username' => null,
    'license_code' => 'ADOBE-5449B33C999EA160',
    'notes' => 'All Apps license. Activate at adobe.com/activate',
    'status' => 'available',
]
```

---

## 🔄 Re-seeding Digital Stock

Jika ingin **menambah stock baru** tanpa menghapus yang lama:

```bash
php artisan db:seed --class=DigitalStockSeeder
```

Jika ingin **reset stock dan buat ulang**:

```bash
# Hapus semua stock lama
php artisan tinker --execute="App\Models\DigitalStock::truncate();"

# Generate stock baru
php artisan db:seed --class=DigitalStockSeeder
```

---

## 🛠️ Customize Stock Count

Edit file `database/seeders/DigitalStockSeeder.php`:

```php
private function getStockCount(string $productName, string $variantName): int
{
    if (str_contains($productName, 'Netflix')) {
        return str_contains($variantName, 'Private') ? 3 : 10; // ← Ubah angka ini
    }
    
    if (str_contains($productName, 'Spotify')) {
        return 15; // ← Ubah angka ini
    }
    
    // dst...
}
```

Setelah edit, jalankan:
```bash
php artisan db:seed --class=DigitalStockSeeder
```

---

## 📝 Verify Stock

### **Check Total Stock**
```bash
php artisan tinker --execute="echo 'Total stocks: ' . App\Models\DigitalStock::count();"
```

### **Check Available Stock**
```bash
php artisan tinker --execute="echo 'Available: ' . App\Models\DigitalStock::where('status', 'available')->count();"
```

### **Check Stock Per Product**
```sql
SELECT 
    p.name as product_name,
    pv.variant_name,
    COUNT(ds.id) as stock_count,
    SUM(CASE WHEN ds.status = 'available' THEN 1 ELSE 0 END) as available_count
FROM product_variants pv
LEFT JOIN products p ON pv.product_id = p.id
LEFT JOIN digital_stocks ds ON pv.id = ds.product_variant_id
GROUP BY p.id, p.name, pv.id, pv.variant_name
ORDER BY p.name, pv.variant_name;
```

---

## 🎯 Testing Flow

1. **Reset database**: `php artisan migrate:fresh --seed`
2. **Login sebagai admin**: `admin@wanseven.com` / `password`
3. **Akses admin panel**: `/admin/dashboard`
4. **Lihat stock management**: `/admin/stock`
5. **Verify stock tersedia** untuk setiap variant

---

## ⚙️ Production Notes

**PENTING:** 
- File seeder ini hanya untuk **development/testing**
- **JANGAN** jalankan di production dengan data dummy
- Di production, hapus atau disable `DigitalStockSeeder` dari `DatabaseSeeder.php`
- Stock production harus diinput manual atau via import CSV

---

## 🔐 Security

Dummy passwords dan emails yang di-generate:
- ✅ Tidak akan conflict dengan real users (domain `@dummy.com`)
- ✅ Passwords di-generate random setiap run
- ✅ License codes menggunakan MD5 hash (unique per run)

---

## 📞 Need Help?

Jika ada error saat seeding:
1. Check log: `storage/logs/laravel.log`
2. Verify migrations: `php artisan migrate:status`
3. Clear cache: `php artisan config:clear && php artisan cache:clear`
4. Re-run: `php artisan migrate:fresh --seed`
