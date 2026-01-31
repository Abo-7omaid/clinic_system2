<?php

require '../config.php';

$search = $_GET['search'] ?? '';

if ($search) {
  $search_term = "%$search%";
  $stmt = $conn->prepare("SELECT pa.*, per.* FROM patients pa 
             INNER JOIN persons per ON pa.person_id = per.person_id
             WHERE per.name LIKE ? OR per.phone LIKE ? OR pa.person_id = ?");
  $stmt->bind_param("sss", $search_term, $search_term, $search);
} else {
  $stmt = $conn->prepare("SELECT pa.*, per.* FROM patients pa 
             INNER JOIN persons per ON pa.person_id = per.person_id");
}

$stmt->execute();

if (isset($_GET['ajax'])) {
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        while ($patients = $result->fetch_assoc()) {
            $status_label = $patients['status'] == 'active' ? 'Active' : 'In-Active';
            echo "<tr>
              <td>{$patients['person_id']}</td>
              <td>{$patients['name']}</td>
              <td>{$patients['phone']}</td>
              <td>{$patients['dob']}</td>
              <td>{$patients['gender']}</td>
              <td>{$patients['address']}</td>
              <td>{$status_label}</td>
              <td>{$patients['created_at']}</td>
              <td><button onclick=\"window.location.href = 'add-patient.php?id={$patients['person_id']}'\"
                  class=\"btn btn-sm btn-danger\">Edit</button></td>
            </tr>";
        }
    } else {
        echo "<tr><td colspan='9' style='text-align:center;'>No patients found.</td></tr>";
    }
    exit;
}






?>





<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Patient Directory - Clinic System</title>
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
          <a href="appointments.php" class="nav-item">
            <span class="nav-icon">📅</span> Appointments
          </a>
        </li>
        <li>
          <a href="patients.php" class="nav-item active">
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
        <h1>Patient Directory</h1>
        <div class="breadcrumb">Search and Manage Patient Records</div>
      </div>
      <button class="btn btn-primary" onclick="window.location.href = 'add-patient.php'">
        + Needs Registration
      </button>
    </header>

    <div class="card">
      <div style="display: flex; gap: 1rem; margin-bottom: 1.5rem">
        <input type="text" id="search-input" class="form-control" placeholder="Search patients by name, phone, or ID..."
          style="flex: 1" value="<?php echo htmlspecialchars($search); ?>" />
      </div>

      <table class="table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Phone</th>
            <th>DOB</th>
            <th>Gender</th>
            <th>Address</th>
            <th>Status</th>
            <th>created_at</th>

            <th>Actions</th>

          </tr>
        </thead>
        <tbody id="patients-table-body">
          <?php
          $result = $stmt->get_result();
          while ($patients = $result->fetch_assoc()): ?>
            <tr>
              <td><?php echo $patients['person_id']; ?></td>
              <td><?php echo $patients['name']; ?></td>
              <td><?php echo $patients['phone']; ?></td>
              <td><?php echo $patients['dob']; ?></td>
              <td><?php echo $patients['gender']; ?></td>
              <td><?php echo $patients['address']; ?></td>
              <td><?php echo $patients['status'] == 'active' ? 'Active' : 'In-Active'; ?></td>
              <td><?php echo $patients['created_at']; ?></td>

              <td><button onclick="window.location.href = 'add-patient.php?id=<?php echo $patients['person_id']; ?>'"
                  class="btn btn-sm btn-danger">Edit</button></td>
            </tr>
            <?php
          endwhile;
          ?>


        </tbody>
      </table>
    </div>
  </main>

  <script>
    const searchInput = document.getElementById('search-input');
    const tableBody = document.getElementById('patients-table-body');
    let timeout = null;

    searchInput.addEventListener('input', function() {
        clearTimeout(timeout);
        const query = this.value;
        
        // Debounce to allow user to type
        timeout = setTimeout(() => {
            fetch('patients.php?ajax=1&search=' + encodeURIComponent(query))
                .then(response => response.text())
                .then(html => {
                    tableBody.innerHTML = html;
                })
                .catch(err => console.error('Search failed', err));
        }, 300);
    });
  </script>
</body>

</html>