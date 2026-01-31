<!--
================================================================================
BACKEND ALGORITHM - ANALYTICS & REPORTS (ADMIN)
================================================================================

STEPS:
1. Select report type (Revenue, Appointments, Patient Growth).
2. Define date range and grouping (Daily, Monthly).
3. Generate data visualization (JSON for charts).
4. Export raw data to CSV/PDF.

FUNCTIONAL REQUIREMENTS:
- Read-only access to historical data (no mutations).
- Aggregation queries (SUM, COUNT, AVG) grouped by time or category.
- PDF Generation library integration (e.g., DomPDF or TCPDF).
- Data sanitization for exports (compliance with data privacy).

API ENDPOINTS:
- GET /api/admin/reports/appointments?from=...&to=...&group=...
- GET /api/admin/reports/revenue?from=...&to=...
- GET /api/admin/reports/export?id=...&format=pdf

DATABASE TABLES:
- appointments, payments (future), patients, patient_files, patient_reports, clinical_notes
================================================================================
-->
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Reports - Admin Portal</title>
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
            <h1>Reports & Analytics</h1>
            <div class="breadcrumb">Admin / Reports</div>
          </div>
          <div
            class="form-group"
            style="margin-bottom: 0; display: flex; gap: 1rem"
          >
            <input type="date" class="form-control" value="2023-10-01" />
            <span style="align-self: center">to</span>
            <input type="date" class="form-control" value="2023-10-31" />
            <button class="btn btn-primary">Apply</button>
          </div>
        </header>

        <div class="card">
          <div class="card-header">
            <h2 class="card-title">Doctor Workload</h2>
          </div>
          <div class="table-container">
            <table class="table">
              <thead>
                <tr>
                  <th>Doctor</th>
                  <th>Appointments</th>
                  <th>Completed</th>
                  <th>Avg Duration</th>
                  <th>Utilization</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Dr. Sarah Wilson</td>
                  <td>45</td>
                  <td>42</td>
                  <td>28 min</td>
                  <td>92%</td>
                </tr>
                <tr>
                  <td>Dr. James Chen</td>
                  <td>38</td>
                  <td>35</td>
                  <td>15 min</td>
                  <td>85%</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <div class="card">
          <div class="card-header">
            <h2 class="card-title">Appointment Outcomes</h2>
          </div>
          <div
            style="
              display: flex;
              gap: 2rem;
              padding: 1rem;
              justify-content: space-around;
              text-align: center;
            "
          >
            <div>
              <div
                style="
                  font-size: 2rem;
                  font-weight: bold;
                  color: var(--success);
                "
              >
                85%
              </div>
              <div class="text-muted">Completed</div>
            </div>
            <div>
              <div
                style="font-size: 2rem; font-weight: bold; color: var(--danger)"
              >
                15%
              </div>
              <div class="text-muted">Cancelled</div>
            </div>
            <div>
              <div
                style="
                  font-size: 2rem;
                  font-weight: bold;
                  color: var(--primary);
                "
              >
                100+
              </div>
              <div class="text-muted">Total Files</div>
            </div>
          </div>
        </div>
      </main>
    </div>
    <script src="../assets/js/app.js"></script>
  </body>
</html>

