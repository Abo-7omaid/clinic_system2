<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Doctor Dashboard - ClinicFlow</title>
    <link rel="stylesheet" href="../assets/css/styles.css" />
    <link rel="stylesheet" href="../assets/css/medical-theme.css" />
    <style>
      .now-serving-card {
        background: linear-gradient(135deg, var(--primary), #0369a1);
        color: white;
        border: none;
      }
      .now-serving-card .card-title {
        color: var(--primary-light);
      }
      .hidden {
        display: none;
      }

      /* Ensure layout-wrapper logic from styles.css works correctly here */
      .app-container {
        display: flex;
        min-height: 100vh;
      }
    </style>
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
              <a href="dashboard.php" class="nav-item active"
                ><span class="nav-icon">🩺</span> Dashboard</a
              >
            </li>
            <li>
              <a href="visit.php" class="nav-item"
                ><span class="nav-icon">🩺</span> Doctor Panel</a
              >
            </li>
            <li>
              <a href="schedule.php" class="nav-item"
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
        <header
          style="
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
          "
        >
          <div>
            <h1>Welcome, Dr. Ahmed</h1>
            <p style="color: var(--secondary)">
              You have 12 appointments scheduled for today.
            </p>
          </div>
          <div style="text-align: right">
            <div style="font-weight: 600">Friday, Oct 24</div>
            <div style="font-size: 0.875rem; color: var(--secondary)">
              09:45 AM
            </div>
          </div>
        </header>

        <div style="display: flex; flex-direction: column; gap: 2rem">
          <!-- Top Section: Status & Tasks -->
          <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem">
            <div class="card now-serving-card">
              <div class="card-title">🩺 Currently Seeing</div>
              <div
                style="
                  margin-top: 1rem;
                  display: flex;
                  justify-content: space-between;
                  align-items: center;
                "
              >
                <div>
                  <div style="font-size: 1.5rem; font-weight: 700">
                    No Active Visit
                  </div>
                  <p
                    style="
                      opacity: 0.8;
                      font-size: 0.875rem;
                      margin-top: 0.5rem;
                    "
                  >
                    Select a patient from the
                    <strong>sidebar waiting list</strong> to begin an encounter.
                  </p>
                </div>
                <div style="text-align: right">
                  <div
                    style="
                      font-size: 0.7rem;
                      text-transform: uppercase;
                      opacity: 0.7;
                    "
                  >
                    Visit Timer
                  </div>
                  <div
                    style="
                      font-family: monospace;
                      font-size: 2rem;
                      font-weight: 700;
                    "
                  >
                    00:00
                  </div>
                </div>
              </div>
            </div>

            <div class="card" style="border-top: 4px solid var(--warning)">
              <div
                class="card-title"
                style="color: var(--warning); margin-bottom: 0.5rem"
              >
                ⚡ Quick Actions
              </div>
              <div
                style="
                  display: flex;
                  flex-direction: column;
                  gap: 0.5rem;
                  margin-top: 0.5rem;
                "
              >
                <button
                  class="btn btn-secondary btn-sm"
                  style="justify-content: flex-start"
                >
                  📊 Review Health Trends
                </button>
                <button
                  class="btn btn-secondary btn-sm"
                  style="justify-content: flex-start"
                >
                  📋 Pending Sign-offs (3)
                </button>
              </div>
            </div>
          </div>

          <!-- Bottom Section: Full Schedule -->
          <div class="card">
            <div
              style="
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 1.5rem;
              "
            >
              <h2 class="card-title" style="margin-bottom: 0">
                📅 Today's Full Schedule
              </h2>
              <div class="badge badge-blue">12 Appointments Total</div>
            </div>
            <table class="table">
              <thead>
                <tr>
                  <th>Time</th>
                  <th>Patient</th>
                  <th>Visit Type</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td style="font-weight: 700">09:00 AM</td>
                  <td>John Smith</td>
                  <td>Routine Check-up</td>
                  <td><span class="badge badge-success">Completed</span></td>
                  <td>
                    <button class="btn btn-link btn-sm">View Note</button>
                  </td>
                </tr>
                <tr>
                  <td style="font-weight: 700">09:30 AM</td>
                  <td>Maria Garcia</td>
                  <td>Follow-up</td>
                  <td><span class="badge badge-success">Completed</span></td>
                  <td>
                    <button class="btn btn-link btn-sm">View Note</button>
                  </td>
                </tr>
                <tr style="background: var(--primary-light)">
                  <td style="font-weight: 700; color: var(--primary)">
                    10:00 AM
                  </td>
                  <td><strong>Sara Miller</strong></td>
                  <td>Initial Consultation</td>
                  <td><span class="badge badge-waiting">Arrived</span></td>
                  <td>
                    <button
                      class="btn btn-primary btn-sm"
                      onclick="location.href = 'visit.php?id=123'"
                    >
                      Start Visit
                    </button>
                  </td>
                </tr>
                <tr>
                  <td style="font-weight: 700">10:30 AM</td>
                  <td>James Wilson</td>
                  <td>Annual Physical</td>
                  <td><span class="badge badge-waiting">Arrived</span></td>
                  <td>
                    <button class="btn btn-secondary btn-sm" disabled>
                      Wait
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </main>
    </div>
  </body>
</html>

