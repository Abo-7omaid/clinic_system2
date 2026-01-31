<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Check-in - Reception Portal</title>
    <link rel="stylesheet" href="../assets/css/styles.css" />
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
              <a href="dashboard.php" class="nav-item"
                ><span class="nav-icon">📊</span> Dashboard</a
              >
            </li>
            <li>
              <a href="checkin.php" class="nav-item active"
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
            <h1>Patient Check-in</h1>
            <div class="breadcrumb">Reception / Check-in</div>
          </div>
          <a href="walkin.php" class="btn btn-secondary"
            >New Walk-in Patient</a
          >
        </header>

        <div class="card" style="margin-bottom: 2rem">
          <div
            style="
              padding: 2rem;
              text-align: center;
              border-bottom: 1px solid var(--border-color);
            "
          >
            <h2 style="margin-bottom: 1rem">Identify Patient</h2>
            <div
              style="
                max-width: 500px;
                margin: 0 auto;
                display: flex;
                gap: 0.5rem;
              "
            >
              <input
                type="text"
                class="form-control"
                placeholder="Search by Name, Phone, or ID..."
                value="Michael"
              />
              <button
                class="btn btn-primary"
                onclick="App.UI.showToast('Searching...')"
              >
                Search
              </button>
            </div>
          </div>

          <div class="table-container">
            <table class="table">
              <thead>
                <tr>
                  <th>Patient Name</th>
                  <th>Appointment Time</th>
                  <th>Doctor</th>
                  <th>Status</th>
                  <th class="text-right">Action</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>
                    <div style="font-weight: 500">Michael Brown</div>
                    <div class="text-sm text-muted">
                      DOB: 12/05/1995 • Ph: 555-0103
                    </div>
                  </td>
                  <td>10:30 AM (Today)</td>
                  <td>Dr. Chen</td>
                  <td><span class="badge badge-blue">Scheduled</span></td>
                  <td class="text-right">
                    <button
                      onclick="App.UI.openModal('checkin-confirm')"
                      class="btn btn-primary btn-sm"
                    >
                      Check In
                    </button>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div style="font-weight: 500">Michael Scofield</div>
                    <div class="text-sm text-muted">
                      DOB: 01/01/1980 • Ph: 555-9999
                    </div>
                  </td>
                  <td>-</td>
                  <td>-</td>
                  <td><span class="badge badge-gray">No Appt</span></td>
                  <td class="text-right">
                    <a href="walkin.php" class="btn btn-secondary btn-sm"
                      >Process Walk-in</a
                    >
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </main>
    </div>

    <!-- Confirm Checkin Modal -->
    <div class="modal-overlay" id="checkin-confirm">
      <div class="modal">
        <div class="modal-header">
          <h3 class="modal-title">Confirm Check-in</h3>
          <button class="modal-close">×</button>
        </div>
        <div class="modal-body">
          <p style="margin-bottom: 1rem">
            Checking in <strong>Michael Brown</strong> for appointment with
            <strong>Dr. Chen</strong> at 10:30 AM.
          </p>

          <div class="form-group">
            <label class="form-label">Update Insurance / Payment?</label>
            <select class="form-control">
              <option>Insurance Verified (Current)</option>
              <option>Self-pay</option>
            </select>
          </div>

          <div class="form-group">
            <label class="form-label">Notes for Doctor</label>
            <textarea
              class="form-control"
              rows="2"
              placeholder="Patient complains of..."
            ></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary modal-close">Cancel</button>
          <button
            onclick="window.location.href = 'queue.php'"
            class="btn btn-success"
          >
            Confirm & Add to Queue
          </button>
        </div>
      </div>
    </div>

    <script src="../assets/js/app.js"></script>
  </body>
</html>

