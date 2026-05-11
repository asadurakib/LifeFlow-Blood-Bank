# 🩸 LifeFlow — Blood Bank Management System
## Setup Instructions (Step by Step)

---

## ✅ Requirements
- **XAMPP** (or WAMP / LAMP)
- PHP 7.4+
- MySQL 5.7+
- Any browser

---

## 📁 Step 1: Project Setup

1. Extract the ZIP file
2. Copy the `bloodbank` folder to:
   - **XAMPP:** `C:\xampp\htdocs\bloodbank`
   - **WAMP:** `C:\wamp64\www\bloodbank`

---

## 🗄️ Step 2: Database Setup

1. Start **XAMPP** → Start **Apache** and **MySQL**
2. Open browser → go to `http://localhost/phpmyadmin`
3. Click **"New"** → Create database named: `bloodbank_db`
4. Click on `bloodbank_db` → Click **"Import"** tab
5. Choose file: `bloodbank/database.sql` → Click **"Go"**

---

## ⚙️ Step 3: Configure Database

Open `bloodbank/includes/config.php` and update if needed:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // your MySQL username
define('DB_PASS', '');           // your MySQL password (usually empty in XAMPP)
define('DB_NAME', 'bloodbank_db');
```

---

## 🚀 Step 4: Run the Project

Open browser → go to: `http://localhost/bloodbank`

---

## 🔑 Default Login Credentials

### 👨‍💼 Admin
- URL: `http://localhost/bloodbank/admin/login.php`
- Username: `admin`
- Password: `password`

### 🏥 Hospital (Sample)
- URL: `http://localhost/bloodbank/hospital/login.php`
- Email: `dmch@hospital.com`
- Password: `password`

### 💉 Donor
- Register at: `http://localhost/bloodbank/donor/register.php`
- Or use sample: Email: `rahim@example.com` | Password: `password`

---

## 📄 Project Pages

| Page | URL |
|------|-----|
| Home | `/bloodbank/` |
| Admin Login | `/bloodbank/admin/login.php` |
| Admin Dashboard | `/bloodbank/admin/dashboard.php` |
| Donor Register | `/bloodbank/donor/register.php` |
| Donor Login | `/bloodbank/donor/login.php` |
| Donor Dashboard | `/bloodbank/donor/dashboard.php` |
| Public Requests | `/bloodbank/donor/requests.php` |
| Hospital Login | `/bloodbank/hospital/login.php` |
| Hospital Dashboard | `/bloodbank/hospital/dashboard.php` |
| Hospital Register | `/bloodbank/hospital/register.php` |

---

## 🌟 Features

- ✅ Beautiful dark-themed UI
- ✅ Admin Panel (full control)
- ✅ Donor Registration & Login
- ✅ Hospital Registration & Login
- ✅ Blood Request Management
- ✅ Emergency Alert System
- ✅ Donor Response System
- ✅ Donor Availability Toggle
- ✅ Blood Group Filtering
- ✅ Real-time Statistics Dashboard

---

Made with ❤️ for Bangladesh 🇧🇩
