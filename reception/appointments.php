<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Appointments - Clinic System</title>
    <link rel="stylesheet" href="../assets/css/styles.css" />
    <link rel="stylesheet" href="../assets/css/style.css" />
  </head>
  <body>
    <!-- Sidebar -->
    <aside class="sidebar">
      <div class="sidebar-header">
        <div class="brand-icon" style="background: var(--success)">R</div>
        <div class="brand-text">Reception Desk</div>
      </div>
      <nav class="sidebar-nav">
        <ul class="nav-links" style="list-style: none; padding: 0; margin: 0">
          <li>
            <a href="dashboard-unified.php" class="nav-item">
              <span class="nav-icon">📊</span> Dashboard
            </a>
          </li>
          <li>
            <a href="add-patient.php" class="nav-item">
              <span class="nav-icon">➕</span> Add Patient
            </a>
          </li>
          <li>
            <a href="appointments.php" class="nav-item active">
              <span class="nav-icon">📅</span> Appointments
            </a>
          </li>
          <li>
            <a href="patients.php" class="nav-item">
              <span class="nav-icon">👥</span> Patients
            </a>
          </li>
        </ul>
      </nav>
      <div class="sidebar-footer">
        <div class="user-avatar">R</div>
        <div>
          <div style="font-size: 0.875rem; font-weight: 600">
            Reception Desk A
          </div>
          <div style="font-size: 0.75rem; color: #94a3b8">Staff Panel</div>
        </div>
      </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
      <header class="top-header">
        <div class="page-title">
          <h1>Appointments</h1>
          <div class="breadcrumb">Manage and Schedule Appointments</div>
        </div>
        <button
          class="btn btn-primary"
          onclick="window.location.href = 'dashboard-unified.php'"
        >
          + New Appointment
        </button>
      </header>

      <div class="card">
        <div class="card-title">Upcoming Appointments</div>
        <p style="color: var(--text-muted)">
          Calendar view and scheduling tools will go here.
        </p>

        <!-- Placeholder Content -->
        <div
          style="
            padding: 2rem;
            text-align: center;
            background: #f8fafc;
            border-radius: 8px;
            border: 2px dashed #e2e8f0;
            margin-top: 1rem;
          "
        >
          📅 Calendar Integration Pending
        </div>
      </div>
    </main>
  </body>
</html>

