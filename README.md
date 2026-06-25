# 🇮🇳 Incredible India – Tourism Management System

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=flat-square&logo=php)
![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-4479A1?style=flat-square&logo=mysql)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=flat-square&logo=bootstrap)
![jQuery](https://img.shields.io/badge/jQuery-3.7-0769AD?style=flat-square&logo=jquery)
![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)

> **"Discover the Soul of India"**  
> A full-stack, production-quality Tourism Management System themed around India's rich cultural heritage, built for resume-grade portfolio projects targeting top tech companies.

---

## 🗂️ Table of Contents

- [Features](#features)
- [Tech Stack](#tech-stack)
- [Database Schema](#database-schema)
- [Installation](#installation)
- [Credentials](#credentials)
- [Project Structure](#project-structure)
- [Security Features](#security-features)
- [Future Enhancements](#future-enhancements)
- [Screenshots](#screenshots)
- [License](#license)

---

## ✨ Features

### 👤 User Side
| Feature | Description |
|---|---|
| 🏠 Hero Carousel | 3-slide fullscreen hero with Rajasthan, Kerala, Ladakh |
| 🔍 Smart Search | Filter by destination, type, region, price range |
| 🗺️ Region Cards | North, South, East, West, Northeast India |
| 📦 Package Catalog | Paginated cards with discount badges |
| 📄 Package Details | Rich itinerary, features, availability checker |
| 💰 Price Calculator | Dynamic total = persons × price (real-time JS) |
| 📅 AJAX Availability | Live check before booking — green/red badge |
| 🎫 Booking System | Full booking form with date validation |
| ❤️ Wishlist | AJAX add/remove with heart toggle |
| ⭐ Reviews & Ratings | 5-star reviews with admin moderation |
| 📜 Tour History | View all bookings with cancel functionality |
| 🎫 Support Tickets | Raise, track, view admin replies |
| 📩 Enquiry Form | For non-logged-in guests |
| 👤 Profile Management | Edit name, mobile, upload photo |
| 🔐 Auth System | Modal login/register with password_hash |

### 🛡️ Admin Panel
| Feature | Description |
|---|---|
| 📊 Dashboard | Stats cards + Chart.js bar/doughnut charts |
| 📦 Package CRUD | Create/Edit/Delete with Quill.js rich editor |
| 👥 User Management | View, search, delete users (with safeguards) |
| 📅 Booking Manager | Inline status update; simulated email confirmation |
| 📩 Enquiries | View, mark reviewed, delete |
| 🎫 Support Tickets | Reply, update status (Open/In Progress/Resolved) |
| ⭐ Reviews | Approve/reject user reviews |
| 📝 CMS Pages | Edit About, Privacy, Terms, Contact via Quill |
| 👤 Admin Profile | Edit name, email, upload photo |

---

## 🛠️ Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP 8.x with PDO (prepared statements) |
| Database | MySQL 5.7+ / MariaDB 10.x |
| Frontend | Bootstrap 5.3, HTML5, CSS3 |
| JavaScript | jQuery 3.7, vanilla JS |
| Icons | Font Awesome 6 |
| Animations | WOW.js + Animate.css |
| Charts | Chart.js 4.x |
| Rich Editor | Quill.js 1.3 |
| Typography | Google Fonts (Poppins + Playfair Display) |

---

## 🗃️ Database Schema

```
incredible_india_tms
├── admin              — Admin accounts
├── tblusers           — Registered travelers
├── tbltourpackages    — Tour packages (10 India-specific seeded)
├── tblbooking         — Bookings with status (0=Pending, 1=Confirmed, 2=Cancelled)
├── tblenquiry         — Guest enquiries
├── tblissues          — User support tickets
├── tblpages           — CMS content (About, Privacy, Terms, Contact)
├── tblreviews         — Package reviews with approval
├── tblwishlist        — User wishlists (unique per user+package)
└── tblnewsletter      — Newsletter subscribers
```

---

## ⚙️ Installation

### Prerequisites
- XAMPP / WAMP / LAMP (PHP 8.x + MySQL 5.7+)
- Apache mod_rewrite enabled

### Step 1 — Clone / Copy
```
Place the project folder inside: C:/xampp/htdocs/incredible-india-tms/
```

### Step 2 — Create Database
```sql
-- In phpMyAdmin or MySQL CLI:
-- Import the file:
database/incredible_india_tms.sql
```

### Step 3 — Configure Database
Edit `includes/config.php` and `admin/includes/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // your MySQL username
define('DB_PASS', '');            // your MySQL password
define('DB_NAME', 'incredible_india_tms');
define('SITE_URL', 'http://localhost/incredible-india-tms');
```

### Step 4 — Set Correct Passwords (IMPORTANT)
Visit: `http://localhost/incredible-india-tms/setup/generate_passwords.php`

This automatically generates and applies correct bcrypt password hashes to the database.

> After running, delete or restrict `setup/generate_passwords.php` in production.

### Step 5 — Create Upload Directories
The following directories are created automatically, but you can pre-create them:
```
admin/packageimages/
admin/profileimages/
uploads/userprofile/
```

### Step 6 — Access the Application
| URL | Purpose |
|---|---|
| `http://localhost/incredible-india-tms/` | Main site (Homepage) |
| `http://localhost/incredible-india-tms/admin/` | Admin login |

---

## 🔐 Credentials

### Admin
| Field | Value |
|---|---|
| URL | `/admin/index.php` |
| Username | `admin` |
| Password | `Admin@1234` |

### Demo User
| Field | Value |
|---|---|
| Email | `rahul@example.com` |
| Password | `User@1234` |

> Run `setup/generate_passwords.php` first to activate these credentials.

---

## 📁 Project Structure

```
incredible-india-tms/
├── admin/
│   ├── index.php               ← Admin Login
│   ├── dashboard.php           ← Dashboard + Chart.js
│   ├── create-package.php      ← Create Tour Package
│   ├── manage-packages.php     ← Package CRUD
│   ├── update-package.php      ← Edit Package
│   ├── manage-users.php        ← User Management
│   ├── manage-bookings.php     ← Booking Manager
│   ├── user-bookings.php       ← Per-User Bookings
│   ├── manage-enquiries.php    ← Enquiry Manager
│   ├── manageissues.php        ← Support Tickets
│   ├── updateissue.php         ← Reply to Ticket
│   ├── manage-reviews.php      ← Review Moderation
│   ├── manage-pages.php        ← CMS Editor
│   ├── profile.php             ← Admin Profile
│   ├── change-password.php     ← Change Password
│   ├── forgot-password.php     ← Reset Password
│   ├── logout.php
│   └── includes/
│       ├── config.php
│       ├── header.php
│       └── footer.php
├── includes/
│   ├── config.php              ← Main config + PDO + helpers
│   ├── header.php              ← Navbar + modals trigger
│   ├── footer.php              ← Footer + scripts
│   ├── signin.php              ← Login modal + handler
│   ├── signup.php              ← Register modal + handler
│   └── write-us.php            ← Support ticket modal
├── css/
│   └── style.css               ← India-themed custom CSS
├── database/
│   └── incredible_india_tms.sql ← Full schema + seed data
├── setup/
│   └── generate_passwords.php  ← Password hash generator
├── index.php                   ← Homepage
├── package-list.php            ← Package listing + filters
├── package-details.php         ← Package detail + booking
├── check_availability.php      ← AJAX availability endpoint
├── toggle_wishlist.php         ← AJAX wishlist toggle
├── tour-history.php            ← User booking history
├── wishlist.php                ← User wishlist page
├── issuetickets.php            ← Support tickets
├── enquiry.php                 ← Guest enquiry
├── profile.php                 ← User profile
├── change-password.php         ← Change password
├── forgot-password.php         ← Reset password
├── page.php                    ← CMS pages
├── thankyou.php                ← Booking confirmation
├── logout.php
└── .htaccess                   ← Security rules
```

---

## 🛡️ Security Features

| Category | Implementation |
|---|---|
| SQL Injection | PDO prepared statements with named placeholders on ALL queries |
| XSS Prevention | `htmlspecialchars()` / `e()` on ALL output; `html_entity_decode()` for stored HTML |
| CSRF Protection | Token generated per session, validated on every POST form |
| Password Security | `password_hash(PASSWORD_DEFAULT)` + `password_verify()` — never plain text |
| File Upload | MIME type validation via `finfo`, extension check, UUID rename, size limit |
| Session Security | `session_regenerate_id(true)` on login, 30-min timeout, `session_destroy()` on logout |
| Input Casting | All URL parameters cast with `intval()` |
| Directory Protection | `.htaccess` blocks direct access to includes/, SQL files, logs |
| Security Headers | X-XSS-Protection, X-Frame-Options, X-Content-Type-Options |

---

## 🚀 Future Enhancements

1. **PHPMailer Integration** — Real email confirmation on booking + OTP-based password reset
2. **Razorpay Payment Gateway** — Online payment processing for bookings
3. **Google Maps API** — Interactive tour destination maps
4. **SMS Notifications** — Twilio integration for booking alerts
5. **Multi-language Support** — Hindi + regional languages via i18n
6. **PWA Support** — Service workers for offline package browsing
7. **Advanced Analytics** — Revenue charts, conversion funnel, user retention
8. **Coupon/Discount System** — Promo codes with usage limits
9. **Tour Guide Management** — Guide profiles linked to packages
10. **Mobile App (React Native)** — Cross-platform companion app

---

## 📸 Screenshots

> *Screenshots can be added here after deployment. Suggested captures:*
> - Homepage hero carousel with search bar
> - Package listing with filter sidebar
> - Package details with booking form + availability badge
> - Admin dashboard with Chart.js analytics
> - Mobile responsive view

---

## 📜 License

MIT License — Free to use for educational and portfolio purposes.

---

## 🙏 Acknowledgements

- **Ministry of Tourism, India** — "Incredible India" branding inspiration
- **Unsplash** — Beautiful India destination photography
- **Bootstrap Team** — UI framework
- **Chart.js** — Dashboard analytics visualization
- **Quill.js** — Rich text editing for admin CMS

---

*Built with ❤️ for Bharat — showcasing India's beauty through modern web technology.*
