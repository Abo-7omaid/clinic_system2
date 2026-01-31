<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Waiting List & Alerts - ClinicPro</title>
    <link rel="stylesheet" href="../assets/css/medical-theme.css" />
  </head>
  <body>
    <div class="app-container">
      <aside class="sidebar">
        <h2 style="margin-bottom: 2rem; color: #5eead4">ClinicPro</h2>
        <nav>
          <a
            href="dashboard.php"
            class="btn btn-outline"
            style="
              width: 100%;
              justify-content: flex-start;
              margin-bottom: 0.5rem;
              color: white;
              border: none;
            "
            >📊 Dashboard</a
          >
          <a
            href="checkin.php"
            class="btn btn-outline"
            style="
              width: 100%;
              justify-content: flex-start;
              margin-bottom: 0.5rem;
              color: white;
              border: none;
            "
            >🔍 Check-in</a
          >
          <a
            href="queue.php"
            class="btn btn-primary"
            style="
              width: 100%;
              justify-content: flex-start;
              color: white;
              border: none;
              background: var(--primary);
            "
            >📋 Waiting List</a
          >
        </nav>
      </aside>

      <main class="main-content">
        <header style="margin-bottom: 2rem">
          <h1>Waiting List & Queue Management</h1>
        </header>

        <!-- DOCTOR READY ALERTS - CRITICAL SECTION -->
        <div id="alerts-container">
          <div
            class="card"
            style="border: 2px solid var(--warning); background-color: #fffbeb"
          >
            <div
              style="
                display: flex;
                justify-content: space-between;
                align-items: center;
              "
            >
              <div style="display: flex; gap: 1rem; align-items: center">
                <span style="font-size: 1.5rem">🔔</span>
                <div>
                  <h3 style="color: #92400e">Doctor Ready: Dr. Ahmed</h3>
                  <p style="color: #b45309">
                    Ready for: <strong>Sara Miller</strong> (Queue #3). Please
                    send patient to Room 102.
                  </p>
                </div>
              </div>
              <div style="display: flex; gap: 0.5rem">
                <button
                  class="btn btn-primary"
                  onclick="
                    this.closest('.card').style.opacity = '0.5';
                    this.textContent = 'Sent In ✓';
                  "
                >
                  Call Patient
                </button>
                <button
                  class="btn btn-outline"
                  onclick="this.closest('.card').remove()"
                >
                  Dismiss
                </button>
              </div>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="card-title">📋 Live Queue Status</div>
          <table class="table">
            <thead>
              <tr>
                <th>Queue #</th>
                <th>Patient Name</th>
                <th>Provider</th>
                <th>Wait Time</th>
                <th>Status Badge</th>
              </tr>
            </thead>
            <tbody>
              <tr style="background-color: var(--primary-light)">
                <td><strong>#3</strong></td>
                <td><strong>Sara Miller</strong></td>
                <td>Dr. Ahmed</td>
                <td>15m</td>
                <td><span class="badge badge-progress">In Progress</span></td>
              </tr>
              <tr>
                <td>#4</td>
                <td>James Wilson</td>
                <td>Dr. Ahmed</td>
                <td>10m</td>
                <td><span class="badge badge-waiting">Waiting</span></td>
              </tr>
              <tr>
                <td>#5</td>
                <td>Emily Blunt</td>
                <td>Dr. Chen</td>
                <td>8m</td>
                <td><span class="badge badge-waiting">Waiting</span></td>
              </tr>
              <tr style="opacity: 0.5">
                <td>-</td>
                <td>Maria Garcia</td>
                <td>Dr. Ahmed</td>
                <td>-</td>
                <td><span class="badge badge-success">Completed</span></td>
              </tr>
            </tbody>
          </table>
        </div>
      </main>
    </div>
  </body>
</html>

