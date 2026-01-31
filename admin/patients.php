<!--
================================================================================
BACKEND ALGORITHM - PATIENT DIRECTORY (ADMIN)
================================================================================

STEPS:
1. Fetch all registered patients with search and filtering.
2. View patient medical summary (Quick view).
3. Manage patient status (Active/Blocked).
4. Export patient list for administrative use.

FUNCTIONAL REQUIREMENTS:
- Search: Wildcard matching on name, email, or National ID.
- Pagination: Serve patients in chunks (e.g., 20 per page).
- Masking: Show only last 4 digits of sensitive IDs unless authorized.
- Activity tracing: Log every time a patient profile is viewed.

API ENDPOINTS:
- GET /api/admin/patients?q=...&status=...&page=...
- GET /api/admin/patients/{id}/summary
- PATCH /api/admin/patients/{id}/status

DATABASE TABLES:
- patients, users, medical_records_summary
================================================================================
-->
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Manage Patients - Admin Portal</title>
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
            <h1>Patients</h1>
            <div class="breadcrumb">Admin / Patients Management</div>
          </div>
        </header>

        <div class="card">
          <div class="card-header">
            <input
              type="text"
              class="form-control"
              placeholder="Search patients..."
              style="max-width: 300px"
            />
          </div>
          <div class="table-container">
            <table class="table">
              <thead>
                <tr>
                  <th>Name</th>
                  <th>File #</th>
                  <th>Contact</th>
                  <th>Last Visit</th>
                  <th>Status</th>
                  <th class="text-right">Actions</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>
                    <div style="font-weight: 500">John Doe</div>
                    <div class="text-sm text-muted">male • 1985-06-15</div>
                  </td>
                  <td style="font-family: monospace; font-weight: 600">
                    FILE-2024-001
                  </td>
                  <td>
                    555-0101<br /><span class="text-sm text-muted"
                      >john@example.com</span
                    >
                  </td>
                  <td>Dec 10, 2023</td>
                  <td><span class="badge badge-green">active</span></td>
                  <td class="text-right">
                    <button class="btn btn-secondary btn-sm">
                      View Profile
                    </button>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div style="font-weight: 500">Jane Smith</div>
                    <div class="text-sm text-muted">female • 1990-11-20</div>
                  </td>
                  <td style="font-family: monospace; font-weight: 600">
                    FILE-2024-002
                  </td>
                  <td>
                    555-0102<br /><span class="text-sm text-muted"
                      >jane@example.com</span
                    >
                  </td>
                  <td>Nov 05, 2023</td>
                  <td><span class="badge badge-green">active</span></td>
                  <td class="text-right">
                    <button class="btn btn-secondary btn-sm">
                      View Profile
                    </button>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div style="font-weight: 500">Michael Brown</div>
                    <div class="text-sm text-muted">male • 1995-12-05</div>
                  </td>
                  <td style="font-family: monospace; font-weight: 600">
                    FILE-2024-003
                  </td>
                  <td>
                    555-0103<br /><span class="text-sm text-muted"
                      >michael@example.com</span
                    >
                  </td>
                  <td>New Patient</td>
                  <td><span class="badge badge-yellow">not_active</span></td>
                  <td class="text-right">
                    <button class="btn btn-secondary btn-sm">
                      View Profile
                    </button>
                  </td>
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

