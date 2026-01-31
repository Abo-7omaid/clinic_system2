<!--
================================================================================
BACKEND ALGORITHM - PATIENT PROFILE MANAGEMENT
================================================================================

STEPS:
1. Load current patient information from 'patients' and 'users' table.
2. Form submission for updates (Name, Phone, Address, Insurance).
3. Validate and sanitize inputs.
4. Update database and return success message.

FUNCTIONAL REQUIREMENTS:
- Read/Update access restricted to the logged-in user.
- Image upload handling for profile picture.
- Audit trail for personal info changes.

API ENDPOINTS:
- GET /api/patient/profile
- PUT /api/patient/profile/update

DATABASE TABLES:
- users, patients
================================================================================
-->
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>My Profile - Clinic Portal</title>
    <link rel="stylesheet" href="../assets/css/styles.css" />
  </head>
  <body>
    <div class="layout-wrapper">
      <aside class="sidebar" style="background-color: var(--primary)">
        <div class="sidebar-header">
          <div
            class="brand-icon"
            style="background: white; color: var(--primary)"
          >
            P
          </div>
          <div class="brand-text">Patient Portal</div>
        </div>
        <nav class="sidebar-nav">
          <ul id="patient-nav">
            <li>
              <a href="dashboard.php" class="nav-item"
                ><span class="nav-icon">🏠</span> Home</a
              >
            </li>
            <li>
              <a href="book.php" class="nav-item"
                ><span class="nav-icon">➕</span> Book New</a
              >
            </li>
            <li>
              <a href="appointments.php" class="nav-item"
                ><span class="nav-icon">📅</span> My Visits</a
              >
            </li>
            <li>
              <a href="profile.php" class="nav-item active"
                ><span class="nav-icon">👤</span> Profile</a
              >
            </li>
          </ul>
        </nav>
        <div class="sidebar-footer">
          <div
            class="user-avatar"
            style="background: white; color: var(--primary)"
          ></div>
          <div>
            <div style="font-size: 0.875rem; font-weight: 600">John Doe</div>
            <a
              href="../index.php"
              style="font-size: 0.75rem; color: rgba(255, 255, 255, 0.8)"
              >Logout</a
            >
          </div>
        </div>
      </aside>

      <main class="main-content">
        <header class="top-header">
          <div class="page-title">
            <h1>My Profile</h1>
            <div class="breadcrumb">Patient / Personal Information</div>
          </div>
        </header>

        <div style="max-width: 800px">
          <div class="card">
            <div class="card-header">
              <h2 class="card-title">Personal Information</h2>
            </div>
            <div style="padding: 1.5rem">
              <div
                style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem"
              >
                <div class="form-group">
                  <label class="form-label">First Name</label>
                  <input type="text" class="form-control" value="John" />
                </div>
                <div class="form-group">
                  <label class="form-label">Last Name</label>
                  <input type="text" class="form-control" value="Doe" />
                </div>
                <div class="form-group">
                  <label class="form-label">Date of Birth</label>
                  <input type="date" class="form-control" value="1978-05-15" />
                </div>
                <div class="form-group">
                  <label class="form-label">Gender</label>
                  <select class="form-control">
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                  </select>
                </div>
              </div>
            </div>
          </div>

          <div class="card">
            <div class="card-header">
              <h2 class="card-title">Contact Information</h2>
            </div>
            <div style="padding: 1.5rem">
              <div
                style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem"
              >
                <div class="form-group">
                  <label class="form-label">Email</label>
                  <input
                    type="email"
                    class="form-control"
                    value="john.doe@example.com"
                  />
                </div>
                <div class="form-group">
                  <label class="form-label">Phone Number</label>
                  <input type="tel" class="form-control" value="555-0101" />
                </div>
              </div>
              <div class="form-group">
                <label class="form-label">Address</label>
                <input
                  type="text"
                  class="form-control"
                  value="123 Main Street"
                />
              </div>
              <div
                style="
                  display: grid;
                  grid-template-columns: 2fr 1fr 1fr;
                  gap: 1rem;
                "
              >
                <div class="form-group">
                  <label class="form-label">City</label>
                  <input type="text" class="form-control" value="Springfield" />
                </div>
                <div class="form-group">
                  <label class="form-label">State</label>
                  <input type="text" class="form-control" value="IL" />
                </div>
                <div class="form-group">
                  <label class="form-label">ZIP</label>
                  <input type="text" class="form-control" value="62701" />
                </div>
              </div>
            </div>
          </div>

          <div class="card">
            <div class="card-header">
              <h2 class="card-title">Medical Information</h2>
            </div>
            <div style="padding: 1.5rem">
              <div class="form-group">
                <label class="form-label">Known Allergies</label>
                <textarea
                  class="form-control"
                  rows="2"
                  placeholder="Penicillin, Peanuts, etc."
                >
Penicillin</textarea
                >
              </div>
              <div class="form-group">
                <label class="form-label">Current Medications</label>
                <textarea
                  class="form-control"
                  rows="2"
                  placeholder="List current medications..."
                >
Lisinopril 10mg daily</textarea
                >
              </div>
              <div class="form-group">
                <label class="form-label">Insurance Provider</label>
                <input
                  type="text"
                  class="form-control"
                  value="Blue Cross Blue Shield"
                />
              </div>
              <div class="form-group">
                <label class="form-label">Policy Number</label>
                <input
                  type="text"
                  class="form-control"
                  value="BCBS-123456789"
                />
              </div>
            </div>
          </div>

          <div style="text-align: right; margin-top: 1.5rem">
            <button class="btn btn-secondary">Cancel</button>
            <button
              onclick="App.UI.showToast('Profile Updated Successfully')"
              class="btn btn-primary"
            >
              Save Changes
            </button>
          </div>
        </div>
      </main>
    </div>
    <script src="../assets/js/app.js"></script>
  </body>
</html>

