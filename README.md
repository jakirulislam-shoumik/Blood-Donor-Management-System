# LifeDrop – Blood Donor Management System

**Web Engineering কোর্স প্রজেক্ট** · ডায়নামিক ওয়েব অ্যাপ্লিকেশন (HTML, CSS, JavaScript, PHP, MySQL)

## ১. প্রজেক্ট পরিচিতি

**সমস্যা:** জরুরি মুহূর্তে নির্দিষ্ট গ্রুপের রক্তদাতা খুঁজে পাওয়া কঠিন। তথ্য থাকে ফেসবুক পোস্ট, খাতা বা ব্যক্তিগত কন্টাক্টে ছড়িয়ে।

**সমাধান:** LifeDrop একটি কেন্দ্রীয় ডোনার ডিরেক্টরি। যে কেউ রক্তের গ্রুপ ও শহর দিয়ে ডোনার খুঁজতে পারে। রেজিস্টার করা ইউজাররা ডোনারের তথ্য যোগ, সম্পাদনা ও মুছতে পারে। শেষ রক্তদানের তারিখ থেকে সিস্টেম নিজেই দেখায় ডোনার এখন দিতে পারবেন কি না (ডিফল্ট ১২০ দিন বিশ্রাম, `config.php` তে বদলানো যায়)।

## ২. Requirement চেকলিস্ট

| প্রয়োজনীয়তা | কীভাবে পূরণ হয়েছে | ফাইল |
|---|---|---|
| ডায়নামিক সাইট (HTML, CSS, JS + PHP + ডাটাবেস) | PHP + PDO + MySQL; ফ্রন্টএন্ডে ভ্যানিলা CSS/JS | সব ফাইল |
| **Create** | নতুন ডোনার যোগ | `donor_add.php` |
| **Read** | তালিকা + সার্চ/ফিল্টার/পেজিনেশন, বিস্তারিত পেজ, ড্যাশবোর্ড | `index.php`, `donor_view.php`, `dashboard.php` |
| **Update** | ডোনারের তথ্য সম্পাদনা | `donor_edit.php` |
| **Delete** | কনফার্মেশনসহ মুছে ফেলা (POST + CSRF) | `donor_delete.php` |
| **Register** | নাম, ইমেইল, পাসওয়ার্ড (bcrypt হ্যাশ) | `register.php` |
| **Login / Logout** | সেশন-ভিত্তিক লগইন | `login.php`, `logout.php` |
| Database Design / ER Diagram | ৩টি টেবিল, রিলেশন, SQL স্কিমা | `database/schema.sql`, `docs/er_diagram.png` / `.svg` |

## ৩. ফিচার

- রক্তের গ্রুপ, নাম/শহর ও "শুধু available" দিয়ে সার্চ; পেজিনেশন
- গেস্টদের জন্য ফোন নম্বর মাস্ক করা (`01711••••••`), লগইন করলে পুরো নম্বর দেখা যায়
- স্ট্যাটাস ব্যাজ: **Available** / **Resting until …** / **Unavailable**
- দুই ধরনের রোল: `user` শুধু নিজের রেকর্ড পরিচালনা করে, `admin` সবার রেকর্ড
- ড্যাশবোর্ডে গ্রুপ অনুযায়ী গণনা (`GROUP BY` + `LEFT JOIN`)
- রেসপন্সিভ ডিজাইন (মোবাইলে টেবিল কার্ড হয়ে যায়) এবং ডার্ক মোড
- ক্লায়েন্ট-সাইড JS: পাসওয়ার্ড Show/Hide, পাসওয়ার্ড মিল চেক, ডিলিট কনফার্ম, ফোন নম্বর ফরম্যাটিং, অক্ষর কাউন্টার, মোবাইল মেনু

## ৪. চালানোর নিয়ম (XAMPP / WAMP / Laragon)

1. XAMPP খুলে **Apache** ও **MySQL** চালু করো।
2. এই ফোল্ডারটি (`blood-donor-app`) `C:\xampp\htdocs\` এর ভেতরে কপি করো।
3. ব্রাউজারে `http://localhost/phpmyadmin` খুলে **Import** ট্যাবে `database/schema.sql` সিলেক্ট করে **Go** চাপো। এতে `blood_donor_db` ডাটাবেস, টেবিল ও ডেমো ডেটা তৈরি হবে।
4. `config.php` খুলে দেখো `user`/`pass` ঠিক আছে কি না (XAMPP এর ডিফল্ট: `root` ও খালি পাসওয়ার্ড)। MySQL পোর্ট ৩৩০৬ না হলে `port` বদলাও।
5. `http://localhost/blood-donor-app/` খোলো।

**ডেমো অ্যাকাউন্ট**

| রোল | ইমেইল | পাসওয়ার্ড |
|---|---|---|
| Admin | `admin@example.com` | `admin123` |
| User | `demo@example.com` | `demo1234` |

**"Database connection failed" দেখালে:** MySQL চালু আছে কি না, `schema.sql` ইমপোর্ট হয়েছে কি না এবং `config.php` এর তথ্য ঠিক আছে কি না দেখো। `debug => true` থাকলে এররের বিস্তারিত পেজেই দেখা যাবে।

### MySQL ছাড়া দ্রুত টেস্ট (SQLite মোড)

PHP 8+ (`pdo_sqlite` সহ) থাকলে MySQL ছাড়াই চালানো যায়; প্রথমবার চালালে `database/app.sqlite` নিজে তৈরি হয়।

```bash
# Linux / macOS
LIFEDROP_DB_DRIVER=sqlite php -S localhost:8000

# Windows (PowerShell)
$env:LIFEDROP_DB_DRIVER="sqlite"; php -S localhost:8000
```

তারপর `http://localhost:8000` খোলো। সাবমিশনের জন্য মূল ডাটাবেস MySQL-ই ব্যবহার করো।

## ৫. ডাটাবেস ডিজাইন

ER Diagram: `docs/er_diagram.png` (ভেক্টর সংস্করণ: `docs/er_diagram.svg`)

![ER Diagram](docs/er_diagram.png)

### রিলেশনশিপ

- **users (1) — (N) donors:** একজন ইউজার অনেক ডোনার রেকর্ড যোগ করতে পারে। `donors.user_id` → `users.id`, `ON DELETE CASCADE` (ইউজার মুছলে তার রেকর্ডও মুছে যায়)।
- **blood_groups (1) — (N) donors:** একটি গ্রুপে অনেক ডোনার থাকতে পারে। `donors.blood_group_id` → `blood_groups.id`, `ON DELETE RESTRICT` (ডোনার থাকলে গ্রুপ মোছা যাবে না)।

### ডাটা ডিকশনারি

**users**

| কলাম | টাইপ | বিবরণ |
|---|---|---|
| id | INT UNSIGNED, PK, AUTO_INCREMENT | |
| name | VARCHAR(100) | |
| email | VARCHAR(150), UNIQUE | লগইন আইডি |
| password_hash | VARCHAR(255) | `password_hash()` (bcrypt) |
| role | ENUM('admin','user') | ডিফল্ট `user` |
| created_at | TIMESTAMP | |

**blood_groups**

| কলাম | টাইপ | বিবরণ |
|---|---|---|
| id | TINYINT UNSIGNED, PK | |
| name | VARCHAR(3), UNIQUE | A+, A-, B+, B-, AB+, AB-, O+, O- |

**donors**

| কলাম | টাইপ | বিবরণ |
|---|---|---|
| id | INT UNSIGNED, PK | |
| user_id | INT UNSIGNED, FK → users.id | রেকর্ডের মালিক |
| blood_group_id | TINYINT UNSIGNED, FK → blood_groups.id | |
| full_name | VARCHAR(100) | |
| phone | VARCHAR(20) | `01XXXXXXXXX` ফরম্যাটে সেভ হয় |
| city | VARCHAR(80), INDEX | |
| last_donation_date | DATE, NULL | |
| is_available | TINYINT(1) | ১ = দিতে ইচ্ছুক |
| notes | VARCHAR(255), NULL | |
| created_at, updated_at | TIMESTAMP | |

**নর্মালাইজেশন:** রক্তের গ্রুপ আলাদা `blood_groups` টেবিলে রাখা হয়েছে, যাতে একই মান বারবার টেক্সট হিসেবে না জমে (ডুপ্লিকেশন ও টাইপো এড়াতে)। প্রতিটি টেবিলে নন-কী কলাম সরাসরি PK-এর ওপর নির্ভরশীল, তাই স্কিমা 3NF অনুসরণ করে।

## ৬. নিরাপত্তা ব্যবস্থা

| ঝুঁকি | প্রতিরোধ |
|---|---|
| SQL Injection | সব কোয়েরি PDO prepared statement দিয়ে |
| Plain-text পাসওয়ার্ড | `password_hash()` / `password_verify()` (bcrypt) |
| XSS | ইউজারের ডেটা প্রিন্টের আগে `e()` (`htmlspecialchars`) |
| CSRF | প্রতিটি POST ফর্মে টোকেন + `hash_equals` চেক |
| Session fixation | লগইন/রেজিস্টারের পর `session_regenerate_id(true)`; কুকি `HttpOnly` + `SameSite=Lax` |
| অননুমোদিত অ্যাক্সেস | `require_login()` ও `can_manage()` (মালিক বা admin), অন্যথায় 403 |
| GET দিয়ে ডিলিট / জোর করে লগআউট | `donor_delete.php` ও `logout.php` শুধু POST + CSRF |
| Brute-force | ৫ বার ভুল করলে সেশনে ৬০ সেকেন্ড লক |
| Open redirect | লগইনের `?next=` শুধু অ্যাপের নিজস্ব পেজে অনুমোদিত |
| ফাইল ফাঁস | `includes/` ও `database/` ফোল্ডারে `.htaccess` দিয়ে সরাসরি অ্যাক্সেস বন্ধ |

> সাবমিশনের আগে `config.php` তে `'debug' => false` করে দিও।

## ৭. ফোল্ডার স্ট্রাকচার

```
blood-donor-app/
├── index.php            # হোম: সার্চ + ডোনার তালিকা (Read)
├── register.php         # নতুন অ্যাকাউন্ট
├── login.php            # লগইন
├── logout.php           # লগআউট (POST)
├── dashboard.php        # ইউজারের রেকর্ড + পরিসংখ্যান
├── donor_add.php        # Create
├── donor_view.php       # Read (বিস্তারিত)
├── donor_edit.php       # Update
├── donor_delete.php     # Delete (POST)
├── config.php           # ডাটাবেস ও অ্যাপ সেটিংস
├── includes/
│   ├── db.php           # PDO কানেকশন
│   ├── helpers.php      # সেশন, CSRF, auth, ভ্যালিডেশন
│   ├── header.php / footer.php / donor_form.php
├── assets/
│   ├── css/style.css
│   └── js/app.js
├── database/
│   ├── schema.sql           # MySQL স্কিমা + সিড ডেটা
│   └── schema_sqlite.sql    # SQLite সংস্করণ (দ্রুত টেস্টের জন্য)
└── docs/
    ├── er_diagram.png
    └── er_diagram.svg
```

## ৮. ভাইভায় যে প্রশ্নগুলো আসতে পারে

- **পাসওয়ার্ড কীভাবে সেভ হয়?** bcrypt হ্যাশ হিসেবে। লগইনের সময় `password_verify()` দিয়ে মেলানো হয়, আসল পাসওয়ার্ড কোথাও থাকে না।
- **SQL Injection কীভাবে ঠেকানো হয়েছে?** ইউজারের ইনপুট কখনো SQL স্ট্রিংয়ে জোড়া লাগানো হয়নি; সবখানে `?` প্লেসহোল্ডার ও `execute([...])`।
- **Edit/Delete কে করতে পারে?** রেকর্ডের মালিক বা admin। চেকটা সার্ভারে (`can_manage()`) হয়, শুধু বাটন লুকানো নয়।
- **CSRF কী এবং কীভাবে ঠেকানো হয়েছে?** অন্য সাইট থেকে ইউজারের হয়ে ফর্ম সাবমিট করানোর চেষ্টা। প্রতিটি ফর্মে সেশন-ভিত্তিক গোপন টোকেন থাকে, না মিললে রিকোয়েস্ট বাতিল।
- **কেন দুই ধরনের ভ্যালিডেশন (JS + PHP)?** JS দ্রুত ফিডব্যাক দেয়, কিন্তু ব্রাউজারে বন্ধ বা বাইপাস করা যায়; তাই চূড়ান্ত ভ্যালিডেশন সার্ভারে (`validate_donor()`)।

## ৯. ভবিষ্যৎ উন্নতির ধারণা

- রক্তের অনুরোধ (blood request) টেবিল ও ডোনারদের সাথে ম্যাচিং
- রক্তদানের ইতিহাসের আলাদা `donations` টেবিল
- ইমেইল ভেরিফিকেশন ও পাসওয়ার্ড রিসেট
- এলাকা/জেলা-ভিত্তিক ফিল্টারের জন্য আলাদা `cities` টেবিল
