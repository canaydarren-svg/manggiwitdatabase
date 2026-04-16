# 🔥 Mang Inasar – Online Food Ordering System
### CodeIgniter 3 + XAMPP + MySQL

---

## 📁 Final Project Structure

```
mang-inasar-ci3/
│
├── index.php                    ← CI3 entry point
├── .htaccess                    ← Apache URL rewriting
├── database.sql                 ← Import this into MySQL
├── README.md                    ← This file
│
├── system/                      ← ⚠️ Download CI3 and place here
│
├── application/
│   ├── config/
│   │   ├── config.php           ← Base URL & session settings
│   │   ├── database.php         ← ⚙️ Edit DB credentials here
│   │   ├── autoload.php         ← Auto-loaded libraries
│   │   └── routes.php           ← URL routing rules
│   │
│   ├── controllers/
│   │   ├── Home.php             ← Customer pages (home, menu, track)
│   │   ├── Auth.php             ← Customer login/register
│   │   ├── Cart.php             ← Cart AJAX handler (session-based)
│   │   ├── Order.php            ← Place & track orders (AJAX)
│   │   ├── Api.php              ← JSON API endpoints
│   │   └── Admin.php            ← Full admin panel
│   │
│   ├── models/
│   │   ├── Menu_model.php       ← Categories & menu items CRUD
│   │   ├── Order_model.php      ← Orders, order items, payments
│   │   ├── User_model.php       ← Admin & customer accounts
│   │   └── Settings_model.php   ← Restaurant & GCash settings
│   │
│   ├── views/
│   │   ├── customer/
│   │   │   ├── layout_header.php
│   │   │   ├── layout_footer.php
│   │   │   ├── home.php
│   │   │   ├── menu.php
│   │   │   └── track.php
│   │   ├── admin/
│   │   │   ├── layout_header.php
│   │   │   ├── layout_footer.php
│   │   │   ├── login.php
│   │   │   ├── dashboard.php
│   │   │   ├── orders.php
│   │   │   ├── menu_items.php
│   │   │   ├── customers.php
│   │   │   └── settings.php
│   │   └── auth/
│   │       ├── login.php
│   │       └── register.php
│   │
│   ├── helpers/
│   └── libraries/
│
└── assets/
    ├── css/
    │   ├── style.css            ← Customer styles
    │   ├── admin.css            ← Admin panel styles
    │   └── auth.css             ← Login/register styles
    ├── js/
    │   └── app.js               ← Customer JavaScript (cart, checkout, search)
    └── images/
        ├── logo/                ← 📌 Put logo.png here
        └── food/                ← Food photos stored here (auto-managed)
```

---

## 🚀 Setup Instructions (Step by Step)

### Step 1 – Download CodeIgniter 3

1. Go to **https://codeigniter.com/userguide3/**
2. Click **Download** (CodeIgniter 3.1.13)
3. Unzip the downloaded file
4. Copy the **`system/`** folder from the unzipped CI3 package
5. Paste it into your `mang-inasar-ci3/` project folder

Your folder should now have both `system/` and `application/` side by side.

---

### Step 2 – Place Files in XAMPP

Copy the entire `mang-inasar-ci3/` folder to:
```
C:\xampp\htdocs\mang-inasar-ci3\
```

---

### Step 3 – Start XAMPP

1. Open **XAMPP Control Panel**
2. Click **Start** next to **Apache**
3. Click **Start** next to **MySQL**
4. Both must be green ✅

---

### Step 4 – Create & Import Database

1. Open your browser → go to `http://localhost/phpmyadmin`
2. Click **New** in the left sidebar
3. Name it: `mang_inasar_db` → Click **Create**
4. Click the database name → Click **Import** tab
5. Click **Choose File** → select `database.sql` from your project folder
6. Click **Go** ✅

---

### Step 5 – Configure Database Connection

Open this file in Notepad or VS Code:
```
application/config/database.php
```

Change these lines to match your XAMPP setup:
```php
'hostname' => 'localhost',
'username' => 'root',      // XAMPP default
'password' => '',          // XAMPP default (blank)
'database' => 'mang_inasar_db',
```

---

### Step 6 – Configure Base URL

Open:
```
application/config/config.php
```

Find and update:
```php
$config['base_url'] = 'http://localhost/mang-inasar-ci3/';
```

---

### Step 7 – Enable mod_rewrite in XAMPP

1. Open XAMPP Control Panel
2. Click **Config** next to Apache → click **httpd.conf**
3. Find: `#LoadModule rewrite_module modules/mod_rewrite.so`
4. Remove the `#` to uncomment it
5. Also find `AllowOverride None` (under the htdocs section) and change to `AllowOverride All`
6. Save → Restart Apache

---

### Step 8 – Set Upload Folder Permissions

Make sure this folder is writable:
```
assets/images/food/
assets/images/
```

On Windows with XAMPP, this is usually automatic.
On Linux: `chmod -R 755 assets/images/`

---

### Step 9 – Open the Website!

| Page | URL |
|------|-----|
| 🛒 Customer Site | `http://localhost/mang-inasar-ci3/` |
| 📋 Menu Page | `http://localhost/mang-inasar-ci3/menu` |
| 📦 Track Order | `http://localhost/mang-inasar-ci3/track` |
| 🔑 Customer Login | `http://localhost/mang-inasar-ci3/login` |
| ⚙️ Admin Panel | `http://localhost/mang-inasar-ci3/admin` |

**Admin Login:**
- Username: `admin`
- Password: `admin123`

---

## 🏗️ MVC Architecture Explanation

This project follows the **Model-View-Controller (MVC)** pattern required by CodeIgniter 3:

| Layer | Files | Responsibility |
|-------|-------|----------------|
| **Model** | `*_model.php` | Database queries & business logic |
| **View** | `views/**/*.php` | HTML templates shown to users |
| **Controller** | `controllers/*.php` | Handles requests, calls models, loads views |

### Request Flow Example (Customer Orders Food):
```
Browser → .htaccess → index.php → Router
    → Order controller (place method)
        → Order_model (place_order)
            → MySQL Database
        → JSON response
    → Browser (cart cleared, success modal shown)
```

---

## 📊 Database Tables

| Table | Purpose |
|-------|---------|
| `categories` | Menu categories (Inasal, Rice, Drinks…) |
| `menu_items` | All food items with price, image, description |
| `orders` | Customer orders with status tracking |
| `order_items` | Individual items in each order |
| `customers` | Customer accounts & addresses |
| `users` | Admin/staff login accounts |
| `payments` | Payment records |
| `settings` | GCash info, restaurant name, hours |

---

## 🖼️ Adding Food Images

1. Go to **Admin Panel → Menu Items**
2. Click **Edit** on any food item
3. Click **Choose File** → select your photo
4. Click **Save Item** ✅

Images are stored in `assets/images/food/` automatically.

**Recommended:** JPG, PNG, WEBP · Max 5MB · 600×400px

---

## 📱 GCash Setup

1. Go to **Admin Panel → Settings → GCash Payment Settings**
2. Enter your GCash number and account name
3. Upload your GCash QR code image
4. Click **Save GCash Settings**

Customers will see this info when they choose GCash at checkout.

---

## 💳 Payment Methods

| Method | How it works |
|--------|-------------|
| **Cash on Delivery** | Rider collects cash when order arrives |
| **GCash** | Customer scans QR / sends to number, enters reference number |

---

## 🔧 Common Issues & Fixes

| Problem | Solution |
|---------|---------|
| **Blank page** | Check that `system/` folder from CI3 download is present |
| **404 on all pages** | Enable `mod_rewrite` in Apache (see Step 7) |
| **Database error** | Check credentials in `application/config/database.php` |
| **Images not uploading** | Check `assets/images/food/` folder exists and is writable |
| **Session errors** | Make sure `application/config/config.php` has a `encryption_key` set |
| **CI3 error: No input file** | Make sure `.htaccess` `RewriteBase` matches your folder name |

---

## 🎓 For Your Professor

This project demonstrates:
- ✅ **CodeIgniter 3 MVC** architecture
- ✅ **MySQL database** with proper relationships & foreign keys
- ✅ **7 database tables** (categories, menu_items, orders, order_items, customers, users, payments, settings)
- ✅ **Session management** (customer login, admin login, cart stored in session)
- ✅ **File upload** (food images via CI3 Upload library)
- ✅ **AJAX** (cart operations, order placement, admin status updates)
- ✅ **Password hashing** (PHP `password_hash()` / `password_verify()`)
- ✅ **Form validation** (both client-side and server-side)
- ✅ **URL routing** via CI3 routes.php
- ✅ **Responsive design** (mobile-friendly)

---

*Built with ❤️ for Filipino food lovers | Mang Inasar Online Food Ordering System*
*CodeIgniter 3 + MySQL + jQuery + PHP*
