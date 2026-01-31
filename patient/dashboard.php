<!--
================================================================================
BACKEND ALGORITHM - PATIENT DASHBOARD
================================================================================

STEPS:
1. Verify patient session and user_id.
2. Fetch upcoming appointments (Date >= Today).
3. Fetch recent prescriptions/visit summaries.
4. Display health stats/insurance status.

FUNCTIONAL REQUIREMENTS:
- Filter appointments by logged-in user_id.
- Security: Patient must ONLY see their own data.
- Friendly date formatting for the frontend.

API ENDPOINTS:
- GET /api/patient/dashboard-summary
- GET /api/patient/upcoming-appointments

DATABASE TABLES:
- appointments, users, patients, clinical_notes
================================================================================
-->
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>My Dashboard - Clinic Portal</title>
    <link rel="stylesheet" href="../assets/css/styles.css" />
  </head>
  <body>
    <div class="layout-wrapper">
      <aside class="sidebar" style="background-color: var(--primary)">
        <!-- Patient uses primary color -->
        <div class="sidebar-header">
          <div
            class="brand-icon"
            style="background: white; color: var(--primary)"
          >
            P
          </div>
          <div class="brand-text">Patient Portal</div>
        </div>
        <nav class="sidebar-nav">
          <ul id="patient-nav">
            <li>
              <a href="dashboard.php" class="nav-item active"
                ><span class="nav-icon">🏠</span> Home</a
              >
            </li>
            <li>
              <a href="book.php" class="nav-item"
                ><span class="nav-icon">➕</span> Book New</a
              >
            </li>
            <li>
              <a href="appointments.php" class="nav-item"
                ><span class="nav-icon">📅</span> My Visits</a
              >
            </li>
            <li>
              <a href="profile.php" class="nav-item"
                ><span class="nav-icon">👤</span> Profile</a
              >
            </li>
          </ul>
        </nav>
        <div class="sidebar-footer">
          <div
            class="user-avatar"
            style="background: white; color: var(--primary)"
          ></div>
          <div>
            <div style="font-size: 0.875rem; font-weight: 600">John Doe</div>
            <a
              href="../index.php"
              style="font-size: 0.75rem; color: rgba(255, 255, 255, 0.8)"
              >Logout</a
            >
          </div>
        </div>
      </aside>

      <main class="main-content">
        <header class="top-header">
          <div class="page-title">
            <h1>Welcome, John</h1>
            <div class="breadcrumb">Patient / Dashboard</div>
          </div>
          <a href="book.php" class="btn btn-primary">Book Appointment</a>
        </header>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem">
          <!-- Main Col -->
          <div>
            <div class="card">
              <div class="card-header">
                <h2 class="card-title">Upcoming Appointments</h2>
              </div>
              <div class="table-container">
                <table class="table">
                  <thead>
                    <tr>
                      <th>Date/Time</th>
                      <th>Doctor</th>
                      <th>Status</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>
                        <div style="font-weight: 600">Tomorrow</div>
                        <div class="text-sm">09:00 AM</div>
                      </td>
                      <td>Dr. Wilson (Cardiology)</td>
                      <td><span class="badge badge-blue">Confirmed</span></td>
                      <td>
                        <button class="btn btn-secondary btn-sm">
                          Reschedule
                        </button>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <div
                style="
                  padding: 1rem;
                  text-align: center;
                  color: var(--text-secondary);
                "
                class="d-none"
              >
                No upcoming appointments.
              </div>
            </div>

            <div class="card">
              <div class="card-header">
                <h2 class="card-title">Recent Results</h2>
              </div>
              <div style="padding: 1rem">
                <div
                  style="
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    border-bottom: 1px solid var(--border-color);
                    padding-bottom: 0.75rem;
                    margin-bottom: 0.75rem;
                  "
                >
                  <div>
                    <div style="font-weight: 500">Lipid Panel</div>
                    <div class="text-sm text-muted">Oct 10, 2023</div>
                  </div>
                  <span class="badge badge-green">Normal</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Side Col -->
          <div>
            <div class="card">
              <div class="card-header">
                <h2 class="card-title">Notifications</h2>
              </div>
              <div style="padding: 0 1rem 1rem">
                <div
                  style="
                    padding: 0.75rem 0;
                    border-bottom: 1px solid var(--border-color);
                  "
                >
                  <div style="font-size: 0.875rem; margin-bottom: 0.25rem">
                    Reminder: Appointment tomorrow at 09:00 AM
                  </div>
                  <div class="text-sm text-muted">2 hours ago</div>
                </div>
                <div style="padding: 0.75rem 0">
                  <div style="font-size: 0.875rem; margin-bottom: 0.25rem">
                    Result Ready: Lipid Panel
                  </div>
                  <div class="text-sm text-muted">1 day ago</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </main>
    </div>
    <script src="../assets/js/app.js"></script>
  </body>
</html>

