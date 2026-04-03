<?php
require_once __DIR__ . '/php/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign Up – Lalla Halwai</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="css/file.css">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Poppins:wght@300;400;500;600&family=Noto+Serif+Devanagari:wght@400;600&display=swap" rel="stylesheet">
<style>
  .auth-container {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: linear-gradient(135deg, var(--cream) 0%, rgba(232, 117, 26, 0.05) 100%);
  }

  .auth-card {
    background: var(--white);
    border-radius: 16px;
    box-shadow: 0 10px 40px var(--shadow-maroon);
    border: 1px solid var(--gold-light);
    max-width: 440px;
    width: 100%;
    padding: 48px 36px;
  }

  .auth-header {
    text-align: center;
    margin-bottom: 36px;
  }

  .auth-logo {
    width: 64px;
    height: 64px;
    background: linear-gradient(135deg, var(--maroon), var(--saffron));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
    margin: 0 auto 16px;
    box-shadow: 0 4px 12px var(--shadow-maroon);
  }

  .auth-header h1 {
    font-family: var(--font-display);
    color: var(--maroon);
    font-size: 28px;
    margin-bottom: 8px;
    font-weight: 700;
  }

  .auth-header p {
    color: var(--text-light);
    font-size: 14px;
  }

  .auth-form {
    display: flex;
    flex-direction: column;
    gap: 16px;
  }

  .form-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
  }

  .form-group label {
    font-weight: 600;
    color: var(--text-dark);
    font-size: 14px;
  }

  .form-group input {
    padding: 12px 16px;
    border: 2px solid var(--cream-dark);
    border-radius: 8px;
    font-size: 14px;
    font-family: var(--font-body);
    transition: all 0.3s;
    background: var(--cream);
    color: var(--text-dark);
  }

  .form-group input:focus {
    outline: none;
    border-color: var(--gold);
    background: var(--white);
    box-shadow: 0 0 0 3px rgba(201, 146, 10, 0.1);
  }

  .form-group input::placeholder {
    color: var(--text-light);
  }

  .error-message {
    color: #d32f2f;
    font-size: 13px;
    padding: 8px 12px;
    background: rgba(211, 47, 47, 0.1);
    border-radius: 6px;
    border-left: 3px solid #d32f2f;
    display: none;
  }

  .error-message.show {
    display: block;
  }

  .field-error {
    color: #d32f2f;
    font-size: 12px;
    margin-top: 4px;
  }

  /* FIX #5: was targeting wrong parent — now correctly targets .form-group */
  .form-group.has-error input {
    border-color: #d32f2f;
    background: rgba(211, 47, 47, 0.05);
  }

  .btn-submit {
    padding: 14px;
    background: linear-gradient(135deg, var(--maroon), var(--maroon-light));
    color: var(--white);
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    margin-top: 8px;
    width: 100%;
    /* FIX: ensure button has a set height so spinner is visible */
    min-height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px var(--shadow-maroon);
  }

  .btn-submit:active {
    transform: translateY(0);
  }

  .btn-submit:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
  }

  /* FIX #1 & #3: spinner + loading state fully working */
  .loading-spinner {
    display: none;
    width: 18px;
    height: 18px;
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-top-color: var(--white);
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
    flex-shrink: 0;
  }

  @keyframes spin {
    to { transform: rotate(360deg); }
  }

  .btn-submit.loading {
    pointer-events: none;
    opacity: 0.8;
  }

  .btn-submit.loading .btn-text {
    display: none;
  }

  .btn-submit.loading .loading-spinner {
    display: block;
  }

  /* FIX #2: Back button now properly styled */
  .btn-cancel {
    padding: 12px 14px;
    background: transparent;
    color: var(--maroon);
    border: 2px solid var(--maroon);
    border-radius: 8px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    font-family: var(--font-body);
    width: 100%;
    margin-top: 12px;
  }

  .btn-cancel:hover {
    background: var(--cream);
    transform: translateY(-1px);
  }

  .btn-cancel:active {
    transform: translateY(0);
  }

  .auth-footer {
    text-align: center;
    margin-top: 28px;
    color: var(--text-light);
    font-size: 14px;
  }

  .auth-footer a {
    color: var(--maroon);
    font-weight: 600;
    text-decoration: none;
    transition: color 0.2s;
  }

  .auth-footer a:hover {
    color: var(--saffron);
  }

  .success-message {
    display: none;
    padding: 12px 16px;
    background: rgba(76, 175, 80, 0.1);
    border-left: 3px solid #4CAF50;
    border-radius: 6px;
    color: #2e7d32;
    font-size: 14px;
    margin-bottom: 16px;
  }

  .success-message.show {
    display: block;
    animation: slideIn 0.3s ease-out;
  }

  @keyframes slideIn {
    from { opacity: 0; transform: translateY(-10px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  .password-requirements {
    font-size: 12px;
    color: var(--text-light);
    margin-top: 4px;
  }

  .requirement {
    padding: 2px 0;
    transition: color 0.2s;
  }

  .requirement.met {
    color: #4CAF50;
  }

  /* OTP step header */
  .otp-step-header {
    text-align: center;
    margin-bottom: 24px;
  }

  .otp-step-header h2 {
    font-family: var(--font-display);
    color: var(--maroon);
    font-size: 22px;
    margin-bottom: 6px;
  }

  .otp-step-header p {
    font-size: 13px;
    color: var(--text-light);
    line-height: 1.5;
  }

  .otp-step-header p strong {
    color: var(--maroon);
  }

  /* Resend OTP link */
  .resend-row {
    text-align: center;
    font-size: 13px;
    color: var(--text-light);
    margin-top: 10px;
  }

  .resend-row a {
    color: var(--maroon);
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
  }

  .resend-row a:hover { color: var(--saffron); }

  .resend-row a.disabled {
    color: var(--text-light);
    pointer-events: none;
    cursor: default;
  }

  @media (max-width: 600px) {
    .auth-card {
      padding: 32px 24px;
    }
  }
</style>
</head>
<body>

<!-- OFFER BANNER -->
<div class="offer-banner">
  <span>🎉 Holi Special! Use code <strong>HOLI25</strong> for 25% off</span>
  <span class="tag">LIMITED TIME</span>
</div>

<div class="auth-container">
  <div class="auth-card">
    <div class="auth-header">
      <div class="auth-logo">🪔</div>
      <h1>Create Account</h1>
      <p>Join Lalla Halwai and enjoy fresh sweets delivered to your door</p>
    </div>

    <!-- FIX #4: these are ABOVE both forms and persist across steps correctly -->
    <div class="success-message" id="successMsg"></div>
    <div class="error-message"   id="errorMsg"></div>

    <!-- ── STEP 1: Signup Form ── -->
    <form class="auth-form" id="signupForm" onsubmit="handleSignup(event)" novalidate>
      <div class="form-group" id="grp-name">
        <label for="name">Full Name *</label>
        <input type="text" id="name" name="name" placeholder="Your full name" autocomplete="name">
        <span class="field-error" id="nameError"></span>
      </div>

      <div class="form-group" id="grp-email">
        <label for="email">Email Address *</label>
        <input type="email" id="email" name="email" placeholder="your@email.com" autocomplete="email">
        <span class="field-error" id="emailError"></span>
      </div>

      <div class="form-group" id="grp-phone">
        <label for="phone">Mobile Number (India) *</label>
        <input type="tel" id="phone" name="phone" placeholder="10-digit mobile number" maxlength="10">
        <span class="field-error" id="phoneError"></span>
        <div class="password-requirements">Format: 10-digit Indian number (starts with 6–9)</div>
      </div>

      <div class="form-group" id="grp-password">
        <label for="password">Password *</label>
        <input type="password" id="password" name="password" placeholder="Minimum 6 characters" autocomplete="new-password">
        <span class="field-error" id="passwordError"></span>
        <div class="password-requirements">
          <div class="requirement" id="req-length">✓ At least 6 characters</div>
        </div>
      </div>

      <div class="form-group" id="grp-confirm">
        <label for="confirmPassword">Confirm Password *</label>
        <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Re-enter your password" autocomplete="new-password">
        <!-- FIX #5: ID is now "confirmError" matching clearFieldError('confirm') -->
        <span class="field-error" id="confirmError"></span>
      </div>

      <button type="submit" class="btn-submit" id="submitBtn">
        <span class="btn-text">Send OTP to Email</span>
        <div class="loading-spinner"></div>
      </button>
    </form>

    <!-- ── STEP 2: OTP Form (injected by JS) ── -->

    <div class="auth-footer">
      Already have an account? <a href="login.php">Sign in here</a>
    </div>
    <div class="auth-footer" style="margin-top: 16px; font-size: 13px;">
      <a href="lalla-halwai.php">← Back to Shopping</a>
    </div>
  </div>
</div>

<script>
// ── Real-time password strength indicator ──────────────────────────────────
document.getElementById('password').addEventListener('input', function () {
  document.getElementById('req-length').classList.toggle('met', this.value.length >= 6);
});

// ── Global signup state ────────────────────────────────────────────────────
const signupState = { name: '', email: '', phone: '', password: '' };

// ── Field error helpers ────────────────────────────────────────────────────
function clearFieldError(groupId) {
  const grp = document.getElementById('grp-' + groupId);
  if (grp) grp.classList.remove('has-error');
  const err = document.getElementById(groupId + 'Error');
  if (err) err.textContent = '';
}

function setFieldError(groupId, message) {
  const grp = document.getElementById('grp-' + groupId);
  if (grp) grp.classList.add('has-error');
  const err = document.getElementById(groupId + 'Error');
  if (err) err.textContent = message;
}

function showBanner(el, msg, isSuccess = false) {
  el.innerHTML  = msg.replace(/\n/g, '<br>');
  el.className  = (isSuccess ? 'success-message' : 'error-message') + ' show';
}

function hideBanners() {
  document.getElementById('successMsg').classList.remove('show');
  document.getElementById('errorMsg').classList.remove('show');
}

// ── STEP 1: Validate & send OTP ───────────────────────────────────────────
async function handleSignup(e) {
  e.preventDefault();

  const name            = document.getElementById('name').value.trim();
  const email           = document.getElementById('email').value.trim();
  const phone           = document.getElementById('phone').value.trim();
  const password        = document.getElementById('password').value;
  const confirmPassword = document.getElementById('confirmPassword').value;

  hideBanners();
  // FIX #5: group IDs match the grp-* wrappers AND the *Error span IDs
  ['name','email','phone','password','confirm'].forEach(clearFieldError);

  let ok = true;

  if (!name)              { setFieldError('name', 'Name is required');                ok = false; }
  else if (name.length<3) { setFieldError('name', 'Name must be at least 3 characters'); ok = false; }

  if (!email)                        { setFieldError('email', 'Email is required');        ok = false; }
  else if (!email.includes('@'))     { setFieldError('email', 'Invalid email format');     ok = false; }

  if (!phone)                         { setFieldError('phone', 'Phone number is required');            ok = false; }
  else if (!/^[6-9]\d{9}$/.test(phone)) { setFieldError('phone', 'Must be a valid 10-digit Indian number'); ok = false; }

  if (!password)               { setFieldError('password', 'Password is required');                   ok = false; }
  else if (password.length<6)  { setFieldError('password', 'Password must be at least 6 characters'); ok = false; }

  if (!confirmPassword)              { setFieldError('confirm', 'Please confirm your password'); ok = false; }
  else if (password !== confirmPassword) { setFieldError('confirm', 'Passwords do not match');   ok = false; }

  if (!ok) return;

  // Persist for Step 2
  Object.assign(signupState, { name, email, phone, password });

  const btn = document.getElementById('submitBtn');
  btn.disabled = true;
  btn.classList.add('loading');

  try {
    const res  = await fetch('php/auth.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: new URLSearchParams({ action: 'send_otp', email })
    });
    const data = await res.json();

    if (data.success) {
      let msg = '✓ OTP sent to your email! Check your inbox.';
      showBanner(document.getElementById('successMsg'), msg, true);
      // Short delay so user sees the success banner, then swap to OTP step
      setTimeout(showOTPStep, 1400);
    } else {
      showBanner(document.getElementById('errorMsg'), data.error || 'Failed to send OTP.');
      btn.disabled = false;
      btn.classList.remove('loading');
    }
  } catch {
    showBanner(document.getElementById('errorMsg'), 'Network error. Please try again.');
    btn.disabled = false;
    btn.classList.remove('loading');
  }
}

// ── STEP 2: Render OTP verification UI ────────────────────────────────────
function showOTPStep() {
  const signupForm = document.getElementById('signupForm');
  signupForm.style.display = 'none';

  // FIX #4: clear Step-1 success banner so it doesn't bleed into Step 2
  hideBanners();

  // FIX #1 & #2: verify button has spinner div; back button is properly styled via CSS class
  const otpForm = document.createElement('form');
  otpForm.id = 'otpForm';
  otpForm.noValidate = true;
  otpForm.onsubmit   = (e) => { e.preventDefault(); verifyOTPCode(); };
  otpForm.innerHTML  = `
    <div class="otp-step-header">
      <h2>Verify Your Email</h2>
      <p>We've sent a 6-digit code to<br><strong>${escHtml(signupState.email)}</strong></p>
    </div>

    <div class="form-group" id="grp-otp">
      <label for="otpCode">Enter OTP *</label>
      <input
        type="text"
        id="otpCode"
        placeholder="• • • • • •"
        maxlength="6"
        inputmode="numeric"
        pattern="[0-9]{6}"
        autocomplete="one-time-code"
      >
      <span class="field-error" id="otpError"></span>
    </div>

    <!-- FIX #1: spinner div is present so .loading state works -->
    <button type="submit" class="btn-submit" id="verifyBtn">
      <span class="btn-text">Verify &amp; Create Account</span>
      <div class="loading-spinner"></div>
    </button>

    <!-- FIX #2: uses .btn-cancel class which is now properly styled in CSS -->
    <button type="button" class="btn-cancel" id="backBtn">← Back</button>

    <div class="resend-row">
      Didn't receive it?
      <a id="resendLink" onclick="resendOTP()">Resend OTP</a>
    </div>
  `;

  signupForm.parentNode.insertBefore(otpForm, signupForm.nextSibling);

  document.getElementById('backBtn').addEventListener('click', () => {
    otpForm.remove();
    signupForm.style.display = 'flex';
    // Re-enable submit button in case it was left disabled
    const btn = document.getElementById('submitBtn');
    btn.disabled = false;
    btn.classList.remove('loading');
    hideBanners();
  });

  // Auto-format: digits only
  document.getElementById('otpCode').addEventListener('input', function () {
    this.value = this.value.replace(/\D/g, '').slice(0, 6);
  });

  setTimeout(() => document.getElementById('otpCode').focus(), 80);
  startResendCountdown();
}

// ── Resend countdown ──────────────────────────────────────────────────────
let resendTimer = null;

function startResendCountdown(seconds = 30) {
  const link = document.getElementById('resendLink');
  if (!link) return;
  link.classList.add('disabled');

  let remaining = seconds;
  link.textContent = `Resend OTP (${remaining}s)`;

  resendTimer = setInterval(() => {
    remaining--;
    if (remaining <= 0) {
      clearInterval(resendTimer);
      link.textContent = 'Resend OTP';
      link.classList.remove('disabled');
    } else {
      link.textContent = `Resend OTP (${remaining}s)`;
    }
  }, 1000);
}

async function resendOTP() {
  hideBanners();
  const link = document.getElementById('resendLink');
  if (link) { link.classList.add('disabled'); link.textContent = 'Sending…'; }

  try {
    const res  = await fetch('php/auth.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: new URLSearchParams({ action: 'send_otp', email: signupState.email })
    });
    const data = await res.json();

    if (data.success) {
      let msg = '✓ New OTP sent! Check your inbox.';
      showBanner(document.getElementById('successMsg'), msg, true);
      startResendCountdown(30);
    } else {
      showBanner(document.getElementById('errorMsg'), data.error || 'Failed to resend OTP.');
      if (link) { link.classList.remove('disabled'); link.textContent = 'Resend OTP'; }
    }
  } catch {
    showBanner(document.getElementById('errorMsg'), 'Network error. Please try again.');
    if (link) { link.classList.remove('disabled'); link.textContent = 'Resend OTP'; }
  }
}

// ── STEP 2: Verify OTP then register ──────────────────────────────────────
async function verifyOTPCode() {
  const otpInput = document.getElementById('otpCode');
  const otpCode  = otpInput.value.trim();
  const otpError = document.getElementById('otpError');
  const verifyBtn = document.getElementById('verifyBtn');

  // Clear previous messages
  otpError.textContent = '';
  document.getElementById('grp-otp').classList.remove('has-error');
  hideBanners();

  if (!otpCode) {
    otpError.textContent = 'OTP is required';
    document.getElementById('grp-otp').classList.add('has-error');
    return;
  }
  if (!/^\d{6}$/.test(otpCode)) {
    otpError.textContent = 'OTP must be exactly 6 digits';
    document.getElementById('grp-otp').classList.add('has-error');
    return;
  }

  // FIX #6: disable immediately to prevent double-submit
  verifyBtn.disabled = true;
  verifyBtn.classList.add('loading');

  try {
    const res  = await fetch('php/auth.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: new URLSearchParams({
        action:   'verify_otp',
        email:    signupState.email,
        otp_code: otpCode
      })
    });
    const data = await res.json();

    if (data.success) {
      showBanner(document.getElementById('successMsg'), '✓ Email verified! Creating your account…', true);
      // Proceed straight to account creation — no extra delay needed
      await createAccount();
    } else {
      otpError.textContent = data.error || 'Invalid or expired OTP. Please try again.';
      document.getElementById('grp-otp').classList.add('has-error');
      otpInput.value = '';
      otpInput.focus();
      verifyBtn.disabled = false;
      verifyBtn.classList.remove('loading');
    }
  } catch {
    otpError.textContent = 'Network error. Please check your connection and try again.';
    verifyBtn.disabled = false;
    verifyBtn.classList.remove('loading');
  }
}

// ── STEP 3: Register ───────────────────────────────────────────────────────
async function createAccount() {
  try {
    const res  = await fetch('php/auth.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: new URLSearchParams({
        action:   'register',
        name:     signupState.name,
        email:    signupState.email,
        phone:    signupState.phone,
        password: signupState.password
      })
    });
    const data = await res.json();

    if (data.success) {
      showBanner(document.getElementById('successMsg'), '✓ Account created! Redirecting…', true);
      setTimeout(() => { window.location.href = 'my-account.php'; }, 1200);
    } else {
      // Show error without reloading — user can retry
      const verifyBtn = document.getElementById('verifyBtn');
      showBanner(document.getElementById('errorMsg'), data.error || 'Registration failed. Please try again.');
      if (verifyBtn) {
        verifyBtn.disabled = false;
        verifyBtn.classList.remove('loading');
      }
    }
  } catch {
    showBanner(document.getElementById('errorMsg'), 'Network error during registration. Please try again.');
    const verifyBtn = document.getElementById('verifyBtn');
    if (verifyBtn) {
      verifyBtn.disabled = false;
      verifyBtn.classList.remove('loading');
    }
  }
}

// ── Utility ────────────────────────────────────────────────────────────────
function escHtml(str) {
  return str.replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
}

// Auto-focus first field on load
document.getElementById('name').focus();
</script>

</body>
</html>