<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Reception Dashboard - Clinic Portal</title>
      <link rel="stylesheet" href="../../assets/css/styles.css" />

  </head>
  <body>
    <div class="layout-wrapper">
      <aside class="sidebar">
        <div class="sidebar-header">
          <div class="brand-icon" style="background: var(--success)">R</div>
          <div class="brand-text">Reception</div>
        </div>
        <nav class="sidebar-nav">
          <ul id="reception-nav">
            <li>
              <a href="dashboard.php" class="nav-item active"
                ><span class="nav-icon">📊</span> Dashboard</a
              >
            </li>
            <li>
              <a href="checkin.php" class="nav-item"
                ><span class="nav-icon">🛎️</span> Check-in</a
              >
            </li>
            <li>
              <a href="queue.php" class="nav-item"
                ><span class="nav-icon">⏳</span> Waiting List</a
              >
            </li>
            <li>
              <a href="walkin.php" class="nav-item"
                ><span class="nav-icon">🚶</span> Walk-in</a
              >
            </li>
          </ul>
        </nav>
        <div class="sidebar-footer">
          <div class="user-avatar"></div>
          <div>
            <div style="font-size: 0.875rem; font-weight: 600">
              Reception Desk
            </div>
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
            <h1>Reception Desk</h1>
            <div class="breadcrumb">Reception / Overview</div>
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
              <p>Expected Today</p>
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
              <h3>8</h3>
              <p>Arrived</p>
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
              <h3>4</h3>
              <p>Waiting Now</p>
            </div>
          </div>
        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem">
          <!-- Main Schedule List -->
          <div class="card">
            <div class="card-header">
              <h2 class="card-title">Today's Schedule</h2>
              <a href="checkin.php" class="btn btn-primary btn-sm"
                >Go to Check-in</a
              >
            </div>
            <div class="table-container">
              <table class="table">
                <thead>
                  <tr>
                    <th>Time</th>
                    <th>Patient</th>
                    <th>Doctor</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>09:00</td>
                    <td>John Doe</td>
                    <td>Dr. Wilson</td>
                    <td><span class="badge badge-green">Completed</span></td>
                    <td>-</td>
                  </tr>
                  <tr>
                    <td>10:00</td>
                    <td>Jane Smith</td>
                    <td>Dr. Wilson</td>
                    <td><span class="badge badge-blue">In Progress</span></td>
                    <td>-</td>
                  </tr>
                  <tr>
                    <td>10:30</td>
                    <td>Michael Brown</td>
                    <td>Dr. Chen</td>
                    <td><span class="badge badge-blue">Scheduled</span></td>
                    <td>
                      <a href="checkin.php" class="btn btn-secondary btn-sm"
                        >Check-in</a
                      >
                    </td>
                  </tr>
                  <tr>
                    <td>11:00</td>
                    <td>Alice Cooper</td>
                    <td>Dr. Brooks</td>
                    <td><span class="badge badge-yellow">No-show?</span></td>
                    <td>
                      <button class="btn btn-danger btn-sm">
                        Mark No-show
                      </button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <!-- Gap / Alerts -->
          <div class="card">
            <div class="card-header">
              <h2 class="card-title">Alerts & Gaps</h2>
            </div>
            <div style="padding: 0 1rem 1rem">
              <div
                style="
                  background: var(--warning-light);
                  padding: 1rem;
                  border-radius: 8px;
                  margin-bottom: 1rem;
                "
              >
                <div
                  style="
                    font-weight: 600;
                    color: var(--warning);
                    margin-bottom: 0.25rem;
                  "
                >
                  Gap Detected
                </div>
                <p class="text-sm">
                  Dr. Brooks finished early. 15 min slot available now.
                </p>
                <button class="btn btn-secondary btn-sm w-full mt-4">
                  Fill from Waitlist
                </button>
              </div>
            </div>
          </div>
        </div>
      </main>
    </div>
    <script src="../assets/js/app.js"></script>
  </body>
</html>

