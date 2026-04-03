<?php
require_once __DIR__ . '/php/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login – Lalla Halwai</title>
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
    gap: 20px;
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
  }

  .loading-spinner {
    display: none;
    width: 16px;
    height: 16px;
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-top-color: var(--white);
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
    margin: 0 auto;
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
    from {
      opacity: 0;
      transform: translateY(-10px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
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
      <h1>Welcome Back</h1>
      <p>Sign in to your Lalla Halwai account</p>
    </div>

    <div class="success-message" id="successMsg"></div>

    <form class="auth-form" id="loginForm" onsubmit="handleLogin(event)">
      <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" placeholder="your@email.com" required>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="••••••••" required>
      </div>

      <div class="error-message" id="errorMsg"></div>

      <button type="submit" class="btn-submit" id="submitBtn">
        <span class="btn-text">Sign In</span>
        <div class="loading-spinner"></div>
      </button>
    </form>

    <div class="auth-footer">
      Don't have an account? <a href="signup.php">Sign up here</a>
    </div>

    <div class="auth-footer" style="margin-top: 16px; font-size: 13px;">
      <a href="lalla-halwai.php">← Back to Shopping</a>
    </div>
  </div>
</div>

<script>
async function handleLogin(e) {
  e.preventDefault();
  
  const email = document.getElementById('email').value.trim();
  const password = document.getElementById('password').value;
  const errorMsg = document.getElementById('errorMsg');
  const submitBtn = document.getElementById('submitBtn');
  const successMsg = document.getElementById('successMsg');

  // Reset messages
  errorMsg.classList.remove('show');
  successMsg.classList.remove('show');

  // Validation
  if (!email || !password) {
    showError(errorMsg, 'Please fill in all fields');
    return;
  }

  // Disable button and show loading
  submitBtn.disabled = true;
  submitBtn.classList.add('loading');

  try {
    const response = await fetch('php/auth.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: new URLSearchParams({
        action: 'login',
        email: email,
        password: password
      })
    });

    const data = await response.json();

    if (data.success) {
      showSuccess(successMsg, '✓ Login successful! Redirecting...');
      setTimeout(() => {
        if (data.role === 'admin') {
          window.location.href = 'php/admin/index.php';
        } else {
          window.location.href = 'my-account.php';
        }
      }, 1000);
    } else {
      showError(errorMsg, data.error || 'Login failed. Please try again.');
      submitBtn.disabled = false;
      submitBtn.classList.remove('loading');
    }
  } catch (err) {
    showError(errorMsg, 'An error occurred. Please try again.');
    submitBtn.disabled = false;
    submitBtn.classList.remove('loading');
  }
}

function showError(el, msg) {
  el.textContent = msg;
  el.classList.add('show');
  el.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

function showSuccess(el, msg) {
  el.textContent = msg;
  el.classList.add('show');
}

// Set focus on first input
document.getElementById('email').focus();
</script>

</body>
</html>
