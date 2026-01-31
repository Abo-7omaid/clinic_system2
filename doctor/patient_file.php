<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Patient Medical Dossier - Clinic System</title>
    <link rel="stylesheet" href="../assets/css/styles.css" />
    <link rel="stylesheet" href="../assets/css/medical-theme.css" />
    <style>
      .dossier-layout {
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: 2rem;
      }
      .timeline {
        position: relative;
        padding-left: 2rem;
        margin-top: 1rem;
      }
      .timeline::before {
        content: "";
        position: absolute;
        left: 7px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: var(--border-color);
      }
      .timeline-item {
        position: relative;
        margin-bottom: 2rem;
      }
      .timeline-marker {
        position: absolute;
        left: -25px;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background: white;
        border: 3px solid var(--primary);
      }
      .doc-card {
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 1rem;
        background: white;
        transition: transform 0.2s;
      }
      .doc-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
      }
      .file-header {
        background: white;
        padding: 2rem;
        border-radius: 12px;
        border-bottom: 4px solid var(--primary);
        margin-bottom: 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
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
              <a href="dashboard.php" class="nav-item"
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
        <!-- File Header -->
        <div class="file-header">
          <div style="display: flex; gap: 1.5rem; align-items: center">
            <div
              style="
                width: 80px;
                height: 80px;
                background: var(--primary-light);
                color: var(--primary);
                border-radius: 12px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 2rem;
                font-weight: bold;
              "
            >
              MB
            </div>
            <div>
              <div style="display: flex; align-items: center; gap: 1rem">
                <h1 style="margin: 0; padding: 0">Michael Brown</h1>
                <span class="badge badge-success">Active File</span>
              </div>
              <p class="text-secondary" style="margin: 0.25rem 0">
                MRN: <strong>PN-8842</strong> • DOB: 12 May 1995 (30y) • Male
              </p>
              <div
                style="
                  display: flex;
                  gap: 1rem;
                  margin-top: 0.5rem;
                  font-size: 0.8rem;
                "
              >
                <span><strong>Insurance:</strong> BlueShield Premium</span>
                <span><strong>Blood:</strong> A+ Positive</span>
                <span style="color: var(--danger)"
                  ><strong>Allergies:</strong> Penicillin</span
                >
              </div>
            </div>
          </div>
          <div style="text-align: right">
            <button
              class="btn btn-secondary btn-sm"
              onclick="window.location.href = 'visit.php'"
            >
              ⬅️ Back to Active Visit
            </button>
            <div style="margin-top: 1rem">
              <button class="btn btn-primary">➕ Add Document</button>
            </div>
          </div>
        </div>

        <div class="dossier-layout">
          <!-- Left: Detailed Info -->
          <div>
            <div class="card" style="margin-bottom: 1.5rem">
              <h3 class="card-title">Chronic Conditions</h3>
              <ul
                style="
                  list-style: none;
                  padding: 0;
                  margin: 0;
                  display: flex;
                  flex-direction: column;
                  gap: 0.5rem;
                "
              >
                <li
                  style="
                    padding: 0.5rem;
                    background: #fff1f2;
                    border-radius: 6px;
                    color: #991b1b;
                    font-size: 0.875rem;
                  "
                >
                  • Childhood Asthma
                </li>
                <li
                  style="
                    padding: 0.5rem;
                    background: #f8fafc;
                    border-radius: 6px;
                    font-size: 0.875rem;
                  "
                >
                  • Seasonal Allergies
                </li>
              </ul>
            </div>

            <div class="card" style="margin-bottom: 1.5rem">
              <h3 class="card-title">Surgical & Trauma History</h3>
              <p class="text-sm text-secondary">
                No major surgical history recorded.
              </p>
            </div>

            <div class="card" style="margin-bottom: 1.5rem">
              <h3 class="card-title">Family History</h3>
              <div class="text-sm">
                <p><strong>Father:</strong> Hypertension, Type II Diabetes</p>
                <p><strong>Mother:</strong> Breast Cancer (Survivor)</p>
              </div>
            </div>
          </div>

          <!-- Right: Timeline of Records & Reports -->
          <div>
            <div
              style="
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 1rem;
              "
            >
              <h2 style="font-size: 1.25rem">Medical Timeline</h2>
              <div class="form-group" style="margin: 0">
                <select class="form-control" style="font-size: 0.8rem">
                  <option>All Records</option>
                  <option>Formal Reports Only</option>
                  <option>Lab Results</option>
                  <option>Encounter Notes</option>
                </select>
              </div>
            </div>

            <div class="timeline">
              <!-- Item 1 -->
              <div class="timeline-item">
                <div class="timeline-marker"></div>
                <div class="doc-card">
                  <div
                    style="
                      display: flex;
                      justify-content: space-between;
                      align-items: start;
                    "
                  >
                    <div>
                      <span
                        class="badge badge-warning"
                        style="margin-bottom: 0.5rem"
                        >Formal Report</span
                      >
                      <h4 style="margin: 0">Annual Cardiac Workup Report</h4>
                      <p class="text-xs text-muted">
                        Created 12 Nov 2025 by Dr. Sarah Jenkins
                      </p>
                    </div>
                    <button class="btn btn-secondary btn-sm">🖨️ Print</button>
                  </div>
                  <p
                    class="text-sm"
                    style="margin-top: 1rem; color: var(--text-main)"
                  >
                    Summary of cardiac performance and stress test results.
                    Patient showed normal sinus rhythm...
                  </p>
                </div>
              </div>

              <!-- Item 2 -->
              <div class="timeline-item">
                <div
                  class="timeline-marker"
                  style="border-color: var(--info)"
                ></div>
                <div class="doc-card">
                  <div
                    style="
                      display: flex;
                      justify-content: space-between;
                      align-items: start;
                    "
                  >
                    <div>
                      <span
                        class="badge badge-blue"
                        style="margin-bottom: 0.5rem"
                        >Encounter Note</span
                      >
                      <h4 style="margin: 0">
                        Routine Follow-up (Flu Symptoms)
                      </h4>
                      <p class="text-xs text-muted">
                        Visit Date: 15 Oct 2025 by Dr. Ahmed Al-Farsi
                      </p>
                    </div>
                    <button class="btn btn-secondary btn-sm">👀 View</button>
                  </div>
                </div>
              </div>

              <!-- Item 3 -->
              <div class="timeline-item">
                <div
                  class="timeline-marker"
                  style="border-color: var(--success)"
                ></div>
                <div class="doc-card">
                  <div
                    style="
                      display: flex;
                      justify-content: space-between;
                      align-items: start;
                    "
                  >
                    <div>
                      <span
                        class="badge badge-success"
                        style="margin-bottom: 0.5rem"
                        >Lab Result</span
                      >
                      <h4 style="margin: 0">Comprehensive Blood Panel (CBC)</h4>
                      <p class="text-xs text-muted">
                        Result Date: 14 Oct 2025 • Lab #77281
                      </p>
                    </div>
                    <button class="btn btn-secondary btn-sm">📊 Chart</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </main>
    </div>

    <script src="../assets/js/app.js"></script>
  </body>
</html>

