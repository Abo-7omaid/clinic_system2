<!--
================================================================================
BACKEND ALGORITHM - GLOBAL MASTER SCHEDULE (ADMIN)
================================================================================

STEPS:
1. Fetch all doctor schedules for the selected week.
2. Edit specific time slots or recurring patterns.
3. Manage clinic holidays and emergency closures.
4. Notify affected patients if schedules change significantly.

FUNCTIONAL REQUIREMENTS:
- Multi-dimensional array handling for weekly recurring slots.
- Conflict detection logic (Cannot mark slot as 'off' if appointments exist).
- Bulk update capability (Apply schedule to multiple doctors).
- Audit log for all schedule modifications.

API ENDPOINTS:
- GET /api/admin/schedules?week=...&doctor_id=...
- POST /api/admin/schedules/bulk (body: slots data)
- DELETE /api/admin/schedules/{id} (for one-off cancellations)

DATABASE TABLES:
- doctor_schedules, clinic_holidays, appointments
================================================================================
-->
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Manage Schedules - Admin Portal</title>
    <link rel="stylesheet" href="../assets/css/styles.css" />
  </head>
  <body>
    <div class="layout-wrapper">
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

      <main class="main-content">
        <header class="top-header">
          <div class="page-title">
            <h1>Schedules</h1>
            <div class="breadcrumb">Admin / Doctor Schedules</div>
          </div>
        </header>

        <div class="card">
          <div class="card-header">
            <h2 class="card-title">Weekly Availability</h2>
            <select class="form-control" style="width: 250px">
              <option>Dr. Sarah Wilson (Cardiology)</option>
              <option>Dr. James Chen (GP)</option>
            </select>
          </div>
          <div class="table-container">
            <table class="table">
              <thead>
                <tr>
                  <th>Day</th>
                  <th>Status</th>
                  <th>Start Time</th>
                  <th>End Time</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Monday</td>
                  <td><span class="badge badge-green">Available</span></td>
                  <td>09:00</td>
                  <td>17:00</td>
                  <td>
                    <button class="btn btn-secondary btn-sm">Edit</button>
                  </td>
                </tr>
                <tr>
                  <td>Tuesday</td>
                  <td><span class="badge badge-gray">Off</span></td>
                  <td>-</td>
                  <td>-</td>
                  <td>
                    <button class="btn btn-secondary btn-sm">Edit</button>
                  </td>
                </tr>
                <tr>
                  <td>Wednesday</td>
                  <td><span class="badge badge-green">Available</span></td>
                  <td>09:00</td>
                  <td>17:00</td>
                  <td>
                    <button class="btn btn-secondary btn-sm">Edit</button>
                  </td>
                </tr>
                <tr>
                  <td>Thursday</td>
                  <td><span class="badge badge-gray">Off</span></td>
                  <td>-</td>
                  <td>-</td>
                  <td>
                    <button class="btn btn-secondary btn-sm">Edit</button>
                  </td>
                </tr>
                <tr>
                  <td>Friday</td>
                  <td><span class="badge badge-green">Available</span></td>
                  <td>09:00</td>
                  <td>13:00</td>
                  <td>
                    <button class="btn btn-secondary btn-sm">Edit</button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <div
            style="
              padding: 1.5rem;
              text-align: right;
              border-top: 1px solid var(--border-color);
            "
          >
            <button
              onclick="App.UI.showToast('Schedule updated')"
              class="btn btn-primary"
            >
              Save Changes
            </button>
          </div>
        </div>
      </main>
    </div>
    <script src="../assets/js/app.js"></script>
  </body>
</html>

