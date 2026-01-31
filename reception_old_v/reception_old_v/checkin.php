<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Reception Control Center - Clinic Portal (Redesigned)</title>

    <!-- Keep your main stylesheet if you want -->
    <link rel="stylesheet" href="../assets/css/styles.css" />

    <style>
      /* =========================
         RECEPTION FAST LAYOUT (3-panel)
         ========================= */

      :root {
        /* If your styles.css already defines these, this just uses them */
        --border-color: var(--border-color, #e5e7eb);
        --bg-body: var(--bg-body, #f3f4f6);
        --text-muted: var(--text-muted, #6b7280);
        --text-secondary: var(--text-secondary, #374151);
        --primary: var(--primary, #2563eb);
        --primary-light: var(--primary-light, #dbeafe);

        --success: var(--success, #16a34a);
        --success-light: var(--success-light, #dcfce7);

        --warning: var(--warning, #f59e0b);
        --warning-light: var(--warning-light, #fef3c7);

        --info: var(--info, #0284c7);
        --info-light: var(--info-light, #dbeafe);

        --danger: var(--danger, #dc2626);
        --danger-light: var(--danger-light, #fee2e2);
      }

      /* Basic safety defaults (in case your global css differs) */
      body {
        background: var(--bg-body);
      }

      /* Layout wrapper reuses your structure */
      .layout-wrapper {
        display: grid;
        grid-template-columns: 260px 1fr;
        min-height: 100vh;
      }

      /* Sidebar (keep yours) */
      .sidebar {
        background: #0b1220;
        color: #fff;
        padding: 1rem;
      }
      .sidebar .sidebar-header {
        display: flex;
        gap: 0.75rem;
        align-items: center;
        margin-bottom: 1rem;
      }
      .brand-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: grid;
        place-items: center;
        font-weight: 900;
      }
      .brand-text {
        font-weight: 800;
      }
      .sidebar-nav .nav-item {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        padding: 0.65rem 0.75rem;
        border-radius: 10px;
        text-decoration: none;
        color: #d1d5db;
      }
      .sidebar-nav .nav-item:hover {
        background: rgba(255, 255, 255, 0.06);
        color: #fff;
      }
      .sidebar-nav .nav-item.active {
        background: rgba(37, 99, 235, 0.25);
        color: #fff;
        border: 1px solid rgba(37, 99, 235, 0.4);
      }
      .sidebar-footer {
        margin-top: 2rem;
        padding-top: 1rem;
        border-top: 1px solid rgba(255, 255, 255, 0.12);
        display: flex;
        gap: 0.75rem;
        align-items: center;
      }
      .user-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.12);
      }
      .sidebar-footer a {
        color: #9ca3af;
        text-decoration: none;
      }

      /* Main content */
      .main-content {
        padding: 0;
      }

      /* Command bar */
      .command-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1rem 1rem;
        background: white;
        border-bottom: 1px solid var(--border-color);
        position: sticky;
        top: 0;
        z-index: 10;
      }
      .command-bar h1 {
        margin: 0;
        font-size: 1.2rem;
        font-weight: 900;
        color: #111827;
      }
      .command-bar .sub {
        font-size: 0.85rem;
        color: var(--text-muted);
        margin-top: 0.15rem;
      }

      .command-actions {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        min-width: 520px;
        justify-content: flex-end;
      }

      .global-search {
        position: relative;
        flex: 1;
        min-width: 280px;
      }
      .global-search input {
        width: 100%;
        padding: 0.75rem 3.2rem 0.75rem 2.5rem;
        background: var(--bg-body);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        outline: none;
      }
      .global-search .icon {
        position: absolute;
        left: 0.9rem;
        top: 50%;
        transform: translateY(-50%);
        opacity: 0.6;
      }
      .global-search .hint {
        position: absolute;
        right: 0.7rem;
        top: 50%;
        transform: translateY(-50%);
        font-size: 0.75rem;
        opacity: 0.7;
        border: 1px solid var(--border-color);
        padding: 0.1rem 0.4rem;
        border-radius: 8px;
        background: white;
      }

      /* Stats strip */
      .stats-strip {
        display: flex;
        gap: 0.5rem;
        padding: 0.75rem 1rem;
        flex-wrap: wrap;
      }
      .pill {
        display: flex;
        gap: 0.5rem;
        align-items: baseline;
        padding: 0.5rem 0.75rem;
        border-radius: 999px;
        background: white;
        border: 1px solid var(--border-color);
      }
      .pill b {
        font-size: 1rem;
      }
      .pill span {
        font-size: 0.75rem;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.4px;
        font-weight: 700;
      }
      .pill.money b {
        color: #10b981;
      }

      /* Workspace grid */
      .workspace {
        display: grid;
        grid-template-columns: 1.2fr 1fr 0.9fr;
        gap: 1rem;
        padding: 0 1rem 1rem;
        align-items: stretch;
      }

      .panel,
      .drawer {
        background: white;
        border-radius: 14px;
        border: 1px solid var(--border-color);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        min-height: 560px;
      }

      .panel-head,
      .drawer-head {
        padding: 0.9rem 1rem;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
      }

      .panel-head h2,
      .drawer-head h2 {
        margin: 0;
        font-size: 1rem;
        font-weight: 900;
        color: #111827;
      }

      .panel-body,
      .drawer-body {
        padding: 0;
        overflow: auto;
      }

      /* Segmented filter */
      .segmented {
        display: flex;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        overflow: hidden;
      }
      .seg {
        padding: 0.4rem 0.65rem;
        background: white;
        border: 0;
        cursor: pointer;
        font-size: 0.8rem;
        color: #111827;
      }
      .seg:hover {
        background: #f9fafb;
      }
      .seg.active {
        background: var(--bg-body);
        font-weight: 800;
      }

      /* Next patient pinned card */
      .next-card {
        margin: 0.85rem 1rem 0;
        padding: 0.9rem;
        border-radius: 14px;
        border: 1px solid rgba(245, 158, 11, 0.35);
        background: linear-gradient(90deg, var(--warning-light) 0%, #ffffff 70%);
        display: flex;
        justify-content: space-between;
        gap: 1rem;
        align-items: center;
      }
      .next-title {
        font-size: 0.72rem;
        letter-spacing: 0.4px;
        color: #92400e;
        font-weight: 900;
      }
      .next-name {
        font-size: 1.05rem;
        font-weight: 950;
        color: #111827;
        margin-top: 0.2rem;
      }
      .next-sub {
        font-size: 0.82rem;
        color: var(--text-muted);
        margin-top: 0.25rem;
      }
      .tiny {
        font-size: 0.82rem;
        font-weight: 800;
        color: #92400e;
        margin-left: 0.25rem;
      }
      .next-actions {
        display: flex;
        flex-direction: column;
        gap: 0.35rem;
        min-width: 120px;
      }

      /* Table density */
      .table-container {
        width: 100%;
      }
      table.table {
        width: 100%;
        border-collapse: collapse;
      }
      table.table thead th {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: var(--text-muted);
        background: #f8fafc;
        padding: 0.65rem 0.75rem;
        border-bottom: 1px solid var(--border-color);
        text-align: left;
      }
      table.table tbody td {
        padding: 0.65rem 0.75rem;
        border-bottom: 1px solid rgba(229, 231, 235, 0.8);
        vertical-align: middle;
      }
      .text-right {
        text-align: right;
      }
      .cell-main {
        font-weight: 800;
        color: #111827;
      }
      .cell-sub {
        font-size: 0.75rem;
        color: var(--text-muted);
        margin-top: 0.15rem;
      }

      /* Time badges */
      .time-badge {
        display: inline-block;
        padding: 0.25rem 0.5rem;
        border-radius: 8px;
        font-size: 0.75rem;
        font-weight: 800;
      }
      .time-badge.planned {
        background: var(--bg-body);
        color: var(--text-secondary);
      }
      .time-badge.actual {
        background: var(--success-light);
        color: var(--success);
      }
      .time-badge.delayed {
        background: var(--danger-light);
        color: var(--danger);
      }

      /* Drawer */
      .drawer-head {
        align-items: flex-start;
      }
      .drawer-sub {
        font-size: 0.82rem;
        color: var(--text-muted);
        margin-top: 0.2rem;
      }
      .drawer-body {
        padding: 1rem;
      }
      .drawer-foot {
        padding: 1rem;
        border-top: 1px solid var(--border-color);
      }

      .summary {
        display: flex;
        justify-content: space-between;
        gap: 1rem;
        padding: 0.9rem;
        border-radius: 14px;
        background: #f8fafc;
        margin-bottom: 1rem;
        border: 1px solid rgba(229, 231, 235, 0.65);
      }
      .muted {
        font-size: 0.7rem;
        color: var(--text-muted);
        letter-spacing: 0.4px;
        font-weight: 800;
      }
      .strong {
        font-weight: 950;
        font-size: 1.05rem;
        color: #111827;
        margin-top: 0.1rem;
      }
      .small {
        font-size: 0.82rem;
        color: var(--text-muted);
        margin-top: 0.15rem;
      }
      .moneybox {
        text-align: right;
      }
      .moneybox .big {
        font-size: 1.55rem;
        font-weight: 950;
        color: var(--primary);
        margin-top: 0.1rem;
      }

      .section {
        margin-top: 1rem;
      }
      .section-title {
        font-weight: 950;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.6rem;
        color: #111827;
      }

      .grid2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.75rem;
      }
      .span2 {
        grid-column: span 2;
      }

      .fg span {
        display: block;
        font-size: 0.75rem;
        color: var(--text-muted);
        margin-bottom: 0.25rem;
        font-weight: 800;
      }

      /* Form control (fallback) */
      .form-control {
        width: 100%;
        padding: 0.75rem;
        border-radius: 12px;
        border: 1px solid var(--border-color);
        outline: none;
        background: white;
      }
      .form-control:focus {
        border-color: rgba(37, 99, 235, 0.6);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
      }

      /* Payment options */
      .pay-grid {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 0.5rem;
        margin-bottom: 0.75rem;
      }
      .pay-option {
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 0.6rem 0.7rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        cursor: pointer;
        background: white;
        user-select: none;
      }
      .pay-option:hover {
        background: #f9fafb;
      }

      /* Buttons fallback (if your styles.css already defines .btn, it will override) */
      .btn {
        border: 1px solid transparent;
        padding: 0.7rem 0.9rem;
        border-radius: 12px;
        cursor: pointer;
        font-weight: 800;
        font-size: 0.9rem;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        white-space: nowrap;
      }
      .btn-sm {
        padding: 0.45rem 0.6rem;
        border-radius: 10px;
        font-size: 0.8rem;
        font-weight: 900;
      }
      .btn-primary {
        background: var(--primary);
        color: white;
      }
      .btn-secondary {
        background: white;
        color: #111827;
        border-color: var(--border-color);
      }
      .btn-success {
        background: #10b981;
        color: white;
      }
      .btn:hover {
        filter: brightness(0.98);
      }
      .w-full {
        width: 100%;
        justify-content: center;
      }

      /* Badges fallback */
      .badge {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.5rem;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 900;
        border: 1px solid rgba(229, 231, 235, 0.8);
      }
      .badge-blue {
        background: var(--info-light);
        color: #1e40af;
      }
      .badge-warning,
      .badge-yellow {
        background: var(--warning-light);
        color: #92400e;
      }
      .badge-green {
        background: var(--success-light);
        color: #065f46;
      }
      .badge-gray {
        background: #f3f4f6;
        color: #374151;
      }

      /* Row hover + click to open drawer */
      .click-row {
        cursor: pointer;
      }
      .click-row:hover {
        background: #f9fafb;
      }

      /* Modals (keep your original structure) */
      .modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.45);
        z-index: 50;
        padding: 1rem;
        overflow: auto;
      }
      .modal-overlay.active {
        display: block;
      }
      .modal {
        background: white;
        border-radius: 14px;
        max-width: 520px;
        margin: 4rem auto;
        border: 1px solid var(--border-color);
        overflow: hidden;
      }
      .modal-header,
      .modal-footer {
        padding: 1rem;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
      }
      .modal-footer {
        border-bottom: 0;
        border-top: 1px solid var(--border-color);
      }
      .modal-title {
        margin: 0;
        font-size: 1rem;
        font-weight: 950;
      }
      .modal-close {
        background: transparent;
        border: 0;
        font-size: 1.35rem;
        cursor: pointer;
        line-height: 1;
      }
      .modal-body {
        padding: 1rem;
      }

      /* Responsive: stack panels */
      @media (max-width: 1200px) {
        .workspace {
          grid-template-columns: 1fr;
        }
        .command-actions {
          min-width: auto;
          flex-wrap: wrap;
        }
      }
    </style>
  </head>

  <body>
    <div class="layout-wrapper">
      <!-- SIDEBAR -->
      <aside class="sidebar">
        <div class="sidebar-header">
          <div class="brand-icon" style="background: var(--success)">R</div>
          <div class="brand-text">Reception Desk</div>
        </div>

        <nav class="sidebar-nav">
          <ul class="nav-links" style="list-style: none; padding: 0; margin: 0">
            <li>
              <a href="dashboard-unified.php" class="nav-item active">
                <span class="nav-icon">📊</span> Dashboard
              </a>
            </li>
            <li>
              <a href="add-patient.php" class="nav-item">
                <span class="nav-icon">➕</span> Add Patient
              </a>
            </li>
            <li>
              <a href="appointments.php" class="nav-item">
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
          <div class="user-avatar"></div>
          <div>
            <div style="font-size: 0.875rem; font-weight: 800">
              Reception Desk A
            </div>
            <a href="../index.php" style="font-size: 0.75rem">Logout</a>
          </div>
        </div>
      </aside>

      <!-- MAIN -->
      <main class="main-content">
        <!-- COMMAND BAR -->
        <header class="command-bar">
          <div class="title">
            <h1>Reception Control Center</h1>
            <div class="sub">
              Real-time Patient Flow •
              <span id="current-time" style="font-weight: 900"></span>
            </div>
          </div>

          <div class="command-actions">
            <div class="global-search">
              <span class="icon">🔎</span>
              <input
                id="globalSearch"
                type="text"
                placeholder="Search patient / phone / appointment ID..."
                autofocus
              />
              <kbd class="hint">Enter</kbd>
            </div>

            <button class="btn btn-primary" onclick="App.UI.openModal('walkin-modal')">
              🚶 New Walk-in
            </button>
            <button
              class="btn btn-secondary"
              onclick="openCheckinDrawer({
                id: 101,
                name: 'Robert Fox',
                phone: '+1 (555) 000-0000',
                dob: '1966-01-24',
                gender: 'Male',
                address: '123 Main St, Springfield',
                doctor: 'Dr. Wilson',
                time: '11:30 AM',
                fee: '50.00',
                isExisting: true
              })"
            >
              📅 New Appointment
            </button>
          </div>
        </header>

        <!-- STATS STRIP -->
        <section class="stats-strip">
          <div class="pill"><b>12</b><span>Total</span></div>
          <div class="pill"><b>4</b><span>Waiting</span></div>
          <div class="pill"><b>2</b><span>In Progress</span></div>
          <div class="pill"><b>6</b><span>Completed</span></div>
          <div class="pill money"><b>$4,820.00</b><span>Collected</span></div>
        </section>

        <!-- WORKSPACE -->
        <section class="workspace">
          <!-- LEFT: APPOINTMENTS -->
          <div class="panel">
            <div class="panel-head">
              <h2>📅 Appointments</h2>
              <div class="segmented">
                <button class="seg active" type="button">Today</button>
                <button class="seg" type="button">Scheduled</button>
                <button class="seg" type="button">Checked-in</button>
              </div>
            </div>

            <div class="panel-body">
              <div class="table-container">
                <table class="table">
                  <thead>
                    <tr>
                      <th style="width: 84px">Time</th>
                      <th>Patient</th>
                      <th>Doctor</th>
                      <th>Status</th>
                      <th class="text-right">Action</th>
                    </tr>
                  </thead>
                  <tbody id="appointments-body">
                    <tr
                      class="click-row"
                      onclick="openCheckinDrawer({
                        id: 101,
                        name: 'Robert Fox',
                        phone: '+1 (555) 000-0000',
                        dob: '1966-01-24',
                        gender: 'Male',
                        address: '123 Main St, Springfield',
                        doctor: 'Dr. Wilson',
                        time: '11:30 AM',
                        fee: '50.00',
                        isExisting: true
                      })"
                    >
                      <td><span class="time-badge planned">11:30</span></td>
                      <td>
                        <div class="cell-main">Robert Fox</div>
                        <div class="cell-sub">A-112 • +1 (555) 000-0000</div>
                      </td>
                      <td>Dr. Wilson</td>
                      <td><span class="badge badge-blue">Scheduled</span></td>
                      <td class="text-right">
                        <button
                          class="btn btn-success btn-sm"
                          onclick="event.stopPropagation(); openCheckinDrawer({
                            id: 101,
                            name: 'Robert Fox',
                            phone: '+1 (555) 000-0000',
                            dob: '1966-01-24',
                            gender: 'Male',
                            address: '123 Main St, Springfield',
                            doctor: 'Dr. Wilson',
                            time: '11:30 AM',
                            fee: '50.00',
                            isExisting: true
                          })"
                        >
                          Check-in
                        </button>
                      </td>
                    </tr>

                    <tr
                      class="click-row"
                      onclick="openCheckinDrawer({
                        id: 102,
                        name: 'Sara Lee',
                        phone: '+1 (555) 111-2222',
                        dob: '1994-03-11',
                        gender: 'Female',
                        address: 'Lakeview St',
                        doctor: 'Dr. Chen',
                        time: '12:00 PM',
                        fee: '40.00',
                        isExisting: false
                      })"
                    >
                      <td><span class="time-badge planned">12:00</span></td>
                      <td>
                        <div class="cell-main">Sara Lee</div>
                        <div class="cell-sub">A-113 • +1 (555) 111-2222</div>
                      </td>
                      <td>Dr. Chen</td>
                      <td><span class="badge badge-blue">Scheduled</span></td>
                      <td class="text-right">
                        <button
                          class="btn btn-success btn-sm"
                          onclick="event.stopPropagation(); openCheckinDrawer({
                            id: 102,
                            name: 'Sara Lee',
                            phone: '+1 (555) 111-2222',
                            dob: '1994-03-11',
                            gender: 'Female',
                            address: 'Lakeview St',
                            doctor: 'Dr. Chen',
                            time: '12:00 PM',
                            fee: '40.00',
                            isExisting: false
                          })"
                        >
                          Check-in
                        </button>
                      </td>
                    </tr>

                    <tr>
                      <td colspan="5" style="text-align:center; padding: 1.5rem; color: var(--text-muted);">
                        Tip: Click a row to open Quick Check-in (right panel)
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <!-- CENTER: QUEUE -->
          <div class="panel">
            <div class="panel-head">
              <h2>⏳ Queue</h2>
              <div style="display:flex; gap:.5rem; align-items:center;">
                <span class="badge badge-warning">4 Waiting</span>
                <span class="badge badge-blue">2 In Progress</span>
              </div>
            </div>

            <div class="next-card">
              <div class="next-left">
                <div class="next-title">NEXT PATIENT</div>
                <div class="next-name">Michael Brown <span class="tiny">🚶 Walk-in</span></div>
                <div class="next-sub">Dr. Chen • waiting 25m • Priority: Normal</div>
              </div>
              <div class="next-actions">
                <button class="btn btn-primary btn-sm" onclick="App.UI.openModal('start-visit-modal')">
                  Start
                </button>
                <button class="btn btn-secondary btn-sm">
                  ▲ Priority
                </button>
              </div>
            </div>

            <div class="panel-body">
              <div class="table-container">
                <table class="table">
                  <thead>
                    <tr>
                      <th style="width: 52px">#</th>
                      <th>Patient</th>
                      <th style="width: 110px">Doctor</th>
                      <th style="width: 80px">Wait</th>
                      <th style="width: 110px">Status</th>
                      <th class="text-right" style="width: 120px">Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td style="text-align:center">-</td>
                      <td>
                        <div class="cell-main">Jane Smith</div>
                        <div class="cell-sub">Follow-up</div>
                      </td>
                      <td>Dr. Wilson</td>
                      <td><span class="time-badge actual">10:35</span></td>
                      <td><span class="badge badge-blue">In Progress</span></td>
                      <td class="text-right">
                        <span style="font-size:.78rem; color: var(--text-muted); font-weight: 800;">With Doctor</span>
                      </td>
                    </tr>

                    <tr>
                      <td style="text-align:center; font-weight: 900;">2</td>
                      <td>
                        <div class="cell-main">Alice Cooper</div>
                        <div class="cell-sub">Emergency</div>
                      </td>
                      <td>Dr. Brooks</td>
                      <td><span class="time-badge delayed">10m</span></td>
                      <td><span class="badge badge-gray">Waiting</span></td>
                      <td class="text-right">
                        <button class="btn btn-secondary btn-sm">▲ Priority</button>
                      </td>
                    </tr>

                    <tr>
                      <td style="text-align:center; font-weight: 900;">3</td>
                      <td>
                        <div class="cell-main">Tom Hanks</div>
                        <div class="cell-sub">Walk-in</div>
                      </td>
                      <td>Dr. Ahmed</td>
                      <td><span class="time-badge planned">6m</span></td>
                      <td><span class="badge badge-gray">Waiting</span></td>
                      <td class="text-right">
                        <button class="btn btn-secondary btn-sm">▲ Priority</button>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <!-- RIGHT: QUICK CHECK-IN DRAWER -->
          <aside class="drawer" id="checkinDrawer">
            <div class="drawer-head">
              <div>
                <h2>✅ Quick Check-in</h2>
                <div class="drawer-sub" id="drawerSub">Select a patient to begin</div>
              </div>
              <button class="btn btn-secondary btn-sm" onclick="closeCheckinDrawer()">Close</button>
            </div>

            <div class="drawer-body">
              <div class="summary">
                <div>
                  <div class="muted">PATIENT</div>
                  <div class="strong" id="drawerName">—</div>
                  <div class="small" id="drawerInfo">—</div>
                </div>
                <div class="moneybox">
                  <div class="muted">TOTAL DUE</div>
                  <div class="big" id="drawerFee">$0.00</div>
                </div>
              </div>

              <div class="section">
                <div class="section-title">
                  Patient Details
                  <span id="pt-status-badge" class="badge badge-blue">—</span>
                </div>

                <div class="grid2">
                  <label class="fg">
                    <span>Full Name</span>
                    <input id="pt-name" class="form-control" />
                  </label>

                  <label class="fg">
                    <span>Phone</span>
                    <input id="pt-phone" class="form-control" />
                  </label>

                  <label class="fg">
                    <span>DOB</span>
                    <input id="pt-dob" type="date" class="form-control" />
                  </label>

                  <label class="fg">
                    <span>Gender</span>
                    <select id="pt-gender" class="form-control">
                      <option>Male</option>
                      <option>Female</option>
                      <option>Other</option>
                    </select>
                  </label>

                  <label class="fg span2">
                    <span>Address</span>
                    <input id="pt-address" class="form-control" />
                  </label>
                </div>
              </div>

              <div class="section">
                <div class="section-title">Payment</div>

                <div class="pay-grid">
                  <label class="pay-option">
                    <input type="radio" name="pay-method" value="cash" checked onchange="toggleRef(false)" />
                    <span>💵 Cash</span>
                  </label>

                  <label class="pay-option">
                    <input type="radio" name="pay-method" value="jaib" onchange="toggleRef(true)" />
                    <span>💳 Jaib</span>
                  </label>

                  <label class="pay-option">
                    <input type="radio" name="pay-method" value="kuraime" onchange="toggleRef(true)" />
                    <span>💳 Kuraime</span>
                  </label>
                </div>

                <!-- Unique ID (fixes your duplicate ID bug) -->
                <div class="grid2" id="refRow" style="display: none">
                  <label class="fg span2">
                    <span>Reference Number <span style="color: red">*</span></span>
                    <input id="payRef" class="form-control" placeholder="Transaction ID" />
                  </label>
                </div>

                <div class="grid2">
                  <label class="fg">
                    <span>Discount (REY)</span>
                    <input type="number" class="form-control" placeholder="0.00" step="0.01" />
                  </label>

                  <label class="fg">
                    <span>Payment Note</span>
                    <input type="text" class="form-control" placeholder="e.g. Insurance co-pay" />
                  </label>
                </div>

                <div style="margin-top: 0.75rem;">
                  <button class="btn btn-secondary w-full" onclick="App.UI.openModal('invoice-modal')">
                    🧾 Create Invoice (optional)
                  </button>
                </div>
              </div>
            </div>

            <div class="drawer-foot">
              <button
                class="btn btn-success w-full"
                onclick="
                  App.UI.showToast('Check-in Complete! Queue Updated. ✅');
                  closeCheckinDrawer();
                "
              >
                Confirm & Check-in
              </button>
            </div>
          </aside>
        </section>

        <!-- CASHIER OVERVIEW (kept, but compact and below) -->
        <section style="padding: 0 1rem 1rem;">
          <div class="panel" style="min-height: auto;">
            <div class="panel-head">
              <h2>💵 Cashier Overview</h2>
              <button class="btn btn-secondary btn-sm" onclick="App.UI.openModal('expense-modal')">
                + Petty Cash
              </button>
            </div>

            <div style="padding: 1rem; display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: .75rem;">
              <div style="display:flex; justify-content:space-between; align-items:center; background:#f8fafc; padding: .85rem; border-radius: 14px; border:1px solid rgba(229,231,235,.7);">
                <span class="muted">OPENING</span>
                <span style="font-weight: 950;">$500.00</span>
              </div>

              <div style="display:flex; justify-content:space-between; align-items:center; background:#f0fdf4; padding: .85rem; border-radius: 14px; border:1px solid rgba(229,231,235,.7);">
                <span class="muted" style="color: var(--success);">CASH IN</span>
                <span style="font-weight: 950; color: var(--success);">+$1,250.00</span>
              </div>

              <div style="display:flex; justify-content:space-between; align-items:center; background:#fef2f2; padding: .85rem; border-radius: 14px; border:1px solid rgba(229,231,235,.7);">
                <span class="muted" style="color: var(--danger);">OUT</span>
                <span style="font-weight: 950; color: var(--danger);">-$45.00</span>
              </div>

              <div style="display:flex; justify-content:space-between; align-items:center; padding: .85rem; border-radius: 14px; border:2px solid rgba(37,99,235,.22);">
                <span style="font-weight: 950;">DRAWER</span>
                <span style="font-size: 1.1rem; font-weight: 950; color: var(--primary);">$1,705.00</span>
              </div>
            </div>

            <div style="padding: 0 1rem 1rem;">
              <button class="btn btn-secondary w-full">Close Drawer & Reconcile</button>
            </div>
          </div>
        </section>
      </main>
    </div>

    <!-- =========================
         MODALS (from your page, unchanged in structure)
         ========================= -->

    <!-- Start Visit Modal -->
    <div class="modal-overlay" id="start-visit-modal">
      <div class="modal">
        <div class="modal-header">
          <h3 class="modal-title">Start Visit</h3>
          <button class="modal-close" onclick="App.UI.closeAllModals()">×</button>
        </div>
        <div class="modal-body">
          <p style="margin-bottom: 1rem">
            Starting visit for <strong>Michael Brown</strong> with
            <strong>Dr. Chen</strong>.
          </p>
          <div class="form-group">
            <label class="fg"><span>Actual Start Time</span></label>
            <input type="time" class="form-control" id="start-time" />
          </div>
          <div style="background: var(--info-light); padding: 1rem; border-radius: 12px; margin-top: 1rem;">
            <div style="font-size: 0.875rem; color: var(--info); font-weight: 800;">
              ℹ️ This records when the doctor actually begins seeing the patient.
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" onclick="App.UI.closeAllModals()">Cancel</button>
          <button
            class="btn btn-primary"
            onclick="
              App.UI.showToast('Visit started at ' + document.getElementById('start-time').value);
              App.UI.closeAllModals();
            "
          >
            Confirm Start
          </button>
        </div>
      </div>
    </div>

    <!-- Walk-in Registration Modal -->
    <div class="modal-overlay" id="walkin-modal">
      <div class="modal" style="max-width: 650px">
        <div class="modal-header">
          <h3 class="modal-title">Register Walk-in Patient</h3>
          <button class="modal-close" onclick="App.UI.closeAllModals()">×</button>
        </div>
        <div class="modal-body">
          <div class="section-title" style="margin-top: 0">Patient Information</div>

          <div class="form-group">
            <label class="fg"><span>Search / Full Name</span></label>
            <div style="display: flex; gap: 0.5rem">
              <input
                type="text"
                class="form-control"
                placeholder="Enter name or search..."
                id="walkin-name"
              />
              <button class="btn btn-secondary btn-sm" title="Search Database">🔍</button>
            </div>
          </div>

          <div class="grid2">
            <div class="form-group">
              <label class="fg"><span>Phone Number</span></label>
              <input type="tel" class="form-control" placeholder="+1..." id="walkin-phone" />
            </div>
            <div class="form-group">
              <label class="fg"><span>Date of Birth</span></label>
              <input type="date" class="form-control" id="walkin-dob" />
            </div>
          </div>

          <div class="section-title">Visit Details</div>

          <div class="form-group">
            <label class="fg"><span>Assign Doctor</span></label>
            <select class="form-control" id="walkin-doctor">
              <option value="">Select Available Doctor...</option>
              <option value="1">Dr. Wilson (Cardiology) - Available</option>
              <option value="2">Dr. Chen (Pediatrics) - Available</option>
              <option value="3">Dr. Ahmed (GP) - Busy</option>
            </select>
          </div>

          <div class="form-group">
            <label class="fg"><span>Chief Complaint / Reason</span></label>
            <textarea
              class="form-control"
              rows="3"
              placeholder="e.g. Fever, Headache..."
              id="walkin-complaint"
              style="resize: vertical"
            ></textarea>
          </div>

          <div class="form-group">
            <label class="fg"><span>Triage Priority</span></label>
            <div style="display: flex; gap: 1rem; font-weight: 800;">
              <label style="display: flex; align-items: center; gap: 0.5rem">
                <input type="radio" name="priority" value="normal" checked />
                Normal
              </label>
              <label style="display: flex; align-items: center; gap: 0.5rem; color: var(--warning)">
                <input type="radio" name="priority" value="urgent" /> Urgent
              </label>
              <label style="display: flex; align-items: center; gap: 0.5rem; color: var(--danger)">
                <input type="radio" name="priority" value="emergency" />
                Emergency
              </label>
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button class="btn btn-secondary" onclick="App.UI.closeAllModals()">Cancel</button>
          <button
            class="btn btn-primary"
            style="min-width: 150px"
            onclick="
              App.UI.showToast('Walk-in Registered! Added to Queue. ✅');
              App.UI.closeAllModals();
            "
          >
            Register & Queue
          </button>
        </div>
      </div>
    </div>

    <!-- Invoice / Billing Modal (kept from your page) -->
    <div class="modal-overlay" id="invoice-modal">
      <div class="modal" style="max-width: 700px">
        <div class="modal-header">
          <h3 class="modal-title">Create Invoice</h3>
          <button class="modal-close" onclick="App.UI.closeAllModals()">×</button>
        </div>

        <div class="modal-body">
          <div
            style="
              background: #f8fafc;
              padding: 1rem;
              border-radius: 14px;
              margin-bottom: 1rem;
              display: flex;
              justify-content: space-between;
              border:1px solid rgba(229,231,235,.7);
            "
          >
            <div>
              <div class="muted">Patient</div>
              <div style="font-weight: 900">Michael Brown (🚶 Walk-in)</div>
            </div>
            <div style="text-align: right">
              <div class="muted">Date</div>
              <div style="font-weight: 900">Oct 24, 2024</div>
            </div>
          </div>

          <table class="table" style="margin-bottom: 1rem">
            <thead>
              <tr>
                <th>Service/Item</th>
                <th style="width: 80px">Qty</th>
                <th style="width: 120px">Unit Price</th>
                <th class="text-right">Total</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>
                  <select class="form-control">
                    <option>General Consultation</option>
                    <option>Specialist Consultation</option>
                    <option>Ultrasound</option>
                    <option>X-Ray</option>
                    <option>Lab Tests</option>
                  </select>
                </td>
                <td><input type="number" class="form-control" value="1" /></td>
                <td><input type="text" class="form-control" value="50.00" /></td>
                <td class="text-right" style="font-weight: 900">$50.00</td>
              </tr>
              <tr>
                <td colspan="4">
                  <button class="btn btn-secondary btn-sm w-full">+ Add Item</button>
                </td>
              </tr>
            </tbody>
          </table>

          <div style="margin-left: auto; width: 220px">
            <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem">
              <span>Subtotal:</span>
              <span style="font-weight: 900">$50.00</span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem">
              <span>Tax (5%):</span>
              <span style="font-weight: 900">$2.50</span>
            </div>
            <hr />
            <div style="display: flex; justify-content: space-between; font-weight: 950; font-size: 1.1rem">
              <span>Total:</span>
              <span style="color: var(--primary)">$52.50</span>
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button class="btn btn-secondary" onclick="App.UI.closeAllModals()">Keep as Draft</button>
          <button
            class="btn btn-primary"
            onclick="
              App.UI.showToast('Invoice Issued');
              App.UI.closeAllModals();
              App.UI.openModal('payment-modal');
            "
          >
            Issue Invoice & Pay
          </button>
        </div>
      </div>
    </div>

    <!-- Quick Payment Modal (kept from your page) -->
    <div class="modal-overlay" id="payment-modal">
      <div class="modal">
        <div class="modal-header">
          <h3 class="modal-title">Record Payment</h3>
          <button class="modal-close" onclick="App.UI.closeAllModals()">×</button>
        </div>

        <div class="modal-body">
          <div style="text-align: center; margin-bottom: 1.5rem">
            <div class="muted">AMOUNT DUE</div>
            <div style="font-size: 2rem; font-weight: 950; color: var(--primary)"> $52.50 </div>
            <div style="font-size: 0.875rem; color: var(--text-muted); font-weight: 800">
              Invoice #INV-24001
            </div>
          </div>

          <div class="form-group">
            <label class="fg"><span>Amount to Pay</span></label>
            <input type="number" class="form-control" value="52.50" step="0.01" />
          </div>

          <div class="form-group">
            <label class="fg"><span>Payment Method</span></label>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem">
              <label class="pay-option">
                <input type="radio" name="pay-method-modal" checked />
                <span style="font-weight: 900">💵 Cash</span>
              </label>
              <label class="pay-option">
                <input type="radio" name="pay-method-modal" />
                <span style="font-weight: 900">💳 Card</span>
              </label>
            </div>
          </div>

          <div class="form-group">
            <label class="fg"><span>Reference # / Notes</span></label>
            <input type="text" class="form-control" placeholder="Optional" />
          </div>
        </div>

        <div class="modal-footer">
          <button class="btn btn-secondary" onclick="App.UI.closeAllModals()">Partial Payment</button>
          <button
            class="btn btn-success"
            style="flex: 1"
            onclick="
              App.UI.showToast('Payment Confirmed. Patient added to Waiting Queue. ✅');
              App.UI.closeAllModals();
            "
          >
            Confirm Payment & Check-in
          </button>
        </div>
      </div>
    </div>

    <!-- Your app.js (kept) -->
    <script src="../assets/js/app.js"></script>

    <script>
      /* =========================
         CLOCK + MODAL CLOSE
         ========================= */
      function updateTime() {
        const now = new Date();
        const el = document.getElementById("current-time");
        if (el) el.textContent = now.toLocaleTimeString();
      }
      setInterval(updateTime, 1000);
      updateTime();

      // Auto-fill current time in time inputs when modals open
      function setCurrentTime() {
        const now = new Date();
        const timeString = now.toTimeString().slice(0, 5);
        document.querySelectorAll('input[type="time"]').forEach((input) => {
          if (!input.value) input.value = timeString;
        });
      }

      // Close modal when clicking overlay or close button
      document.querySelectorAll(".modal-overlay").forEach((modal) => {
        modal.addEventListener("click", function (e) {
          if (e.target === modal) modal.classList.remove("active");
        });
      });

      // If App.UI doesn't exist (for standalone testing), make a tiny fallback
      window.App = window.App || {};
      App.UI = App.UI || {
        openModal: (id) => document.getElementById(id)?.classList.add("active"),
        closeAllModals: () =>
          document.querySelectorAll(".modal-overlay").forEach((m) => m.classList.remove("active")),
        showToast: (msg) => alert(msg),
      };

      // Override modal open to set time
      const originalOpenModal = App.UI.openModal;
      App.UI.openModal = function (modalId) {
        originalOpenModal.call(this, modalId);
        setTimeout(setCurrentTime, 100);
      };

      /* =========================
         QUICK CHECK-IN DRAWER
         ========================= */
      function openCheckinDrawer(data) {
        // Header
        document.getElementById("drawerName").textContent = data?.name || "—";
        document.getElementById("drawerInfo").textContent =
          (data?.doctor || "—") + " • " + (data?.time || "—");
        document.getElementById("drawerFee").textContent = "$" + (data?.fee || "0.00");
        document.getElementById("drawerSub").textContent =
          "Review details, take payment, then confirm.";

        // Fields
        document.getElementById("pt-name").value = data?.name || "";
        document.getElementById("pt-phone").value = data?.phone || "";
        document.getElementById("pt-dob").value = data?.dob || "";
        document.getElementById("pt-gender").value = data?.gender || "Male";
        document.getElementById("pt-address").value = data?.address || "";

        // Badge
        const badge = document.getElementById("pt-status-badge");
        if (data?.isExisting) {
          badge.textContent = "Existing ✅";
          badge.className = "badge badge-green";
        } else {
          badge.textContent = "New 🆕";
          badge.className = "badge badge-blue";
        }

        // Focus first field for speed
        document.getElementById("pt-name").focus();
      }

      function closeCheckinDrawer() {
        document.getElementById("drawerSub").textContent = "Select a patient to begin";
        document.getElementById("drawerName").textContent = "—";
        document.getElementById("drawerInfo").textContent = "—";
        document.getElementById("drawerFee").textContent = "$0.00";
        document.getElementById("pt-status-badge").textContent = "—";
        document.getElementById("pt-status-badge").className = "badge badge-blue";
        document.getElementById("payRef").value = "";
        toggleRef(false);
      }

      function toggleRef(show) {
        const refRow = document.getElementById("refRow");
        if (!refRow) return;
        refRow.style.display = show ? "grid" : "none";
        if (!show) document.getElementById("payRef").value = "";
      }

      /* =========================
         GLOBAL SEARCH (basic demo)
         - You can replace this with real search logic/API
         ========================= */
      document.getElementById("globalSearch").addEventListener("keydown", function (e) {
        if (e.key === "Enter") {
          // Demo behavior: opens Robert Fox
          openCheckinDrawer({
            id: 101,
            name: "Robert Fox",
            phone: "+1 (555) 000-0000",
            dob: "1966-01-24",
            gender: "Male",
            address: "123 Main St, Springfield",
            doctor: "Dr. Wilson",
            time: "11:30 AM",
            fee: "50.00",
            isExisting: true,
          });
        }
      });
    </script>
  </body>
</html>

