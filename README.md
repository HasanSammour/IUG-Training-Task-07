<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Task Solution 

# 🛡️ Task 07 – Authentication & Authorization System

## 📋 Project Overview
Enhanced Product Management System with **user authentication, product ownership, and authorization policies**. Implements **Laravel Breeze** for authentication, links products to users, and restricts product management to authorized owners only.

---

## ✨ Key Features

### 🔐 **Authentication System**
- ✅ **Laravel Breeze Installation** – Login, Register, Logout
- ✅ **Bootstrap Styling** – Customized auth pages matching project design
- ✅ **Protected Routes** – Middleware guards product management
- ✅ **Profile Management** – Edit profile, update password, delete account

### 👤 **Product Ownership**
- ✅ **User-Product Relationship** – Each product belongs to a user
- ✅ **Automatic Ownership** – Products automatically assigned to logged-in user
- ✅ **Filtered Views** – Users see only their own products
- ✅ **Owner Display** – Shows product owner in listings

### 🛡️ **Authorization & Security**
- ✅ **ProductPolicy** – Users can only edit/delete their own products *may this policy is not used since i filter the products so users can see only there products*
- ✅ **Route Protection** – Auth middleware on all management routes
- ✅ **Permission-Based UI** – Edit/Delete buttons shown only to owners
- ✅ **403 Forbidden** – Unauthorized access blocked

---

## 🛠️ Technologies Used

- **Laravel 12** – PHP framework with Eloquent ORM
- **MySQL** – Relational database with foreign keys and pivot tables
- **Bootstrap 5** (Local) – Frontend framework hosted locally
- **JavaScript (Vanilla)** – Dynamic form interactions
- **HTML5 & CSS3** – Modern markup and styling
- **FontAwesome** – Icon library for better visuals

---

## 🗂️ Project Structure :: *what i made changes on in this Task*

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/
│   │   │   └── // NEW: Breeze Auth Controllers    
│   │   ├── ProfileController.php         # NEW: Breeze profile controller
│   │   ├── DashboardController.php       # NEW: User dashboard / Send Data According to role
│   │   └── ProductController.php         # UPDATED: Ownership logic And check for Admin User
│   └── Requests/
│       └── Auth/
│           ├── // NEW: Breeze Auth Requests 
│           └── ProfileUpdateRequest.php         # NEW: Breeze profile Request
│ 
├── Models/
│   ├── User.php                          # UPDATED: Added products() relationship
│   └── Product.php                       # UPDATED: Added user() relationship
├── Policies/
│   └── ProductPolicy.php                 # NEW: Authorization policy
└── Providers/
    └── AuthServiceProvider.php           # UPDATED: Registered ProductPolicy

database/
├── migrations/
│   ├── 2026_xx_xx_xxxxxx_add_user_id_to_products_table.php  # NEW: Ownership column
│   └── 2026_xx_xx_xxxxxx_add_role_to_users_table.php   # NEW: Add role So i can create admin user  
└── seeders/
    ├── DatabaseSeeder.php               # UPDATED: Seed one admin User
    └── ProductSeeder.php                # UPDATED: User_ID seeding

resources/views/                          # All Views Updated According to login User role  
├── auth/                                 # NEW: Breeze auth pages (Bootstrap styled)
│   ├── login.blade.php
│   ├── register.blade.php
│   └── ...
├── profile/                              # NEW: Profile pages
│   ├── edit.blade.php
│   └── partials/ ...
├── dashboard.blade.php                   # NEW: User dashboard
├── layout/
│   ├── app.blade.php                     # UPDATED: Auth navigation
│   └── guest.blade.php                   # NEW: Guest layout
└── products/
    └── # UPDATED: with new design to show Current user Data  

routes/
├── web.php                               # UPDATED: Protected routes, auth routes
└── auth.php                              # NEW: Breeze auth routes

public/
└── bootstrap/                               # Local Bootstrap assets
    ├── css/                                 # Bootstrap & Custom CSS files
    └── js/                                  # Bootstrap & Custom JavaScript files

```

---

## 🔗 Database Schema Update

### **Products Table Migration:**
```php
public function up()
{
    Schema::table('products', function (Blueprint $table) {
        $table->foreignId('user_id')
              ->constrained()
              ->onDelete('cascade');  // Products deleted when user deleted
    });
}
```

### **Eloquent Relationships:**

**User Model:**
```php
class User extends Authenticatable
{
    // NEW: One-to-Many with Products
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
```

---

## 🚀 Installation & Setup

```bash
# 1. Clone and navigate to project
git clone https://github.com/HasanSammour/IUG-Training-Task-07.git
cd IUG-Training-Task-07

# 2. Install dependencies
composer install

# 3. Setup environment
cp .env.example .env
php artisan key:generate

# 4. Configure database (update .env)
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task07
DB_USERNAME=root
DB_PASSWORD=

# 5. Run migrations (in correct order)
php artisan migrate

# 6. Seed the database
php artisan db:seed

# 7. Start development server
php artisan serve

```

---

## 🔍 Testing Features

### **Authentication Testing:**
- Register new account → ✅ User created, logged in
- Login with credentials → ✅ Access granted
- Logout → ✅ Session destroyed, redirected

### **Authorization Testing:**
- User A tries to edit User B's product → ❌ 403 Forbidden
    *This not happened actually because I filter products so each user can see only his products*
- User A deletes own product → ✅ Success
- Guest tries to access dashboard → ❌ Redirect to login
- Owner sees Edit/Delete buttons → ✅ Visible
    **You can check more about Authorization if you login As an Admin and try create and edit routes**

### **Ownership Testing:**
- Create product while logged in → ✅ Auto-assigned to user
- User dashboard shows correct products → ✅ Only user's products
- Product index filters correctly → ✅ User-specific view
- Owner column shows correct user → ✅ Accurate display

---

## 📊 User Dashboard Features

### **Statistics Cards:**
- Total Products (User's)
- Total Product Value
- Supplier Links Count
- Categories Used

### **Data Visualization:**
- Category Distribution (Progress bars)
- Recent Products Table
- My Suppliers List
- Most Expensive Product Highlight

### **Quick Actions:**
- View My Products
- Add New Product
- Edit Profile

---

## 🔗 Related Tasks

| Task | Description | Repository |
|------|-------------|------------|
| **Task 03 – Part 1** | Basic Database Operations | [![GitHub](https://img.shields.io/badge/GitHub-Task_03_Part_1-blue)](https://github.com/HasanSammour/IUG-Training-Task-03) |
| **Task 03 – Part 2** | Product CRUD Operations | [![GitHub](https://img.shields.io/badge/GitHub-Task_03_Part_2-blue)](https://github.com/HasanSammour/IUG-Training-Task-03_Part02) |
| **Task 04** | Form Validation & Database Integrity | [![GitHub](https://img.shields.io/badge/GitHub-Task_04-green)](https://github.com/HasanSammour/IUG-Training-Task-04) |
| **Task 05** | Category System & Enhanced UI | [![GitHub](https://img.shields.io/badge/GitHub-Task_05-orange)](https://github.com/HasanSammour/IUG-Training-Task-05) |
| **Task 06** | Many-to-Many Relationships | [![GitHub](https://img.shields.io/badge/GitHub-Task_06-purple)](https://github.com/HasanSammour/IUG-Training-Task-06) |
| **Task 07** | Authentication & Authorization | [![GitHub](https://img.shields.io/badge/GitHub-Task_07-red)](https://github.com/HasanSammour/IUG-Training-Task-07) |


---

## 🎯 Learning Outcomes

### **Technical Skills:**
- ✅ Laravel Breeze installation & customization
- ✅ Database relationships with ownership
- ✅ Authorization policies & gates
- ✅ Middleware route protection
- ✅ Bootstrap authentication styling
- ✅ User-specific data filtering

### **Security Best Practices:**
- ✅ Never trust client input (user_id)
- ✅ Automatic ownership assignment
- ✅ Policy-based authorization
- ✅ Least privilege principle
- ✅ CSRF protection
- ✅ Secure password handling

---

## 👨‍💻 Author

**Hasan Younis Sammour**  
Laravel Authentication & Authorization Implementation  
🔗 GitHub: [https://github.com/HasanSammour](https://github.com/HasanSammour)  
📧 Email: hasansammour01@gmail.com  
🎓 University Training – Laravel {Back-End} Development

---

⭐ **Star this project if you found the authentication implementation helpful!**

---

**Happy Coding with Laravel! 🚀**
