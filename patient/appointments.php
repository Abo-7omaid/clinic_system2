<!--
================================================================================
BACKEND ALGORITHM - MY APPOINTMENTS (PATIENT)
================================================================================

STEPS:
1. Fetch all appointments associated with the logged-in patient.
2. Group by status (Upcoming, Past, Cancelled).
3. Allow cancellation of upcoming appointments (with time limit check).
4. Download digital prescription if status is 'Completed'.

FUNCTIONAL REQUIREMENTS:
- GET appointments: WHERE patient_id = CURRENT_USER_ID.
- Cancellation logic: Check if current_time < (appt_time - 24 hours).
- Role verification for data access.

API ENDPOINTS:
- GET /api/patient/appointments
- PUT /api/patient/appointments/{id}/cancel

DATABASE TABLES:
- appointments, doctors, departments
================================================================================
-->
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>My Appointments - Clinic Portal</title>
    <link rel="stylesheet" href="../../assets/css/styles.css" />
  </head>
  <body>
    <div class="layout-wrapper">
      <aside class="sidebar" style="background-color: var(--primary)">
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
              <a href="dashboard.php" class="nav-item"
                ><span class="nav-icon">🏠</span> Home</a
              >
            </li>
            <li>
              <a href="book.php" class="nav-item"
                ><span class="nav-icon">➕</span> Book New</a
              >
            </li>
            <li>
              <a href="appointments.php" class="nav-item active"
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
            <h1>My Appointments</h1>
            <div class="breadcrumb">Patient / Appointment History</div>
          </div>
          <a href="book.php" class="btn btn-primary">Book New</a>
        </header>

        <div class="card">
          <div class="card-header">
            <div style="display: flex; gap: 1rem">
              <select class="form-control" style="width: 200px">
                <option>All Appointments</option>
                <option>Upcoming</option>
                <option>Past</option>
                <option>Cancelled</option>
              </select>
            </div>
          </div>
          <div class="table-container">
            <table class="table">
              <thead>
                <tr>
                  <th>Date/Time</th>
                  <th>Doctor</th>
                  <th>Type</th>
                  <th>Status</th>
                  <th class="text-right">Actions</th>
                </tr>
              </thead>
              <tbody>
                <tr style="background-color: var(--primary-light)">
                  <td>
                    <div style="font-weight: 600">Tomorrow</div>
                    <div class="text-sm">09:00 AM</div>
                  </td>
                  <td>
                    <div>Dr. Sarah Wilson</div>
                    <div class="text-sm text-muted">Cardiology</div>
                  </td>
                  <td>Follow-up</td>
                  <td><span class="badge badge-blue">Scheduled</span></td>
                  <td class="text-right">
                    <button class="btn btn-secondary btn-sm">Reschedule</button>
                    <button
                      onclick="App.UI.openModal('cancel-modal')"
                      class="btn btn-danger btn-sm"
                    >
                      Cancel
                    </button>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div style="font-weight: 500">Oct 10, 2023</div>
                    <div class="text-sm">10:00 AM</div>
                  </td>
                  <td>
                    <div>Dr. Sarah Wilson</div>
                    <div class="text-sm text-muted">Cardiology</div>
                  </td>
                  <td>Check-up</td>
                  <td><span class="badge badge-green">Completed</span></td>
                  <td class="text-right">
                    <button class="btn btn-secondary btn-sm">
                      View Summary
                    </button>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div style="font-weight: 500">Sep 15, 2023</div>
                    <div class="text-sm">02:00 PM</div>
                  </td>
                  <td>
                    <div>Dr. James Chen</div>
                    <div class="text-sm text-muted">General Practice</div>
                  </td>
                  <td>Annual Physical</td>
                  <td><span class="badge badge-green">Completed</span></td>
                  <td class="text-right">
                    <button class="btn btn-secondary btn-sm">
                      View Summary
                    </button>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div style="font-weight: 500">Aug 20, 2023</div>
                    <div class="text-sm">11:00 AM</div>
                  </td>
                  <td>
                    <div>Dr. Emily Brooks</div>
                    <div class="text-sm text-muted">Pediatrics</div>
                  </td>
                  <td>Consultation</td>
                  <td><span class="badge badge-red">Cancelled</span></td>
                  <td class="text-right">
                    <span class="text-sm text-muted">Cancelled by patient</span>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </main>
    </div>

    <!-- Cancel Modal -->
    <div class="modal-overlay" id="cancel-modal">
      <div class="modal">
        <div class="modal-header">
          <h3 class="modal-title">Cancel Appointment</h3>
          <button class="modal-close">×</button>
        </div>
        <div class="modal-body">
          <div
            style="
              background: var(--warning-light);
              padding: 1rem;
              border-radius: 8px;
              margin-bottom: 1rem;
            "
          >
            <p style="font-size: 0.875rem; color: var(--warning)">
              <strong>Cancellation Policy:</strong> Please cancel at least 24
              hours in advance to avoid fees.
            </p>
          </div>
          <p>
            Are you sure you want to cancel your appointment with
            <strong>Dr. Sarah Wilson</strong> on
            <strong>Tomorrow at 09:00 AM</strong>?
          </p>
          <div class="form-group mt-4">
            <label class="form-label">Reason (Optional)</label>
            <textarea
              class="form-control"
              rows="2"
              placeholder="Why are you cancelling?"
            ></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary modal-close">
            Keep Appointment
          </button>
          <button
            onclick="
              App.UI.showToast('Appointment Cancelled');
              App.UI.closeAllModals();
            "
            class="btn btn-danger"
          >
            Yes, Cancel
          </button>
        </div>
      </div>
    </div>

    <script src="../assets/js/app.js"></script>
  </body>
</html>

