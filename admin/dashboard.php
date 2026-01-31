<!--
================================================================================
BACKEND ALGORITHM - ADMIN DASHBOARD
================================================================================

STEPS:
1. Load session and verify 'Admin' role.
2. Fetch real-time statistics (Dashboard Counters).
3. Fetch recent activity logs (Audit Trail).
4. Check system service status (DB, Email, API).

FUNCTIONAL REQUIREMENTS:
- Aggregate counts for today's appointments (status: confirmed).
- Aggregate counts for checked-in patients (status: waiting).
- Aggregate counts for pending results.
- Fetch last 10 entries from activity_logs joined with users table.
- Implement dashboard cache (5-10 mins) if traffic is high.

API ENDPOINTS:
- GET /api/admin/stats (returns counts)
- GET /api/admin/activity (returns log entries)
- GET /api/admin/system-status (returns health checks)

DATABASE TABLES:
- appointments, clinical_notes, activity_logs, users, invoices, payments, cash_ledger
================================================================================
-->
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Dashboard - Clinic Portal</title>
    <link rel="stylesheet" href="../assets/css/styles.css" />
  </head>
  <body>
    <div class="layout-wrapper">
      <!-- Sidebar -->
      <aside class="sidebar">
        <div class="sidebar-header">
          <div class="brand-icon">A</div>
          <div class="brand-text">Admin Portal</div>
        </div>
        <nav class="sidebar-nav">
          <ul id="admin-nav">
            <li>
              <a href="dashboard.php" class="nav-item"
                ><span class="nav-icon">📊</span> Dashboard</a
              >
            </li>
            <li>
              <a href="doctors.php" class="nav-item"
                ><span class="nav-icon">👨‍⚕️</span> Doctors</a
              >
            </li>
            <li>
              <a href="patients.php" class="nav-item"
                ><span class="nav-icon">👥</span> Patients</a
              >
            </li>
            <li>
              <a href="appointments.php" class="nav-item"
                ><span class="nav-icon">📅</span> Appointments</a
              >
            </li>
            <li>
              <a href="users.php" class="nav-item"
                ><span class="nav-icon">🛡️</span> Users & Access</a
              >
            </li>
            <li>
              <a href="roles.php" class="nav-item active"
                ><span class="nav-icon">🔑</span> Roles & Permissions</a
              >
            </li>
            <li>
              <a href="schedule.php" class="nav-item"
                ><span class="nav-icon">🕒</span> Schedules</a
              >
            </li>
            <li>
              <a href="reports.php" class="nav-item"
                ><span class="nav-icon">📈</span> Reports</a
              >
            </li>
          </ul>
        </nav>
        <div class="sidebar-footer">
          <div class="user-avatar"></div>
          <div>
            <div style="font-size: 0.875rem; font-weight: 600">Admin User</div>
            <a
              href="../index.php"
              style="font-size: 0.75rem; color: var(--text-muted)"
              >Logout</a
            >
          </div>
        </div>
      </aside>

      <!-- Main Content -->
      <main class="main-content">
        <header class="top-header">
          <div class="page-title">
            <h1>Dashboard</h1>
            <div class="breadcrumb">Admin / Overview</div>
          </div>
          <div style="display: flex; gap: 1rem">
            <a href="appointments.php" class="btn btn-secondary"
              >View Calendar</a
            >
            <button
              onclick="App.UI.showToast('Report generated')"
              class="btn btn-primary"
            >
              Download Report
            </button>
          </div>
        </header>

        <div class="stats-grid">
          <div class="stat-card">
            <div
              class="stat-icon"
              style="background: var(--info-light); color: var(--info)"
            >
              📅
            </div>
            <div class="stat-info">
              <h3>12</h3>
              <p>Today's Appointments</p>
            </div>
          </div>
          <div class="stat-card">
            <div
              class="stat-icon"
              style="background: var(--success-light); color: var(--success)"
            >
              ✅
            </div>
            <div class="stat-info">
              <h3>4</h3>
              <p>Checked In</p>
            </div>
          </div>
          <div class="stat-card">
            <div
              class="stat-icon"
              style="background: var(--warning-light); color: var(--warning)"
            >
              ⏳
            </div>
            <div class="stat-info">
              <h3>2</h3>
              <p>Pending Results</p>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon" style="background: #f0fdf4; color: #16a34a">
              💰
            </div>
            <div class="stat-info">
              <h3>$1,250</h3>
              <p>Today's Revenue</p>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="card-header">
            <h2 class="card-title">Recent Activity</h2>
          </div>
          <div class="table-container">
            <table class="table">
              <thead>
                <tr>
                  <th>Time</th>
                  <th>Activity</th>
                  <th>User</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>10:45 AM</td>
                  <td>New Appointment Booked (Dr. Wilson)</td>
                  <td>Reception A</td>
                  <td><span class="badge badge-blue">Scheduled</span></td>
                </tr>
                <tr>
                  <td>10:30 AM</td>
                  <td>Patient Check-in (John Doe)</td>
                  <td>Reception A</td>
                  <td><span class="badge badge-yellow">Waiting</span></td>
                </tr>
                <tr>
                  <td>10:15 AM</td>
                  <td>Lab Results Uploaded</td>
                  <td>System</td>
                  <td><span class="badge badge-green">Success</span></td>
                </tr>
                <tr>
                  <td>09:50 AM</td>
                  <td>Appointment Cancelled</td>
                  <td>Patient Portal</td>
                  <td><span class="badge badge-red">Cancelled</span></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem">
          <div class="card">
            <div class="card-header">
              <h2 class="card-title">Pending Approvals</h2>
            </div>
            <div style="padding: 0 1rem 1rem">
              <p class="text-muted" style="text-align: center; padding: 2rem">
                No pending items
              </p>
            </div>
          </div>
          <div class="card">
            <div class="card-header">
              <h2 class="card-title">System Health</h2>
              <span class="badge badge-green">Operational</span>
            </div>
            <div style="padding: 1rem">
              <div
                style="
                  display: flex;
                  justify-content: space-between;
                  margin-bottom: 0.5rem;
                "
              >
                <span class="text-sm">Database Sync</span>
                <span class="text-sm text-muted">Just now</span>
              </div>
              <div style="display: flex; justify-content: space-between">
                <span class="text-sm">Email Service</span>
                <span class="text-sm text-muted">Running</span>
              </div>
            </div>
          </div>
        </div>
      </main>
    </div>
    <script src="../assets/js/app.js"></script>
  </body>
</html>

