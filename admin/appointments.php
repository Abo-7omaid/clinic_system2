<!--
================================================================================
BACKEND ALGORITHM - APPOINTMENT MANAGEMENT (ADMIN)
================================================================================

STEPS:
1. Load calendar view based on current month/week.
2. Fetch appointments for the visible date range.
3. Filter by department or doctor if specified.
4. On status change (confirm/cancel) → Update DB and notify patient.

FUNCTIONAL REQUIREMENTS:
- GET appointments: SELECT with JOIN (patients, doctors).
- UPDATE status: Transactional update with audit log entry.
- Conflict checking: Prevent double booking for the same doctor/time.
- Notification trigger: Call email/SMS API on status change.

API ENDPOINTS:
- GET /api/admin/appointments?start=...&end=...&doctor=...
- PUT /api/admin/appointments/{id}/status (body: {status: 'Cancelled', reason: '...'})

DATABASE TABLES:
- appointments, doctors, patients, departments
================================================================================
-->
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Manage Appointments - Admin Portal</title>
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
            <h1>Appointments</h1>
            <div class="breadcrumb">Admin / Appointments Management</div>
          </div>
          <button
            onclick="App.UI.openModal('create-apt-modal')"
            class="btn btn-primary"
          >
            + New Appointment
          </button>
        </header>

        <div class="card">
          <div class="card-header" style="flex-wrap: wrap; gap: 1rem">
            <div style="display: flex; gap: 1rem; flex: 1">
              <input type="date" class="form-control" style="width: auto" />
              <select class="form-control" style="width: 200px">
                <option>All Doctors</option>
                <option>Dr. Wilson</option>
              </select>
              <select class="form-control" style="width: 150px">
                <option>All Statuses</option>
                <option>Scheduled</option>
                <option>Completed</option>
                <option>Cancelled</option>
              </select>
            </div>
          </div>
          <div class="table-container">
            <table class="table">
              <thead>
                <tr>
                  <th>Date/Time</th>
                  <th>Patient</th>
                  <th>Doctor</th>
                  <th>Type</th>
                  <th>Status</th>
                  <th class="text-right">Actions</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>
                    <div style="font-weight: 500">Oct 24, 2023</div>
                    <div class="text-sm text-muted">09:00 AM</div>
                  </td>
                  <td>John Doe</td>
                  <td>Dr. Sarah Wilson</td>
                  <td>Check-up</td>
                  <td><span class="badge badge-blue">Scheduled</span></td>
                  <td class="text-right">
                    <button class="btn btn-secondary btn-sm">Details</button>
                    <button
                      class="btn btn-secondary btn-sm"
                      onclick="
                        App.UI.showToast('Reschedule mode active', 'info')
                      "
                    >
                      Reschedule
                    </button>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div style="font-weight: 500">Oct 24, 2023</div>
                    <div class="text-sm text-muted">10:30 AM</div>
                  </td>
                  <td>Jane Smith</td>
                  <td>Dr. James Chen</td>
                  <td>Consultation</td>
                  <td><span class="badge badge-green">Completed</span></td>
                  <td class="text-right">
                    <button class="btn btn-secondary btn-sm">Details</button>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div style="font-weight: 500">Oct 25, 2023</div>
                    <div class="text-sm text-muted">11:00 AM</div>
                  </td>
                  <td>Michael Brown</td>
                  <td>Dr. Sarah Wilson</td>
                  <td>Follow-up</td>
                  <td><span class="badge badge-red">Cancelled</span></td>
                  <td class="text-right">
                    <button class="btn btn-secondary btn-sm">Details</button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </main>
    </div>

    <!-- Create Modal -->
    <div class="modal-overlay" id="create-apt-modal">
      <div class="modal">
        <div class="modal-header">
          <h3 class="modal-title">New Appointment</h3>
          <button class="modal-close">×</button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label class="form-label">Patient</label>
            <input
              type="text"
              class="form-control"
              placeholder="Search patient..."
            />
          </div>
          <div class="form-group">
            <label class="form-label">Doctor</label>
            <select class="form-control">
              <option>Dr. Sarah Wilson</option>
              <option>Dr. James Chen</option>
            </select>
          </div>
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem">
            <div class="form-group">
              <label class="form-label">Date</label>
              <input type="date" class="form-control" />
            </div>
            <div class="form-group">
              <label class="form-label">Time</label>
              <input type="time" class="form-control" />
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Reason / Type</label>
            <select class="form-control">
              <option>General Checkup</option>
              <option>Follow-up</option>
              <option>Emergency</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary modal-close">Cancel</button>
          <button
            onclick="
              App.UI.showToast('Appointment Created');
              App.UI.closeAllModals();
            "
            class="btn btn-primary"
          >
            Create
          </button>
        </div>
      </div>
    </div>

    <script src="../assets/js/app.js"></script>
  </body>
</html>

