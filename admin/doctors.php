<!--
================================================================================
BACKEND ALGORITHM - DOCTOR MANAGEMENT (ADMIN)
================================================================================

STEPS:
1. List all doctors with basic info and status.
2. Add new doctor: Create user account + doctor profile.
3. Edit doctor: Update profile info and schedule settings.
4. Toggle status: Enable/Disable doctor (affects booking availability).

FUNCTIONAL REQUIREMENTS:
- CRUD operations for 'doctors' and 'users' table (using user_id as FK).
- Profile picture upload (store on disk, path in DB).
- Permission check: Only Admin can access these endpoints.
- Transaction control: User account and Doctor profile must be created together.

API ENDPOINTS:
- GET /api/admin/doctors?search=...&department=...
- POST /api/admin/doctors (create)
- PUT /api/admin/doctors/{id} (update)
- DELETE /api/admin/doctors/{id} (archive/deactivate)

DATABASE TABLES:
- users, doctors, departments, doctor_specialties
================================================================================
-->
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Manage Doctors - Admin Portal</title>
    <link rel="stylesheet" href="../assets/css/styles.css" />
  </head>
  <body>
    <div class="layout-wrapper">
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
              <a href="users.php" class="nav-item"
                ><span class="nav-icon">🛡️</span> Users & Access</a
              >
            </li>
            <li>
              <a href="roles.php" class="nav-item active"
                ><span class="nav-icon">🔑</span> Roles & Permissions</a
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

      <main class="main-content">
        <header class="top-header">
          <div class="page-title">
            <h1>Doctors</h1>
            <div class="breadcrumb">Admin / Doctors Management</div>
          </div>
          <div>
            <button
              onclick="App.UI.openModal('add-doctor-modal')"
              class="btn btn-primary"
            >
              <span>+</span> Add New Doctor
            </button>
          </div>
        </header>

        <div class="card">
          <div class="card-header">
            <div style="display: flex; gap: 1rem; width: 100%">
              <div style="flex: 1">
                <input
                  type="text"
                  class="form-control"
                  placeholder="Search by name or specialty..."
                />
              </div>
              <select class="form-control" style="width: 200px">
                <option>All Specialties</option>
                <option>Cardiology</option>
                <option>General Practice</option>
                <option>Pediatrics</option>
              </select>
            </div>
          </div>
          <div class="table-container">
            <table class="table">
              <thead>
                <tr>
                  <th>Name</th>
                  <th>Specialty</th>
                  <th>Availability</th>
                  <th>Status</th>
                  <th class="text-right">Actions</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>
                    <div
                      style="display: flex; align-items: center; gap: 0.75rem"
                    >
                      <div
                        style="
                          width: 32px;
                          height: 32px;
                          background: #e2e8f0;
                          border-radius: 50%;
                        "
                      ></div>
                      <div>
                        <div style="font-weight: 500">Dr. Sarah Wilson</div>
                        <div class="text-sm text-muted">ID: 1001</div>
                      </div>
                    </div>
                  </td>
                  <td>Cardiology</td>
                  <td>Mon, Wed, Fri</td>
                  <td><span class="badge badge-green">active</span></td>
                  <td class="text-right">
                    <button class="btn btn-secondary btn-sm">Edit</button>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div
                      style="display: flex; align-items: center; gap: 0.75rem"
                    >
                      <div
                        style="
                          width: 32px;
                          height: 32px;
                          background: #e2e8f0;
                          border-radius: 50%;
                        "
                      ></div>
                      <div>
                        <div style="font-weight: 500">Dr. James Chen</div>
                        <div class="text-sm text-muted">ID: 1002</div>
                      </div>
                    </div>
                  </td>
                  <td>General Practice</td>
                  <td>Daily (9-5)</td>
                  <td><span class="badge badge-green">active</span></td>
                  <td class="text-right">
                    <button class="btn btn-secondary btn-sm">Edit</button>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div
                      style="display: flex; align-items: center; gap: 0.75rem"
                    >
                      <div
                        style="
                          width: 32px;
                          height: 32px;
                          background: #e2e8f0;
                          border-radius: 50%;
                        "
                      ></div>
                      <div>
                        <div style="font-weight: 500">Dr. Emily Brooks</div>
                        <div class="text-sm text-muted">ID: 1003</div>
                      </div>
                    </div>
                  </td>
                  <td>Pediatrics</td>
                  <td>Tue, Thu</td>
                  <td><span class="badge badge-gray">not_active</span></td>
                  <td class="text-right">
                    <button class="btn btn-secondary btn-sm">Edit</button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </main>
    </div>

    <!-- Modal -->
    <div class="modal-overlay" id="add-doctor-modal">
      <div class="modal">
        <div class="modal-header">
          <h3 class="modal-title">Add New Doctor</h3>
          <button class="modal-close">×</button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label class="form-label">Full Name</label>
            <input type="text" class="form-control" placeholder="Dr. Name" />
          </div>
          <div class="form-group">
            <label class="form-label">Specialty</label>
            <select class="form-control">
              <option>General Practice</option>
              <option>Cardiology</option>
              <option>Pediatrics</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Email</label>
            <input
              type="email"
              class="form-control"
              placeholder="email@clinic.com"
            />
          </div>
          <div class="form-group">
            <label class="form-label">License Number</label>
            <input type="text" class="form-control" placeholder="LIC-12345" />
          </div>
          <div class="form-group">
            <label class="form-label">Bio (Brief)</label>
            <textarea
              class="form-control"
              placeholder="Doctor's professional summary..."
            ></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary modal-close">Cancel</button>
          <button
            onclick="
              App.UI.showToast('Doctor added successfully');
              App.UI.closeAllModals();
            "
            class="btn btn-primary"
          >
            Save Doctor
          </button>
        </div>
      </div>
    </div>

    <script src="../assets/js/app.js"></script>
  </body>
</html>

