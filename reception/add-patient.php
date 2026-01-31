<?php

// Check if editing
$edit_mode = false;
$patient_data = [];

if (isset($_GET['id'])) {
  require '../config.php';
  $edit_id = intval($_GET['id']);

  // Fetch patient + person data
  $stmt = $conn->prepare("SELECT p.*, per.name, per.phone, per.person_type
FROM patients p
JOIN persons per ON p.person_id = per.person_id
WHERE per.person_id = ?");
  $stmt->bind_param("i", $edit_id);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($row = $result->fetch_assoc()) {
    $edit_mode = true;
    // Map database fields to form fields
    $patient_data = [
      'id' => $row['person_id'], // Using person_id as the main ref based on your patients table join
      'name' => $row['name'], // per.name
      'dob' => $row['dob'],
      'gender' => $row['gender'],
      'phone' => $row['phone'],
      'address' => $row['address'],
      'status' => $row['status'] // added status
    ];
  }
  // Close only statement, connection might be used later or closed auto
  $stmt->close();
}
?>



<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Add New Patient - Clinic System</title>
  <link rel="stylesheet" href="../assets/css/styles.css" />
  <style>
    :root {
      --primary: #2563eb;
      --secondary: #64748b;
      --success: #10b981;
      --warning: #f59e0b;
      --danger: #ef4444;
      --background: #f1f5f9;
      --surface: #ffffff;
      --text: #0f172a;
      --text-muted: #64748b;
      --border: #e2e8f0;
      --sidebar-bg: #0f172a;
      --sidebar-text: #e2e8f0;
    }

    * {
      box-sizing: border-box;
    }

    body {
      font-family:
        "Inter",
        system-ui,
        -apple-system,
        sans-serif;
      background-color: var(--background);
      color: var(--text);
      margin: 0;
      display: flex;
      height: 100vh;
    }

    /* Sidebar Styles */
    .sidebar {
      width: 260px;
      background-color: var(--sidebar-bg);
      color: var(--sidebar-text);
      display: flex;
      flex-direction: column;
      flex-shrink: 0;
    }

    .sidebar-header {
      padding: 1.5rem;
      font-size: 1.25rem;
      font-weight: 700;
      border-bottom: 1px solid #334155;
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }


    .user-profile {
      padding: 1.5rem;
      border-top: 1px solid #334155;
      display: flex;
      align-items: center;
      gap: 1rem;
    }

    .user-avatar {
      width: 40px;
      height: 40px;
      background-color: var(--primary);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 600;
      color: white;
    }

    /* Main Content */
    .main-content {
      flex: 1;
      overflow-y: auto;
      padding: 2rem;
      display: flex;
      flex-direction: column;
      gap: 2rem;
    }

    .page-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .page-title {
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--text);
      margin: 0;
    }

    .card {
      background: var(--surface);
      border-radius: 12px;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
      padding: 1.5rem;
      max-width: 1200px;
      margin: 0 auto;
      width: 100%;
    }



    @media screen (max-width:1000px) {
      .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
      }

    }

    .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1.5rem;
    }

    .form-group {
      margin-bottom: 1rem;
    }

    .form-label {
      display: block;
      margin-bottom: 0.5rem;
      font-weight: 500;
      color: var(--text);
    }

    .form-control {
      width: 100%;
      padding: 0.5rem 0.875rem;
      border: 1px solid var(--border);
      border-radius: 6px;
      font-family: inherit;
      font-size: 0.95rem;
      transition: border-color 0.2s;
    }

    .form-control:focus {
      outline: none;
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .section-title {
      font-size: 1.1rem;
      font-weight: 600;
      margin-bottom: 1.5rem;
      padding-bottom: 0.5rem;
      border-bottom: 1px solid var(--border);
      color: var(--primary);
      margin-top: 1rem;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 0.625rem 1.25rem;
      border-radius: 6px;
      font-weight: 500;
      cursor: pointer;
      transition: all 0.2s;
      border: none;
      font-size: 0.95rem;
    }

    .btn-primary {
      background-color: var(--primary);
      color: white;
    }

    .btn-primary:hover {
      background-color: #1d4ed8;
    }

    .btn-secondary {
      background-color: var(--danger);
      border: 1px solid var(--border);
      color: white;
    }

    .btn-secondary:hover {
      background-color: #932828ff;
      border-color: #cbd5e1;
    }
  </style>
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

  <!-- Main Content -->
  <main class="main-content">
    <div class="page-header">
      <div>
        <h1 class="page-title"><?php echo $edit_mode ? 'Edit Patient' : 'Registration'; ?></h1>
        <p style="color: var(--text-muted); margin-top: 0.5rem">
          <?php echo $edit_mode ? 'Update existing patient details.' : 'Create a new patient record in the system.'; ?>
        </p>
      </div>
      <div style="display: flex; gap: 1rem">
        <a href="dashboard-unified.php" class="btn btn-secondary">Cancel</a>
      </div>
    </div>
    <div id="status-container">
      <?php if (isset($error) && $error): ?>
        <div class="alert alert-danger"
          style="padding: 1rem; background: #fee2e2; color: #991b1b; border-radius: 8px; margin-bottom: 1.5rem; border: 1px solid #fecaca;">
          <?php echo $error; ?>
        </div>
      <?php endif; ?>
      <?php if (isset($success) && $success): ?>
        <div class="alert alert-success"
          style="padding: 1rem; background: #dcfce7; color: #166534; border-radius: 8px; margin-bottom: 1.5rem; border: 1px solid #bbf7d0;">
          <?php echo $success; ?>
        </div>
      <?php endif; ?>
    </div>



    <div class="card">
      <form method="post" id="add-patient-form" onsubmit="handleRegistration(event)">
        <!-- Hidden ID for Edit Mode -->
        <input type="hidden" name="patient_id" value="<?php echo $edit_mode ? $patient_data['id'] : ''; ?>">

        <!-- Personal Information -->
        <div class="section-title">Personal Information</div>
        <div class="form-grid">
          <div class="form-group" style="grid-column: span 2">
            <label class="form-label">Full Name <span style="color: var(--danger)">*</span></label>
            <input name="name" type="text" class="form-control" required placeholder="e.g. John Doe"
              value="<?php echo $edit_mode ? htmlspecialchars($patient_data['name']) : ''; ?>" />
          </div>

          <div class="form-group">
            <label class="form-label">Date of Birth
              <span style="color: var(--danger)">*</span></label>
            <input name="dob" type="date" class="form-control" required
              value="<?php echo $edit_mode ? htmlspecialchars($patient_data['dob']) : ''; ?>" />
          </div>

          <div class="form-group">
            <label class="form-label">Gender <span style="color: var(--danger)">*</span></label>
            <select name="gender" class="form-control" required>
              <option value="">Select Gender</option>
              <option value="Male" <?php echo ($edit_mode && strtolower($patient_data['gender']) == 'male') ? 'selected' : ''; ?>>Male</option>
              <option value="Female" <?php echo ($edit_mode && strtolower($patient_data['gender']) == 'female') ? 'selected' : ''; ?>>Female</option>
            </select>
          </div>
        </div>

        <!-- Contact Details -->
        <div class="section-title">Contact Details</div>
        <div class="form-grid">
          <div class="form-group">
            <label for="phone" class="form-label">Phone Number <span style="color: var(--danger)">*</span></label>
            <input name="phone" type="tel" class="form-control" required
              placeholder="7XXXXXXXX (9 digits starting with 7)"
              value="<?php echo $edit_mode ? htmlspecialchars($patient_data['phone']) : ''; ?>" />
          </div>

          <!-- <div class="form-group">
              <label class="form-label">Email Address</label>
              <input
                type="email"
                class="form-control"
                placeholder="john@example.com"
              />
            </div> -->

          <div class="form-group">
            <label class="form-label">Address</label>
            <input name="address" type="text" class="form-control" placeholder="123 Main St, Springfield, IL"
              value="<?php echo $edit_mode ? htmlspecialchars($patient_data['address']) : ''; ?>" />
          </div>

          <!-- Status Checkbox -->
          <div class="form-group" style="grid-column: span 2; ">
            <label class="form-label">Status</label>
            <div style="display: flex; align-items: center; gap: 0.5rem;">
              <input type="checkbox" name="status" id="status-check" value="active"
                style="width: 1.2rem; height: 1.2rem;" <?php echo (!$edit_mode || (isset($patient_data['status']) && $patient_data['status'] === 'active')) ? 'checked' : ''; ?>>
              <label for="status-check">Active (Patient is currently receiving treatment)</label>
            </div>
          </div>
        </div>



        <!-- Form Actions -->
        <div style="
              margin-top: 1rem;
              padding-top: 1.5rem;
              border-top: 1px solid var(--border);
              display: flex;
              justify-content: flex-end;
              gap: 1rem;
            ">
          <button type="button" onclick="window.location.href = 'dashboard-unified.php'" class="btn btn-secondary">
            Cancel
          </button>
          <button type="submit" class="btn btn-primary">
            <?php echo $edit_mode ? 'Update Record' : 'Create Patient Record'; ?>
          </button>
        </div>
      </form>
    </div>
  </main>

  <script src="../assets/js/app.js"></script>
  <script>
    async function handleRegistration(event) {
      event.preventDefault();

      const form = event.target;
      const formData = new FormData(form);
      const btn = form.querySelector('button[type="submit"]');
      const statusContainer = document.getElementById('status-container');
      const originalText = btn.textContent;

      // Reset and show loading
      statusContainer.innerHTML = '';
      btn.textContent = "Saving...";
      btn.disabled = true;

      const data = {
        patient_id: formData.get('patient_id'),
        name: formData.get('name'),
        dob: formData.get('dob'),
        gender: formData.get('gender'),
        phone: formData.get('phone'),
        address: formData.get('address'),
        status: form.querySelector('[name="status"]').checked ? 'active' : 'not_active'
      }

      try {
        const response = await fetch('check_patient.php', {
          method: 'POST',
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify(data)
        });

        const text = await response.text();
        let result;

        try {
          result = JSON.parse(text);
        } catch (e) {
          throw new Error("Invalid server response. Please try again.");
        }

        if (result.ok) {
          // Success Message
          statusContainer.innerHTML = `
            <div style="padding: 1rem; background: #dcfce7; color: #166534; border-radius: 8px; margin-bottom: 1.5rem; border: 1px solid #bbf7d0; display: flex; align-items: center; gap: 0.5rem;">
              <span style="font-size: 1.25rem;">✅</span>
              <div>
                <strong>${result.status === 'exists' ? 'Patient Found' : 'Success'}</strong><br>
                ${result.message} ${result.patient_id ? "(ID: " + result.patient_id + ")" : ""}
                <div style="margin-top: 0.5rem; font-size: 0.85rem; opacity: 0.8;">Redirecting...</div>
              </div>
            </div>
          `;

          setTimeout(() => {
            // Redirect to dashboard or where intended
            window.location.href = "dashboard-unified.php";
          }, 2000);

        } else {
          // Error Message
          let errorMsg = result.message || "Registration failed";
          if (Array.isArray(result.error)) {
            errorMsg = result.error.join("<br>");
          } else if (result.error) {
            errorMsg += ": " + result.error;
          }

          statusContainer.innerHTML = `
            <div style="padding: 1rem; background: #fee2e2; color: #991b1b; border-radius: 8px; margin-bottom: 1.5rem; border: 1px solid #fecaca; display: flex; align-items: center; gap: 0.5rem;">
              <span style="font-size: 1.25rem;">❌</span>
              <div>
                <strong>Error</strong><br>
                ${errorMsg}
              </div>
            </div>
          `;
          btn.textContent = originalText;
          btn.disabled = false;
        }

      } catch (error) {
        statusContainer.innerHTML = `
          <div style="padding: 1rem; background: #fff7ed; color: #9a3412; border-radius: 8px; margin-bottom: 1.5rem; border: 1px solid #fed7aa; display: flex; align-items: center; gap: 0.5rem;">
            <span style="font-size: 1.25rem;">⚠️</span>
            <div>
              <strong>System Error</strong><br>
              ${error.message}
            </div>
          </div>
        `;
        btn.textContent = originalText;
        btn.disabled = false;
      }
    }
  </script>
</body>

</html>