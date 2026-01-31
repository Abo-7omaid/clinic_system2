<!--
================================================================================
BACKEND ALGORITHM - PERSONAL WORK SCHEDULE (DOCTOR)
================================================================================

STEPS:
1. Logged-in doctor views their own weekly work hours.
2. Mark specific slots as "Away" or "On Leave".
3. Add custom break times.
4. Auto-update booking availability for patients.

FUNCTIONAL REQUIREMENTS:
- Filter schedule template by doctor_id.
- One-off exception logic (Special leave dates).
- Check against existing appointments before allowing a slot to be marked "Away".

API ENDPOINTS:
- GET /api/doctor/my-schedule
- POST /api/doctor/update-availability (body: slot changes)

DATABASE TABLES:
- doctor_schedules, appointments, doctor_leaves
================================================================================
-->
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>My Schedule - Doctor Portal</title>
    <link rel="stylesheet" href="../assets/css/styles.css" />
  </head>
  <body>
    <div class="layout-wrapper">
      <aside class="sidebar" style="background-color: #1e293b">
        <div class="sidebar-header">
          <div class="brand-icon" style="background: var(--info)">D</div>
          <div class="brand-text">Doctor Portal</div>
        </div>
        <nav class="sidebar-nav">
          <ul id="doctor-nav">
            <li>
              <a href="dashboard.php" class="nav-item"
                ><span class="nav-icon">🩺</span> Dashboard</a
              >
            </li>
            <li>
              <a href="visit.php" class="nav-item"
                ><span class="nav-icon">🩺</span> Doctor Panel</a
              >
            </li>
            <li>
              <a href="schedule.php" class="nav-item active"
                ><span class="nav-icon">📅</span> My Schedule</a
              >
            </li>
            <li>
              <a href="history.php" class="nav-item"
                ><span class="nav-icon">📂</span> Patient History</a
              >
            </li>
          </ul>
        </nav>
        <div class="sidebar-footer">
          <div
            class="user-avatar"
            style="
              width: 32px;
              height: 32px;
              background: #64748b;
              border-radius: 50%;
            "
          ></div>
          <div style="margin-left: 0.75rem">
            <div style="font-size: 0.875rem; font-weight: 600; color: white">
              Dr. Ahmed
            </div>
            <a
              href="../index.php"
              style="font-size: 0.75rem; color: #94a3b8; text-decoration: none"
              >Logout</a
            >
          </div>
        </div>
      </aside>

      <main class="main-content">
        <header class="top-header">
          <div class="page-title">
            <h1>My Schedule</h1>
            <div class="breadcrumb">Doctor / Calendar</div>
          </div>
        </header>

        <div class="card">
          <div class="card-header">
            <h2 class="card-title">Day View: Today</h2>
            <div style="display: flex; gap: 0.5rem">
              <button class="btn btn-secondary btn-sm">&lt;</button>
              <button class="btn btn-secondary btn-sm">&gt;</button>
            </div>
          </div>
          <div class="table-container">
            <table class="table">
              <thead>
                <tr>
                  <th style="width: 100px">Time</th>
                  <th>Patient</th>
                  <th>Type</th>
                  <th>Status</th>
                  <th>Notes</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td style="font-weight: bold">09:00 AM</td>
                  <td>John Doe</td>
                  <td>Check-up</td>
                  <td><span class="badge badge-green">Completed</span></td>
                  <td class="text-sm text-muted">Routine physical.</td>
                </tr>
                <tr>
                  <td style="font-weight: bold">10:00 AM</td>
                  <td>Jane Smith</td>
                  <td>Follow-up</td>
                  <td><span class="badge badge-green">Completed</span></td>
                  <td class="text-sm text-muted">BP check.</td>
                </tr>
                <tr style="background: var(--info-light)">
                  <td style="font-weight: bold; color: var(--info)">
                    10:30 AM
                  </td>
                  <td>Michael Brown</td>
                  <td>Sick Visit</td>
                  <td><span class="badge badge-blue">In Progress</span></td>
                  <td class="text-sm text-muted">Current visit.</td>
                </tr>
                <tr>
                  <td style="font-weight: bold; color: var(--text-muted)">
                    11:00 AM
                  </td>
                  <td>Alice Cooper</td>
                  <td>Results</td>
                  <td><span class="badge badge-gray">Scheduled</span></td>
                  <td>-</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </main>
    </div>
    <script src="../assets/js/app.js"></script>
  </body>
</html>

