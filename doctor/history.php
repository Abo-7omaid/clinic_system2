<!--
================================================================================
BACKEND ALGORITHM - PATIENT MEDICAL HISTORY (DOCTOR)
================================================================================

STEPS:
1. Search for a specific patient (by ID or name).
2. Load chronological visit history.
3. View specific visit details (Prescriptions, Notes, Labs).
4. Download summary reports or history.

FUNCTIONAL REQUIREMENTS:
- Read-only historical data.
- Search optimization on patient fields.
- Security: Log every access to patient medical records for HIPPA/GDPR compliance.
- Join logic: Fetching related prescriptions and lab results for each visit_id.

API ENDPOINTS:
- GET /api/doctor/patients/search?q=...
- GET /api/doctor/patients/{id}/history (returns list of encounters)
- GET /api/doctor/encounters/{id} (detailed visit info)

DATABASE TABLES:
- patients, patient_files, patient_reports, clinical_notes, prescriptions, lab_results, appointments
================================================================================
-->
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Patient History - Doctor Portal</title>
    <link rel="stylesheet" href="../assets/css/styles.css" />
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
              <a href="history.php" class="nav-item active"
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
        <header class="top-header">
          <div class="page-title">
            <h1>Patient Records</h1>
            <div class="breadcrumb">Doctor / History</div>
          </div>
        </header>

        <div class="card">
          <div class="card-header">
            <input
              type="text"
              class="form-control"
              placeholder="Search by Patient Name..."
              style="max-width: 400px"
            />
          </div>
          <div class="table-container">
            <table class="table">
              <thead>
                <tr>
                  <th>Patient Name</th>
                  <th>File #</th>
                  <th>Last Entry</th>
                  <th>Diagnosis</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Jane Smith</td>
                  <td style="font-family: monospace; font-weight: 600">
                    FILE-2024-002
                  </td>
                  <td>Oct 10, 2023</td>
                  <td>Hypertension</td>
                  <td>
                    <button
                      onclick="window.location.href = 'patient_file.php'"
                      class="btn btn-secondary btn-sm"
                    >
                      View Dossier
                    </button>
                  </td>
                </tr>
                <tr>
                  <td>John Doe</td>
                  <td style="font-family: monospace; font-weight: 600">
                    FILE-2024-001
                  </td>
                  <td>Sep 25, 2023</td>
                  <td>Annual Checkup</td>
                  <td>
                    <button
                      onclick="window.location.href = 'patient_file.php'"
                      class="btn btn-secondary btn-sm"
                    >
                      View Dossier
                    </button>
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

