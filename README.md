# Graviton Sports - Dynamic Website Project

## 📋 Project Overview
A complete dynamic website built with HTML, CSS, JavaScript, PHP, and MySQL demonstrating all core web development concepts required for academic viva.

**Theme:** Graviton Sports - Premium Sportswear Manufacturing & Export Company

---

## 🎯 Project Objectives Met

### ✅ Technologies Used
- **Frontend:** HTML5, CSS3, JavaScript
- **Backend:** PHP 8.x
- **Database:** MySQL (via XAMPP)
- **Styling:** Custom CSS with dark theme and red accents

### ✅ Core Features Implemented

#### 1. **Form Handling (POST Method)**
- **POST Method:** All forms (login, contact) use secure POST method
- **Data Security:** Form data hidden in request body, not visible in URL

#### 2. **Form Validations**

**Frontend Validation (JavaScript):**
- Name validation (only letters and spaces)
- Email format validation
- Password minimum 6 characters
- Required field checks
- Located in: `script.js`

**Backend Validation (PHP):**
- Re-validates all frontend checks
- Email format verification using `filter_var()`
- Data sanitization using `htmlspecialchars()`
- SQL injection prevention using prepared statements
- Located in: All PHP files

#### 3. **Sessions Implementation**
- **User Sessions:** Stores user_id, user_name, user_email, login_time
- **Admin Sessions:** Stores admin status, admin_email, admin_login_time
- **Session Protection:** Dashboard pages redirect to login if not authenticated
- **Session Functions:** `session_start()`, `$_SESSION[]`, `session_destroy()`

#### 4. **Cookies Implementation**
- **"Remember Me" Feature:** Optional cookie creation on login
- **Cookie Data:** Stores username and last login time
- **Cookie Expiry:** 30 days (86400 * 30 seconds)
- **Cookie Display:** Shown on dashboard and login pages
- **Cookie Deletion:** Removed on logout using `setcookie()` with past expiry

#### 5. **Logout Functionality**
- Destroys all session data using `session_destroy()`
- Deletes cookies by setting expiry to past time
- Redirects to login page
- Located in: `logout.php` and `admin/logout.php`

---

## 📁 Website Structure

### Pages Overview

| Page | File | Method | Purpose |
|------|------|--------|---------|
| **Home** | `index.html` | - | Landing page with navigation |
| **Login** | `login.php` | POST | User login with sessions & cookies |
| **Dashboard** | `dashboard.php` | - | User dashboard (session protected) |
| **Contact** | `contact.php` | POST | Contact form with validation |
| **Admin Login** | `admin/login.php` | POST | Admin authentication (centered) |
| **Admin Dashboard** | `admin/index.php` | - | View contact messages only |
| **Logout** | `logout.php` | - | Destroy session & cookies |

**Note:** `register.php` exists for testing but is not in main navigation

---

## 🗄️ Database Structure

**Database Name:** `graviton_db`

### Tables

#### 1. `users` Table
```sql
- id (INT, PRIMARY KEY, AUTO_INCREMENT)
- name (VARCHAR 100, NOT NULL)
- email (VARCHAR 120, UNIQUE, NOT NULL)
- password_hash (VARCHAR 255, NOT NULL)
- created_at (TIMESTAMP, DEFAULT CURRENT_TIMESTAMP)
```

#### 2. `contacts` Table
```sql
- id (INT, PRIMARY KEY, AUTO_INCREMENT)
- name (VARCHAR 100, NOT NULL)
- email (VARCHAR 120, NOT NULL)
- message (TEXT, NOT NULL)
- created_at (TIMESTAMP, DEFAULT CURRENT_TIMESTAMP)
```

---

## 🔐 Security Features

1. **Password Hashing:** `password_hash()` and `password_verify()`
2. **SQL Injection Prevention:** Prepared statements with `mysqli_prepare()`
3. **XSS Prevention:** `htmlspecialchars()` for all output
4. **Session Security:** Protected pages with authentication checks
5. **Input Sanitization:** `trim()`, `filter_var()`, regex patterns

---

## 🚀 Setup Instructions

### Prerequisites
- XAMPP (Apache + MySQL)
- Web Browser (Chrome, Firefox, Edge)

### Installation Steps

1. **Install XAMPP**
   - Download from https://www.apachefriends.org/
   - Install to default location `C:\xampp`

2. **Place Project Files**
   ```
   C:\xampp\htdocs\graviton\
   ```

3. **Start Services**
   - Open XAMPP Control Panel
   - Start Apache
   - Start MySQL

4. **Access Website**
   - Open browser
   - Navigate to: `http://localhost/graviton/index.html`

5. **Database Auto-Creation**
   - Database and tables are created automatically on first use
   - No manual SQL import needed

---

## 👤 Default Credentials

### Admin Access
- **Email:** admin@gmail.com
- **Password:** admin123
- **Login URL:** http://localhost/graviton/admin/login.php

### User Testing
- Register via: http://localhost/graviton/register.php (for testing)
- Login via: http://localhost/graviton/login.php

---

## 🎓 Viva Preparation - Key Points

### 1. GET vs POST Method
**Question:** What is the difference between GET and POST?

**Answer:**
- **GET:** Data visible in URL, used for retrieving data, not secure for passwords
- **POST:** Data hidden in request body, used for submitting data, secure for sensitive info
- **Our Project:** Uses POST for all forms (login, contact) for security

### 2. Frontend vs Backend Validation
**Question:** Why do we need backend validation if we have frontend validation?

**Answer:**
- Frontend validation can be bypassed by disabling JavaScript
- Backend validation ensures data integrity on server
- Both are necessary for complete security
- **Example:** Try submitting form with browser dev tools

### 3. Sessions Explanation
**Question:** How do sessions work?

**Answer:**
- `session_start()` creates/resumes session
- `$_SESSION[]` stores data on server
- Session ID stored in cookie on client
- `session_destroy()` removes all session data
- **Demo:** Login and check dashboard access

### 4. Cookies Explanation
**Question:** What are cookies and how are they different from sessions?

**Answer:**
- **Cookies:** Stored on client browser, can persist after browser close
- **Sessions:** Stored on server, destroyed when browser closes
- **Use Case:** "Remember Me" feature uses cookies
- **Demo:** Check "Remember Me" and see cookie data

### 5. Security Measures
**Question:** What security measures did you implement?

**Answer:**
- Password hashing with `password_hash()`
- Prepared statements prevent SQL injection
- `htmlspecialchars()` prevents XSS attacks
- Session protection on dashboard pages
- Input validation on both frontend and backend

---

## 📊 Project Statistics

- **Total Pages:** 7 main pages (4 user + 3 admin)
- **PHP Files:** 6 main files
- **JavaScript Functions:** 2 validation functions
- **Database Tables:** 2
- **Form Methods:** POST for all forms
- **Validation Layers:** 2 (Frontend + Backend)
- **Authentication Systems:** 2 (User + Admin)

---

## 🎨 Design Features

- **Theme:** Dark background with red (#e61c24) accents
- **Typography:** Chakra Petch (headings), Inter (body)
- **Responsive:** Mobile-friendly design
- **Icons:** Font Awesome 6.4.0
- **UI Style:** Modern, professional, tech-inspired
- **Navigation:** HOME, LOGIN, ABOUT + CONTACT button (no SHOP button)

---

## 📝 File Structure

```
graviton/
├── index.html              # Home page
├── login.php               # Login (Sessions & Cookies)
├── dashboard.php           # User dashboard (Protected)
├── contact.php             # Contact form
├── logout.php              # Logout handler
├── register.php            # Registration (for testing only)
├── db.php                  # Database connection & setup
├── style.css               # All styling
├── script.js               # JavaScript validations
├── admin/
│   ├── login.php           # Admin login (centered)
│   ├── index.php           # Admin dashboard (messages only)
│   └── logout.php          # Admin logout
├── images/                 # Logo and images
├── about.html              # About page
├── manufacturing.html      # Manufacturing page
├── collection.html         # Collection page
├── product-detail.html     # Product detail page
└── README.md               # This file
```

---

## 🔧 Configuration

### Database Settings (db.php)
```php
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';              // Empty for XAMPP default
$DB_NAME = 'graviton_db';
```

### Admin Credentials (db.php)
```php
$ADMIN_EMAIL = 'admin@gmail.com';
$ADMIN_PASS = 'admin123';
```

---

## 🧪 Testing Checklist

### User Flow
- [ ] Register new user (via register.php)
- [ ] Login with credentials
- [ ] Check "Remember Me" and verify cookie
- [ ] View dashboard with session data
- [ ] Submit contact form
- [ ] Logout and verify session destroyed

### Admin Flow
- [ ] Login to admin panel (centered form)
- [ ] View contact messages in dashboard
- [ ] Check session protection
- [ ] Logout

### Validation Testing
- [ ] Try empty fields (frontend validation)
- [ ] Try invalid email format
- [ ] Try short password (< 6 chars)
- [ ] Disable JavaScript and test backend validation

---

## 💡 Key Learning Outcomes

1. **Form Handling:** Understanding POST method for secure data submission
2. **Validation:** Implementing dual-layer validation
3. **Sessions:** Managing user authentication state
4. **Cookies:** Persistent data storage on client
5. **Security:** Protecting against common vulnerabilities
6. **Database:** CRUD operations with MySQL
7. **PHP:** Server-side programming fundamentals

---

## 📞 Support

For any issues or questions:
- Check XAMPP services are running
- Verify database connection in `db.php`
- Check browser console for JavaScript errors
- Ensure PHP version 7.4 or higher

---

## 🎯 Viva Quick Reference

**Most Important Concepts:**
1. POST method for secure form submission
2. Why backend validation is necessary
3. How sessions work
4. Difference between sessions and cookies
5. Security measures implemented

**Demo Flow for Viva:**
1. Show home page (HOME, LOGIN, ABOUT, CONTACT button)
2. Register a new user (register.php)
3. Login and show session data on dashboard
4. Show cookie data if "Remember Me" checked
5. Submit contact form
6. Logout and show session destroyed
7. Login to admin panel (centered form)
8. Show contact messages in admin dashboard (only MESSAGES and LOGOUT shown)

---

## ✅ Project Completion Status

- [x] Home Page (updated navigation)
- [x] Login Page (Sessions & Cookies)
- [x] Dashboard (Session Protected)
- [x] Contact Form (Validation, sends to admin)
- [x] Admin Login (Centered, Professional)
- [x] Admin Dashboard (Shows Messages Only)
- [x] Logout Functionality
- [x] Database Integration
- [x] Frontend Validation
- [x] Backend Validation
- [x] Security Implementation
- [x] Professional UI Design
- [x] All Pages Updated (CONTACT button, no SHOP)

---

**Project Completed:** ✅ Ready for Viva Presentation

**Developed By:** Student Name  
**Course:** Web Development  
**Technologies:** HTML, CSS, JavaScript, PHP, MySQL  
**Date:** 2024
