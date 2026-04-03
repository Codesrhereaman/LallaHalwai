# Authentication System Documentation - Lalla Halwai

## Overview
A complete user authentication system with login, signup, and profile management has been integrated into the Lalla Halwai e-commerce platform. The system handles user registration, login, session management, password changes, and order tracking.

---

## Files Created/Modified

### New Files
1. **login.php** - User login page with email/password form
2. **signup.php** - User registration page with validation
3. **my-account.php** - User profile dashboard (protected)

### Modified Files
1. **lalla-halwai.php** - Added session checks and user dropdown in header
2. **script/script.js** - Added user dropdown and logout functions
3. **php/checkout.php** - Enhanced order retrieval with user details

---

## Features Implemented

### 1. User Registration (Sign Up)
**File:** `signup.php`

Features:
- Full name, email, phone, and password input
- Real-time password strength validation
- Indian phone number validation (10 digits, starts with 6-9)
- Email uniqueness check
- Password confirmation
- Bcrypt password hashing (cost: 12)
- Session cart merging on registration
- Responsive design matching site theme

Validation:
- Name: 3+ characters
- Email: Valid email format
- Phone: 10-digit Indian number
- Password: 6+ characters with confirmation match

---

### 2. User Login
**File:** `login.php`

Features:
- Email and password login
- Secure password verification using bcrypt
- Session creation on successful login
- Admin role detection (redirects to admin panel)
- Guest cart merging with user cart
- Remember user preferences
- Clean, intuitive UI

---

### 3. Session Management
**File:** `php/config.php`

Session Configuration:
- Session lifetime: 24 hours (86400 seconds)
- HTTP-only cookies (security)
- Strict mode enabled
- CSRF token generation for state changes
- Sessions started automatically on config.php include

Constants:
```php
USER_SESSION_KEY = 'lh_user'
ADMIN_SESSION_KEY = 'lh_admin'
SESSION_LIFETIME = 86400
```

---

### 4. User Profile & Settings
**File:** `my-account.php` (Protected page - requires login)

Features:
- **Dashboard Tab**
  - Total orders count
  - Total amount spent
  - Member since date
  - Recent orders preview (last 3)

- **Orders Tab**
  - Complete order history
  - Order status tracking
  - Order amount and payment method
  - Order date and delivery info

- **Profile Settings Tab**
  - Update full name
  - Update phone number
  - Email display (read-only)
  - Form validation

- **Password Change Tab**
  - Current password verification
  - New password confirmation
  - Password strength requirement (6+ chars)

---

### 5. Authentication API
**File:** `php/auth.php`

Endpoints (all return JSON):

#### Register
```
POST /php/auth.php
action=register
name=John Doe
email=john@example.com
phone=9876543210
password=secure_password
```

Response:
```json
{
  "success": true,
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "phone": "9876543210",
    "role": "user"
  }
}
```

#### Login
```
POST /php/auth.php
action=login
email=john@example.com
password=secure_password
```

Response:
```json
{
  "success": true,
  "user": { ... },
  "role": "user"
}
```

#### Logout
```
POST /php/auth.php
action=logout
```

#### Update Profile
```
POST /php/auth.php
action=update_profile
name=John Updated
phone=9876543211
```

#### Change Password
```
POST /php/auth.php
action=change_password
old_password=current_password
new_password=new_secure_password
```

#### Check Auth Status
```
GET /php/auth.php?action=status
```

---

## Database Structure

### users Table
```sql
CREATE TABLE users (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(120)  NOT NULL,
  email      VARCHAR(180)  NOT NULL UNIQUE,
  phone      VARCHAR(15)   NOT NULL,
  password   VARCHAR(255)  NOT NULL,  -- bcrypt hash
  role       ENUM('user','admin') DEFAULT 'user',
  is_active  TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_email (email),
  INDEX idx_role  (role)
);
```

**Default Admin Account:**
- Email: `admin@lallahalwai.com`
- Password: `Admin@1234`

---

## UI/UX Components

### Header User Dropdown
- Shows when user is logged in
- Displays user name and email
- Navigation links:
  - My Account
  - My Orders
  - Settings
  - Logout
- Automatically closes when clicking outside
- Styled to match site theme (maroon/gold/cream)

### Login/Signup Pages
- Consistent styling with main site
- Color scheme: Maroon (#6B1226), Gold (#C9920A), Cream (#FBF4E3)
- Typography: Playfair Display (headings), Poppins (body)
- Responsive design for mobile
- Real-time form validation feedback
- Loading states and error messages
- Success notifications

### Protected Pages
- Automatic redirect to login if not authenticated
- User information displayed in sidebar
- Tab-based navigation
- Statistics cards
- Order listing with status badges

---

## Security Features

1. **Password Security**
   - Bcrypt hashing with cost 12
   - Password confirmation on signup
   - Password change requires verification
   - No passwords logged or stored in plain text

2. **Session Security**
   - HTTP-only cookies
   - Strict session mode
   - CSRF token generation
   - Session timeout: 24 hours
   - Automatic logout on session expiry

3. **Input Validation**
   - Email format validation
   - Phone number format validation (Indian)
   - Input sanitization (htmlspecialchars)
   - Required field checks
   - Data type validation

4. **Database**
   - Prepared statements (prevent SQL injection)
   - Foreign key relationships
   - Unique constraints on email
   - Indexed columns for performance

---

## User Flow

### New User Registration
```
1. Click "Login / Sign Up" → login.php
2. Click "Sign up here" → signup.php
3. Fill form (name, email, phone, password)
4. Submit → php/auth.php (register action)
5. Session created, cart merged
6. Redirect to my-account.php
7. User sees dashboard with welcome message
```

### Existing User Login
```
1. Navigate to login.php
2. Enter email & password
3. Submit → php/auth.php (login action)
4. Session created, guest cart merged
5. If admin role → redirect to php/admin/index.php
6. If user role → redirect to my-account.php
```

### Checkout Flow
```
1. User adds items to cart
2. Click "Checkout" button
3. Modal appears with order form (pre-filled if logged in)
4. Enter/confirm delivery details
5. Choose payment method (Online/COD)
6. Place order → php/checkout.php (place_order action)
7. Order stored with user_id if logged in
8. Guest orders (anonymous) still work
9. Success page shows order number
```

### Profile Management
```
1. Click user dropdown (header) → "Settings"
2. Update name/phone → Save Changes
3. Or click "Change Password" tab
4. Enter old password, new password
5. Submit → Session updated
6. Success message
```

---

## Integration with Existing Features

### Cart Management
- Guest cart stored in session
- On signup: merged into user's cart_items table
- On login: guest cart merged with existing user cart
- Persistent cart for registered users

### Orders
- Orders linked to user_id if logged in
- Guest orders still possible (user_id = NULL)
- User can view complete order history
- Order status tracked and displayed

### Checkout
- Pre-fills name/email/phone if user logged in
- Validates delivery details
- Supports both payment methods:
  - Razorpay (online)
  - COD (Cash on Delivery)

---

## Testing Checklist

### Registration
- [ ] Signup with valid details
- [ ] Prevent signup with existing email
- [ ] Validate phone number format
- [ ] Validate password length
- [ ] Confirm password mismatch detection
- [ ] Cart merging on signup
- [ ] Session creation after signup

### Login
- [ ] Login with correct credentials
- [ ] Reject invalid password
- [ ] Reject non-existent email
- [ ] Admin redirect to admin panel
- [ ] User redirect to my-account.php
- [ ] Cart merging on login
- [ ] Session persistence across pages

### Session Management
- [ ] User stays logged in across page reloads
- [ ] Logout clears session
- [ ] Cannot access protected pages without login
- [ ] Redirect to login when session expires

### Profile Management
- [ ] Update name and phone
- [ ] Change password with verification
- [ ] Prevent wrong old password
- [ ] Session updates after changes

### UI/UX
- [ ] User dropdown appears when logged in
- [ ] Dropdown closes on logout
- [ ] My Account page shows correct user info
- [ ] Responsive design on mobile
- [ ] Form validation messages display
- [ ] Success/error notifications show

---

## Code Examples

### Check if User is Logged In (PHP)
```php
<?php
require_once 'php/config.php';

if (isLoggedIn()) {
    $user = currentUser();
    echo "Welcome, " . $user['name'];
} else {
    header('Location: login.php');
}
?>
```

### Require Login for Protected Pages
```php
<?php
require_once 'php/config.php';
requireLogin(); // Dies with JSON error if not logged in

$user = currentUser();
// Your protected code here
?>
```

### AJAX Login Request
```javascript
const response = await fetch('php/auth.php', {
  method: 'POST',
  headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
  body: new URLSearchParams({
    action: 'login',
    email: 'user@example.com',
    password: 'password123'
  })
});
const data = await response.json();
if (data.success) {
  console.log('User:', data.user);
  window.location.href = 'my-account.php';
}
```

---

## Error Handling

### Common Errors

| Error | Cause | Solution |
|-------|-------|----------|
| "Email already registered" | Signup with existing email | Use different email or login |
| "Invalid email or password" | Wrong credentials | Check email and password |
| "Password must be at least 6 characters" | Too short password | Use 6+ character password |
| "Invalid Indian mobile number" | Wrong phone format | Use 10-digit number starting with 6-9 |
| "Not authenticated" | Accessing protected endpoint without login | Login first |
| "Invalid CSRF token" | Session tampering | Reload page and try again |

---

## Performance Considerations

1. **Database Queries**
   - Indexed lookups on email and role
   - Prepared statements for security and speed
   - Limited order queries to 20 recent orders

2. **Session Management**
   - 24-hour timeout to balance security and convenience
   - HTTP-only cookies prevent XSS attacks
   - Strict mode requires session IDs

3. **Caching**
   - User data cached in session
   - Cart data cached in session/database

---

## Future Enhancements

1. **Two-Factor Authentication (2FA)**
   - OTP via email or SMS
   - Backup codes

2. **Social Login**
   - Google OAuth
   - Facebook Login
   - Apple Sign In

3. **Account Features**
   - Saved addresses
   - Payment methods
   - Wishlist management
   - Review & ratings

4. **Admin Dashboard**
   - User management
   - Order management
   - Analytics

5. **Email Notifications**
   - Welcome email
   - Order confirmation
   - Shipping updates
   - Promotional emails (with unsubscribe)

---

## Support & Troubleshooting

### Users cannot login
1. Check database connection in `php/config.php`
2. Verify `users` table exists
3. Confirm bcrypt is available (PHP 5.3+)

### Session not persisting
1. Check PHP session.save_path is writable
2. Verify cookies are enabled in browser
3. Check session.cookie_httponly setting

### Cart not merging
1. Verify `cart_items` table exists
2. Check foreign keys are set correctly
3. Ensure cart data is serialized as JSON

### Emails not validating
1. Update regex in `signup.php` if needed
2. Check FILTER_VALIDATE_EMAIL setting
3. Test with different email formats

---

## Database Setup

```bash
# Run setup SQL
mysql -u aman -p < php/setup.sql

# Or manually:
mysql> CREATE DATABASE IF NOT EXISTS lalla_halwai;
mysql> USE lalla_halwai;
mysql> [Run queries from php/setup.sql]
```

---

## Configuration

Edit `php/config.php`:
```php
define('DB_HOST',    'localhost');
define('DB_NAME',    'lalla_halwai');
define('DB_USER',    'aman');
define('DB_PASS',    'Amanoh@9368');
define('SITE_URL',   'http://localhost:8080/LallaHalwai');
define('SESSION_LIFETIME', 86400); // 24 hours
```

⚠️ **Security Warning:** Change database credentials in production!

---

## Version History

- **v1.0** (2026-04-02)
  - Initial implementation
  - Login, signup, profile pages
  - Session management
  - Order tracking
  - Password change
  - User dropdown in header

---

## License
This authentication system is part of the Lalla Halwai e-commerce platform.

**For support, contact:** development@lallahalwai.com
