<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Walk-in Registration - Reception Portal</title>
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
              <a href="queue.php" class="nav-item"
                ><span class="nav-icon">⏳</span> Waiting List</a
              >
            </li>
            <li>
              <a href="walkin.php" class="nav-item active"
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
            <h1>Walk-in Registration</h1>
            <div class="breadcrumb">Reception / Walk-in</div>
          </div>
        </header>

        <div style="max-width: 800px; margin: 0 auto">
          <div class="card">
            <div class="card-header">
              <h2 class="card-title">New Visit Details</h2>
            </div>

            <div style="padding: 1.5rem">
              <!-- Step 1: Patient -->
              <h3
                style="
                  font-size: 1rem;
                  font-weight: 600;
                  margin-bottom: 1rem;
                  color: var(--text-secondary);
                "
              >
                1. Patient Information
              </h3>
              <div
                style="
                  display: grid;
                  grid-template-columns: 1fr 1fr;
                  gap: 1rem;
                  margin-bottom: 2rem;
                "
              >
                <div class="form-group">
                  <label class="form-label">First Name</label>
                  <input type="text" class="form-control" placeholder="Jane" />
                </div>
                <div class="form-group">
                  <label class="form-label">Last Name</label>
                  <input type="text" class="form-control" placeholder="Doe" />
                </div>
                <div class="form-group">
                  <label class="form-label">Date of Birth</label>
                  <input type="date" class="form-control" />
                </div>
                <div class="form-group">
                  <label class="form-label">Phone Number</label>
                  <input
                    type="tel"
                    class="form-control"
                    placeholder="555-0000"
                  />
                </div>
              </div>

              <!-- Step 2: Visit -->
              <h3
                style="
                  font-size: 1rem;
                  font-weight: 600;
                  margin-bottom: 1rem;
                  color: var(--text-secondary);
                "
              >
                2. Triage & Assignment
              </h3>
              <div
                style="
                  display: grid;
                  grid-template-columns: 1fr;
                  gap: 1rem;
                  margin-bottom: 2rem;
                "
              >
                <div class="form-group">
                  <label class="form-label">Chief Complaint / Reason</label>
                  <textarea
                    class="form-control"
                    rows="2"
                    placeholder="Sore throat, fever..."
                  ></textarea>
                </div>
                <div class="form-group">
                  <label class="form-label">Urgency</label>
                  <div style="display: flex; gap: 1rem">
                    <label style="display: flex; gap: 0.5rem"
                      ><input type="radio" name="urgency" /> Routine</label
                    >
                    <label style="display: flex; gap: 0.5rem"
                      ><input type="radio" name="urgency" /> Urgent</label
                    >
                    <label
                      style="display: flex; gap: 0.5rem; color: var(--danger)"
                      ><input type="radio" name="urgency" /> Emergency</label
                    >
                  </div>
                </div>
                <div class="form-group">
                  <label class="form-label">Target Doctor</label>
                  <select class="form-control">
                    <option>Any Available (First Open)</option>
                    <option>Dr. Sarah Wilson (Cardiology)</option>
                    <option>Dr. James Chen (GP)</option>
                  </select>
                </div>
              </div>

              <div
                style="
                  border-top: 1px solid var(--border-color);
                  padding-top: 1.5rem;
                  text-align: right;
                "
              >
                <button class="btn btn-secondary">Cancel</button>
                <button
                  onclick="
                    window.location.href = 'queue.php';
                    App.UI.showToast('Walk-in Added to Queue');
                  "
                  class="btn btn-primary"
                >
                  Create Visit & Add to Queue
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

