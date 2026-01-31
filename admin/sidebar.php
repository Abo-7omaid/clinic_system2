<?php
// Get current page name for active state
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar">
     <div class="sidebar-header">
          <div class="brand-icon">A</div>
          <div class="brand-text">Admin Portal</div>
     </div>
     <nav class="sidebar-nav">
          <ul id="admin-nav">
               <!-- Main Group -->
               <li class="nav-header"
                    style="padding: 1rem 1.5rem 0.5rem; font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700;">
                    Main</li>
               <li>
                    <a href="dashboard.php"
                         class="nav-item <?php echo $current_page == 'dashboard.php' || $current_page == 'dashboard.php' ? 'active' : ''; ?>">
                         <span class="nav-icon">📊</span> Dashboard
                    </a>
               </li>

               <!-- Medical Group -->
               <li class="nav-header"
                    style="padding: 1.5rem 1.5rem 0.5rem; font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700;">
                    Medical</li>
               <li>
                    <a href="doctors.php"
                         class="nav-item <?php echo $current_page == 'doctors.php' || $current_page == 'doctors.php' ? 'active' : ''; ?>">
                         <span class="nav-icon">👨‍⚕️</span> Doctors
                    </a>
               </li>
               <li>
                    <a href="patients.php"
                         class="nav-item <?php echo $current_page == 'patients.php' || $current_page == 'patients.php' ? 'active' : ''; ?>">
                         <span class="nav-icon">👥</span> Patients
                    </a>
               </li>
               <li>
                    <a href="appointments.php"
                         class="nav-item <?php echo $current_page == 'appointments.php' || $current_page == 'appointments.php' ? 'active' : ''; ?>">
                         <span class="nav-icon">📅</span> Appointments
                    </a>
               </li>
               <li>
                    <a href="schedule.php"
                         class="nav-item <?php echo $current_page == 'schedule.php' || $current_page == 'schedule.php' ? 'active' : ''; ?>">
                         <span class="nav-icon">🕒</span> Schedules
                    </a>
               </li>

               <!-- Admin & Access Group -->
               <li class="nav-header"
                    style="padding: 1.5rem 1.5rem 0.5rem; font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700;">
                    Admin</li>
               <li>
                    <a href="users.php" class="nav-item <?php echo $current_page == 'users.php' ? 'active' : ''; ?>">
                         <span class="nav-icon">🛡️</span> Users & Access
                    </a>
               </li>
               <li>
                    <a href="roles.php"
                         class="nav-item <?php echo $current_page == 'roles.php' || $current_page == 'roles.php' ? 'active' : ''; ?>">
                         <span class="nav-icon">🔑</span> Roles & Permissions
                    </a>
               </li>

               <!-- Financial & Others -->
               <li class="nav-header"
                    style="padding: 1.5rem 1.5rem 0.5rem; font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700;">
                    Financial</li>
               <li>
                    <a href="accounting.php"
                         class="nav-item <?php echo $current_page == 'accounting.php' || $current_page == 'accounting.php' ? 'active' : ''; ?>">
                         <span class="nav-icon">💰</span> Accounting
                    </a>
               </li>
               <li>
                    <a href="reports.php"
                         class="nav-item <?php echo $current_page == 'reports.php' || $current_page == 'reports.php' ? 'active' : ''; ?>">
                         <span class="nav-icon">📈</span> Reports
                    </a>
               </li>
          </ul>
     </nav>
     <div class="sidebar-footer">
          <div class="user-avatar"></div>
          <div>
               <div style="font-size: 0.875rem; font-weight: 600">Admin User</div>
               <a href="../index.php" style="font-size: 0.75rem; color: var(--text-muted)">Logout</a>
          </div>
     </div>
</aside>
