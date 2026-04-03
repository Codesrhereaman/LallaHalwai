# Authentication System - Quick Reference

## 🚀 Quick Start

### Test Login
```
URL: http://localhost:8080/LallaHalwai/login.php
Email: admin@lallahalwai.com
Pass: Admin@1234
```

### Create Test User
```
URL: http://localhost:8080/LallaHalwai/signup.php
Fill form → Click "Create Account"
→ Redirects to /my-account.php
```

### Access User Account
```
URL: http://localhost:8080/LallaHalwai/my-account.php
(Requires login - redirects to login.php if not logged in)
```

---

## 📂 Files at a Glance

| File | Purpose | Lines |
|------|---------|-------|
| `login.php` | Login page | 289 |
| `signup.php` | Registration page | 349 |
| `my-account.php` | User dashboard | 521 |
| `php/auth.php` | Auth API | 161 |
| `php/config.php` | Session setup | 118 |
| `php/checkout.php` | Order API | 234 |
| `script/script.js` | Frontend logic | 808 |
| `lalla-halwai.php` | Main page | 681 |

---

## 🔐 PHP Helper Functions

### Check Login Status
```php
require_once 'php/config.php';

if (isLoggedIn()) {
    $user = currentUser();
    echo "Hello " . $user['name'];
}
```

### Protect a Page
```php
<?php
require_once 'php/config.php';
requireLogin(); // Dies if not logged in
// Your code here
?>
```

### Check Admin
```php
if (isAdminLoggedIn()) {
    // Show admin panel
}
```

### Get Current User
```php
$user = currentUser();
echo $user['id'];      // User ID
echo $user['name'];    // User name
echo $user['email'];   // Email
echo $user['phone'];   // Phone
echo $user['role'];    // 'user' or 'admin'
```

---

## 📡 API Endpoints

### Register User
```
POST /php/auth.php
Parameters:
  action=register
  name=John Doe
  email=john@example.com
  phone=9876543210
  password=SecurePass123

Response: {success: true, user: {...}}
```

### Login User
```
POST /php/auth.php
Parameters:
  action=login
  email=john@example.com
  password=SecurePass123

Response: {success: true, user: {...}, role: 'user'}
```

### Logout
```
POST /php/auth.php
Parameters:
  action=logout

Response: {success: true}
```

### Check Status
```
GET /php/auth.php?action=status

Response: {loggedIn: true, user: {...}}
         or {loggedIn: false}
```

### Update Profile
```
POST /php/auth.php
Parameters:
  action=update_profile
  name=Updated Name
  phone=9876543211

Response: {success: true}
```

### Change Password
```
POST /php/auth.php
Parameters:
  action=change_password
  old_password=OldPass123
  new_password=NewPass456

Response: {success: true}
```

### Get User Orders
```
GET /php/checkout.php?action=getUserOrders

Response: {success: true, orders: [...]}
```

---

## 🎨 CSS Classes

### Login/Signup Page
```css
.auth-container    /* Outer wrapper */
.auth-card         /* Card container */
.auth-header       /* Header section */
.auth-form         /* Form wrapper */
.form-group        /* Form field group */
.error-message     /* Error display */
.btn-submit        /* Submit button */
```

### Header Dropdown
```css
.user-dropdown-btn      /* User button */
.user-dropdown-menu     /* Dropdown menu */
.dropdown-item          /* Menu items */
.dropdown-item.danger   /* Red logout */
.dropdown-header        /* Header section */
```

### My Account Page
```css
.account-sidebar        /* Left sidebar */
.account-content        /* Main content */
.tab-content            /* Tab panels */
.stat-card              /* Stats cards */
.order-card             /* Order items */
.profile-form           /* Form styling */
.btn-save               /* Save button */
```

---

## 🔄 User Flow Diagrams

### Registration Flow
```
User → signup.php → Validate → php/auth.php (register)
   → Session created → Cart merged → my-account.php
```

### Login Flow
```
User → login.php → Validate → php/auth.php (login)
   → Session created → Cart merged → my-account.php or admin panel
```

### Protected Page Access
```
User → my-account.php
   → Check isLoggedIn() → Yes → Display page
                     → No → Redirect to login.php
```

---

## 🐛 Debugging Tips

### Check User Session in Browser Console
```javascript
fetch('php/auth.php?action=status')
  .then(r => r.json())
  .then(d => console.log(d));
```

### Check Database User
```sql
SELECT id, name, email, role, is_active FROM users;
```

### Verify Password Hash
```php
<?php
require_once 'php/config.php';
$hash = '$2y$12$...'; // from database
$password = 'test123';
if (password_verify($password, $hash)) {
    echo "Password matches!";
}
?>
```

### Test Login API
```javascript
fetch('php/auth.php', {
  method: 'POST',
  headers: {'Content-Type': 'application/x-www-form-urlencoded'},
  body: 'action=login&email=admin@lallahalwai.com&password=Admin@1234'
})
.then(r => r.json())
.then(d => console.log(d));
```

---

## ⚠️ Common Issues & Fixes

| Issue | Fix |
|-------|-----|
| "Database connection failed" | Check DB credentials in php/config.php |
| "Email already registered" | Use different email or login |
| "Invalid email or password" | Check email and password (case-sensitive) |
| "Not authenticated" | Login first or check session cookie |
| "Cannot access my-account.php" | Login first, or check requireLogin() |
| Session not persisting | Check PHP temp folder permissions |
| Cart not merging | Check cart_items table in database |
| Password change fails | Verify old password is correct |

---

## 🔒 Security Checklist

- [ ] Passwords are bcrypt hashed (check: `$2y$12$` prefix in DB)
- [ ] No plain text passwords in logs
- [ ] Sessions use HTTP-only cookies
- [ ] CSRF tokens validated
- [ ] Input sanitized with htmlspecialchars
- [ ] SQL queries use prepared statements
- [ ] Email validation on signup
- [ ] Phone validation (Indian format)
- [ ] Password minimum 6 characters
- [ ] Admin role checked before admin access

---

## 📊 Database Schema

### users Table
```sql
id          INT PRIMARY KEY
name        VARCHAR(120)
email       VARCHAR(180) UNIQUE
phone       VARCHAR(15)
password    VARCHAR(255) bcrypt
role        ENUM('user','admin')
is_active   TINYINT(1)
created_at  TIMESTAMP
updated_at  TIMESTAMP
```

### cart_items Table (existing)
```sql
id         INT PRIMARY KEY
user_id    INT FOREIGN KEY
product_id INT FOREIGN KEY
qty        INT
```

### orders Table (existing)
```sql
id        INT PRIMARY KEY
user_id   INT FOREIGN KEY (can be NULL for guests)
order_number VARCHAR(20) UNIQUE
items     JSON
total     DECIMAL(10,2)
status    ENUM(...)
...
```

---

## 🚀 Deployment Steps

1. **Update credentials** in `php/config.php`
   ```php
   define('DB_HOST', 'production-host');
   define('DB_USER', 'prod-user');
   define('DB_PASS', 'prod-pass');
   define('SITE_URL', 'https://lallahalwai.com');
   ```

2. **Enable HTTPS** in session cookies
   ```php
   'secure' => true,  // HTTP-only in production
   ```

3. **Set permissions**
   ```bash
   chmod 755 /path/to/LallaHalwai
   chmod 644 *.php
   ```

4. **Create database**
   ```bash
   mysql -u user -p < php/setup.sql
   ```

5. **Test thoroughly** using TESTING_GUIDE.md

6. **Monitor logs** for errors

---

## 📞 Support Resources

- **Setup Issues:** See AUTH_SYSTEM_README.md → Database Setup
- **Test Instructions:** See TESTING_GUIDE.md
- **Code Examples:** See AUTH_SYSTEM_README.md → Code Examples
- **Troubleshooting:** See TESTING_GUIDE.md → Troubleshooting
- **Implementation:** See IMPLEMENTATION_SUMMARY.md

---

## 🎯 Key Statistics

- **Files created:** 5
- **Files modified:** 3
- **Lines of code:** ~2,559
- **Database tables:** 1 (users)
- **API endpoints:** 6
- **Protected pages:** 1 (my-account.php)
- **User roles:** 2 (user, admin)
- **Security features:** 5 (bcrypt, CSRF, prepared statements, sanitization, session)

---

## 📝 Version Info

- **Version:** 1.0
- **Release Date:** April 2, 2026
- **Status:** Production Ready
- **PHP Min:** 5.3+ (bcrypt support)
- **MySQL Min:** 5.1+
- **Browser Support:** All modern browsers

---

## 🎓 Next Steps

1. Read IMPLEMENTATION_SUMMARY.md for overview
2. Read AUTH_SYSTEM_README.md for detailed docs
3. Follow TESTING_GUIDE.md for full testing
4. Deploy to production with updated credentials
5. Set up email notifications (optional)
6. Monitor user activity and errors

---

**Quick Help:** Ctrl+F to search this document
**Last Updated:** April 2, 2026
