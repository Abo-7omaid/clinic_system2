<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Reception Control Center - Clinic Portal</title>
  <link rel="stylesheet" href="../assets/css/styles.css" />
  <style>
    /* --- DASHBOARD STYLES (Restored) --- */
    .timeline-row {
      position: relative;
    }

    .timeline-row.next-patient {
      background: linear-gradient(90deg,
          #fef3c7 0%,
          transparent 100%) !important;
      border-left: 4px solid var(--warning);
    }

    .timeline-row.in-progress {
      background: linear-gradient(90deg,
          #dbeafe 0%,
          transparent 100%) !important;
      border-left: 4px solid var(--info);
    }

    .timeline-row.completed {
      opacity: 0.6;
    }

    .time-badge {
      display: inline-block;
      padding: 0.25rem 0.5rem;
      border-radius: 4px;
      font-size: 0.75rem;
      font-weight: 600;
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

    /* New Compact Stats Grid */
    .stat-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(110px, 1fr));
      gap: 0.75rem;
      margin-bottom: 1.5rem;
    }

    .stat-card {
      background: white;
      padding: 0.75rem;
      border-radius: 8px;
      box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
      border-left-width: 3px;
      border-left-style: solid;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .stat-card .value {
      font-size: 1.25rem;
      font-weight: 700;
      line-height: 1.2;
      margin-bottom: 0.2rem;
    }

    .stat-card .label {
      font-size: 0.7rem;
      color: var(--text-muted);
      text-transform: uppercase;
      font-weight: 600;
      letter-spacing: 0.5px;
    }

    /* Search & Filters */
    .card-header-actions {
      display: flex;
      flex-direction: column;
      gap: 1rem;
      width: 100%;
    }

    .header-top {
      display: flex;
      justify-content: space-between;
      align-items: center;
      width: 100%;
    }

    .search-bar-container {
      position: relative;
      width: 100%;
    }

    .search-bar-container input {
      width: 100%;
      padding-left: 2.5rem;
      background-color: var(--bg-body);
      border: 1px solid var(--border-color);
    }

    .search-bar-container .search-icon {
      position: absolute;
      left: 1rem;
      top: 50%;
      transform: translateY(-50%);
      opacity: 0.5;
      font-size: 0.9rem;
    }

    /* --- SLIDE-OVER PANEL STYLES --- */
    .booking-sidebar-overlay {
      position: fixed;
      top: 0;
      right: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.4);
      backdrop-filter: blur(4px);
      z-index: 2000;
      display: none;
      transition: opacity 0.3s ease;
    }

    .booking-sidebar-overlay.active {
      display: block;
    }

    .booking-panel {
      position: fixed;
      top: 0;
      right: -500px;
      width: 500px;
      height: 100%;
      background: white;
      box-shadow: -10px 0 30px rgba(0, 0, 0, 0.1);
      z-index: 2001;
      transition: right 0.4s cubic-bezier(0.16, 1, 0.3, 1);
      display: flex;
      flex-direction: column;
    }

    .booking-panel.active {
      right: 0;
    }

    .panel-header {
      padding: 1.25rem 1.5rem;
      background: #1e293b;
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: relative;
    }

    .top-error-indicator {
      position: absolute;
      top: -40px;
      left: 1.5rem;
      right: 1.5rem;
      background: #ef4444;
      color: white;
      padding: 0.5rem 1rem;
      border-radius: 6px;
      font-size: 0.75rem;
      font-weight: 600;
      transition: top 0.3s ease;
      z-index: 2002;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .top-error-indicator.visible {
      top: 10px;
    }

    .panel-body {
      padding: 1.5rem;
      overflow-y: auto;
      flex: 1;
    }

    .panel-footer {
      padding: 1.25rem 1.5rem;
      border-top: 1px solid var(--border-color);
      background: #f8fafc;
      display: flex;
      gap: 1rem;
    }

    .form-section-label {
      font-size: 0.7rem;
      font-weight: 800;
      color: var(--text-muted);
      text-transform: uppercase;
      letter-spacing: 1px;
      margin-bottom: 1rem;
      display: block;
      border-bottom: 1px solid #f1f5f9;
      padding-bottom: 0.5rem;
    }

    .field-label {
      font-size: 0.85rem;
      font-weight: 600;
      margin-bottom: 0.4rem;
      display: block;
      color: var(--text-main);
    }

    .input-wrapper {
      position: relative;
      width: 100%;
    }

    .modern-input {
      width: 100%;
      padding: 0.75rem 1rem;
      border: 2px solid #e2e8f0;
      border-radius: 10px;
      font-size: 0.95rem;
      transition: all 0.2s;
    }

    .modern-input:focus {
      outline: none;
      border-color: var(--primary);
      box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    }

    .modern-input.found {
      border-color: #10b981 !important;
      background: #f0fdf4 !important;
      box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1) !important;
    }

    .modern-input.is-new {
      border-color: #f59e0b !important;
      background: #fffbeb !important;
      box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.1) !important;
    }

    .input-icon-status {
      position: absolute;
      right: 1rem;
      top: 50%;
      transform: translateY(-50%);
      font-size: 0.9rem;
      display: none;
      pointer-events: none;
    }

    .modern-input.found+.input-icon-status {
      display: block;
      color: #10b981;
    }

    .date-schedule-grid {
      display: grid;
      grid-template-columns: repeat(7, 1fr);
      gap: 0.5rem;
      margin-bottom: 1.5rem;
    }

    .date-box {
      aspect-ratio: 1;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      border-radius: 8px;
      font-size: 0.8rem;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.2s;
      border: 2px solid transparent;
    }

    .date-box .day-name {
      font-size: 0.6rem;
      opacity: 0.7;
      text-transform: uppercase;
    }

    .date-box.available {
      background: #f0fdf4;
      color: #166534;
      border-color: #bbf7d0;
    }

    .date-box.available:hover {
      background: #dcfce7;
      transform: translateY(-2px);
    }

    .date-box.unavailable {
      background: #fef2f2;
      color: #991b1b;
      border-color: #fecaca;
      cursor: not-allowed;
      opacity: 0.6;
    }

    .date-box.selected {
      background: #1e40af !important;
      color: white !important;
      border-color: #1e40af !important;
      box-shadow: 0 4px 10px rgba(30, 64, 175, 0.3);
    }

    .summary-card-overlay {
      position: absolute;
      inset: 0;
      background: rgba(255, 255, 255, 0.95);
      z-index: 2050;
      display: none;
      padding: 2rem;
      flex-direction: column;
      justify-content: center;
    }

    .summary-card {
      background: white;
      border-radius: 16px;
      padding: 2rem;
      box-shadow: 0 20px 50px rgba(0, 0, 0, 0.1);
      border: 1px solid #e2e8f0;
    }

    .summary-card h3 {
      margin: 0 0 1.5rem 0;
      font-size: 1.25rem;
      color: #1e293b;
      border-bottom: 2px solid #f1f5f9;
      padding-bottom: 0.75rem;
    }

    .summary-detail {
      margin-bottom: 1rem;
      display: flex;
      justify-content: space-between;
    }

    .summary-detail span:first-child {
      color: var(--text-muted);
      font-size: 0.875rem;
    }

    .summary-detail span:last-child {
      font-weight: 700;
      color: var(--text-main);
    }

    .btn-cancel {
      flex: 1;
      padding: 0.8rem;
      background: #f1f5f9;
      color: #475569;
      border: none;
      border-radius: 10px;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.2s;
    }

    .btn-confirm {
      flex: 2;
      padding: 0.8rem;
      background: var(--primary);
      color: white;
      border: none;
      border-radius: 10px;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.2s;
    }
  </style>
  <script>

    window.addEventListener("DOMContentLoaded", function () {
      fetch_scheduale();
      resetBookingForm();

    });














    /* --- BOOKING SIDEBAR LOGIC (Global) --- */
    const patientDb = [
      { id: 1, name: "Ahmed Al-Fahad", phone: "0501234567" },
      { id: 2, name: "Sarah Bin Salem", phone: "0559876543" }
    ];
    let selectedBookingDate = null;

    function toggleBookingPanel(visible) {
      const panel = document.getElementById('bookingPanel');
      const overlay = document.getElementById('bookingOverlay');
      if (!panel || !overlay) return;
      if (visible) {
        overlay.style.display = 'block';
        // generateBookingDates();
        // fetch_scheduale();
        setTimeout(() => {
          panel.classList.add('active');
          overlay.classList.add('active');
          const nameInput = document.getElementById('ptName');
          if (nameInput) nameInput.focus();
        }, 10);
      } else {
        panel.classList.remove('active');
        overlay.classList.remove('active');
        setTimeout(() => overlay.style.display = 'none', 400);
        closeBookingSummary();
      }
    }



    function selectBookingDate(dateStr, element) {
      const boxes = document.querySelectorAll('.date-box');
      boxes.forEach(b => b.classList.remove('selected'));
      if (element) element.classList.add('selected');
      window.selectedBookingDate = dateStr;
    }

    function unifiedPatientSearch() {
      const nameEl = document.getElementById('ptName');
      const phoneEl = document.getElementById('ptPhone');
      if (!nameEl || !phoneEl) return;
      const nameQ = nameEl.value.toLowerCase();
      const phoneQ = phoneEl.value;
      [nameEl, phoneEl].forEach(el => el.classList.remove('found', 'is-new'));
      if (nameQ.length < 3 && phoneQ.length < 3) return;
      const match = patientDb.find(p => (nameQ.length >= 3 && p.name.toLowerCase().includes(nameQ)) || (phoneQ.length >= 3 && p.phone.includes(phoneQ)));
      if (match) {
        [nameEl, phoneEl].forEach(el => el.classList.add('found'));
        if (nameQ.length >= 3 && phoneQ.length < 3) phoneEl.value = match.phone;
        if (phoneQ.length >= 3 && nameQ.length < 3) nameEl.value = match.name;
      } else {
        [nameEl, phoneEl].forEach(el => el.classList.add('is-new'));
      }
    }


    function closeBookingSummary() { document.getElementById('summaryOverlay').style.display = 'none'; }

    function finalBookingProcess() {
      // alert('Booking Confirmed! ✅');
      // toggleBookingPanel(false);
    }
  </script>
</head>

<body>
  <div class="layout-wrapper">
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
          <div style="font-size: 0.875rem; font-weight: 600">
            Reception Desk A
          </div>
          <a href="../index.php" style="font-size: 0.75rem; color: var(--text-muted)">Logout</a>
        </div>
      </div>
    </aside>

    <main class="main-content">
      <header class="top-header">
        <div class="page-title">
          <h1>Reception Control Center</h1>
          <div class="breadcrumb">
            Real-time Patient Flow •
            <span id="current-time" style="font-weight: 600"></span>
          </div>
        </div>
        <div style="display: flex; gap: 0.8rem">
          <!-- Search moved to card -->
          <button onclick="
                toggleCheckinForm(true, {
                  id: 101,
                  name: 'Robert Fox',
                  phone: '+1 (555) 000-0000',
                  dob: '1966-01-24',
                  gender: 'Male',
                  address: '123 Main St, Springfield',
                  doctor: 'Dr. Wilson',
                  time: '11:30 AM',
                  fee: '50.00',
                  isExisting: true,
                })
              " class="btn btn-secondary">
            📅 Book
          </button>
          <button onclick="App.UI.openModal('walkin-modal')" class="btn btn-primary">
            🚶 Walk-in
          </button>
        </div>
      </header>

      <!-- Compact Stats -->
      <div style="display:none" class="stat-grid">
        <div class="stat-card" style="border-left-color: var(--info)">
          <div class="value">12</div>
          <div class="label">Total Today</div>
        </div>
        <div class="stat-card" style="border-left-color: var(--warning)">
          <div class="value">4</div>
          <div class="label">Waiting</div>
        </div>
        <div class="stat-card" style="border-left-color: var(--info)">
          <div class="value">2</div>
          <div class="label">In Progress</div>
        </div>
        <div class="stat-card" style="border-left-color: var(--success)">
          <div class="value">6</div>
          <div class="label">Completed</div>
        </div>
        <!-- Financial Card (Span 2 to keep it visible/important) -->
        <div class="stat-card" style="border-left-color: #10b981; grid-column: span 2">
          <div class="value" style="color: #10b981">$4,820.00</div>
          <div class="label">Collected Today</div>
        </div>
      </div>

      <!-- Main Timeline View: Appointments + Walk-ins Mixed -->
      <!-- Main Patient Flow Grid (Split View) -->
      <div style="
            display: flex;
            gap: 1.2rem;
            margin: 0.5rem;
            border: 1px solid white;
          ">
        <!-- Search moved to card -->
        <button class="btn btn-primary" onclick="toggleBookingPanel(true)">
          📅 Quick Book
        </button>
        <button class="btn btn-secondary" onclick="window.location.href = 'add-patient.php'">
          👤 Add patient
        </button>
      </div>
      <div style="
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 2rem;
          ">
        <!-- LEFT COLUMN: APPOINTMENT CHECK-IN -->
        <div class="card" style="margin-bottom: 0; height: 100% ;flex:3; ">
          <div class="card-header" id="appointments-header" style="display: block">
            <div class="card-header-actions">
              <div class="header-top">
                <h2 class="card-title">📅 Appointment Check-in</h2>
                <button class="btn btn-secondary btn-sm" onclick="toggleAllAppointments()" id="btn-show-all">
                  Show All Today
                </button>
              </div>

              <!-- Search Input -->
              <div class="search-bar-container">
                <span class="search-icon">🔎</span>
                <input type="text" class="form-control" placeholder="Search scheduled appointment by Name or ID..."
                  autofocus />
              </div>
            </div>
          </div>

          <div class="table-container" id="appointment-list-container">
            <table class="table" id="appointments-table">
              <thead>
                <tr>
                  <th>Time</th>
                  <th>Patient</th>
                  <th>Doctor</th>
                  <th>Status</th>
                  <th class="text-right">Action</th>
                </tr>
              </thead>
              <tbody id="appointments-body">
                <!-- Row: Scheduled (Visible only on Search or Expand) -->
                <tr class="timeline-row">
                  <td>
                    <div class="time-badge planned">11:30</div>
                  </td>
                  <td>
                    <div style="font-weight: 600">Robert Fox</div>
                    <div class="text-sm text-muted">A-112</div>
                  </td>
                  <td>Dr. Wilson</td>
                  <td><span class="badge badge-blue">Scheduled</span></td>
                  <td class="text-right">
                    <button onclick="
                          toggleCheckinForm(true, {
                            id: 101,
                            name: 'Robert Fox',
                            phone: '+1 (555) 000-0000',
                            dob: '1966-01-24',
                            gender: 'Male',
                            address: '123 Main St, Springfield',
                            doctor: 'Dr. Wilson',
                            time: '11:30 AM',
                            fee: '50.00',
                            isExisting: true,
                          })
                        " class="btn btn-success btn-sm">
                      Check-in
                    </button>
                  </td>
                </tr>
                <!-- Placeholder for empty state -->
                <tr id="search-placeholder" style="display: none">
                  <td colspan="5" style="
                        text-align: center;
                        padding: 2rem;
                        color: var(--text-muted);
                      ">
                    Start typing to search or click "Show All Today"
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- STATIC CHECK-IN FORM (Initially Hidden) -->
          <div id="static-checkin-form" style="
                display: none;
                border-top: 2px solid var(--border-color);
                padding: 1.5rem;
                background: #fff;
              ">
            <div style="
                  display: flex;
                  justify-content: space-between;
                  align-items: center;
                  margin-bottom: 1.5rem;
                ">
              <h3 class="card-title" style="margin: 0">Check-in Patient</h3>
              <button class="btn btn-sm btn-secondary" onclick="toggleCheckinForm(false)">
                Cancel
              </button>
            </div>

            <!-- Content Copied from Modal -->
            <div style="
                  display: flex;
                  justify-content: space-between;
                  align-items: start;
                  margin-bottom: 1.5rem;
                  background: #f8fafc;
                  padding: 1rem;
                  border-radius: 8px;
                ">
              <div>
                <p style="
                      margin: 0;
                      color: var(--text-muted);
                      font-size: 0.875rem;
                    ">
                  APPOINTMENT INFO
                </p>
                <div id="checkin-pt-name" style="font-weight: 700; font-size: 1.1rem">
                  --
                </div>
                <div id="checkin-pt-info" style="font-size: 0.8rem">--</div>
              </div>
              <div style="text-align: right">
                <div style="font-size: 0.75rem; color: var(--text-muted)">
                  TOTAL DUE
                </div>
                <div id="checkin-pt-fee" style="
                      font-size: 1.75rem;
                      font-weight: 800;
                      color: var(--primary);
                    ">
                  $0.00
                </div>
              </div>
            </div>

            <!-- Section 0: Verify Patient Details -->
            <div style="
                  margin-bottom: 0.5rem;
                  padding-bottom: 0.5rem;
                  border-bottom: 1px solid #eee;
                ">
              <div style="
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    margin-bottom: 1rem;
                  ">
                <h4 style="
                      font-size: 0.9rem;
                      margin: 0;
                      color: var(--text-secondary);
                      text-transform: uppercase;
                      letter-spacing: 0.5px;
                    ">
                  0. Verify Patient Details
                </h4>
                <span id="pt-status-badge" class="badge badge-blue">New Patient</span>
              </div>
              <div style="
                    display: grid;
                    grid-template-columns: repeat(4, 1fr);
                    gap: 1rem;
                  ">
                <div class="form-group" style="grid-column: span 2">
                  <label class="form-label">Full Name</label>
                  <div style="display: flex; gap: 0.5rem">
                    <input type="text" class="form-control" id="pt-name" />
                    <button class="btn btn-secondary btn-sm" title="Search Database">
                      🔍
                    </button>
                  </div>
                </div>
                <div class="form-group" style="grid-column: span 2">
                  <label class="form-label">Phone Number</label>
                  <input type="tel" class="form-control" id="pt-phone" />
                </div>
                <div class="form-group">
                  <label class="form-label">Date of Birth</label>
                  <input type="date" class="form-control" id="pt-dob" />
                </div>
                <div class="form-group">
                  <label class="form-label">Gender</label>
                  <select class="form-control" id="pt-gender">
                    <option>Male</option>
                    <option>Female</option>
                    <option>Other</option>
                  </select>
                </div>
                <div class="form-group" style="grid-column: span 2">
                  <label class="form-label">Address</label>
                  <input type="text" class="form-control" id="pt-address" placeholder="Address" />
                </div>
              </div>
            </div>

            <div style="display: block">
              <!-- Left: Clinical Info -->



              <!-- Right: Payment Info -->
              <div style="border-left: 1px solid #eee; padding-left: 0.5rem">
                <h4 style="
                      font-size: 0.9rem;
                      margin-bottom: 0.2rem;
                      color: var(--text-secondary);
                      text-transform: uppercase;
                      letter-spacing: 0.5px;
                    ">
                  2. Payment Details
                </h4>

                <div class="form-group">
                  <label class="form-label">Payment Method</label>
                  <!-- Row 1: Payment Buttons -->
                  <div style="align-items: center; margin-bottom: 1rem; ">
                    <label style="
                          border: 1px solid #ddd;
                          padding: 0.5rem;
                          
                          
                          border-radius: 6px;
                          text-align: center;
                          cursor: pointer;
                          font-size: 0.9rem;
                        ">
                      <input type="radio" name="pay-method" checked onclick="
                            document.getElementById(
                              'card-ref-group',
                            ).style.display = 'none'
                          " />
                      💵 Cash
                    </label>
                    <label style="
                          border: 1px solid #ddd;
                          padding: 0.5rem;
                          border-radius: 6px;
                          text-align: center;
                          cursor: pointer;
                          font-size: 0.9rem;
                        ">
                      <input type="radio" name="pay-method" onclick="
                            document.getElementById(
                              'card-ref-group',
                            ).style.display = 'block'
                          " />
                      💳 Jaib
                    </label>
                    <label style="
                          border: 1px solid #ddd;
                          padding: 0.5rem;
                          border-radius: 6px;
                          text-align: center;
                          cursor: pointer;
                          font-size: 0.9rem;
                        ">
                      <input type="radio" name="pay-method" onclick="
                            document.getElementById(
                              'card-ref-group',
                            ).style.display = 'block'
                          " />
                      💳 Kuraime
                    </label>
                  </div>
                </div>

                <!-- Row 2: Reference, Discount & Note -->
                <div style="display: flex; gap: 0.75rem; align-items: flex-end;">
                  <div class="form-group" id="card-ref-group" style="display: none; margin-bottom: 0;">
                    <label class="form-label">Ref_NO <span style="color: red">*</span></label>
                    <input type="text" class="form-control" placeholder="Trans ID..." style="width: 160px" />
                  </div>

                  <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Discount</label>
                    <input type="number" class="form-control" placeholder="0.00" step="0.0" style="width: 110px" />
                  </div>

                  <div class="form-group" style="flex: 1; margin-bottom: 0;">
                    <label class="form-label">Payment Note</label>
                    <input type="text" class="form-control" placeholder="e.g. Insurance Co-pay" />
                  </div>
                </div>
              </div>
            </div>

            <!-- Footer -->

            <button onclick="
                  App.UI.showToast('Check-in Complete! Queue Updated. ✅');
                  toggleCheckinForm(false);
                " class="btn btn-success" style="
                  min-width: 100%;
                  margin: 1.2rem;
                  background-color: #10b981;
                ">
              Confirm & Check-in
            </button>
          </div>
        </div>

        <!-- RIGHT COLUMN: LIVE WAITING QUEUE (Updated Design) -->
        <style>
          /* --- TIMELINE STREAM STYLES --- */
          .timeline-stream {
            position: relative;
            padding-left: 1.5rem;
            padding-bottom: 1rem;
          }

          .timeline-stream::before {
            content: "";
            position: absolute;
            left: 10px;
            top: 1rem;
            bottom: 0;
            width: 2px;
            background: linear-gradient(to bottom, var(--success) 0%, #e2e8f0 40%);
            z-index: 0;
          }

          .stream-card {
            background: white;
            border-radius: 8px;
            padding: 0.6rem 0.8rem;
            margin-bottom: 0.6rem;
            position: relative;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
            z-index: 1;
            transition: transform 0.2s, box-shadow 0.2s;
            flex-wrap: nowrap;
            gap: 0.75rem;
            border: 1px solid #f1f5f9;
          }

          .stream-indicator {
            position: absolute;
            left: -1.75rem;
            width: 26px;
            height: 26px;
            background: white;
            border: 2px solid #cbd5e1;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            z-index: 2;
            font-weight: 700;
            color: #64748b;
          }

          .stream-card.menu-open {
            z-index: 100 !important;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
          }

          .stream-card:hover {
            transform: translateX(5px);
          }

          /* States */
          .stream-card.active-visit {
            border: 2px solid var(--success);
            background: linear-gradient(to right, #f0fdf4, white);
          }

          .stream-card.active-visit .stream-indicator {
            background: var(--success);
            border-color: var(--success);
            color: white;
            box-shadow: 0 0 0 4px #dcfce7;
            animation: pulse-green 2s infinite;
          }

          .stream-card.next-up .stream-indicator {
            border-color: var(--warning);
            color: var(--warning);
            background: #fffbeb;
            box-shadow: 0 0 0 4px #fef3c7;
          }

          @keyframes pulse-green {
            0% {
              box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.4);
            }

            70% {
              box-shadow: 0 0 0 10px rgba(16, 185, 129, 0);
            }

            100% {
              box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
            }
          }

          /* Actions */
          .card-actions {
            display: flex;
            gap: 0.5rem;
            align-items: center;
            flex-shrink: 0;
          }

          .btn-icon {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            border: 1px solid #e2e8f0;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: #64748b;
            transition: all 0.2s;
            position: relative;
          }

          .btn-icon:hover {
            background: #f1f5f9;
            color: #1e293b;
            border-color: #cbd5e1;
          }

          .btn-emergency-icon:hover {
            color: #ef4444;
            border-color: #fca5a5;
            background: #fef2f2;
          }

          .dropdown-menu {
            display: none;
            position: absolute;
            right: 0;
            top: 100%;
            margin-top: 5px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            width: 180px;
            padding: 0.6rem 0;
            border: 1px solid #e2e8f0;
            z-index: 1000;
          }

          .dropdown-menu.show {
            display: block;
            animation: fadeInMenu 0.1s ease;
          }

          @keyframes fadeInMenu {
            from {
              opacity: 0;
              transform: translateY(-5px);
            }

            to {
              opacity: 1;
              transform: translateY(0);
            }
          }

          .menu-item {
            padding: 0.6rem 1rem;
            font-size: 0.85rem;
            font-weight: 600;
            color: #475569;
            cursor: pointer;
            transition: background 0.1s;
          }

          .menu-item:hover {
            background: #f8fafc;
            color: var(--primary);
          }

          .menu-item.danger:hover {
            background: #fef2f2;
            color: #ef4444;
          }

          .btn-icon:hover {
            background: #f1f5f9;
            color: #1e293b;
            border-color: #cbd5e1;
          }

          .btn-emergency-icon:hover {
            color: #ef4444;
            border-color: #fca5a5;
            background: #fef2f2;
          }

          .dropdown-menu {
            display: none;
            position: absolute;
            right: 0;
            top: 100%;
            margin-top: 5px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            width: 180px;
            padding: 0.5rem 0;
            border: 1px solid #e2e8f0;
            z-index: 1000;
          }

          .dropdown-menu.show {
            display: block;
            animation: fadeInMenu 0.1s ease;
          }

          @keyframes fadeInMenu {
            from {
              opacity: 0;
              transform: translateY(-5px);
            }

            to {
              opacity: 1;
              transform: translateY(0);
            }
          }

          .menu-item {
            padding: 0.6rem 1rem;
            font-size: 0.85rem;
            color: #334155;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: background 0.1s;
          }

          .menu-item:hover {
            background: #f8fafc;
          }

          .menu-item.danger {
            color: #ef4444;
          }

          .menu-item.danger:hover {
            background: #fef2f2;
          }

          .patient-info {
            flex: 1;
            min-width: 0;
          }

          .text-truncate {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
          }


          .queue-mini-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 1rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
          }

          .queue-mini-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 800;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            margin-bottom: 0.75rem;
          }

          /* --- IN PROGRESS CARD --- */
          .queue-active-card {
            background: #f0fdf4;
            border-left: 4px solid #10b981;
            padding: 0.75rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
          }

          .active-label {
            font-size: 0.65rem;
            font-weight: 800;
            color: #166534;
            text-transform: uppercase;
          }

          .active-name {
            font-weight: 700;
            color: #14532d;
            font-size: 0.95rem;
          }

          /* --- WAITING ITEM --- */
          .queue-mini-item {
            padding: 0.75rem;
            background: #fff;
            border: 1px solid #f1f5f9;
            border-left: 3px solid #f59e0b;
            /* Waiting Color */
            border-radius: 8px;
            margin-bottom: 0.5rem;
            transition: transform 0.2s;
          }

          .queue-mini-item:hover {
            transform: translateX(4px);
            background: #f8fafc;
          }

          .queue-mini-top {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.85rem;
          }

          .q-index {
            width: 30px;
            height: 30px;
            background: #0a3fffff;
            color: #e4e4e4ff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 1.1rem;
            font-weight: 800;
            flex-shrink: 0;
            border: 2px solid #f59e0b;
          }

          .q-name {
            font-weight: 700;
            flex: 1;
            color: #1e293b;
          }

          .q-wait {
            font-family: monospace;
            font-weight: 700;
            color: #d97706;
            font-size: 0.8rem;
          }

          .q-actions {
            display: flex;
            gap: 0.25rem;
          }

          .queue-mini-sub {
            font-size: 0.7rem;
            color: #64748b;
            margin-top: 0.2rem;
            font-weight: 500;
          }

          .btn-mini-icon {
            width: 24px;
            height: 24px;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
            background: white;
            cursor: pointer;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
          }

          .btn-mini-icon:hover {
            background: #f1f5f9;
          }

          /* --- UX ENHANCEMENTS --- */
          .animate-in {
            animation: slideDownFade 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards;
          }

          @keyframes slideDownFade {
            from {
              opacity: 0;
              transform: translateY(-15px);
            }

            to {
              opacity: 1;
              transform: translateY(0);
            }
          }

          .smooth-transition {
            transition: all 0.4s ease;
          }
        </style>
        <div class="queue-mini-card">
          <div class="queue-mini-header">
            <span>LIVE FLOW</span>
            <span class="badge badge-warning" style="background:#fef3c7; color:#92400e;">4 Waiting</span>
          </div>

          <!-- TOP IN PROGRESS CARD -->
          <div class="queue-active-card">
            <div>
              <div class="active-label">🟢 In Progress (14m)</div>
              <div class="active-name">Jane Smith</div>
              <div style="font-size: 0.65rem; color: #166534; opacity: 0.8;">Dr. Wilson • Cardiology</div>
            </div>
            <!-- <button class="btn btn-sm btn-danger" style="border-radius: 50px; font-size: 0.65rem; padding: 0.2rem 0.6rem;">
              Waiting

            </button> -->
          </div>

          <div class="queue-mini-header"
            style="margin-top: 1rem; border-top: 1px solid #eee; padding-top: 0.5rem; font-size: 0.65rem;">
            <span>WAITING LIST</span>
          </div>

          <div class="queue-mini-item">
            <div class="queue-mini-top">
              <span class="q-index">1</span>
              <span class="q-name">Michael Brown</span>
              <span class="q-wait">25m</span>
              <div class="q-actions">
                <button class="btn-mini-icon">📞</button>
                <button class="btn-mini-icon">⋮</button>
              </div>
            </div>
            <div class="queue-mini-sub">General • Dr. Chen</div>
          </div>

          <div class="queue-mini-item" style="border-left-color: #ef4444; background: #fff5f5;">
            <div class="queue-mini-top">
              <span class="q-index">2</span>
              <span class="q-name" style="color:#991b1b">Alice Cooper</span>
              <span class="q-wait" style="color:#ef4444">10m</span>
              <div class="q-actions">
                <button class="btn-mini-icon" style="color:#ef4444; border-color:#fecaca;">⚡</button>
                <button class="btn-mini-icon">⋮</button>
              </div>
            </div>
            <div class="queue-mini-sub">Emergency Check • Dr. Wilson</div>
          </div>
        </div>


        <!-- old queue siplayed to none -->
        <div class="card" style="
              margin-bottom: 0;
              height: 100%;
              border: none;
              background: transparent;
              box-shadow: none;
              flex:1;
              /* width: 20%; */
              display:none;
            ">
          <!-- Header -->
          <div style="
                background: white;
                padding: 1.5rem;
                border-radius: 12px;
                margin-bottom: 1rem;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
                border: 1px solid #e2e8f0;
                display: flex;
                justify-content: space-between;
                align-items: center;
              ">
            <div>
              <h2 class="card-title" style="margin: 0">
                ⏳ Live Waiting
              </h2>
              <!-- <div style="font-size: 0.8rem; color: #64748b; margin-top: 0.2rem">
               
              </div> -->
            </div>
            <div style="display: flex; gap: 0.5rem">
              <span class="badge badge-warning" style="
                    font-size: 0.8rem;
                    padding: 0.4rem 0.8rem;
                    border-radius: 50px;
                  ">4 Waiting</span>

            </div>
          </div>

          <!-- Content -->
          <div class="timeline-stream">
            <!-- 1. Active Doctor Visit -->
            <div class="stream-card active-visit">
              <div class="stream-indicator">▶</div>

              <div class="patient-info">
                <div style="
                      color: var(--success);
                      font-size: 0.7rem;
                      font-weight: 800;
                      letter-spacing: 0.5px;
                      text-transform: uppercase;
                    ">
                  In Progress
                </div>

                <div class="text-truncate" style="
                      font-weight: 700;
                      font-size: 1.1rem;
                      margin-bottom: 0.1rem;
                    ">
                  Jane Smith
                </div>

                <div style="color: #64748b; font-size: 0.85rem">
                  Dr. Wilson • Cardiology
                </div>
              </div>
              <div style="text-align: right; flex-shrink: 0">
                <div style="
                      font-family: monospace;
                      font-weight: 700;
                      color: var(--success);
                      font-size: 1.1rem;
                    ">
                  14:20
                </div>

                <div style="font-size: 0.7rem; color: #94a3b8; font-weight: 600">
                  DURATION
                </div>

              </div>
              <button class="btn btn-primary" style="
                      background: var(--danger);
                      color: white;
                      border: none;
                      border-radius: 50px;
                      padding: 0.5rem 1.25rem;
                      font-size: 0.85rem;
                      font-weight: 600;
                      box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.2);
                      cursor: pointer;
                    " onclick="App.UI.showToast('Calling Patient...')">
                End Visit
              </button>
            </div>

            <!-- 2. Next Up (Action Focus) -->
            <div class="stream-card next-up">
              <div class="stream-indicator">1</div>
              <div class="patient-info">
                <div style="
                      color: var(--warning);
                      font-size: 0.7rem;
                      font-weight: 800;
                      letter-spacing: 0.5px;
                      text-transform: uppercase;
                    ">
                  Up Next
                </div>
                <div class="text-truncate" style="font-weight: 700; font-size: 1.05rem">
                  Michael Brown
                </div>
                <div style="color: #64748b; font-size: 0.85rem">
                  Wait:
                  <span style="color: #d97706; font-weight: 600">25m</span> •
                  Dr. Chen
                </div>

              </div>


              <div class="card-actions">
                <button disabled class="btn btn-primary" style="
                      background: var(--info);
                      color: white;
                      border: none;
                      border-radius: 50px;
                      padding: 0.5rem 1.25rem;
                      font-size: 0.85rem;
                      font-weight: 600;
                      box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.2);
                      cursor: pointer;
                      
                    " onclick="App.UI.showToast('Calling Patient...')">
                  Call Phone
                </button>

                <button class="btn-icon btn-emergency-icon" title="Mark Emergency" onclick="toggleEmergency(this)">
                  ⚡
                </button>

                <div style="position: relative">
                  <button class="btn-icon" onclick="toggleMenu(event, 'menu-q1')">
                    ⋮
                  </button>
                  <div class="dropdown-menu" id="menu-q1">

                    <div class="menu-item" onclick="App.UI.showToast('Snoozed')">
                      ⏳ Snooze (Away)
                    </div>
                    <div class="menu-item" onclick="App.UI.showToast('Edit Details')">
                      📝 Edit Details
                    </div>
                    <div style="height: 1px; background: #f1f5f9; margin: 4px 0"></div>
                    <div class="menu-item danger" onclick="App.UI.showToast('Removed')">
                      ❌ Remove
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- 3. Waiting -->
            <div class="stream-card">
              <div class="stream-indicator">2</div>
              <div class="patient-info">
                <div class="text-truncate" style="font-weight: 600">
                  Alice Cooper
                </div>
                <div style="color: #64748b; font-size: 0.85rem">
                  Emergency Check
                </div>
              </div>

              <div class="card-actions">
                <div style="
                      font-size: 0.85rem;
                      font-weight: 600;
                      color: #64748b;
                      margin-right: 0.5rem;
                    ">
                  ~10m
                </div>
                <button class="btn-icon btn-emergency-icon" title="Mark Emergency" onclick="toggleEmergency(this)">
                  ⚡
                </button>
                <div style="position: relative">
                  <button class="btn-icon" onclick="toggleMenu(event, 'menu-q2')">
                    ⋮
                  </button>
                  <div class="dropdown-menu" id="menu-q2">
                    <div class="menu-item">⏳ Snooze</div>
                    <div class="menu-item danger">❌ Remove</div>
                  </div>
                </div>
              </div>
            </div>

            <!-- 4. Waiting -->
            <div class="stream-card">
              <div class="stream-indicator">3</div>
              <div class="patient-info">
                <div class="text-truncate" style="font-weight: 600">
                  Robert Fox
                </div>
                <div style="color: #64748b; font-size: 0.85rem">Dr. Chen</div>
              </div>
              <div class="card-actions">
                <div style="
                      font-size: 0.85rem;
                      font-weight: 600;
                      color: #64748b;
                      margin-right: 0.5rem;
                    ">
                  ~35m
                </div>
                <button class="btn-icon btn-emergency-icon" title="Mark Emergency" onclick="toggleEmergency(this)">
                  ⚡
                </button>
                <div style="position: relative">
                  <button class="btn-icon" onclick="toggleMenu(event, 'menu-q3')">
                    ⋮
                  </button>
                  <div class="dropdown-menu" id="menu-q3">
                    <div class="menu-item">⏳ Snooze</div>
                    <div class="menu-item danger">❌ Remove</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>


      <!-- Start Visit Modal -->
      <div class="modal-overlay" id="start-visit-modal">
        <div class="modal">
          <div class="modal-header">
            <h3 class="modal-title">Start Visit</h3>
            <button class="modal-close">×</button>
          </div>
          <div class="modal-body">
            <p style="margin-bottom: 1rem">
              Starting visit for <strong>Michael Brown</strong> with
              <strong>Dr. Chen</strong>.
            </p>
            <div class="form-group">
              <label class="form-label">Actual Start Time</label>
              <input type="time" class="form-control" id="start-time" />
            </div>
            <div style="
              background: var(--info-light);
              padding: 1rem;
              border-radius: 8px;
              margin-top: 1rem;
            ">
              <div style="font-size: 0.875rem; color: var(--info)">
                ℹ️ This records when the doctor actually begins seeing the patient
                (not the planned appointment time).
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button class="btn btn-secondary modal-close">Cancel</button>
            <button onclick="
              App.UI.showToast(
                'Visit started at ' +
                  document.getElementById('start-time').value,
              );
              App.UI.closeAllModals();
            " class="btn btn-primary">
              Confirm Start
            </button>
          </div>
        </div>
      </div>

      <!-- Walk-in Registration Modal -->
      <div class="modal-overlay" id="walkin-modal">
        <div class="modal" style="max-width: 600px">
          <div class="modal-header">
            <h3 class="modal-title">Register Walk-in Patient</h3>
            <button class="modal-close">×</button>
          </div>
          <div class="modal-body">
            <!-- Patient Info Section -->
            <div class="section-title" style="margin-top: 0">
              Patient Information
            </div>
            <div class="form-group">
              <label class="form-label">Search / Full Name</label>
              <div style="display: flex; gap: 0.5rem">
                <input type="text" class="form-control" placeholder="Enter name or search..." id="walkin-name" />
                <button class="btn btn-secondary btn-sm" title="Search Database">
                  🔍
                </button>
              </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem">
              <div class="form-group">
                <label class="form-label">Phone Number</label>
                <input type="tel" class="form-control" placeholder="+1..." id="walkin-phone" />
              </div>
              <div class="form-group">
                <label class="form-label">Date of Birth</label>
                <input type="date" class="form-control" id="walkin-dob" />
              </div>
            </div>

            <!-- Clinical Info Section -->
            <div class="section-title">Visit Details</div>
            <div class="form-group">
              <label class="form-label">Assign Doctor</label>
              <select class="form-control" id="walkin-doctor">
                <option value="">Select Available Doctor...</option>
                <option value="1">Dr. Wilson (Cardiology) - Available</option>
                <option value="2">Dr. Chen (Pediatrics) - Available</option>
                <option value="3">Dr. Ahmed (GP) - Busy</option>
              </select>
            </div>

            <div class="form-group">
              <label class="form-label">Chief Complaint / Reason</label>
              <textarea class="form-control" rows="3" placeholder="e.g. Fever, Headache..."
                id="walkin-complaint"></textarea>
            </div>

            <!-- Initial Triage -->
            <div class="form-group">
              <label class="form-label">Triage Priority</label>
              <div style="display: flex; gap: 1rem">
                <label style="display: flex; align-items: center; gap: 0.5rem">
                  <input type="radio" name="priority" value="normal" checked />
                  Normal
                </label>
                <label style="
                  display: flex;
                  align-items: center;
                  gap: 0.5rem;
                  color: var(--warning);
                ">
                  <input type="radio" name="priority" value="urgent" /> Urgent
                </label>
                <label style="
                  display: flex;
                  align-items: center;
                  gap: 0.5rem;
                  color: var(--danger);
                ">
                  <input type="radio" name="priority" value="emergency" />
                  Emergency
                </label>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button class="btn btn-secondary modal-close">Cancel</button>
            <button onclick="
              App.UI.showToast('Walk-in Registered! Added to Queue. ✅');
              App.UI.closeAllModals();
              // Here you would functionally add them to the Waiting Queue table
            " class="btn btn-primary" style="min-width: 150px">
              Register & Queue
            </button>
          </div>
        </div>
      </div>
      <div class="modal-overlay" id="end-visit-modal">
        <div class="modal">
          <div class="modal-header">
            <h3 class="modal-title">End Visit</h3>
            <button class="modal-close">×</button>
          </div>
          <div class="modal-body">
            <p style="margin-bottom: 1rem">
              Ending visit for <strong>Jane Smith</strong> with
              <strong>Dr. Wilson</strong>.
            </p>
            <div class="form-group">
              <label class="form-label">Actual End Time</label>
              <input type="time" class="form-control" id="end-time" />
            </div>
            <div class="form-group">
              <label class="form-label">Visit Outcome</label>
              <select class="form-control">
                <option>Completed Successfully</option>
                <option>Completed Early</option>
                <option>Patient Left Early</option>
              </select>
            </div>
            <div style="
              background: var(--success-light);
              padding: 1rem;
              border-radius: 8px;
              margin-top: 1rem;
            ">
              <div style="font-size: 0.875rem; color: var(--success)">
                ✓ This will free up the doctor and move the next patient from the
                queue.
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button class="btn btn-secondary modal-close">Cancel</button>
            <button onclick="
              App.UI.showToast(
                'Visit ended at ' + document.getElementById('end-time').value,
              );
              App.UI.closeAllModals();
            " class="btn btn-success">
              Confirm End
            </button>
          </div>
        </div>
      </div>

      <!-- Invoice / Billing Modal -->
      <div class="modal-overlay" id="invoice-modal">
        <div class="modal" style="max-width: 650px">
          <div class="modal-header">
            <h3 class="modal-title">Create Invoice</h3>
            <button class="modal-close">×</button>
          </div>
          <div class="modal-body">
            <div style="
              background: #f8fafc;
              padding: 1rem;
              border-radius: 8px;
              margin-bottom: 1rem;
              display: flex;
              justify-content: space-between;
            ">
              <div>
                <div style="font-size: 0.75rem; color: var(--text-muted)">
                  Patient
                </div>
                <div style="font-weight: 600">Michael Brown (🚶 Walk-in)</div>
              </div>
              <div style="text-align: right">
                <div style="font-size: 0.75rem; color: var(--text-muted)">
                  Date
                </div>
                <div style="font-weight: 600">Oct 24, 2024</div>
              </div>
            </div>

            <table class="table" style="margin-bottom: 1rem">
              <thead style="background: #f1f5f9">
                <tr>
                  <th>Service/Item</th>
                  <th style="width: 80px">Qty</th>
                  <th style="width: 120px">Unit Price</th>
                  <th style="text-align: right">Total</th>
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
                  <td>
                    <input type="text" class="form-control" value="50.00" />
                  </td>
                  <td style="text-align: right; font-weight: 600">$50.00</td>
                </tr>
                <tr>
                  <td colspan="4">
                    <button class="btn btn-secondary btn-sm" style="width: 100%">
                      + Add Item
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>

            <div style="margin-left: auto; width: 200px">
              <div style="
                display: flex;
                justify-content: space-between;
                margin-bottom: 0.5rem;
              ">
                <span>Subtotal:</span>
                <span style="font-weight: 600">$50.00</span>
              </div>
              <div style="
                display: flex;
                justify-content: space-between;
                margin-bottom: 0.5rem;
              ">
                <span>Tax (5%):</span>
                <span style="font-weight: 600">$2.50</span>
              </div>
              <hr />
              <div style="
                display: flex;
                justify-content: space-between;
                font-weight: 700;
                font-size: 1.1rem;
              ">
                <span>Total:</span>
                <span style="color: var(--primary)">$52.50</span>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button class="btn btn-secondary modal-close">Keep as Draft</button>
            <button onclick="
              App.UI.showToast('Invoice Issued');
              App.UI.closeAllModals();
              App.UI.openModal('payment-modal');
            " class="btn btn-primary">
              Issue Invoice & Pay
            </button>
          </div>
        </div>
      </div>

      <!-- Quick Payment Modal -->
      <div class="modal-overlay" id="payment-modal">
        <div class="modal">
          <div class="modal-header">
            <h3 class="modal-title">Record Payment</h3>
            <button class="modal-close">×</button>
          </div>
          <div class="modal-body">
            <div style="text-align: center; margin-bottom: 1.5rem">
              <div style="font-size: 0.75rem; color: var(--text-muted)">
                AMOUNT DUE
              </div>
              <div style="font-size: 2rem; font-weight: 800; color: var(--primary)">
                $52.50
              </div>
              <div style="font-size: 0.875rem; color: var(--text-muted)">
                Invoice #INV-24001
              </div>
            </div>

            <div class="form-group">
              <label class="form-label">Amount to Pay</label>
              <input type="number" class="form-control" value="52.50" step="0.01" />
            </div>

            <div class="form-group">
              <label class="form-label">Payment Method</label>
              <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem">
                <label style="
                  border: 1px solid #ddd;
                  padding: 1rem;
                  border-radius: 8px;
                  text-align: center;
                  cursor: pointer;
                ">
                  <input type="radio" name="pay-method" checked />
                  <div style="font-weight: 600">💵 Cash</div>
                </label>
                <label style="
                  border: 1px solid #ddd;
                  padding: 1rem;
                  border-radius: 8px;
                  text-align: center;
                  cursor: pointer;
                ">
                  <input type="radio" name="pay-method" />
                  <div style="font-weight: 600">💳 Card</div>
                </label>
              </div>
            </div>

            <div class="form-group">
              <label class="form-label">Reference # / Notes</label>
              <input type="text" class="form-control" placeholder="Optional" />
            </div>
          </div>
          <div class="modal-footer">
            <button class="btn btn-secondary modal-close">Partial Payment</button>
            <button onclick="
              App.UI.showToast(
                'Payment Confirmed. Patient added to Waiting Queue. ✅',
              );
              App.UI.closeAllModals();
            " class="btn btn-success" style="flex: 1">
              Confirm Payment & Check-in
            </button>
          </div>
        </div>
      </div>

      <!-- ADVANCED BOOKING SLIDE-OVER -->
      <div id="bookingOverlay" class="booking-sidebar-overlay" onclick="toggleBookingPanel(false)"></div>
      <div id="bookingPanel" class="booking-panel">


        <div class="panel-header">
          <div id="topError" class="top-error-indicator">
            <span id="errorIcon">⚠️</span> <span id="errorText">Please fill all required fields</span>
          </div>
          <div>
            <h2 style="margin:0; font-size: 1.1rem">New Appointment Booking</h2>
            <p style="margin:0; font-size: 0.75rem; opacity: 0.7">Only One Doctor Available</p>
          </div>
          <button onclick="toggleBookingPanel(false)"
            style="background:none; border:none; color:white; cursor:pointer; font-size:1.2rem">✕</button>
        </div>

        <div class="panel-body">
          <span class="form-section-label">1. Patient Identification</span>
          <div style="display: flex; gap: 0.75rem; margin-bottom: 1rem;">
            <div style="flex: 1.5;">
              <label class="field-label">Full Name</label>
              <div class="input-wrapper">
                <input type="text" id="ptName" class="modern-input" placeholder="Full Name"
                  oninput="check_person(document.getElementById('ptName').value, document.getElementById('ptPhone').value)">
                <span class="input-icon-status">✅</span>
              </div>
            </div>
            <div style="flex: 1;">
              <label class="field-label">Phone Number</label>
              <div class="input-wrapper">
                <input type="tel" id="ptPhone" class="modern-input" placeholder="7..."
                  oninput="check_person(document.getElementById('ptName').value, document.getElementById('ptPhone').value)">
                <span class="input-icon-status">✅</span>
              </div>
            </div>
          </div>

          <span class="form-section-label" style="margin-top: 1.5rem">2. Schedule Selection</span>
          <label class="field-label">Available Dates (Next 7 Days)</label>
          <div class="date-schedule-grid" id="bookingDateGrid"></div>

          <!-- php code to retrive services -->
          <?php
          require '../config.php';

          $stmt = $conn->prepare("SELECT * FROM service_catalog");
          $stmt->execute();
          $result = $stmt->get_result();

          ?>



          <span class="form-section-label" style="margin-top: 1rem">3. Booking Details</span>
          <div class="input-group">
            <label class="field-label">Visit Type</label>
            <select id="visitType" class="modern-input">
              <option value="" selected>Select Visit Type...</option>
              <?php while ($service = $result->fetch_assoc()): ?>
                <option value="<?php echo $service['id']; ?>">
                  <?php echo $service['name']; ?>
                </option>
              <?php endwhile; ?>

            </select>
          </div>

          <div class="input-group">
            <label class="field-label">Note (Optional)</label>
            <textarea id="bookingNote" class="modern-input" style="height: 60px"
              placeholder="Note for the doctor..."></textarea>
          </div>
        </div>

        <div id="summaryOverlay" class="summary-card-overlay">
          <div class="summary-card">
            <h3>Confirm Details</h3>
            <div class="summary-detail"><span>Patient</span> <span id="sumName">--</span></div>
            <div class="summary-detail"><span>Phone</span> <span id="sumPhone">--</span></div>
            <div class="summary-detail"><span>Date</span> <span id="sumDate">--</span></div>
            <div class="summary-detail"><span>Type</span> <span id="sumType">--</span></div>

            <div style="display: flex; gap: 1rem; margin-top: 2rem">
              <button class="btn-cancel" onclick="closeBookingSummary()">Edit</button>
              <button class="btn-confirm" onclick="closeBookingSummary()">Confirm Booking</button>
            </div>
          </div>
        </div>
        <!-- submit_appointment() -->

        <div class="panel-footer">
          <button class="btn-cancel" onclick=" resetBookingForm()">Cancel</button>
          <button class="btn-confirm" onclick="submit_appointment()">Book Appointment</button>
        </div>
      </div>

      <script src="../assets/js/app.js"></script>
      <script>
        /* --- DASHBOARD HELPERS --- */
        function setCurrentTime() {
          const now = new Date();
          const timeString = now.toTimeString().slice(0, 5);
          document.querySelectorAll('input[type="time"]').forEach((input) => {
            if (!input.value) input.value = timeString;
          });
        }


        function updateTime() {
          const now = new Date();
          const timeDisplay = document.getElementById("current-time");
          if (timeDisplay) timeDisplay.textContent = now.toLocaleTimeString();
        }
        setInterval(updateTime, 1000);
        updateTime();

        document.querySelectorAll(".modal-overlay").forEach((modal) => {
          modal.addEventListener("click", function (e) {
            if (e.target === modal || e.target.classList.contains("modal-close")) {
              modal.classList.remove("active");
            }
          });
        });

        const originalOpenModal = typeof App !== 'undefined' ? App.UI.openModal : null;
        if (originalOpenModal && App.UI) {
          App.UI.openModal = function (modalId) {
            originalOpenModal.call(this, modalId);
            setTimeout(setCurrentTime, 100);
          };
        }

        function toggleCheckinForm(show, data = null) {
          const formDiv = document.getElementById("static-checkin-form");
          const listDiv = document.getElementById("appointment-list-container");
          const headerDiv = document.getElementById("appointments-header");
          if (!formDiv) return;

          if (show && data) {
            formDiv.classList.add('animate-in');
            formDiv.style.display = "block";
            if (listDiv) listDiv.style.display = "none";
            if (headerDiv) headerDiv.style.display = "none";

            // Map data to fields
            const fields = {
              'pt-name': data.name,
              'pt-phone': data.phone,
              'pt-dob': data.dob,
              'pt-gender': data.gender,
              'pt-address': data.address
            };

            for (let id in fields) {
              const el = document.getElementById(id);
              if (el) el.value = fields[id] || "";
            }

            // Smooth UX: Scroll and Focus
            setTimeout(() => {
              formDiv.scrollIntoView({ behavior: 'smooth', block: 'start' });
              const firstInput = document.getElementById('pt-name');
              if (firstInput) firstInput.focus();
            }, 50);

          } else {
            formDiv.style.display = "none";
            formDiv.classList.remove('animate-in');
            if (listDiv) listDiv.style.display = "block";
            if (headerDiv) headerDiv.style.display = "block";
            window.scrollTo({ top: 0, behavior: 'smooth' });
          }
        }
      </script>

      <script>
        // Timeline Queue Interactions
        function toggleEmergency(btn) {
          const card = btn.closest(".stream-card");
          if (btn.style.color === "rgb(239, 68, 68)" || btn.style.color === "#ef4444") {
            btn.style.color = ""; btn.style.background = ""; btn.style.borderColor = "";
            App.UI.showToast("Demoted from Emergency");
          } else {
            btn.style.color = "#ef4444"; btn.style.background = "#fef2f2"; btn.style.borderColor = "#fca5a5";
            App.UI.showToast("⚡ Marked as Emergency! Moved to Top.");
          }
        }

        function toggleMenu(e, menuId) {
          e.stopPropagation();
          document.querySelectorAll(".dropdown-menu").forEach((el) => {
            if (el.id !== menuId) el.classList.remove("show");
          });
          document.querySelectorAll(".stream-card").forEach((c) => c.classList.remove("menu-open"));
          const menu = document.getElementById(menuId);
          const card = menu ? menu.closest(".stream-card") : null;
          if (menu) {
            if (menu.classList.contains("show")) {
              menu.classList.remove("show");
              if (card) card.classList.remove("menu-open");
            } else {
              menu.classList.add("show");
              if (card) card.classList.add("menu-open");
            }
          }
        }

        document.addEventListener("click", function (e) {
          if (!e.target.closest(".card-actions")) {
            document.querySelectorAll(".dropdown-menu").forEach((el) => el.classList.remove("show"));
            document.querySelectorAll(".stream-card").forEach((c) => c.classList.remove("menu-open"));
          }
        });


        let userTypedName = "";
        document.getElementById('ptName').addEventListener('input', function (e) {
          userTypedName = e.target.value;
        });



        function check_person(name, phone) {

          name = document.getElementById("ptName");
          phone = document.getElementById("ptPhone");
          name.classList.remove("is-new");
          phone.classList.remove("is-new");
          name.classList.remove("found");
          phone.classList.remove("found");


          // console.log(phone);

          if (phone.value.length <= 9) {


            const data = {
              "name": name.value,
              "phone": phone.value
            };
            console.log(data);

            fetch("add_booking_recep_api.php", {
              method: "POST",
              headers: {
                "Content-Type": "application/json"
              },
              body: JSON.stringify(data)
            })
              .then(response => response.json())
              .then(data => {
                console.log(data);

                name = document.getElementById("ptName");
                phone = document.getElementById("ptPhone");



                if (data.status === "exist") {

                  name.classList.toggle("found");
                  phone.classList.toggle("found");

                  name.value = data.info.name;

                } else {

                  name.classList.toggle("is-new");
                  phone.classList.toggle("is-new");

                  if (userTypedName !== "") {
                    name.value = userTypedName;
                  } else {
                    name.value = "";
                  }

                }
              })
              .catch(error => {
                console.log('Error:', error.message);
              });




          }


        }

        async function fetch_scheduale() {
          const grid = document.getElementById('bookingDateGrid');
          if (!grid) return;
          grid.innerHTML = ''; // Clear existing

          const days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
          const today = new Date();
          let doctor_id = 1; // Default doctor for now

          // Create an array of promises for the next 7 days
          const promises = [];
          for (let i = 0; i < 7; i++) {
            const date = new Date(today);
            date.setDate(today.getDate() + i);
            const dateStr = date.toISOString().split('T')[0];

            const payload = {
              "doctor_id": doctor_id,
              "date": dateStr,
              "action": "fetch_schedual"
            };

            // Create promise for each day
            const p = fetch("call_schedual_api.php", {
              method: "POST",
              headers: { "Content-Type": "application/json" },
              body: JSON.stringify(payload)
            })
              .then(res => res.json())
              .then(result => ({
                dateObj: date,
                dateStr: dateStr,
                available: result.ok && result.available,
                message: result.message,
                total_booking: result.total_booking
              }))
              .catch(err => ({
                dateObj: date,
                dateStr: dateStr,
                available: false,
                error: err
              }));

            promises.push(p);
          }

          // Wait for all 7 days to check availability
          const results = await Promise.all(promises);
          console.log(results);


          // Render them in order
          grid.innerHTML = '';

          results.forEach(res => {
            const date = res.dateObj;
            const dayName = days[date.getDay()];
            const dayNum = date.getDate();


            const box = document.createElement("div");
            box.className = `date-box ${res.available ? "available" : "unavailable"}`;
            box.innerHTML = `<span class="day-name">${dayName}</span><span>${dayNum}</span><span>${res.total_booking}</span>`;

            if (!res.available && res.message) box.title = res.message;

            if (res.available) {
              box.onclick = () => selectBookingDate(res.dateStr, box);
            }

            grid.appendChild(box);
          });
        }





        function submit_appointment() {

          //collect the data needed to send it
          const name = document.getElementById("ptName").value;
          const phone = document.getElementById("ptPhone").value;
          const service_id = document.getElementById("visitType").value;
          const service_name = document.getElementById("visitType").options[document.getElementById("visitType").selectedIndex].text;

          // const service_id = doc
          const date = window.selectedBookingDate;
          error_box = document.getElementById("topError");
          error_text = document.getElementById("errorText");
          error_icon = document.getElementById("errorIcon");

          // console.log(date);

          const information = {

            name: name,
            phone: phone,
            date: date,
            service_id: service_id,
            doctor_id: 1,
            time: "04:00"


          };

          console.log(information);
          // fetch, send and receive the respond
          fetch("reception_booking.php",
            {
              method: 'POST',
              headers: { "Content-Type": "application/json" },
              body: JSON.stringify(information)

            })
            .then(response => response.json())
            .then(data => {

              console.log(data);

              if (data.ok) {
                console.log(data);
                // alert("succsees");
                error_box.classList.remove("visible");

                error_box.classList.add("visible");
                error_box.style.background = "green";
                error_text.innerHTML = data.message;
                error_icon.innerHTML = "✅";
                if (data.message == "Appointment booked successfully!") {


                  setTimeout(() => {
                    // showBookingSummary();
                    document.getElementById('sumName').innerText = name;
                    document.getElementById('sumPhone').innerText = phone;
                    document.getElementById('sumDate').innerText = date;
                    document.getElementById('sumType').innerText = service_name;

                    // document.getElementById('sumType').innerText = t;
                    document.getElementById('summaryOverlay').style.display = 'flex';

                  }, 1000);


                  setTimeout(() => {
                    closeBookingSummary();
                    // toggleBookingPanel(false); // Hides the sidebar
                  }, 3000);

                  setTimeout(() => {
                    resetBookingForm();
                  }, 3000);


                }
              } else { // if not ok

                console.log(data);

                error_box.classList.remove("visible");

                error_box.classList.add("visible");
                error_box.style.background = "red";

                error_text.innerHTML = data.message;
                error_icon.innerHTML = "❌";
              }



            })
            .catch(err => {
              console.log("Error in catch " + err.message);
              error_box.classList.remove("visible");

              error_box.classList.add("visible");
              error_box.style.background = "red";
              error_text.innerHTML = err.message;
              error_icon.innerHTML = "❌";
            });







        }



        function showBookingSummary() {
          const n = document.getElementById('ptName').value;
          const p = document.getElementById('ptPhone').value;
          const s = document.getElementById('visitType').value;
          const d = window.selectedBookingDate;
          // const t = document.getElementById('time').value;



          document.getElementById('sumName').innerText = n;
          document.getElementById('sumPhone').innerText = p;
          document.getElementById('sumDate').innerText = selectedBookingDate;
          // document.getElementById('sumType').innerText = t;
          document.getElementById('summaryOverlay').style.display = 'flex';
        }



        function resetBookingForm() {
          // 1. Clear Inputs
          const nameInput = document.getElementById('ptName');
          const phoneInput = document.getElementById('ptPhone');
          const visitSelect = document.getElementById('visitType');
          window.selectedBookingDate = null;

          nameInput.value = "";
          phoneInput.value = "";
          visitSelect.value = "";





          // name_sum = document.getElementById("ptName");
          // phone_sum = document.getElementById("ptPhone");
          // name_sum.className = "modern-input";
          // name_sum.classList.remove("found");
          // phone_sum.className = "modern-input";
          // phone_sum.classList.remove("found");
          // 2. Clear Styles (remove colors)
          [nameInput, phoneInput].forEach(el => {
            if (el) {
              el.className = "modern-input"; // Reset to base class
              el.classList.remove("found", "is-new");
            }
          });


          document.getElementById('sumName').innerText = "--";
          document.getElementById('sumPhone').innerText = "--";
          document.getElementById('sumDate').innerText = "--";
          document.getElementById('sumType').innerText = "--";
          // 2. Clear Selected Date

          // 3. Remove CSS selection from any date boxes
          document.querySelectorAll('.date-box').forEach(box => {
            box.classList.remove('selected');
          });

          // 4. Hide overlays / panels
          // toggleBookingPanel(false); // Hides the sidebar

          // 5. Hide error messages
          document.getElementById("topError").classList.remove("visible");
          toggleBookingPanel(false); // Hides the summary

        }







      </script>
</body>

</html>