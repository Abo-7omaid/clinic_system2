<!--
================================================================================
BACKEND ALGORITHM - PASSWORD RESET
================================================================================

STEPS:
1. User enters registered email address.
2. System validates email existence (silently, to prevent account enumeration).
3. If exists, generate a cryptographically secure token.
4. Store token in 'password_resets' table with expiration (e.g., 1 hour).
5. Send email to user with a link: /reset.php?token=XYZ.
6. User clicks link → System validates token and expiration.
7. User enters new password → System updates 'users' table (hashed).
8. Invalidate token after use.

FUNCTIONAL REQUIREMENTS:
- Rate limiting on reset requests (prevent spam).
- Password hashing (Bcrypt/Argon2).
- Secure token generation (bin2hex(random_bytes(32))).
- Transactional update of password and token removal.

DATABASE TABLES:
- users (email, password_hash)
- password_resets (email, token, expires_at)
================================================================================
-->
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Forgot Password - Modern Clinic</title>
    <link rel="stylesheet" href="assets/css/styles.css" />
  </head>
  <body
    style="
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      background-color: var(--bg-body);
    "
  >
    <div class="card" style="width: 100%; max-width: 400px; padding: 2rem">
      <div style="text-align: center; margin-bottom: 2rem">
        <h1
          style="font-size: 1.5rem; font-weight: 700; color: var(--text-main)"
        >
          Reset Password
        </h1>
        <p style="color: var(--text-secondary)">
          Enter your email to receive instructions
        </p>
      </div>

      <form
        onsubmit="
          event.preventDefault();
          App.UI.showToast('Reset link sent!');
          setTimeout(() => (window.location.href = 'index.php'), 1500);
        "
      >
        <div class="form-group">
          <label class="form-label">Email Address</label>
          <input
            type="email"
            class="form-control"
            placeholder="user@clinic.com"
            required
          />
        </div>
        <button type="submit" class="btn btn-primary w-full">
          Send Reset Link
        </button>
        <div style="text-align: center; margin-top: 1.5rem">
          <a
            href="index.php"
            style="font-size: 0.875rem; color: var(--secondary)"
            >Back to Login</a
          >
        </div>
      </form>
    </div>

    <script src="assets/js/app.js"></script>
  </body>
</html>

