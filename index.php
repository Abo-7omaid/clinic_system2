<!--
================================================================================
BACKEND ALGORITHM - LOGIN & AUTHENTICATION
================================================================================

ON PAGE LOAD:
1. Check if user already has valid session/token
2. If yes → redirect to appropriate dashboard based on role
3. If no → show login form

ON FORM SUBMIT (Login):
1. Validate input (email format, password not empty)
2. Query database: SELECT * FROM users WHERE email = ? AND status = 'Active'
3. Verify password hash: password_verify(input, stored_hash)
4. If invalid → return error "Invalid credentials"
5. If valid:
   - Create session: session_id, user_id, role, login_time
   - Store in sessions table
   - Set session cookie/token
   - Log login activity (user_id, timestamp, IP)
   - Redirect based on role:
     * Admin → /admin/dashboard.php
     * Reception → /reception/dashboard-unified.php
     * Doctor → /doctor/dashboard.php
     * Patient → /patient/dashboard.php

FORGOT PASSWORD:
1. User enters email
2. Check if email exists in database
3. Generate password reset token (random, expires in 1 hour)
4. Store: password_resets (email, token, expires_at)
5. Send email with reset link
6. Return success message (don't reveal if email exists - security)

DEMO MODE (Role Selection):
- For demonstration only
- In production, remove role selection buttons
- Role determined by database user.role field

DATABASE TABLES NEEDED:
- users (id, email, password_hash, role, status, created_at)
- sessions (id, user_id, token, expires_at, ip_address)
- password_resets (email, token, expires_at, used)
- login_logs (user_id, timestamp, ip_address, success)
================================================================================
-->
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login - Modern Clinic</title>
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
        <div
          style="
            width: 48px;
            height: 48px;
            background: var(--primary);
            border-radius: 12px;
            margin: 0 auto 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            font-weight: bold;
          "
        >
          C
        </div>
        <h1
          style="font-size: 1.5rem; font-weight: 700; color: var(--text-main)"
        >
          Clinic Portal
        </h1>
        <p style="color: var(--text-secondary)">Sign in to your account</p>
      </div>

      <form
        onsubmit="
          event.preventDefault();
          window.location.href = 'admin-dashboard.php';
        "
      >
        <div class="form-group">
          <label class="form-label">Email Address</label>
          <input
            type="email"
            class="form-control"
            placeholder="user@clinic.com"
          />
        </div>
        <div class="form-group">
          <label class="form-label">Password</label>
          <input type="password" class="form-control" placeholder="••••••••" />
        </div>
        <div
          style="
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
          "
        >
          <label
            style="
              font-size: 0.875rem;
              color: var(--text-secondary);
              display: flex;
              align-items: center;
              gap: 0.5rem;
            "
          >
            <input type="checkbox" /> Remember me
          </label>
          <a
            href="forgot-password.php"
            style="font-size: 0.875rem; color: var(--primary); font-weight: 500"
            >Forgot password?</a
          >
        </div>
        <button type="submit" class="btn btn-primary w-full">Sign In</button>
      </form>

      <div
        style="
          margin-top: 2rem;
          padding-top: 1.5rem;
          border-top: 1px solid var(--border-color);
        "
      >
        <p
          style="
            font-size: 0.75rem;
            color: var(--text-muted);
            text-align: center;
            margin-bottom: 1rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 600;
          "
        >
          Demo Access (Select Role)
        </p>
        <div
          style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem"
        >
          <a
            href="admin/dashboard.php"
            class="btn btn-secondary btn-sm"
            style="justify-content: center"
            >Admin</a
          >
          <a
            href="reception/dashboard-unified.php"
            class="btn btn-secondary btn-sm"
            style="justify-content: center"
            >Reception</a
          >
          <a
            href="doctor/dashboard.php"
            class="btn btn-secondary btn-sm"
            style="justify-content: center"
            >Doctor</a
          >
          <a
            href="patient/dashboard.php"
            class="btn btn-secondary btn-sm"
            style="justify-content: center"
            >Patient</a
          >
        </div>
      </div>
    </div>

    <script src="assets/js/app.js"></script>
  </body>
</html>

