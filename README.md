<div align="center">

# 🍽️ The Wandering Table

### A pop-up supper club website with online seat reservations and an admin dashboard

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-MariaDB-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind-CSS-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-Vanilla-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![HTML5](https://img.shields.io/badge/HTML5-Semantic-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-Grid%20%26%20Flexbox-1572B6?style=for-the-badge&logo=css3&logoColor=white)

![Language](https://img.shields.io/badge/Language-PHP_8.x-777BB4?logo=php&logoColor=white)
![Database](https://img.shields.io/badge/Database-MySQL-4479A1?logo=mysql&logoColor=white)
![Frontend](https://img.shields.io/badge/Frontend-Bootstrap_5-C2185B?logo=bootstrap&logoColor=white)
![Styling](https://img.shields.io/badge/Styling-Tailwind_CSS-06B6D4?logo=tailwindcss&logoColor=white)
![Status](https://img.shields.io/badge/Status-MVP_Completed-44cc11)

*A different dinner, every two weeks. Pick a themed menu, reserve your seats, show up hungry.*

[Features](#-features) • [Tech Stack](#-tech-stack) • [Getting Started](#-getting-started) • [Project Structure](#-project-structure) • [How It Works](#-how-it-works) • [Security](#-security)

</div>

---

## 📖 About

**The Wandering Table** is a multi-page website for a rotating pop-up supper club. Visitors can browse themed dinner menus, read the chefs' stories, look at photos from past dinners, and reserve seats through an online form. The reservations are saved in a MySQL database, and the club owner manages them from a password-protected admin page.

The project was built as a full-stack web development course project and deliberately uses **plain, beginner-friendly code** (no frameworks on the PHP or JavaScript side) so every line can be read, explained and discussed.

---

## ✨ Features

### 🌐 Public website
- 🏠 **Home page** with a hero banner, a "how it works" section and the next dinner
- 📜 **Themed menu cards** laid out with **CSS Grid**, with hover effects
- 🔎 **Menu filter** buttons (All / Meat / Vegetarian / Seafood) built with vanilla JavaScript
- 👩‍🍳 **Chef stories** page
- 📸 **Photo gallery** in a responsive grid
- 🪑 **Seat reservation form** with live price total, client-side and server-side validation
- 🧭 **Interactive navigation** that highlights the current page
- 📱 **Fully responsive** on phones, tablets and desktops

### 🔐 Admin area
- 🔑 Secure login (hashed passwords and sessions)
- 📋 View every reservation, newest first
- ✅ Confirm or ❌ cancel a reservation
- 🗑️ Delete a reservation (with a confirmation box)
- 🚪 Log out

---

## 🧰 Tech Stack

| Layer | Technology | Used for |
|---|---|---|
| Structure | **HTML5** | Semantic markup (`header`, `nav`, `main`, `section`, `article`, `figure`, `footer`) |
| Styling | **CSS3** (Grid + Flexbox) | Menu grid, gallery grid, chef and steps layouts, media queries |
| UI framework | **Bootstrap 5.3** | Navbar and reservation form components |
| Utility CSS | **Tailwind CSS** (CDN, `tw-` prefix) | Menu-card styling and hover effects |
| Interactivity | **Vanilla JavaScript** | DOM manipulation, filter, form validation, live total |
| Back end | **PHP** (mysqli) | Form handling, sessions, admin logic |
| Database | **MySQL / MariaDB** | Reservations and admin accounts |

---

## 🚀 Getting Started

### Prerequisites
- [XAMPP](https://www.apachefriends.org/) (Apache + MySQL + PHP), or any equivalent PHP/MySQL stack
- An internet connection (Bootstrap, Tailwind and the Google font load from CDNs)

### 1. Get the code
```bash
git clone https://github.com/yousseftamerv1/supper-club.git
```

### 2. Put it in the web folder

| System | Copy the project folder to |
|---|---|
| Windows | `C:\xampp\htdocs\supper-club` |
| Linux (XAMPP) | `/opt/lampp/htdocs/supper-club` |

`index.php` must sit **directly** inside the `supper-club` folder.

### 3. Start the servers
Open the XAMPP control panel and start **Apache** and **MySQL**.
On Linux: `sudo /opt/lampp/lampp start`

### 4. Create the database
1. Open `http://localhost/phpmyadmin`
2. Go to the **Import** tab
3. Choose `schema.sql` and click **Go**

### 5. Configure the connection (only if needed)
The defaults match XAMPP. If your MySQL user or password is different, edit `includes/db.php`:
```php
$host   = "localhost";
$user   = "root";
$pass   = "";
$dbname = "supper_club";
```

### 6. Open the site
| Page | URL |
|---|---|
| Website | `http://localhost/supper-club/` |
| Admin login | `http://localhost/supper-club/admin/login.php` |

### 🔑 Default admin account

| Username | Password |
|---|---|
| `admin` | `admin123` |

> ⚠️ **Change this password before putting the site online.** Generate a new hash with `password_hash("your-password", PASSWORD_DEFAULT)` and update the `admins` table in phpMyAdmin.

---

## 📁 Project Structure

```
supper-club/
├── index.php              # Home page
├── menus.php              # Menu cards (CSS Grid) + filter buttons
├── chefs.php              # Chef stories
├── gallery.php            # Photo gallery (CSS Grid)
├── reservation.php        # Reservation form + PHP handling (CREATE)
├── schema.sql             # Database tables + sample data
│
├── includes/
│   ├── db.php             # MySQL connection, session start, helpers
│   ├── menus.php          # The dinners (one PHP array, reused by 3 pages)
│   ├── header.php         # <head> + Bootstrap navbar (highlights current page)
│   └── footer.php         # Footer + scripts
│
├── admin/
│   ├── login.php          # Admin login
│   ├── index.php          # Reservations: READ, UPDATE (status), DELETE
│   └── logout.php         # End the session
│
├── css/style.css          # Custom CSS: variables, Grid, Flexbox, media queries
├── js/main.js             # Filter, validation, live total
└── images/                # Gallery and chef images (replace the placeholders)
```

---

## ⚙️ How It Works

```
Visitor ──► reservation.php ──► validate (PHP) ──► INSERT into MySQL
                                                       │
Admin ──► admin/login.php ──► session ──► admin/index.php
                                              │
                          SELECT • UPDATE status • DELETE
```

1. Every page includes `includes/db.php` first (connection + session), then sets its title and active nav item, then includes the shared header and footer.
2. The dinners are stored **once** in `includes/menus.php` and reused by the home page, the menu page and the reservation dropdown.
3. The reservation form is checked twice: by JavaScript for instant feedback, and by PHP for real protection.
4. After a successful submit, PHP redirects back to the page (Post/Redirect/Get) so a refresh never sends the form twice.

---

## 🛡️ Security

| Threat | Protection used |
|---|---|
| SQL injection | **Prepared statements** (`prepare`, `bind_param`) for every query that uses user data |
| Cross-site scripting (XSS) | All output passes through `htmlspecialchars` via the `e()` helper |
| Password theft | Passwords stored as **bcrypt hashes** (`password_hash` / `password_verify`) |
| Session fixation | `session_regenerate_id(true)` on login |
| Unauthorised access | `require_admin()` guards every admin page; admin links are hidden from visitors |
| Bad input | Server-side validation of every field, plus client-side validation for usability |

---

## ✅ Requirements Checklist

| Requirement | Where it is met |
|---|---|
| Themed menu-card layout with **CSS Grid** | `.menu-grid` in `css/style.css`, used in `menus.php` |
| **Responsive** design | `auto-fit` / `minmax` grid, Flexbox wrapping, media queries, collapsing navbar |
| Navigation that **highlights the current page** | `active()` in `includes/header.php` + `.nav-link.active` in CSS |
| **Bootstrap** for navbar and form | `includes/header.php`, `reservation.php` |
| **Tailwind** utilities for menu cards and hover effects | `menus.php` (`tw-` prefixed classes) |
| Reservation form handled by **PHP** | `reservation.php` |
| Data stored in a **MySQL** table | `reservations` table in `schema.sql` |
| **Admin view** for managing reservations | `admin/` folder |
| **JavaScript** DOM manipulation and validation | `js/main.js` |
| **Documented code** in an organised folder structure | Comments throughout, folders as shown above |

---

## 🧩 Good to Know

- **Tailwind + Bootstrap together:** both frameworks have a class called `collapse`, which would hide the navbar. The project avoids this by giving Tailwind a `tw-` prefix and turning off its style reset (see `includes/header.php`).
- **No emails are sent.** Confirming or cancelling a reservation only changes its status in the database.
- **Images are placeholders.** Replace the SVG files in `images/` with real photos and update the file names in `gallery.php` and `chefs.php` if the extensions change.
- **Prices are in EGP** and the dinners are sample content. Edit them in `includes/menus.php`.

---

## 🗺️ Possible Improvements

- Email notifications when a reservation is confirmed or cancelled
- Seat limits per dinner so a dinner can sell out
- Add, edit and delete dinners from the admin page
- CSRF tokens on the admin forms
- Pagination and search in the admin table

---


Web Development Course Project, [Your University], 2026/2027

---

## 📄 License

This project was created for educational purposes. Feel free to study it, learn from it and build on it.
