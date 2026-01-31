<?php
include '../config.php';

// Fetch roles for the dropdown
$roles_result = $conn->query('SELECT role_name FROM roles');
?>


<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>User Management - Admin Portal</title>
  <link rel="stylesheet" href="../assets/css/styles.css" />
  <style>
    /* --- Custom Styles for Quick-Add Drawer --- */
    .drawer-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.4);
      z-index: 999;
      opacity: 0;
      visibility: hidden;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .drawer-overlay.open {
      opacity: 1;
      visibility: visible;
    }

    .drawer {
      position: fixed;
      top: 0;
      right: -450px;
      /* Hidden off-screen */
      width: 450px;
      height: 100%;
      background: white;
      box-shadow: -5px 0 25px rgba(0, 0, 0, 0.15);
      z-index: 1000;
      transition: right 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      display: flex;
      flex-direction: column;
    }

    .drawer.open {
      right: 0;
    }

    .drawer-header {
      padding: 1.5rem;
      border-bottom: 1px solid #e2e8f0;
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: #f8fafc;
    }

    .drawer-body {
      padding: 1.5rem;
      flex: 1;
      overflow-y: auto;
    }

    .drawer-footer {
      padding: 1.5rem;
      border-top: 1px solid #e2e8f0;
      background: #fff;
      display: flex;
      justify-content: flex-end;
      gap: 1rem;
    }

    /* Toggle Switch for Status */
    .toggle-switch {
      position: relative;
      display: inline-block;
      width: 36px;
      height: 20px;
    }

    .toggle-switch input {
      opacity: 0;
      width: 0;
      height: 0;
    }

    .slider {
      position: absolute;
      cursor: pointer;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: #cbd5e1;
      transition: 0.4s;
      border-radius: 20px;
    }

    .slider:before {
      position: absolute;
      content: "";
      height: 16px;
      width: 16px;
      left: 2px;
      bottom: 2px;
      background-color: white;
      transition: 0.4s;
      border-radius: 50%;
    }

    input:checked+.slider {
      background-color: var(--success);
    }

    input:checked+.slider:before {
      transform: translateX(16px);
    }

    /* Filter Chips */
    .filter-chip {
      padding: 0.4rem 1rem;
      border-radius: 50px;
      border: 1px solid #e2e8f0;
      background: white;
      font-size: 0.85rem;
      cursor: pointer;
      transition: all 0.2s;
      color: #64748b;
    }

    .filter-chip.active {
      background: var(--primary-light);
      color: var(--primary);
      border-color: var(--primary);
      font-weight: 600;
    }

    .role-badge {
      padding: 0.25rem 0.75rem;
      border-radius: 6px;
      font-size: 0.75rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .role-admin {
      background: #f1f5f9;
      color: #1e293b;
      border: 1px solid #cbd5e1;
    }

    .role-doctor {
      background: #e0e7ff;
      color: #4338ca;
      border: 1px solid #c7d2fe;
    }

    .role-reception {
      background: #dcfce7;
      color: #166534;
      border: 1px solid #bbf7d0;
    }
  </style>
</head>

<body>
  <div class="layout-wrapper">
    <?php include 'sidebar.php'; ?>


    <main class="main-content">
      <!-- Top Header -->
      <header class="top-header">
        <div class="page-title">
          <h1>Users & Access Control</h1>
          <div class="breadcrumb">Admin / User Management</div>
        </div>
        <button class="btn btn-primary" onclick="openDrawer()">
          + Add New User
        </button>
      </header>

      <!-- Stats Row (Small Boxes) -->
      <div class="stat-grid" style="
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 1.5rem;
          ">
        <div class="card" style="
              margin: 0;
              padding: 1rem;
              text-align: center;
              border-radius: 8px;
            ">
          <div style="
                font-size: 0.8rem;
                color: #64748b;
                text-transform: uppercase;
                letter-spacing: 0.5px;
              ">
            Users:
          </div>
          <div id="total-users" style="
                font-size: 1.5rem;
                font-weight: 800;
                color: var(--primary);
                margin-top: 0.25rem;
              ">
            0
          </div>
        </div>
        <div class="card" style="
              margin: 0;
              padding: 1rem;
              text-align: center;
              border-radius: 8px;
            ">
          <div style="
                font-size: 0.8rem;
                color: #64748b;
                text-transform: uppercase;
                letter-spacing: 0.5px;
              ">
            Doctors
          </div>
          <div id="total-doctors" style="
                font-size: 1.5rem;
                font-weight: 800;
                color: var(--info);
                margin-top: 0.25rem;
              ">
            0
          </div>
        </div>
        <div class="card" style="
              margin: 0;
              padding: 1rem;
              text-align: center;
              border-radius: 8px;
            ">
          <div style="
                font-size: 0.8rem;
                color: #64748b;
                text-transform: uppercase;
                letter-spacing: 0.5px;
              ">
            Admins
          </div>
          <div id="total-admins" style="
                font-size: 1.5rem;
                font-weight: 800;
                color: var(--success);
                margin-top: 0.25rem;
              ">
            0
          </div>
        </div>
        <div class="card" style="
              margin: 0;
              padding: 1rem;
              text-align: center;
              border-radius: 8px;
            ">
          <div style="
                font-size: 0.8rem;
                color: #64748b;
                text-transform: uppercase;
                letter-spacing: 0.5px;
              ">
            Disabled
          </div>
          <div id="disabled" style="
                font-size: 1.5rem;
                font-weight: 800;
                color: #cbd5e1;
                margin-top: 0.25rem;
              ">
            0
          </div>
        </div>
      </div>

      <!-- Filters & Search -->
      <div class="card">
        <div class="card-header" style="
              display: flex;
              justify-content: space-between;
              align-items: center;
            ">
          <div style="display: flex; gap: 0.5rem">
            <button class="filter-chip active" onclick="filterByRole(this)">All Users</button>
            <button class="filter-chip" onclick="filterByRole(this)">Doctors</button>
            <button class="filter-chip" onclick="filterByRole(this)">Reception</button>
            <button class="filter-chip" onclick="filterByRole(this)">Admins</button>
          </div>
          <div style="width: 300px; position: relative">
            <input type="text" id="userSearch" onkeyup="searchUser()" class="form-control"
              placeholder="Search by name, email or role..." style="padding-left: 2.5rem" />
            <span style="
                  position: absolute;
                  left: 1rem;
                  top: 50%;
                  transform: translateY(-50%);
                  opacity: 0.5;
                ">🔍</span>
          </div>
        </div>

        <!-- Users Table -->

        <div class="table-container">
          <table id="table" class="table">
            <thead>
              <tr>
                <th>User Details</th>
                <th>Role</th>
                <th>Last Login</th>
                <th>Status</th>
                <th class="text-right">Actions</th>

              </tr>
            </thead>
            <tbody id="users-body"></tbody>
          </table>
        </div>
      </div>
    </main>


    <!-- DRAWER OVERLAY & DRAWER (Option B) -->
    <div class="drawer-overlay" id="drawer-overlay" onclick="closeDrawer()"></div>
    <div class="drawer" id="main-drawer">
      <div class="drawer-header">
        <h3 id="title" style="margin: 0">Add New User</h3>
        <input type="hidden" id="edit-user-id" name="user_id">
        <button onclick="closeDrawer()" style="
              background: none;
              border: none;
              font-size: 1.5rem;
              cursor: pointer;
              color: #64748b;
            ">
          &times;
        </button>
      </div>

      <div class="drawer-body">
        <!-- Result Messages -->
        <div id="success-message" style="
              display: none;
              padding: 1rem;
              background: #dcfce7;
              color: #166534;
              border-radius: 8px;
              margin-bottom: 1rem;
              border: 1px solid #bbf7d0;
            ">
          ✅ User Created Successfully!
        </div>
        <div id="error-message" style="
              display: none;
              padding: 1rem;
              background: #fee2e2;
              color: #991b1b;
              border-radius: 8px;
              margin-bottom: 1rem;
              border: 1px solid #fecaca;
            ">
          Error Message Here
        </div>


        <form id="add-user-form" onsubmit="handleUserSubmit(event)">


          <div class="form-group">
            <label class="form-label">Full Name <span style="color: red">*</span></label>
            <input readonly id="full_name" type="text" class="form-control" name="full_name"
              placeholder="User's display name">
          </div>




          <div class="form-group">
            <label class="form-label">System Role <span style="color: red">*</span></label>
            <select onchange="refreshUsers(this.value)" class="form-control" id="role-select" name="role" required>
              <option value="" disabled selected>Select Role...</option>
              <?php if ($roles_result && $roles_result->num_rows > 0): ?>
                <?php while ($role = $roles_result->fetch_assoc()): ?>
                  <option name="role-option" value="<?php echo htmlspecialchars($role['role_name']); ?>">
                    <?php echo htmlspecialchars(ucfirst($role['role_name'])); ?>
                  </option>
                <?php endwhile; 
               endif; ?>
            </select>
          </div>


          <div id="doctor-fields" style="
                display: block;
                background: #eff6ff;
                padding: 1rem;
                border-radius: 8px;
                margin-bottom: 1rem;
                border: 1px solid #dbeafe;
              ">
            <h4 style="margin: 0 0 1rem 0; font-size: 0.9rem; color: #1e40af">
              👨‍⚕️ Doctor Profile Link
            </h4>
            <div class="form-group" style="margin-bottom: 0">
              <label class="form-label">Link to Profile</label>
              <select class="form-control" name="" id="name-select">
                <option name="name-option" id="name-option" value="">Not selected..</option>
              </select>
            </div>
          </div>




          <div class="form-group">
            <label class="form-label">Email Address <span style="color: red">*</span></label>
            <input type="email" class="form-control" placeholder="user@clinicpro.com" name="email" required />
            <div style="
                  font-size: 0.75rem;
                  color: var(--text-muted);
                  margin-top: 0.25rem;
                ">
              This will be their login username.
            </div>
          </div>




          <div class="form-group">
            <label class="form-label">Password</label>
            <div style="display: flex; gap: 0.5rem">
              <input type="text" class="form-control" value="Clinic@2024" id="password-field" name="password"
                required />
              <button type="button" class="btn btn-secondary" onclick="
                    document.getElementById('password-field').value =
                      Math.random().toString(36).slice(-8)
                  ">
                🎲
              </button>
            </div>
            <div style="
                  font-size: 0.75rem;
                  color: var(--success);
                  margin-top: 0.25rem;
                ">
              Strong password generated.
            </div>
          </div>

          <div class="form-group">
            <label class="form-label">Status</label>
            <label style="
                  display: flex;
                  align-items: center;
                  gap: 0.5rem;
                  cursor: pointer;
                ">
              <input type="checkbox" name="status" checked style="width: auto" />
              <span>Active (User can login immediately)</span>
            </label>
          </div>


          

          <div class="drawer-footer">
            <button type="button" class="btn btn-secondary" onclick="closeDrawer()">
              Cancel
            </button>
            <button id="btn-submit" type="submit" class="btn btn-primary">Create User</button>
          </div>
        </form>
      </div>
    </div>
  </div>


  <script src="../assets/js/app.js"></script>
  <script>

    // Drawer Logic
    function openDrawer() {
      document.getElementById("drawer-overlay").classList.add("open");
      document.getElementById("main-drawer").classList.add("open");
    }

    function closeDrawer() {
      document.getElementById("drawer-overlay").classList.remove("open");
      document.getElementById("main-drawer").classList.remove("open");
    }

    // Toggle Doctor Specific Fields
    function toggleDoctorFields() {
      const role = document.getElementById("role-select").value;
      const fields = document.getElementById("doctor-fields");
      if (role === "doctor") {
        fields.style.display = "block";
      } else {
        fields.style.display = "none";
      }
    }


    refresh_users();

    function handleUserSubmit(event) {
      event.preventDefault();

      const form = document.getElementById("add-user-form");
      const formData = new FormData(form);

      const editId = document.getElementById("edit-user-id").value.trim();

      const successMessage = document.getElementById("success-message");
      const errorMessage = document.getElementById("error-message");
      successMessage.style.display = "none";
      errorMessage.style.display = "none";

      const payload = {
        user_id: editId ? parseInt(editId, 10) : null,
        name: formData.get("full_name"),
        email: formData.get("email"),
        password: formData.get("password"), // ممكن تكون فاضية أثناء التعديل
        status: formData.get("status") ? "Active" : "Inactive",
        role: document.getElementById("role-select").value,
        profile_id: null
      };

      // في حالة الإضافة فقط: نرسل role + profile_id
      if (!editId) {
        payload.role = document.getElementById("role-select").value;
        payload.profile_id = document.getElementById("name-select").value; // doctor_id مثلاً
      }



      const api_url = editId ? "update_users_api.php" : "add_user_api.php";

      // fetch(api_url, {
      //   method: "POST",
      //   headers: { "Content-Type": "application/json" },
      //   body: JSON.stringify(payload),
      // })
      //   .then(res => res.json())
      //   .then(data => {
      //     if (data.msg === "inserted" || data.msg === "Updated successfully" || data.status === "success") {
      //       successMessage.innerText = editId ? "✅ User Updated!" : "✅ User Created!";
      //       successMessage.style.display = "block";
      //       refresh_users();
      //       setTimeout(closeDrawer, 800);
      //     } else {
      //       errorMessage.textContent = "Error: " + (data.msg || "Unknown error");
      //       errorMessage.style.display = "block";
      //       console.log(data);
      //     }
      //   })
      //   .catch(err => {
      //     errorMessage.textContent = "Network Error: " + err.message;
      //     errorMessage.style.display = "block";
      //     console.log(err);

      //   });
      fetch(api_url, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(payload),
      })
        .then(async (res) => {
          const text = await res.text();     // ✅ اقرأ الرد كنص أولاً
          console.log("RAW RESPONSE:", text); // ✅ هنا ستشوف خطأ PHP الحقيقي

          // حاول تحويله لـ JSON لو فعلاً JSON
          try {
            return JSON.parse(text);
          } catch (e) {
            throw new Error("Server returned non-JSON (check RAW RESPONSE in console).");
          }
        })
        .then((data) => {
          if (data.msg === "inserted" || data.msg === "Updated successfully" || data.status === "success") {
            successMessage.innerText = editId ? "✅ User Updated!" : "✅ User Created!";
            successMessage.style.display = "block";
            refresh_users();
            setTimeout(closeDrawer, 800);
          } else {
            errorMessage.textContent = "Error: " + (data.msg || "Unknown error");
            errorMessage.style.display = "block";
            console.log("JSON DATA:", data);
          }
        })
        .catch((err) => {
          errorMessage.textContent = "Network/Error: " + err.message;
          errorMessage.style.display = "block";
          console.log(err);
        });
    }



    function refreshUsers(role) {
      const select = document.getElementById('name-select');
      // document.getElementById("edit-user-id").remove;



      fetch('refresh_user_api.php?role=' + role)
        .then(response => response.json())
        .then(data => {
          console.log("role found " + data);

          select.innerHTML = '<option name="name-option" value="0">Not selected..</option>';

          data.forEach((users) => {
            const option = `<option name="name-option" value="${users.id}">${users.name}</option>`;



            select.innerHTML += option;
          })
        })
        .catch(error => {
          console.error('Error:', error);
        });
    }



    function refresh_users() {
      const usersBody = document.getElementById("users-body");
      total_users = document.getElementById("total-users");
      total_doctors = document.getElementById("total-doctors");
      const total_admins = document.getElementById("total-admins");
      const not_active = disabled = document.getElementById("disabled");
      total = 0;
      doctors = 0;
      admins = 0;
      disabled = 0;

      fetch("refresh_user_api.php")
        .then((response) => response.json())
        .then((data) => {
          console.log("Users received:", data);


          // 1. Clear current table content
          usersBody.innerHTML = "";
          // 2. Loop through data and add rows


          data.forEach((user) => {
            // Generate initials for avatar (e.g. "John Doe" -> "JD")
            const initials = user.name
              ? user.name
                .split(" ")
                .map((n) => n[0])
                .join("")
                .toUpperCase()
              : "?";
            const html_row = `
                <tr>
                  <td>
                    <div style="display: flex; gap: 1rem; align-items: center">
                      <div style="width: 36px; height: 36px; background: #e0e7ff; color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700;">
                        ${initials}
                      </div>
                      <div>
                     <div style="font-weight: 600; color: #1e293b">${user.name}</div>
                      <div style="font-size: 0.8rem; color: #64748b">${user.email}</div>

                      </div>
                    </div>
                  </td>
                  <td>
                    <span class="role-badge role-admin">${user.role_name}</span>
                  </td>
                  <td style="color: #64748b; font-size: 0.9rem">${user.last_login || "Never"}</td>
                  <td>
                    <span class="badge ${user.status === "active" ? "badge-success" : "badge-gray"}">
                        ${user.status}
                    </span>
                  </td>
                  <td class="text-right">
                    <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                      <button onclick='prepareEdit(${JSON.stringify(user)})' class="btn btn-secondary btn-sm">Edit</button>
                      <button onclick="deleteUser(${user.id})" class="btn btn-sm" style="background: #fee2e2; color: #991b1b; border: 1px solid #fecaca;">Delete</button>
                    </div>
                  </td>
                </tr>`;
            usersBody.innerHTML += html_row;




            console.log(user.length);
            if (user.role_name == "doctor") {
              doctors++;
            }
            if (user.role_name == "admin") {
              admins++;
            }
            if (user.status == "not_active") {
              disabled++;
            }

            total_users.innerHTML = data.length;
            total_doctors.innerHTML = doctors;
            total_admins.innerHTML = admins;
            not_active.innerText = disabled;


          });
        })
        .catch((error) => {
          console.error("Fetch error:", error);
          App.UI.showToast("Failed to load users list");
        });




    }

    function prepareEdit(user) {
      console.log("Editing user:", user);

      // Reset form first
      const form = document.getElementById("add-user-form");
      form.reset();
      // Change UI labels
      document.getElementById("title").innerText = "Edit User";
      document.getElementById("btn-submit").innerText = "Save Changes";

      // Fill the fields
      // We need to add these IDs/names to your HTML if they don't match
      document.getElementById("edit-user-id").value = user.id;
      form.querySelector('[name="full_name"]').value = user.name;
      form.querySelector('[name="email"]').value = user.email;

      // Select the role - note: ensure the value matches your <option> values
      // If your role-select uses role names, use user.role_name.
      document.getElementById("role-select").value = user.role_name;
      document.getElementById("role-select").style.display = "none";

      // Password should be empty when editing unless changing it
      document.getElementById("password-field").value = "";
      document.getElementById("password-field").required = false; // Make optional
      // If it's a doctor, we might want to hide the "Link Profile" section since it's already linked
      document.getElementById("doctor-fields").style.display = "none";
      openDrawer();
    }

    // 3. Reset helper when closing drawer
    function closeDrawer() {
      document.getElementById("drawer-overlay").classList.remove("open");
      document.getElementById("main-drawer").classList.remove("open");

      document.getElementById("add-user-form").reset();
      document.getElementById("edit-user-id").value = "";
      document.getElementById("title").innerText = "Add New User";
      document.getElementById("btn-submit").innerText = "Create User";

      // RESTORE THESE:
      document.getElementById("role-select").style.display = "block"; // Show role select again
      document.getElementById("doctor-fields").style.display = "block"; // Fixed ID
      document.getElementById("password-field").required = true;     // Make password required again
      // Add this to closeDrawer():
      document.getElementById("role-select").style.display = "block";
    }








    /**
     * Deletes a user after confirmation
     */
    function deleteUser(userId) {
      if (!confirm("Are you sure you want to delete this user? This action cannot be undone.")) {
        return;
      }

      fetch("delete_user_api.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/json"
        },
        body: JSON.stringify({
          user_id: userId
        })
      })
        .then(res => res.json())
        .then(data => {
          if (data.msg === "deleted" || data.status === "success") {
            refresh_users(); // Refresh the table
            alert("User deleted successfully.");
          } else {
            alert("Error: " + (data.msg || "Could not delete user."));
            console.log(data);
          }
        })
        .catch(err => {
          console.error("Delete error:", err);
          alert("Network error: " + err.message);
        });
    }
    /**
     * Filters the users table by name, email OR active role filter
     */
    function searchUser() {
      const input = document.getElementById('userSearch');
      const filter = input.value.toLowerCase();
      const activeChip = document.querySelector('.filter-chip.active').innerText.toLowerCase();
      const rows = document.querySelectorAll('#users-body tr');

      rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        const role = row.cells[1].innerText.toLowerCase(); // Role is in the 2nd column

        // Match search text
        const matchesSearch = text.includes(filter);

        // Match active chip category
        let matchesRole = true;
        if (activeChip !== 'all users') {
          // Basic mapping: "doctors" -> "doctor", "admins" -> "admin"
          const targetRole = activeChip.endsWith('s') ? activeChip.slice(0, -1) : activeChip;
          matchesRole = role.includes(targetRole);
        }

        row.style.display = (matchesSearch && matchesRole) ? "" : "none";
      });
    }

    /**
     * Sets the active chip and triggers the search/filter logic
     */
    function filterByRole(element) {
      // Remove active class from all chips
      document.querySelectorAll('.filter-chip').forEach(chip => chip.classList.remove('active'));
      // Add to clicked chip
      element.classList.add('active');
      // Re-run filtering
      searchUser();
    }
  </script>
</body>

</html>
