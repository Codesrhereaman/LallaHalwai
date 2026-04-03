# Lalla Halwai - Project Structure

## 📁 Directory Organization

```
LallaHalwai/
├── 📄 lalla-halwai.php          [Homepage - Products listing, cart, checkout]
├── 📄 login.php                  [User login page]
├── 📄 signup.php                 [User registration with OTP verification]
├── 📄 my-account.php             [User dashboard - profile, orders, settings]
│
├── 📁 php/                       [Backend API & Config]
│   ├── config.php                [Database connection, session, utilities]
│   ├── auth.php                  [Authentication endpoints]
│   ├── cart.php                  [Cart management]
│   ├── checkout.php              [Order processing]
│   ├── coupon.php                [Discount code validation]
│   ├── getProducts.php           [Product data API]
│   ├── newsletter.php            [Newsletter subscription]
│   ├── setup.sql                 [Database schema]
│   └── admin/                    [Admin panel]
│       ├── index.php
│       ├── login.php
│       ├── logout.php
│       ├── products.php
│       ├── orders.php
│       ├── users.php
│       ├── coupons.php
│       ├── newsletter.php
│       ├── _header.php
│       └── _footer.php
│
├── 📁 css/                       [Stylesheets]
│   └── file.css                  [Main stylesheet]
│
├── 📁 script/                    [JavaScript]
│   └── script.js                 [Frontend logic - products, cart, checkout, auth]
│
├── 📁 readem_files/              [Documentation]
│   ├── START_HERE.md
│   ├── ARCHITECTURE.md
│   ├── AUTH_SYSTEM_README.md
│   ├── CART_LOGIN_REQUIREMENT.md
│   ├── COMPLETION_REPORT.md
│   ├── DOCUMENTATION_INDEX.md
│   ├── IMPLEMENTATION_SUMMARY.md
│   ├── QUICK_REFERENCE.md
│   └── TESTING_GUIDE.md
│
└── 📄 PROJECT_STRUCTURE.md       [This file]
```

## 🗄️ Database Tables

- `users` - User accounts with bcrypt passwords
- `otp_verification` - Email OTP tokens (10-min expiry)
- `products` - Sweets catalog
- `cart_items` - User shopping carts
- `orders` - Order history
- `order_items` - Order line items
- `coupons` - Discount codes
- `newsletter` - Email subscribers

## 🔐 Authentication Flow

1. **Signup**: Email OTP verification → Create account → Auto-login
2. **Login**: Email + password → Session creation
3. **Logout**: Destroy session → Redirect to login page
4. **Cart Protection**: Requires login to add items

## 📦 Key Features

✅ User authentication with OTP email verification
✅ Shopping cart (login required)
✅ Order management
✅ Coupon system
✅ Razorpay integration
✅ Newsletter signup
✅ Admin dashboard
✅ Responsive design

## 🛠️ Technologies

- **Backend**: PHP 7.4+, MySQL/PDO
- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **Security**: Bcrypt passwords, CSRF tokens, prepared statements
- **Session**: 24-hour timeout, HTTP-only cookies

## 📝 Notes

- Debug OTP display removed (was: `[DEV] OTP: 123456`)
- All product data from database (JSON files no longer used)
- Toast notifications for all major actions
- Mobile-responsive design throughout
