<!--
================================================================================
BACKEND ALGORITHM - BOOKING SYSTEM (PATIENT)
================================================================================

STEPS:
1. Load available departments and doctors.
2. Select doctor and date → Query available time slots.
3. Validate slot availability (No existing appointment for that time).
4. Create record in 'appointments' table with status 'Confirmed' or 'Pending'.

FUNCTIONAL REQUIREMENTS:
- Slot Generation: Based on doctor's schedule and existing appointments.
- Prevent Race Condition: Use DB row locking or atomic updates during booking.
- Email/SMS confirmation trigger.

API ENDPOINTS:
- GET /api/departments
- GET /api/doctors?dept_id=...
- GET /api/doctor/{id}/slots?date=...
- POST /api/appointments/book (body: {doctor_id, slot_id, date})

DATABASE TABLES:
- departments, doctors, doctor_schedules, appointments
================================================================================
-->
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Book Appointment - Clinic Portal</title>
    <link rel="stylesheet" href="../assets/css/styles.css" />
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
              <a href="book.php" class="nav-item active"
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
            <h1>Find a Doctor</h1>
            <div class="breadcrumb">Patient / Book Appointment</div>
          </div>
        </header>

        <div class="card">
          <div
            class="card-header"
            style="
              background: var(--bg-body);
              padding: 1.5rem;
              border-radius: 8px;
            "
          >
            <div
              style="
                display: grid;
                grid-template-columns: 1fr 1fr 1fr auto;
                gap: 1rem;
                width: 100%;
              "
            >
              <div class="form-group" style="margin: 0">
                <label class="form-label">Specialty</label>
                <select class="form-control">
                  <option>All Specialties</option>
                  <option>Cardiology</option>
                  <option>General Practice</option>
                </select>
              </div>
              <div class="form-group" style="margin: 0">
                <label class="form-label">Doctor Name</label>
                <input
                  type="text"
                  class="form-control"
                  placeholder="Optional"
                />
              </div>
              <div class="form-group" style="margin: 0">
                <label class="form-label">Preferred Date</label>
                <input type="date" class="form-control" />
              </div>
              <div style="align-self: flex-end">
                <button class="btn btn-primary">Search</button>
              </div>
            </div>
          </div>

          <div style="padding: 2rem 0">
            <h3 style="margin-bottom: 1rem; margin-left: 1.5rem">
              Available Slots (3)
            </h3>

            <!-- Result Item -->
            <div
              style="
                display: flex;
                gap: 1.5rem;
                padding: 1.5rem;
                border-bottom: 1px solid var(--border-color);
                align-items: flex-start;
              "
            >
              <div
                style="
                  width: 64px;
                  height: 64px;
                  background: #e2e8f0;
                  border-radius: 8px;
                "
              ></div>
              <div style="flex: 1">
                <h4 style="font-size: 1.125rem; font-weight: 600">
                  Dr. Sarah Wilson
                </h4>
                <div class="text-sm text-secondary">
                  Cardiology • 15 years experience
                </div>
                <div
                  style="
                    margin-top: 1rem;
                    display: flex;
                    gap: 0.75rem;
                    flex-wrap: wrap;
                  "
                >
                  <button
                    onclick="App.UI.openModal('confirm-booking')"
                    class="btn btn-secondary btn-sm"
                  >
                    Tomorrow 09:00 AM
                  </button>
                  <button
                    onclick="App.UI.openModal('confirm-booking')"
                    class="btn btn-secondary btn-sm"
                  >
                    Tomorrow 11:30 AM
                  </button>
                  <button
                    onclick="App.UI.openModal('confirm-booking')"
                    class="btn btn-secondary btn-sm"
                  >
                    Wed 02:00 PM
                  </button>
                </div>
              </div>
            </div>

            <!-- Result Item -->
            <div
              style="
                display: flex;
                gap: 1.5rem;
                padding: 1.5rem;
                border-bottom: 1px solid var(--border-color);
                align-items: flex-start;
              "
            >
              <div
                style="
                  width: 64px;
                  height: 64px;
                  background: #e2e8f0;
                  border-radius: 8px;
                "
              ></div>
              <div style="flex: 1">
                <h4 style="font-size: 1.125rem; font-weight: 600">
                  Dr. James Chen
                </h4>
                <div class="text-sm text-secondary">General Practice</div>
                <div style="margin-top: 1rem">
                  <span class="badge badge-gray"
                    >No slots available on selected date</span
                  >
                </div>
              </div>
            </div>
          </div>
        </div>
      </main>
    </div>

    <!-- Confirm Modal -->
    <div class="modal-overlay" id="confirm-booking">
      <div class="modal">
        <div class="modal-header">
          <h3 class="modal-title">Confirm Appointment</h3>
          <button class="modal-close">×</button>
        </div>
        <div class="modal-body">
          <p>
            You are booking <strong>Dr. Sarah Wilson</strong> for
            <strong>Tomorrow at 09:00 AM</strong>.
          </p>
          <div class="form-group mt-4">
            <label class="form-label">Reason for Visit</label>
            <textarea
              class="form-control"
              rows="2"
              placeholder="Describe symptoms..."
            ></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary modal-close">Cancel</button>
          <button
            onclick="
              window.location.href = 'dashboard.php';
              App.UI.showToast('Booking Confirmed!');
            "
            class="btn btn-primary"
          >
            Confirm Booking
          </button>
        </div>
      </div>
    </div>

    <script src="../assets/js/app.js"></script>
  </body>
</html>

