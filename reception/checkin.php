<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Appointment Search - ClinicPro</title>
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
            class="btn btn-primary"
            style="
              width: 100%;
              justify-content: flex-start;
              margin-bottom: 0.5rem;
              background: var(--primary);
            "
            >🔍 Check-in</a
          >
          <a
            href="queue.php"
            class="btn btn-outline"
            style="
              width: 100%;
              justify-content: flex-start;
              color: white;
              border: none;
            "
            >📋 Waiting List</a
          >
        </nav>
      </aside>

      <main class="main-content">
        <header style="margin-bottom: 2rem">
          <h1>Search & Check-in</h1>
          <p style="color: var(--secondary)">
            Find planned appointments for today.
          </p>
        </header>

        <div class="card">
          <div
            style="
              display: grid;
              grid-template-columns: 2fr 1fr 1fr auto;
              gap: 1rem;
              align-items: flex-end;
            "
          >
            <div class="form-group">
              <label
                style="
                  display: block;
                  font-size: 0.875rem;
                  font-weight: 600;
                  margin-bottom: 0.5rem;
                "
                >Patient Name or Phone</label
              >
              <input
                type="text"
                placeholder="e.g. John Doe"
                style="
                  width: 100%;
                  padding: 0.75rem;
                  border: 1px solid var(--border);
                  border-radius: 8px;
                "
              />
            </div>
            <div class="form-group">
              <label
                style="
                  display: block;
                  font-size: 0.875rem;
                  font-weight: 600;
                  margin-bottom: 0.5rem;
                "
                >Time</label
              >
              <select
                style="
                  width: 100%;
                  padding: 0.75rem;
                  border: 1px solid var(--border);
                  border-radius: 8px;
                "
              >
                <option>Any Time</option>
                <option>Morning (08:00 - 12:00)</option>
                <option>Afternoon (12:00 - 17:00)</option>
              </select>
            </div>
            <div class="form-group">
              <label
                style="
                  display: block;
                  font-size: 0.875rem;
                  font-weight: 600;
                  margin-bottom: 0.5rem;
                "
                >Doctor</label
              >
              <select
                style="
                  width: 100%;
                  padding: 0.75rem;
                  border: 1px solid var(--border);
                  border-radius: 8px;
                "
              >
                <option>All Doctors</option>
                <option>Dr. Ahmed</option>
                <option>Dr. Chen</option>
              </select>
            </div>
            <button class="btn btn-primary" style="height: 48px">Search</button>
          </div>
        </div>

        <div class="card">
          <div class="card-title">📅 Today's Appointments</div>
          <table class="table">
            <thead>
              <tr>
                <th>Planned Time</th>
                <th>Patient</th>
                <th>Doctor</th>
                <th>Status</th>
                <th style="text-align: right">Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><strong>10:30 AM</strong></td>
                <td>James Wilson</td>
                <td>Dr. Ahmed</td>
                <td>
                  <span
                    class="badge badge-outline"
                    style="border: 1px solid var(--border)"
                    >Scheduled</span
                  >
                </td>
                <td style="text-align: right">
                  <button
                    class="btn btn-secondary btn-sm"
                    onclick="confirmCheckin('James Wilson')"
                  >
                    Check-in
                  </button>
                </td>
              </tr>
              <tr>
                <td><strong>11:00 AM</strong></td>
                <td>Emily Blunt</td>
                <td>Dr. Chen</td>
                <td>
                  <span
                    class="badge badge-outline"
                    style="border: 1px solid var(--border)"
                    >Scheduled</span
                  >
                </td>
                <td style="text-align: right">
                  <button
                    class="btn btn-secondary btn-sm"
                    onclick="confirmCheckin('Emily Blunt')"
                  >
                    Check-in
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </main>
    </div>

    <!-- Check-in Confirmation (Mockup) -->
    <script>
      function confirmCheckin(name) {
        if (confirm("Check-in " + name + " and add to waiting list?")) {
          alert(name + " has been added to the waiting list (Queue #9)");
          window.location.href = "queue.php";
        }
      }
    </script>
  </body>
</html>

