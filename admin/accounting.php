<!--
================================================================================
BACKEND ALGORITHM - ACCOUNTING & FINANCIAL MANAGEMENT (ADMIN)
================================================================================

STEPS:
1. Load session and verify 'Admin' role.
2. Fetch Financial Summary:
   - Calculate Total Income: SUM(amount) FROM payments WHERE status = 'completed'
   - Calculate Total Expenses: SUM(amount) FROM expenses WHERE status = 'recorded'
   - Calculate Balance: Total Income - Total Expenses
3. Fetch Recent Invoices: JOIN invoices with patients and users (issued_by).
4. Fetch Cash Ledger entries: JOIN cash_ledger with users, payment_methods.
5. Record Expense:
   - INSERT INTO expenses (...)
   - INSERT INTO cash_ledger (txn_type='out', source_table='expenses', ...)
6. Process Refund:
   - INSERT INTO refunds (...)
   - UPDATE payments SET status='voided' (if full)
   - INSERT INTO cash_ledger (txn_type='out', source_table='refunds', ...)

FUNCTIONAL REQUIREMENTS:
- Read/Write access to financial records.
- Transactional integrity: Every payment/expense MUST have a ledger entry.
- Invoice lifecycle: Draft -> Issued -> Paid.
- Support for partial payments: Sum of payments for an invoice must equal invoice total for 'Paid' status.

API ENDPOINTS:
- GET /api/admin/financials/summary
- GET /api/admin/invoices
- POST /api/admin/expenses
- GET /api/admin/ledger
- POST /api/admin/refunds

DATABASE TABLES:
- invoices, invoice_items, payments, payment_methods, expenses, cash_ledger, refunds, service_catalog
================================================================================
-->
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Accounting & Financials - Admin Portal</title>
    <link rel="stylesheet" href="../assets/css/styles.css" />
  </head>
  <body>
    <div class="layout-wrapper">
      <!-- Sidebar -->
      <aside class="sidebar">
        <div class="sidebar-header">
          <div class="brand-icon">A</div>
          <div class="brand-text">Admin Portal</div>
        </div>
        <nav class="sidebar-nav">
          <ul id="admin-nav">
            <li>
              <a href="dashboard.php" class="nav-item"
                ><span class="nav-icon">📊</span> Dashboard</a
              >
            </li>
            <li>
              <a href="doctors.php" class="nav-item"
                ><span class="nav-icon">👨‍⚕️</span> Doctors</a
              >
            </li>
            <li>
              <a href="patients.php" class="nav-item"
                ><span class="nav-icon">👥</span> Patients</a
              >
            </li>
            <li>
              <a href="appointments.php" class="nav-item"
                ><span class="nav-icon">📅</span> Appointments</a
              >
            </li>
            <li>
              <a href="schedule.php" class="nav-item"
                ><span class="nav-icon">🕒</span> Schedules</a
              >
            </li>
            <li>
              <a href="reports.php" class="nav-item"
                ><span class="nav-icon">📈</span> Reports</a
              >
            </li>
            <li>
              <a href="accounting.php" class="nav-item active"
                ><span class="nav-icon">💰</span> Accounting</a
              >
            </li>
            <li>
              <a href="integration.php" class="nav-item"
                ><span class="nav-icon">🔌</span> Integration</a
              >
            </li>
          </ul>
        </nav>
        <div class="sidebar-footer">
          <div class="user-avatar"></div>
          <div>
            <div style="font-size: 0.875rem; font-weight: 600">Admin User</div>
            <a
              href="../index.php"
              style="font-size: 0.75rem; color: var(--text-muted)"
              >Logout</a
            >
          </div>
        </div>
      </aside>

      <!-- Main Content -->
      <main class="main-content">
        <header class="top-header">
          <div class="page-title">
            <h1>Accounting & Financials</h1>
            <div class="breadcrumb">Admin / Accounting</div>
          </div>
          <div style="display: flex; gap: 1rem">
            <button
              onclick="App.UI.openModal('expense-modal')"
              class="btn btn-secondary"
            >
              + Record Expense
            </button>
            <button
              onclick="App.UI.showToast('Exporting financial report...')"
              class="btn btn-primary"
            >
              Export Reports
            </button>
          </div>
        </header>

        <!-- Summary Cards -->
        <div class="stats-grid">
          <div class="stat-card">
            <div class="stat-icon" style="background: #ecfdf5; color: #059669">
              📥
            </div>
            <div class="stat-info">
              <h3>$12,450.00</h3>
              <p>Total Revenue (MTD)</p>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon" style="background: #fef2f2; color: #dc2626">
              📤
            </div>
            <div class="stat-info">
              <h3>$4,200.00</h3>
              <p>Total Expenses (MTD)</p>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon" style="background: #eff6ff; color: #2563eb">
              ⚖️
            </div>
            <div class="stat-info">
              <h3>$8,250.00</h3>
              <p>Current Balance</p>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon" style="background: #fffbeb; color: #d97706">
              📄
            </div>
            <div class="stat-info">
              <h3>15</h3>
              <p>Pending Invoices</p>
            </div>
          </div>
        </div>

        <!-- Ledger View -->
        <div class="card" style="margin-top: 2rem">
          <div class="card-header">
            <h2 class="card-title">Cash Ledger (Recent Movements)</h2>
            <div style="display: flex; gap: 0.5rem">
              <input type="date" class="form-control" style="width: auto" />
              <select class="form-control" style="width: auto">
                <option>All Types</option>
                <option>Cash IN</option>
                <option>Cash OUT</option>
              </select>
            </div>
          </div>
          <div class="table-container">
            <table class="table">
              <thead>
                <tr>
                  <th>Date & Time</th>
                  <th>Type</th>
                  <th>Source</th>
                  <th>Amount</th>
                  <th>Method</th>
                  <th>Description</th>
                  <th>Recorded By</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Oct 24, 02:30 PM</td>
                  <td><span class="badge badge-green">IN</span></td>
                  <td>Payment #PY-102</td>
                  <td style="font-weight: 600">$150.00</td>
                  <td>Cash</td>
                  <td>Invoice #INV-2024-001 (John Doe)</td>
                  <td>Sarah R.</td>
                </tr>
                <tr>
                  <td>Oct 24, 11:15 AM</td>
                  <td><span class="badge badge-red">OUT</span></td>
                  <td>Expense #EX-504</td>
                  <td style="font-weight: 600; color: var(--danger)">$45.00</td>
                  <td>Cash</td>
                  <td>Office Supplies (Water/Cleaning)</td>
                  <td>Admin</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Service Catalog -->
        <div class="card" style="margin-top: 2rem">
          <div class="card-header">
            <h2 class="card-title">Service Catalog & Pricing</h2>
            <button
              class="btn btn-primary btn-sm"
              onclick="App.UI.showToast('Adding new service...')"
            >
              + Add Service
            </button>
          </div>
          <div class="table-container">
            <table class="table">
              <thead>
                <tr>
                  <th>Service Name</th>
                  <th>Department</th>
                  <th>Standard Price</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td style="font-weight: 500">General Consultation</td>
                  <td>General Practice</td>
                  <td>$50.00</td>
                  <td><span class="badge badge-green">Active</span></td>
                  <td>
                    <button class="btn btn-secondary btn-sm">Edit</button>
                  </td>
                </tr>
                <tr>
                  <td style="font-weight: 500">Specialist Consultation</td>
                  <td>Cardiology</td>
                  <td>$120.00</td>
                  <td><span class="badge badge-green">Active</span></td>
                  <td>
                    <button class="btn btn-secondary btn-sm">Edit</button>
                  </td>
                </tr>
                <tr>
                  <td style="font-weight: 500">ECG / EKG</td>
                  <td>Cardiology</td>
                  <td>$85.00</td>
                  <td><span class="badge badge-green">Active</span></td>
                  <td>
                    <button class="btn btn-secondary btn-sm">Edit</button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </main>
    </div>

    <!-- Expense Modal -->
    <div class="modal-overlay" id="expense-modal">
      <div class="modal">
        <div class="modal-header">
          <h3 class="modal-title">Record New Expense</h3>
          <button class="modal-close">×</button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label class="form-label">Category</label>
            <select class="form-control">
              <option>Supplies</option>
              <option>Rent</option>
              <option>Salary</option>
              <option>Utilities</option>
              <option>Maintenance</option>
              <option>Other</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Amount</label>
            <input type="number" class="form-control" placeholder="0.00" />
          </div>
          <div class="form-group">
            <label class="form-label">Method</label>
            <select class="form-control">
              <option>Cash</option>
              <option>Transfer</option>
              <option>Card</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Paid To / Vendor</label>
            <input
              type="text"
              class="form-control"
              placeholder="Supplier Name"
            />
          </div>
          <div class="form-group">
            <label class="form-label">Reason / Description</label>
            <textarea class="form-control" rows="3"></textarea>
          </div>
          <div class="form-group">
            <label class="form-label">Reference # (Optional)</label>
            <input
              type="text"
              class="form-control"
              placeholder="Receipt number"
            />
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary modal-close">Cancel</button>
          <button
            onclick="
              App.UI.showToast('Expense Recorded');
              App.UI.closeAllModals();
            "
            class="btn btn-primary"
          >
            Save Expense
          </button>
        </div>
      </div>
    </div>

    <script src="../assets/js/app.js"></script>
  </body>
</html>

