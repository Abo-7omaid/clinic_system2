<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Waiting List - Reception Portal</title>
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
              <a href="dashboard.php" class="nav-item"
                ><span class="nav-icon">📊</span> Dashboard</a
              >
            </li>
            <li>
              <a href="checkin.php" class="nav-item"
                ><span class="nav-icon">🛎️</span> Check-in</a
              >
            </li>
            <li>
              <a href="queue.php" class="nav-item active"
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
            <h1>Waiting Room Queue</h1>
            <div class="breadcrumb">Reception / Queue</div>
          </div>
          <div style="display: flex; gap: 1rem; align-items: center">
            <div style="font-size: 0.875rem; color: var(--text-muted)">
              Current Wait:
              <strong style="color: var(--text-main)">15 min</strong>
            </div>
            <button
              onclick="App.UI.showToast('List refreshed')"
              class="btn btn-secondary"
            >
              Refresh
            </button>
          </div>
        </header>

        <div class="card">
          <div class="table-container">
            <table class="table">
              <thead>
                <tr>
                  <th>Pos</th>
                  <th>Patient Name</th>
                  <th>Doctor</th>
                  <th>Arrived At</th>
                  <th>Wait Time</th>
                  <th>Priority</th>
                  <th class="text-right">Actions</th>
                </tr>
              </thead>
              <tbody>
                <tr style="background-color: var(--warning-light)">
                  <td>
                    <span style="font-weight: bold; font-size: 1.25rem">1</span>
                  </td>
                  <td>
                    <div style="font-weight: 600">Michael Brown</div>
                    <div class="text-sm">Walk-in</div>
                  </td>
                  <td>Dr. Chen</td>
                  <td>10:15 AM</td>
                  <td>
                    <span style="color: var(--danger); font-weight: 600"
                      >25 min</span
                    >
                  </td>
                  <td><span class="badge badge-red">High</span></td>
                  <td class="text-right">
                    <button class="btn btn-primary btn-sm">Call Now</button>
                  </td>
                </tr>
                <tr>
                  <td>2</td>
                  <td>Alice Cooper</td>
                  <td>Dr. Brooks</td>
                  <td>10:30 AM</td>
                  <td>10 min</td>
                  <td><span class="badge badge-blue">Normal</span></td>
                  <td class="text-right">
                    <button class="btn btn-secondary btn-sm">Move Up</button>
                    <button class="btn btn-secondary btn-sm">Hold</button>
                  </td>
                </tr>
                <tr>
                  <td>3</td>
                  <td>John Smith</td>
                  <td>Dr. Wilson</td>
                  <td>10:35 AM</td>
                  <td>5 min</td>
                  <td><span class="badge badge-blue">Normal</span></td>
                  <td class="text-right">
                    <button class="btn btn-secondary btn-sm">Move Up</button>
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

