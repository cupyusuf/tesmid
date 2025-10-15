# 🎉 MIDTRANS PAYMENT GATEWAY - LARAVEL 11<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>



Integrasi Midtrans Snap Payment Gateway untuk Toko Laptop Online<p align="center">

<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>

---<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>

<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>

## 📋 FITUR<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>

</p>

✅ **Product Management**

- Listing produk laptop dengan grid layout## About Laravel

- Stock indicator (Available/Low Stock/Out of Stock)

- Responsive design dengan gradient backgroundLaravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:



✅ **Checkout System**- [Simple, fast routing engine](https://laravel.com/docs/routing).

- Form checkout dengan auto-fill customer data- [Powerful dependency injection container](https://laravel.com/docs/container).

- Quantity selector dengan real-time price calculation- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.

- Integration dengan Midtrans Snap API- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).

- Database agnostic [schema migrations](https://laravel.com/docs/migrations).

✅ **Payment Processing**- [Robust background job processing](https://laravel.com/docs/queues).

- Midtrans Snap popup payment- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

- Support multiple payment methods (Credit Card, Bank Transfer, E-Wallet)

- Sandbox testing environmentLaravel is accessible, powerful, and provides tools required for large, robust applications.



✅ **Webhook Integration**## Learning Laravel

- Automatic status update dari Midtrans

- SHA512 signature validationLaravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

- CSRF protection excluded untuk webhook endpoint

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

✅ **Transaction History**

- List semua transaksi dengan status badgesIf you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

- Detail transaksi dengan informasi lengkap

- Filter by status (pending/paid/failed)## Laravel Sponsors



---We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).



## 🏗️ ARSITEKTUR### Premium Partners



### **Design Pattern:**

- **Repository Pattern**: TransactionRepository untuk data accessA quick note: to enable Midtrans integration you should install the Midtrans PHP SDK:

- **Service Layer**: CheckoutService untuk business logic

- **MVC**: Model-View-Controller structure	composer require midtrans/midtrans-php



### **Database Schema:**Then set your Midtrans keys in `.env`:

```

products (id, name, description, price, stock)	MIDTRANS_SERVER_KEY=your-server-key

customers (id, name, email, phone_number, address)	MIDTRANS_CLIENT_KEY=your-client-key

transactions (id, order_id, product_id, customer_id, quantity, total_price, status)	MIDTRANS_IS_PRODUCTION=false

```

Run migrations:

### **Routes:**

```	php artisan migrate

GET  /                      - Product listing

GET  /checkout/{id}         - Checkout formOpen `/checkout` view or adapt your frontend to call `/checkout` endpoint.

POST /checkout              - Process payment

POST /midtrans/webhook      - Webhook handler (auto-update status)## Contributing

GET  /payment/success       - Payment success page

GET  /payment/pending       - Payment pending pageThank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

GET  /transactions          - Transaction history

GET  /transactions/{id}     - Transaction detail## Code of Conduct

```

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

---

## Security Vulnerabilities

## ⚙️ KONFIGURASI

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

### **1. Environment Variables (.env)**

```env## License

MIDTRANS_SERVER_KEY=SB-Mid-server-ACb3fhrTl9FqCZlBhskSB2Wm

MIDTRANS_CLIENT_KEY=SB-Mid-client-vsojdpBZePd4bSa7The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

MIDTRANS_IS_PRODUCTION=false
MIDTRANS_IS_SANITIZED=true
MIDTRANS_IS_3DS=true
```

### **2. Midtrans Configuration (config/midtrans.php)**
```php
return [
    'server_key' => env('MIDTRANS_SERVER_KEY'),
    'client_key' => env('MIDTRANS_CLIENT_KEY'),
    'is_production' => env('MIDTRANS_IS_PRODUCTION', false),
    'is_sanitized' => env('MIDTRANS_IS_SANITIZED', true),
    'is_3ds' => env('MIDTRANS_IS_3DS', true),
];
```

### **3. CSRF Exception (bootstrap/app.php)**
```php
->withMiddleware(function (Middleware $middleware): void {
    $middleware->validateCsrfTokens(except: [
        'midtrans/webhook',
    ]);
})
```

---

## 🚀 INSTALASI

### **1. Clone & Install Dependencies**
```bash
git clone <repo-url>
cd tesmid
composer install
npm install
```

### **2. Setup Database**
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env`:
```env
DB_DATABASE=tesmid
DB_USERNAME=root
DB_PASSWORD=
```

### **3. Migrate & Seed**
```bash
php artisan migrate:fresh --seed
```

### **4. Run Development Server**
```bash
# Laragon (Virtual Host)
https://tesmid.test

# Atau PHP Built-in Server
php artisan serve
```

---

## 🧪 TESTING

### **A. Local Testing (Tanpa Ngrok)**

#### **1. Test Payment Flow**
```bash
# Buka browser
https://tesmid.test/

# Pilih produk → Checkout → Bayar dengan test card
Card: 4811 1111 1111 1114
CVV: 123
Exp: 01/39
```

#### **2. Test Webhook Manual**
```powershell
.\test-webhook.ps1 -OrderId "ORDER-xxx-xxx" -TransactionStatus "settlement" -GrossAmount 15000000
```

### **B. Testing dengan Ngrok (Real Webhook)**

#### **1. Setup Ngrok**
```powershell
# Jalankan ngrok
.\start-ngrok.ps1

# Copy URL yang muncul
# Contoh: https://abc123.ngrok-free.app
```

#### **2. Set Webhook di Midtrans Dashboard**
```
1. Login: https://dashboard.sandbox.midtrans.com/
2. Settings → Configuration
3. Payment Notification URL: https://abc123.ngrok-free.app/midtrans/webhook
4. Save
```

#### **3. Test Real Payment**
```
1. Buka: https://abc123.ngrok-free.app/
2. Beli produk & bayar
3. Status akan OTOMATIS update ke "paid"
```

---

## 📦 PRODUCTION DEPLOYMENT

### **1. Update Environment**
```env
APP_ENV=production
APP_DEBUG=false
MIDTRANS_IS_PRODUCTION=true
MIDTRANS_SERVER_KEY=your-production-server-key
MIDTRANS_CLIENT_KEY=your-production-client-key
```

### **2. Set Webhook URL di Midtrans Production**
```
Dashboard: https://dashboard.midtrans.com/
Webhook URL: https://yourdomain.com/midtrans/webhook
```

### **3. Optimize**
```bash
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 🔐 SECURITY FEATURES

✅ **Webhook Signature Validation**
```php
$signatureKey = hash('sha512', 
    $request->order_id . 
    $request->status_code . 
    $request->gross_amount . 
    $serverKey
);
```

✅ **CSRF Protection** (untuk semua routes kecuali webhook)

✅ **Environment Variables** (credentials tidak hardcode)

✅ **Foreign Key Constraints** (data integrity)

✅ **SQL Injection Protection** (Eloquent ORM)

---

## 📊 WEBHOOK STATUS MAPPING

| Midtrans Status | Database Status | Description |
|----------------|-----------------|-------------|
| `settlement` / `capture` | `paid` | Payment successful |
| `pending` | `pending` | Waiting for payment |
| `cancel` / `expire` | `failed` | Payment failed/cancelled |

---

## 🛠️ TROUBLESHOOTING

### **Problem: Status tidak update otomatis**
**Solution:**
- Pastikan webhook URL sudah di-set di Midtrans Dashboard
- Check ngrok masih running
- Verify CSRF exception sudah ditambahkan

### **Problem: Error 419 pada webhook**
**Solution:**
- Tambahkan `midtrans/webhook` ke CSRF exception di `bootstrap/app.php`

### **Problem: Transaction not found**
**Solution:**
- Pastikan `order_id` di database sama dengan di webhook
- Check migration sudah menambahkan kolom `order_id`

### **Problem: Invalid signature**
**Solution:**
- Verify `MIDTRANS_SERVER_KEY` di `.env` sama dengan dashboard
- Check format `gross_amount` menggunakan string dengan 2 decimal

---

## 📁 FILE STRUCTURE

```
tesmid/
├── app/
│   ├── Http/Controllers/
│   │   ├── PaymentController.php      # Checkout & webhook handler
│   │   ├── ProductController.php      # Product listing & checkout form
│   │   └── TransactionController.php  # Transaction history
│   ├── Models/
│   │   ├── Product.php
│   │   ├── Customer.php
│   │   └── Transaction.php
│   ├── Repositories/
│   │   ├── TransactionRepositoryInterface.php
│   │   └── TransactionRepository.php
│   └── Services/
│       └── CheckoutService.php        # Business logic & Midtrans integration
├── config/
│   └── midtrans.php                   # Midtrans configuration
├── database/
│   ├── migrations/
│   │   ├── create_products_table.php
│   │   ├── create_customers_table.php
│   │   ├── create_transactions_table.php
│   │   └── add_order_id_to_transactions_table.php
│   └── seeders/
│       ├── ProductSeeder.php          # 5 laptop products
│       └── CustomerSeeder.php         # 3 dummy customers
├── resources/views/
│   ├── products/
│   │   ├── index.blade.php            # Product listing
│   │   └── checkout.blade.php         # Checkout form
│   ├── payment/
│   │   ├── success.blade.php          # Success page
│   │   └── pending.blade.php          # Pending page
│   └── transactions/
│       ├── index.blade.php            # Transaction list
│       └── show.blade.php             # Transaction detail
├── routes/
│   └── web.php                        # All routes
├── start-ngrok.ps1                    # Ngrok helper script
├── test-webhook.ps1                   # Manual webhook test
└── WEBHOOK_SETUP.md                   # Webhook documentation
```

---

## 🎯 TESTING CHECKLIST

- [ ] Product listing tampil dengan benar
- [ ] Checkout form auto-fill customer data
- [ ] Quantity selector berfungsi
- [ ] Total price calculate real-time
- [ ] Midtrans Snap popup muncul
- [ ] Payment dengan test card berhasil
- [ ] Redirect ke success page
- [ ] Status otomatis update ke "paid"
- [ ] Transaction history menampilkan semua transaksi
- [ ] Detail transaksi lengkap
- [ ] Webhook signature validation working

---

## 📚 DOKUMENTASI TAMBAHAN

- **Midtrans Docs**: https://docs.midtrans.com/
- **Laravel 11 Docs**: https://laravel.com/docs/11.x
- **Test Cards**: https://docs.midtrans.com/docs/testing-payment

---

## 👨‍💻 DEVELOPMENT TOOLS

- **Laravel 11**: PHP Framework
- **Midtrans PHP SDK v2.6**: Payment gateway
- **MySQL**: Database
- **Blade**: Template engine
- **Ngrok**: Local tunnel for webhook testing
- **PowerShell**: Automation scripts

---

## ✅ PRODUCTION READY

Aplikasi ini sudah siap untuk production dengan:
- ✅ Security best practices
- ✅ Proper error handling
- ✅ Database optimization
- ✅ Clean code architecture
- ✅ Complete documentation
- ✅ Testing tools

---

**Happy Coding! 🚀**

*Last Updated: October 15, 2025*
