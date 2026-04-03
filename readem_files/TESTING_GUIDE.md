# Quick Start Testing Guide - Lalla Halwai Authentication

## Prerequisites
- XAMPP running with MySQL
- Database: `lalla_halwai` created
- Tables initialized from `php/setup.sql`

## Test Accounts

### Admin Account
- Email: `admin@lallahalwai.com`
- Password: `Admin@1234`
- Access: http://localhost:8080/LallaHalwai/php/admin/login.php

### Test User (to be created)
- You'll create this during signup testing

---

## Step-by-Step Testing

### 1. Test User Registration (Signup)

**URL:** http://localhost:8080/LallaHalwai/signup.php

**Test Case 1: Valid Registration**
```
Name:        Ramesh Kumar
Email:       ramesh@example.com
Phone:       9876543210
Password:    Password123
Confirm:     Password123

Expected: ✓ Account created, redirect to my-account.php
```

**Test Case 2: Email Validation**
```
Email:       invalid-email

Expected: ✗ Error: "Invalid email format"
```

**Test Case 3: Phone Validation**
```
Phone:       1234567890 (starts with 1, not 6-9)

Expected: ✗ Error: "Must be a valid 10-digit Indian number"
```

**Test Case 4: Password Length**
```
Password:    123

Expected: ✗ Error: "Password must be at least 6 characters"
```

**Test Case 5: Duplicate Email**
```
Email:       ramesh@example.com (already used)

Expected: ✗ Error: "Email already registered"
```

**Test Case 6: Password Mismatch**
```
Password:        Password123
Confirm:         Password456

Expected: ✗ Error: "Passwords do not match"
```

---

### 2. Test User Login

**URL:** http://localhost:8080/LallaHalwai/login.php

**Test Case 1: Valid Login**
```
Email:       ramesh@example.com
Password:    Password123

Expected: ✓ Login successful, redirect to my-account.php
```

**Test Case 2: Wrong Password**
```
Email:       ramesh@example.com
Password:    WrongPassword

Expected: ✗ Error: "Invalid email or password"
```

**Test Case 3: Non-existent Email**
```
Email:       nonexistent@example.com
Password:    Password123

Expected: ✗ Error: "Invalid email or password"
```

**Test Case 4: Empty Fields**
```
Email:       (empty)
Password:    (empty)

Expected: ✗ Error: "Email and password required"
```

**Test Case 5: Admin Login**
```
Email:       admin@lallahalwai.com
Password:    Admin@1234

Expected: ✓ Redirect to /php/admin/index.php
```

---

### 3. Test Header Integration

**URL:** http://localhost:8080/LallaHalwai/lalla-halwai.php

**Test Case 1: Not Logged In**
- Look at header right side
- Expected: Button says "Login / Sign Up"
- Click: Should go to login.php

**Test Case 2: After Login**
- Login from login.php
- Return to lalla-halwai.php
- Expected: Header shows user dropdown with name
- Options visible:
  - 👤 My Account
  - 📦 My Orders
  - ⚙️ Settings
  - 🚪 Logout

**Test Case 3: Dropdown Interactions**
- Click user dropdown
- Expected: Menu appears
- Click outside menu
- Expected: Menu closes
- Click "Logout"
- Expected: Redirect to lalla-halwai.php, button shows "Login / Sign Up"

---

### 4. Test Session Persistence

**Test Case 1: Page Reload**
1. Login to account
2. Go to my-account.php
3. Reload page (F5)
4. Expected: Still logged in, user info displayed

**Test Case 2: Navigate Between Pages**
1. Login
2. Click to lalla-halwai.php
3. Expected: User dropdown still shows in header
4. Go to my-account.php
5. Expected: User data still displayed

**Test Case 3: Open New Tab**
1. Login in one tab
2. Open new tab, go to lalla-halwai.php
3. Expected: Logged in state in new tab too (same session)

---

### 5. Test My Account Page

**URL:** http://localhost:8080/LallaHalwai/my-account.php

#### Dashboard Tab
- Expected to see:
  - Welcome message
  - 3 stat cards (Total Orders, Total Spent, Member Since)
  - Recent orders section

#### Orders Tab
- First login: Should show "No orders yet"
- After placing order: Orders should appear
- Each order shows:
  - Order number
  - Date
  - Status badge
  - Total amount
  - Payment method

#### Profile Settings Tab
**Test Case 1: Update Profile**
```
Name:  Ramesh Kumar Updated
Phone: 9876543211

Click: Save Changes
Expected: ✓ Success message, page reloads with new data
```

**Test Case 2: Verify Email Read-only**
- Email field should be disabled (grayed out)
- Cannot edit email

#### Change Password Tab
**Test Case 1: Correct Password Change**
```
Current:     Password123
New:         NewPassword456
Confirm:     NewPassword456

Click: Change Password
Expected: ✓ Success message
```

**Test Case 2: Wrong Current Password**
```
Current:     WrongPassword
New:         NewPassword456
Confirm:     NewPassword456

Expected: ✗ Error: "Current password is incorrect"
```

**Test Case 3: New Password Too Short**
```
Current:     Password123
New:         123
Confirm:     123

Expected: ✗ Error: "Password must be at least 6 characters"
```

**Test Case 4: Login with New Password**
1. After password change, logout
2. Login with old password
3. Expected: ✗ Fails
4. Login with new password
5. Expected: ✓ Success

---

### 6. Test Cart Integration

**Test Case 1: Guest Cart Merge on Signup**
```
1. Clear cookies/logout
2. Add items to cart on lalla-halwai.php
3. Click "Checkout" → "Login / Sign Up"
4. Go to signup.php, create new account
5. Should be redirected to my-account.php
6. Check cart (should still have items from before signup)
7. Open checkout modal
Expected: ✓ Cart items preserved
```

**Test Case 2: Guest Cart Merge on Login**
```
1. Clear cookies/logout
2. Add items to cart
3. Click "Checkout"
4. Open cart modal, click the cart icon to open checkout
5. On checkout form, click "Login / Sign Up" (if button appears)
6. Login with existing account
7. Cart items should still be there
Expected: ✓ Items merged
```

---

### 7. Test Checkout with Logged In User

**Test Case 1: Prefilled User Info**
```
1. Login as user
2. Add items to cart
3. Click checkout
4. In checkout modal, step 1 (delivery details)
Expected: ✓ Name, Email, Phone prefilled from account
```

**Test Case 2: Complete Checkout (COD)**
```
1. Add items
2. Click checkout
3. Fill/verify delivery details
4. Click "Continue to Payment"
5. Select "Cash on Delivery"
6. Click "Place Order"
Expected: ✓ Order created, success page shows
```

**Test Case 3: View Order in My Orders**
```
1. Go to My Account → My Orders tab
2. Should see the order you just placed
3. Order number, date, status, total visible
Expected: ✓ Order appears in list
```

---

### 8. Test Admin Redirect

**Test Case 1: Admin Login**
```
1. Go to login.php
2. Login with admin@lallahalwai.com / Admin@1234
3. Should redirect to /php/admin/index.php
Expected: ✓ Admin panel opens
```

**Test Case 2: Non-Admin Cannot Access Admin**
```
1. Login as regular user
2. Try to access http://localhost:8080/LallaHalwai/php/admin/
3. Expected: Should be redirected to login
```

---

### 9. Test Security

**Test Case 1: Direct URL Access**
```
1. Logout completely
2. Try direct URL: http://localhost:8080/LallaHalwai/my-account.php
3. Expected: ✓ Redirect to login.php
```

**Test Case 2: Session Expiry**
```
1. Login
2. Check browser dev tools → Application → Cookies
3. Find session cookie (PHPSESSID)
4. Delete the cookie
5. Reload page
6. Expected: Should logout/redirect to login
```

**Test Case 3: Password Hashing**
```
1. Go to database: SELECT password FROM users WHERE email='...'
2. Password should NOT be plain text
3. Should be bcrypt hash (starts with $2y$)
Expected: ✓ Hashed
```

---

### 10. Browser Console Tests

Open DevTools (F12) → Console tab and paste:

**Test Session Check**
```javascript
fetch('php/auth.php?action=status')
  .then(r => r.json())
  .then(d => console.log(d));
```
Expected: `{loggedIn: true, user: {...}}` or `{loggedIn: false}`

**Test Manual Login**
```javascript
fetch('php/auth.php', {
  method: 'POST',
  headers: {'Content-Type': 'application/x-www-form-urlencoded'},
  body: 'action=login&email=ramesh@example.com&password=Password123'
})
.then(r => r.json())
.then(d => console.log(d));
```
Expected: `{success: true, user: {...}, role: 'user'}`

---

## Troubleshooting

### Page Blank After Login
- Check browser console for errors
- Verify my-account.php exists
- Check PHP error log in XAMPP

### Cart Not Merging
- Ensure `cart_items` table exists
- Check user_id in cart_items table
- Verify foreign keys are set

### Cannot Login
- Verify user exists: `SELECT * FROM users WHERE email='...';`
- Check password hash: `SELECT password FROM users;`
- Test bcrypt: `password_verify('test', hash)` in PHP

### Session Not Persisting
- Check XAMPP temp folder is writable
- Verify cookies enabled in browser
- Check php.ini session.save_path
- Look at PHP error log

### Page Redirect Issues
- Check `php/config.php` SITE_URL matches your URL
- Verify headers not already sent (no output before redirect)
- Check for typos in file paths

---

## Performance Testing

### Load Time Targets
- Login page: < 500ms
- Signup page: < 500ms
- My Account: < 1000ms (includes API call for orders)
- Checkout: < 300ms

### Database Query Performance
```bash
# Enable MySQL slow query log to check performance
mysql> SET GLOBAL slow_query_log = 'ON';
mysql> SET GLOBAL long_query_time = 0.5;
```

---

## Final Checklist

- [ ] Signup works with validation
- [ ] Login works with both user and admin
- [ ] Header shows correct UI for logged in/out
- [ ] My Account page accessible and shows user data
- [ ] Profile can be updated
- [ ] Password can be changed
- [ ] Orders appear after checkout
- [ ] Logout works
- [ ] Cart persists across login
- [ ] Session persists across page reloads
- [ ] Protected pages redirect to login
- [ ] Passwords are hashed in database
- [ ] All form validations work
- [ ] Error messages display correctly
- [ ] Success notifications show

---

## Support

For issues or questions:
1. Check browser console (F12) for errors
2. Check PHP error log in XAMPP/logs/
3. Verify database tables exist
4. Review AUTH_SYSTEM_README.md

---

**Last Updated:** April 2, 2026
**Version:** 1.0
