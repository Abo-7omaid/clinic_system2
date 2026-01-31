<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Role Management - Admin Portal</title>
    <link rel="stylesheet" href="../assets/css/styles.css" />
    <style>
      /* Drawer & Custom Styles */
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
        transition: all 0.3s;
      }

      .drawer-overlay.open {
        opacity: 1;
        visibility: visible;
      }

      .drawer {
        position: fixed;
        top: 0;
        right: -450px;
        width: 450px;
        height: 100%;
        background: white;
        box-shadow: -5px 0 25px rgba(0, 0, 0, 0.15);
        z-index: 1000;
        transition: right 0.3s;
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
    </style>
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
            <h1>Role Management</h1>
            <div class="breadcrumb">Admin / Roles</div>
          </div>
          <button class="btn btn-primary" onclick="openDrawer()">
            + Add New Role
          </button>
        </header>

        <div class="card">
          <div class="table-container">
            <table class="table">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Role Name</th>
                  <th class="text-right">Actions</th>
                </tr>
              </thead>
              <tbody id="roles-body">
                <!-- Data loaded via JS -->
              </tbody>
            </table>
          </div>
        </div>
      </main>

      <!-- Drawer -->
      <div
        class="drawer-overlay"
        id="drawer-overlay"
        onclick="closeDrawer()"
      ></div>
      <div class="drawer" id="main-drawer">
        <div class="drawer-header">
          <h3 style="margin: 0">Add New Role</h3>
          <button
            onclick="closeDrawer()"
            style="background: none; border: none; font-size: 1.5rem"
          >
            &times;
          </button>
        </div>
        <div class="drawer-body">
          <div id="message-container"></div>
          <form id="add-role-form" onsubmit="handleRoleSubmit(event)">
            <div class="form-group">
              <label class="form-label"
                >Role Name <span style="color: red">*</span></label
              >
              <input
                type="text"
                class="form-control"
                name="role_name"
                required
                placeholder="e.g. Supervisor"
              />
            </div>
            <div class="drawer-footer">
              <button
                type="button"
                class="btn btn-secondary"
                onclick="closeDrawer()"
              >
                Cancel
              </button>
              <button type="submit" class="btn btn-primary">Create Role</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <script src="../assets/js/app.js"></script>
    <script>
      function openDrawer() {
        document.getElementById("drawer-overlay").classList.add("open");
        document.getElementById("main-drawer").classList.add("open");
      }
      function closeDrawer() {
        document.getElementById("drawer-overlay").classList.remove("open");
        document.getElementById("main-drawer").classList.remove("open");
      }

      function loadRoles() {
        fetch("roles_api.php")
          .then((res) => res.json())
          .then((data) => {
            if (data.status === "success") {
              const tbody = document.getElementById("roles-body");
              tbody.innerHTML = data.data
                .map(
                  (role) => `
                          <tr>
                              <td>${role.role_id}</td>
                              <td><span class="badge badge-blue">${role.role_name}</span></td>
                              <td class="text-right"><button class="btn btn-danger btn-sm" onclick="deleteRole(${role.role_id})">Delete</button></td>
                          </tr>
                      `,
                )
                .join("");
            }
          });
      }

      function handleRoleSubmit(e) {
        e.preventDefault();
        const name = e.target.role_name.value;

        fetch("roles_api.php", {
          method: "POST",
          body: JSON.stringify({ role_name: name }),
        })
          .then((res) => res.json())
          .then((data) => {
            const msgDiv = document.getElementById("message-container");
            if (data.status === "success") {
              msgDiv.innerHTML = `<div style="color: green; margin-bottom: 1rem;">${data.msg}</div>`;
              e.target.reset();
              loadRoles();
              setTimeout(() => {
                closeDrawer();
                msgDiv.innerHTML = "";
              }, 1500);
            } else {
              msgDiv.innerHTML = `<div style="color: red; margin-bottom: 1rem;">${data.msg}</div>`;
            }
          });
      }

      function deleteRole(id) {
        if (!confirm("Are you sure?")) return;
        fetch(`roles_api.php?id=${id}`, { method: "DELETE" })
          .then((res) => res.json())
          .then((data) => {
            if (data.status === "success") loadRoles();
            else alert(data.msg);
          });
      }

      // Initial Load
      loadRoles();
    </script>
  </body>
</html>

