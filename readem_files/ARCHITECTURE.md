# Lalla Halwai - Authentication System Architecture

## 🗺️ Site Navigation Map

```
┌─────────────────────────────────────────────────────────────────┐
│                    LALLA HALWAI WEBSITE                         │
│                    (lalla-halwai.php)                           │
├─────────────────────────────────────────────────────────────────┤
│  Logo  │  Nav Menu  │  Search │ Cart │ Wishlist │ [AUTH BTN]   │
└─────────────────────────────────────────────────────────────────┘
                            │
                ┌───────────┴───────────┬─────────────────┐
                │                       │                 │
         [NOT LOGGED IN]         [LOGGED IN]              │
                │                       │                 │
        ┌───────────────┐        ┌─────────────────┐      │
        │ "Login/SignUp"│        │  👤 Username  │      │
        │   Button      │        │   (Dropdown)  │      │
        └───────┬───────┘        └────────┬────────┘      │
                │                        │               │
        ┌───────┴────────┐    ┌──────────┴──────────┐   │
        │                │    │                     │   │
    ┌────────┐      ┌────────┐ ┌─────────┐   ┌──────────┐ │
    │login.php│     │signup.php│ │My Orders│   │ Logout   │ │
    └──┬───────┘     └────┬────┘ │         │   │Button    │ │
       │                  │      │         │   └──────────┘ │
       │                  │      └─────────┘         │        │
       │                  │              │           │        │
       └──────────┬───────┴──────────────┤───────────┘        │
                  │                      │                    │
            [SESSION CREATED]      ┌─────────────────┐        │
                  │                │ my-account.php  │◄───────┘
                  │                │ (Protected)     │
                  │                └────────┬────────┘
                  │                         │
                  └─────────────────┬───────┘
                                    │
                    ┌───────────────┼───────────────┐
                    │               │               │
            ┌───────────────┐ ┌──────────┐ ┌──────────────┐
            │ Dashboard Tab │ │Orders Tab│ │Profile Tab   │
            │ - Stats       │ │ - History│ │- Edit Profile│
            │ - Recent      │ │ - Status │ │- Change Pass │
            └───────────────┘ └──────────┘ └──────────────┘
                    │               │               │
                    └───────────────┼───────────────┘
                                    │
                        ┌───────────┴────────────┐
                        │                        │
                   ┌─────────────┐        ┌────────────────┐
                   │php/auth.php │        │php/checkout.php│
                   │ - register  │        │ - getUserOrders│
                   │ - login     │        │ - placeOrder   │
                   │ - logout    │        │                │
                   │ - status    │        └────────────────┘
                   │ - update    │               │
                   │ - password  │               │
                   └─────────────┘               │
                        │                       │
                        └───────┬───────────────┘
                                │
                        [DATABASE - MySQL]
                                │
                    ┌───────────┼────────────┐
                    │           │            │
                ┌────────┐ ┌─────────┐ ┌──────────┐
                │ users  │ │ orders  │ │cart_items│
                └────────┘ └─────────┘ └──────────┘
```

---

## 🔐 Authentication Flow

### Registration Process
```
User Input
    │
    ▼
signup.php
    │
    ├─ Validate form
    │  - Name (3+ chars)
    │  - Email (format + unique)
    │  - Phone (10 digits, 6-9)
    │  - Password (6+ chars + confirm)
    │
    ▼
php/auth.php (action=register)
    │
    ├─ Sanitize inputs
    ├─ Hash password (bcrypt)
    ├─ Check email uniqueness
    │
    ▼
INSERT INTO users
    │
    ▼
Merge cart items
    │
    ▼
CREATE session
    │
    ▼
my-account.php (Logged in!)
```

### Login Process
```
User Input
    │
    ▼
login.php
    │
    ├─ Validate
    │  - Email required
    │  - Password required
    │
    ▼
php/auth.php (action=login)
    │
    ├─ Find user by email
    ├─ Verify password (bcrypt)
    ├─ Check is_active
    │
    ▼
SELECT FROM users
    │
    ▼
Detect role (user/admin)
    │
    ├─ admin? ──────────────┐
    │                        │
    │                   /php/admin/index.php
    │
    ├─ user? ───────────┐
    │                   │
    │                my-account.php
    │
    ▼
CREATE session
    │
    ▼
Merge guest cart
    │
    ▼
Logged in!
```

---

## 💾 Database Relationships

```
users (id, name, email, phone, password, role, is_active, ...)
  │
  ├──┬─ [1:Many] ─────────► orders (user_id, order_number, items, total, ...)
  │  │                         │
  │  │                         └──┬─ [1:Many] ─────► order_items (order_id, ...)
  │  │
  │  └──┬─ [1:Many] ─────────► cart_items (user_id, product_id, qty, ...)
  │     │
  │     └─ products (id, name, price, ...)
  │
  └──┬─ [Many:Many] ───────► sessions (user_id, session_data, ...)
     │
     └─ coupons (id, code, value, min_order, ...)
```

---

## 🔀 Session State Management

```
INITIAL STATE (Not logged in)
├─ $_SESSION['lh_user'] = undefined
├─ $_SESSION['lh_admin'] = undefined
├─ $_SESSION['cart'] = [...items...] (temporary)
└─ User sees: "Login / Sign Up" button

             ↓ [User registers/logs in]

LOGGED IN STATE (User)
├─ $_SESSION['lh_user'] = ['id' => 1, 'name' => '...', 'email' => '...', 'phone' => '...', 'role' => 'user']
├─ $_SESSION['lh_admin'] = undefined
├─ $_SESSION['cart'] = merged with DB
└─ User sees: Dropdown with name

             ↓ [User logs out]

INITIAL STATE (Back to start)
├─ Session destroyed
├─ Redirect to home
└─ "Login / Sign Up" button returns

             ↓ [Admin logs in]

LOGGED IN STATE (Admin)
├─ $_SESSION['lh_user'] = ['id' => X, 'role' => 'admin', ...]
├─ $_SESSION['lh_admin'] = ['id' => X, 'role' => 'admin', ...]
└─ Redirect to: /php/admin/index.php
```

---

## 📡 API Endpoint Map

```
┌─────────────────────────────────┐
│      php/auth.php               │
├─────────────────────────────────┤
│                                 │
│  POST /register                 │
│    ├─ Validate all fields       │
│    ├─ Hash password             │
│    └─ Create user               │
│                                 │
│  POST /login                    │
│    ├─ Find user                 │
│    ├─ Verify password           │
│    └─ Create session            │
│                                 │
│  POST /logout                   │
│    └─ Destroy session           │
│                                 │
│  GET /status                    │
│    └─ Return current user info  │
│                                 │
│  POST /update_profile           │
│    ├─ Verify logged in          │
│    └─ Update name/phone         │
│                                 │
│  POST /change_password          │
│    ├─ Verify old password       │
│    └─ Hash & store new password │
│                                 │
└─────────────────────────────────┘

┌──────────────────────────────────────┐
│      php/checkout.php                │
├──────────────────────────────────────┤
│                                      │
│  GET /getUserOrders                  │
│    ├─ Verify logged in               │
│    └─ Fetch user's orders from DB    │
│                                      │
│  POST /place_order                   │
│    ├─ Validate details               │
│    ├─ Calculate totals               │
│    └─ Create order in DB             │
│                                      │
└──────────────────────────────────────┘
```

---

## 🎨 Form Field Validation Chain

### Signup Form
```
Name Input
  ├─ Required? ────► No  ─────────► ❌ Error
  ├─ Length > 2? ──► No  ─────────► ❌ Error
  └─ Pass ─────────────────────────► ✅

Email Input
  ├─ Required? ────► No  ─────────► ❌ Error
  ├─ Valid Email? ─► No  ─────────► ❌ Error
  ├─ DB Check ─────► Exists? ─────► ❌ Error "Email already registered"
  └─ Pass ─────────────────────────► ✅

Phone Input
  ├─ Required? ────► No  ─────────► ❌ Error
  ├─ 10 digits? ───► No  ─────────► ❌ Error
  ├─ Starts 6-9? ──► No  ─────────► ❌ Error
  └─ Pass ─────────────────────────► ✅

Password Input
  ├─ Required? ────► No  ─────────► ❌ Error
  ├─ Length > 5? ──► No  ─────────► ❌ Error
  └─ Pass ─────────────────────────► ✅

Confirm Password
  ├─ Required? ────► No  ─────────► ❌ Error
  ├─ Match Password? → No ────────► ❌ Error
  └─ Pass ─────────────────────────► ✅

All Valid? ──────────────────────► Submit to php/auth.php
```

---

## 🔒 Security Layers

```
Frontend (Browser)
├─ HTML5 Form Validation
├─ Real-time field validation
├─ Clear error messages
└─ Password confirmation

                ↓ HTTPS (in production)

Backend (PHP)
├─ Input Sanitization (htmlspecialchars)
├─ Email validation (filter_var)
├─ Phone regex validation
├─ Password regex validation
├─ Database existence checks (email unique)
└─ Password hashing (bcrypt, cost 12)

                ↓

Database (MySQL)
├─ Prepared Statements (SQL Injection prevention)
├─ Foreign Key constraints
├─ Unique email constraint
├─ Role-based access control
├─ Password stored as bcrypt hash (not plain text)
└─ Session security
    ├─ HTTP-only cookies
    ├─ Secure flag (in production)
    ├─ SameSite=Lax
    └─ CSRF tokens

Session
├─ User identified by ID (not email)
├─ Session timeout after 24 hours
├─ Logout destroys session
└─ Cannot access protected pages without valid session
```

---

## 📊 Data Flow Diagram

```
User ────┐
         │
         ▼
    Frontend
  ┌────────────┐
  │ login.php  │
  │signup.php  │
  │ my-account │
  └─────┬──────┘
        │ JavaScript AJAX
        │ Fetch API
        ▼
    HTTP Request
  ┌─────────────────┐
  │POST/GET with    │
  │action parameter │
  └────────┬────────┘
           │
           ▼
Backend (PHP)
┌──────────────────────────┐
│ php/auth.php or          │
│ php/checkout.php         │
│                          │
│ ├─ Validate & Sanitize   │
│ ├─ Check Session         │
│ ├─ Query/Update DB       │
│ ├─ Set Session Data      │
│ └─ Return JSON Response  │
└────────┬─────────────────┘
         │
         ▼
MySQL Database
┌──────────────────┐
│ users table      │
│ orders table     │
│ cart_items table │
│ coupons table    │
└──────────────────┘
         │
         ▼ Query Result
         │
         ▼
Backend Response
┌─────────────────────────────┐
│ JSON Response               │
│ {                           │
│   success: true/false,      │
│   user: {...},              │
│   orders: [...],            │
│   error: "message"          │
│ }                           │
└────────┬────────────────────┘
         │ HTTP Response
         │
         ▼
Frontend JavaScript
┌─────────────────────────────┐
│ Parse JSON                  │
│ Update DOM                  │
│ Show notifications          │
│ Redirect if needed          │
└────────┬────────────────────┘
         │
         ▼
User Sees Updated UI
```

---

## 🚀 Complete User Journey

```
START: User visits website
       └─► lalla-halwai.php (not logged in)
           └─► Header shows "Login / Sign Up"

OPTION A: New User
          └─► Clicks "Login / Sign Up"
              └─► Lands on login.php
                  └─► Clicks "Sign up here"
                      └─► signup.php
                          └─► Fills form
                              └─► Submits
                                  └─► php/auth.php (register)
                                      └─► User created
                                          ├─ Password hashed
                                          ├─ Session created
                                          ├─ Cart merged
                                          └─► Redirects to my-account.php
                                              └─► Dashboard with user data

OPTION B: Existing User
          └─► Clicks "Login / Sign Up"
              └─► login.php
                  └─► Enters credentials
                      └─► Submits
                          └─► php/auth.php (login)
                              ├─ Find user by email
                              ├─ Verify password
                              ├─ Create session
                              └─► Redirects based on role
                                  ├─ Admin? → /php/admin/
                                  └─ User? → my-account.php

WHILE LOGGED IN:
├─► Browse products (lalla-halwai.php)
├─► Add to cart
├─► View orders (my-account.php)
├─► Update profile (my-account.php)
├─► Change password (my-account.php)
└─► Checkout
    └─► Modal opens
        └─► Details pre-filled
            └─► Choose payment
                └─► Place order
                    └─► php/checkout.php (place_order)
                        └─► Order created in DB
                            └─► Linked to user_id
                                └─► Success page

LOGOUT:
├─► User dropdown
├─► Clicks "Logout"
│   └─► php/auth.php (logout)
│       └─► Session destroyed
│           └─► Redirects to home
│               └─► "Login / Sign Up" button returns

END: Back to start
```

---

## 📈 System Architecture

```
┌─────────────────────────────────────────────────────────┐
│                    CLIENT SIDE                          │
│  ┌─────────────────────────────────────────────────┐   │
│  │  HTML (login.php, signup.php, my-account.php)   │   │
│  ├─────────────────────────────────────────────────┤   │
│  │  CSS (Responsive, Themed)                       │   │
│  ├─────────────────────────────────────────────────┤   │
│  │  JavaScript (Form validation, API calls)        │   │
│  └─────────────────────────────────────────────────┘   │
└────────────────────┬──────────────────────────────────┘
                     │ HTTPS (Production)
┌────────────────────▼──────────────────────────────────┐
│                    SERVER SIDE                        │
│  ┌─────────────────────────────────────────────────┐ │
│  │  PHP Application Layer                          │ │
│  │  ├─ php/auth.php                               │ │
│  │  ├─ php/checkout.php                           │ │
│  │  ├─ php/config.php                             │ │
│  │  └─ Helper functions                           │ │
│  └────────────┬──────────────────────────────────┘ │
│               │                                    │
│  ┌────────────▼──────────────────────────────────┐ │
│  │  Session Management                           │ │
│  │  ├─ HTTP-only cookies                         │ │
│  │  ├─ 24-hour timeout                           │ │
│  │  └─ CSRF protection                           │ │
│  └────────────┬──────────────────────────────────┘ │
│               │                                    │
│  ┌────────────▼──────────────────────────────────┐ │
│  │  Database Layer (MySQL)                        │ │
│  │  ├─ users table                                │ │
│  │  ├─ orders table                               │ │
│  │  ├─ cart_items table                           │ │
│  │  ├─ products table                             │ │
│  │  └─ coupons table                              │ │
│  └──────────────────────────────────────────────┘ │
└──────────────────────────────────────────────────────┘

Security Layer (All levels):
├─ Input validation
├─ Input sanitization
├─ Prepared statements
├─ Password hashing (bcrypt)
├─ Session security
└─ Error handling (no sensitive info exposed)
```

---

## 🎯 Key Integration Points

```
1. HEADER (lalla-halwai.php)
   └─ Checks isLoggedIn() status
      ├─ If yes: Show user dropdown
      └─ If no: Show "Login / Sign Up" button

2. CHECKOUT MODAL (script.js)
   └─ When user clicks checkout
      ├─ If logged in: Pre-fill user details
      └─ If not: Show empty form

3. ORDER CREATION (php/checkout.php)
   └─ When order is placed
      ├─ If logged in: Link to user_id
      └─ If not: user_id = NULL (guest order)

4. MY ACCOUNT (my-account.php)
   └─ Protected page
      ├─ Checks requireLogin()
      ├─ If logged in: Show dashboard
      └─ If not: Redirect to login.php

5. CART MERGING (php/auth.php)
   └─ During register/login
      ├─ Check if guest cart exists
      ├─ Merge items with user's DB cart
      └─ Update qty if duplicate items
```

---

## 📝 Notes

- All API endpoints return JSON for consistency
- Database uses bcrypt for password security
- Sessions use HTTP-only cookies
- Forms have both frontend and backend validation
- Error messages are user-friendly but don't expose system details
- Admin users are redirected to admin panel on login
- Timeouts and security features balance convenience with safety

---

**Last Updated:** April 2, 2026  
**Version:** 1.0  
**Status:** Production Ready
