<!-- 
  BACKEND IMPLEMENTATION STEPS:
  1. LOAD: Fetch patient details & active visit status via visit_id.
  2. LIVE NOTE: Upsert Subjective/Objective/Assessment/Plan to `clinical_records` as 'encounter_note'.
  3. ORDERS: Insert Pharmacy/Lab/Imaging details into `orders` table.
  4. REPORTS: Insert formal title and narrative to `clinical_records` as 'formal_report'.
  5. FINISH: Mark visit as 'Completed' and permanent-lock the current encounter record.
-->

<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Active Visit - Doctor Portal</title>
    <link rel="stylesheet" href="../assets/css/styles.css" />
    <style>
      .visit-grid {
        display: block;
        margin-top: 1.5rem;
      }
      @media (max-width: 1200px) {
        .visit-grid { grid-template-columns: 1fr; }
      }
      .vitals-bar {
        background: white;
        padding: 1rem 1.5rem;
        border-radius: var(--radius-lg);
        border: 1px solid var(--border-color);
        display: flex;
        gap: 2rem;
        margin-bottom: 1.5rem;
        box-shadow: var(--shadow-sm);
      }
      .vital-item {
        display: flex;
        flex-direction: column;
      }
      .vital-label {
        font-size: 0.75rem;
        color: var(--text-secondary);
        font-weight: 600;
        margin-bottom: 0.25rem;
      }
      .vital-input-group {
        display: flex;
        align-items: center;
        gap: 0.5rem;
      }
      .vital-input {
        width: 80px;
        padding: 0.5rem;
        border: 1px solid var(--border-color);
        border-radius: 6px;
        font-weight: 700;
        color: var(--primary);
      }
      .soap-box {
        margin-bottom: 1.5rem;
      }
      .soap-label {
        display: block;
        font-weight: 700;
        font-size: 0.875rem;
        color: var(--text-main);
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
      }
      .intelligence-panel {
        position: sticky;
        top: 100px;
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
      }
      .hidden { display: none; }
    </style>
  </head>
  <body>
    <div class="layout-wrapper">
      <aside class="sidebar" style="background-color: #1e293b">
        <div class="sidebar-header">
          <div class="brand-icon" style="background: var(--info)">D</div>
          <div class="brand-text">Doctor Portal</div>
        </div>
        <nav class="sidebar-nav">
          <ul id="doctor-nav">
            <li>
              <a href="dashboard.php" class="nav-item"
                ><span class="nav-icon">🩺</span> Dashboard</a
              >
            </li>
            <li>
              <a href="visit.php" class="nav-item active"
                ><span class="nav-icon">🩺</span> Doctor Panel</a
              >
            </li>
            <li>
              <a href="schedule.php" class="nav-item"
                ><span class="nav-icon">📅</span> My Schedule</a
              >
            </li>
            <li>
              <a href="history.php" class="nav-item"
                ><span class="nav-icon">📂</span> Patient History</a
              >
            </li>
          </ul>
        </nav>
        <div class="sidebar-footer">
          <div
            class="user-avatar"
            style="
              width: 32px;
              height: 32px;
              background: #64748b;
              border-radius: 50%;
            "
          ></div>
          <div style="margin-left: 0.75rem">
            <div style="font-size: 0.875rem; font-weight: 600; color: white">
              Dr. Ahmed
            </div>
            <a
              href="../index.php"
              style="font-size: 0.75rem; color: #94a3b8; text-decoration: none"
              >Logout</a
            >
          </div>
        </div>
      </aside>

      <main class="main-content">
        <!-- Patient & Vitals Header -->
        <div class="card" style="border-top: 4px solid var(--primary); margin-bottom: 1rem; box-shadow: var(--shadow-md);">
          <div style="display: flex; justify-content: space-between; align-items: center;">
            <div style="display: flex; gap: 1rem; align-items: center">
              <div style="width: 52px; height: 52px; background: var(--primary-light); color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 1.25rem;">MB</div>
              <div>
                <h2 style="font-size: 1.5rem; font-weight: 700; color: var(--text-main);">Michael Brown</h2>
                <div class="text-sm text-secondary">
                    FILE: #PN-8842 • 
                    DOB: 1995-05-12 • 
                    GENDER: MALE • 
                    <span style="font-weight: 600; color: var(--danger)">ALLERGY: PENICILLIN</span>
                </div>
              </div>
            </div>
            <div style="display: flex; gap: 1.5rem; align-items: center;">
              <div style="text-align: right">
                <div class="text-xs text-muted">TIMER</div>
                <div class="badge badge-blue" style="font-size: 1.25rem; font-family: monospace;">00:12:45</div>
              </div>
              <button class="btn btn-danger" onclick="window.location.href = 'dashboard.php'">End Visit</button>
            </div>
          </div>
        </div>

        <!-- Slim redirection Navigation (Space-Saving) -->
        <div style="display: flex; gap: 0.75rem; background: #fff; padding: 0.6rem 1rem; border-radius: 8px; margin-bottom: 1rem; border: 1px solid var(--border-color); box-shadow: var(--shadow-sm); align-items: center;">
          <span class="text-xs text-muted" style="font-weight: 700; text-transform: uppercase; margin-right: 0.5rem;">Redirects:</span>
          <button class="btn btn-link btn-sm" style="color: var(--text-secondary); padding: 1rem;text-decoration: none; font-size: 0.75rem;">📅 Make new appointment</button>
          
          <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;">
            <button onclick="App.UI.openModal('order-modal')" class="btn btn-secondary" style="background: white; border: 1px solid var(--primary); color: var(--primary); padding: 1rem;">💊 Create Order / RX</button>
            <button onclick="App.UI.openModal('new-report-modal')" class="btn btn-secondary" style="background: white; border: 1px solid var(--warning); color: #b45309; padding: 1rem;">📄 Generate Report</button>
            <button onclick="window.location.href='dashboard.php'" class="btn btn-primary" style="padding: 1rem; font-weight: 700;">✅ Finish & Lock Visit</button>
          </div>
          
          <a href="patient_file.php" class="btn btn-secondary btn-sm" style="font-size: 0.75rem; padding: 1rem; display: flex; align-items: center; gap: 0.35rem; background: var(--primary-light); color: var(--primary); border: none;"><span>📂</span> Full Medical File</a>
          
          
          <!-- <a href="patient_file.php#labs" class="btn btn-secondary btn-sm" style="font-size: 0.75rem; display: flex; align-items: center; gap: 0.35rem;"><span>🧪</span> Lab Results History</a>
          <a href="patient_file.php#imaging" class="btn btn-secondary btn-sm" style="font-size: 0.75rem; display: flex; align-items: center; gap: 0.35rem;"><span>🩻</span> Imaging Archive</a>
          <a href="patient_file.php#reports" class="btn btn-secondary btn-sm" style="font-size: 0.75rem; display: flex; align-items: center; gap: 0.35rem;"><span>📄</span> Past Reports</a> -->
          <div style="flex-grow: 1;"></div>
        </div>


        <div class="visit-grid">
          <!-- Main Workspace (Writing Area) -->
          <div class="card" style="padding-top: 0;">
            <div style="padding: 1.5rem 0; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
               <h2 class="card-title" style="margin-bottom: 0;">🩺 Live Encounter Note</h2>
               <input type="hidden" name="record_type" value="encounter_note">
               <span class="text-xs text-muted">AUTO-SAVING...</span>
            </div>
            
            <div class="soap-box">
              <label class="soap-label"><span>️</span> Subjective (Why is the patient here?)</label>
              <textarea class="form-control" rows="3" placeholder="Symptoms, duration, chief complaint..."></textarea>
            </div>

            <div class="soap-box">
              <label class="soap-label"><span>👁️</span> Objective (What do you observe?)</label>
              <textarea class="form-control" rows="3" placeholder="Physical exam findings, throat redness, lung sounds..."></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
              <div class="soap-box">
                <label class="soap-label"><span>💡</span> Assessment (Diagnosis)</label>
                <input type="text" class="form-control" placeholder="Search ICD-10 or common diagnosis...">
              </div>
              <div class="soap-box">
                <label class="soap-label"><span>🏁</span> Disposition</label>
                <select class="form-control">
                  <option>Home / Discharge</option>
                  <option>Follow-up Needed</option>
                  <option>Refer to Specialist</option>
                  <option>Emergency Referral</option>
                </select>
              </div>
            </div>

            <div class="soap-box">
              <label class="soap-label"><span>📋</span> Plan & Patient Instructions</label>
              <textarea class="form-control" rows="2" placeholder="Prescribed medication details, rest, diet instructions..."></textarea>
            </div>
          </div>

          <!-- Actions Row -->
          <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;">
              <button onclick="App.UI.openModal('order-modal')" class="btn btn-secondary" style="background: white; border: 1px solid var(--primary); color: var(--primary); padding: 1rem;">💊 Create Order / RX</button>
              <button onclick="App.UI.openModal('new-report-modal')" class="btn btn-secondary" style="background: white; border: 1px solid var(--warning); color: #b45309; padding: 1rem;">📄 Generate Report</button>
              <button onclick="window.location.href='dashboard.php'" class="btn btn-primary" style="padding: 1rem; font-weight: 700;">✅ Finish & Lock Visit</button>
          </div>
        </div>
        </div>
      </main>
    </div>

    <!-- Enhanced Order Modal -->
    <div class="modal-overlay" id="order-modal">
      <div class="modal" style="max-width: 600px">
        <div class="modal-header">
          <h3 class="modal-title">Create Clinical Order</h3>
          <button class="modal-close">×</button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label class="form-label">Order Type (order_type)</label>
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 0.5rem;">
              <button class="btn btn-secondary btn-sm" style="border-color: var(--primary);">💊 Pharmacy</button>
              <button class="btn btn-secondary btn-sm">🧪 Lab</button>
              <button class="btn btn-secondary btn-sm">🩻 Imaging</button>
            </div>
          </div>

          <div class="form-group">
            <label class="form-label">Test / Medication Name (test_name)</label>
            <input type="text" class="form-control" placeholder="e.g. CBC, Ultrasound, Amoxicillin">
          </div>

          <div class="form-group">
            <label class="form-label">Clinical Indication / Reason (indication)</label>
            <textarea class="form-control" rows="2" placeholder="Describe why this order is needed..."></textarea>
          </div>

          <div class="form-group">
            <label class="form-label">Order Priority (priority)</label>
            <div style="display: flex; gap: 1.5rem">
              <label style="display: flex; align-items: center; gap: 0.5rem"><input type="radio" name="order-prio" checked /> Routine</label>
              <label style="display: flex; align-items: center; gap: 0.5rem; color: var(--danger); font-weight: 600;"><input type="radio" name="order-prio" /> STAT (Urgent)</label>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary modal-close">Cancel</button>
          <button
            onclick="
              App.UI.showToast('Prescription Signed & Sent to Pharmacy');
              App.UI.closeAllModals();
            "
            class="btn btn-primary"
            style="background: var(--success); border: none"
          >
            ✍️ Sign & Transmit
          </button>
        </div>
      </div>
    </div>

    <!-- New File Modal -->
    <!-- <div class="modal-overlay" id="new-file-modal">
      <div class="modal">
        <div class="modal-header">
          <h3 class="modal-title">Create New Patient File</h3>
          <button class="modal-close">×</button>
        </div>
        <div class="modal-body">
          <div
            class="alert-info"
            style="
              margin-bottom: 1rem;
              padding: 0.75rem;
              background: var(--primary-light);
              color: var(--primary);
              border-radius: 8px;
              font-size: 0.875rem;
            "
          >
            A new unique file number will be generated for Michael Brown.
          </div>
          <div class="form-group">
            <label class="form-label">Official File Number (file_number)</label>
            <input type="text" class="form-control" placeholder="e.g. PN-12345" value="PN-8842" />
          </div>
          <div class="form-group">
            <label class="form-label">Initial File Status (status)</label>
            <select class="form-control">
              <option value="active">Active</option>
              <option value="archived">Archived</option>
              <option value="transferred">Transferred</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary modal-close">Cancel</button>
          <button
            class="btn btn-primary"
            onclick="
              App.UI.showToast('New File Opened');
              App.UI.closeAllModals();
            "
          >
            Create File
          </button>
        </div>
      </div>
    </div> -->

    <!-- New Report Modal (Comprehensive Clinical Report) -->
    <div class="modal-overlay" id="new-report-modal">
      <div class="modal" style="max-width: 900px">
        <div class="modal-header">
          <div style="display: flex; align-items: center; gap: 1rem;">
             <div style="width: 40px; height: 40px; background: var(--warning-light); color: #b45309; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;">📄</div>
             <div>
               <h3 class="modal-title" style="margin: 0;">Formal Medical Report Generator</h3>
               <p class="text-xs text-muted" style="margin: 0;">Generate a structured document for external use or patient files.</p>
             </div>
          </div>
          <button class="modal-close">×</button>
        </div>
        <div class="modal-body" style="background: #fdfdfd;">
          <!-- Header Configuration -->
          <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem; margin-bottom: 2rem; padding: 1.5rem; background: white; border: 1px solid var(--border-color); border-radius: 12px; box-shadow: var(--shadow-sm);">
            <div class="form-group" style="margin-bottom: 0;">
              <label class="form-label" style="font-size: 0.7rem; color: var(--primary); font-weight: 700;">DOCUMENT TITLE</label>
              <input type="text" class="form-control" style="font-weight: 600;" value="Medical Condition Summary - Michael Brown">
              <input type="hidden" name="record_type" value="formal_report">
            </div>
            <div class="form-group" style="margin-bottom: 0;">
              <label class="form-label" style="font-size: 0.7rem; color: var(--primary); font-weight: 700;">REPORT TYPE</label>
              <select class="form-control" style="font-weight: 600;">
                <option>Comprehensive Summary</option>
                <option>Referral Report</option>
                <option>Insurance Declaration</option>
                <option>Travel Clearance</option>
              </select>
            </div>
          </div>

          <!-- Section Selection & Entry -->
          <div style="display: flex; flex-direction: column; gap: 1rem;">
            
            <!-- Subjective Section -->
            <div style="background: white; border: 1px solid var(--border-color); border-radius: 8px; overflow: hidden;">
              <div style="background: #f8fafc; padding: 0.75rem 1rem; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border-color);">
                <span style="font-weight: 700; font-size: 0.8rem; display: flex; align-items: center; gap: 0.5rem;"><span>💬</span> SUBJECTIVE HISTORY</span>
                <label style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.75rem;"><input type="checkbox" checked> Include in Report</label>
              </div>
              <div style="padding: 1rem;">
                <textarea class="form-control" rows="2" placeholder="Describe the complaints and history..."></textarea>
              </div>
            </div>

            <!-- Objective Section -->
            <div style="background: white; border: 1px solid var(--border-color); border-radius: 8px; overflow: hidden;">
              <div style="background: #f8fafc; padding: 0.75rem 1rem; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border-color);">
                <span style="font-weight: 700; font-size: 0.8rem; display: flex; align-items: center; gap: 0.5rem;"><span>👁️</span> CLINICAL OBSERVATIONS</span>
                <label style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.75rem;"><input type="checkbox" checked> Include in Report</label>
              </div>
              <div style="padding: 1rem;">
                <textarea class="form-control" rows="2" placeholder="Record physical findings, vitals, exam details..."></textarea>
              </div>
            </div>

            <!-- Assessment / Diagnosis -->
            <div style="background: white; border: 1px solid var(--border-color); border-radius: 8px; overflow: hidden;">
              <div style="background: #f8fafc; padding: 0.75rem 1rem; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border-color);">
                <span style="font-weight: 700; font-size: 0.8rem; display: flex; align-items: center; gap: 0.5rem;"><span>💡</span> FINAL ASSESSMENT</span>
                <label style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.75rem;"><input type="checkbox" checked> Include in Report</label>
              </div>
              <div style="padding: 1rem;">
                <input type="text" class="form-control" placeholder="Confirmed Diagnosis / ICD-10 Code">
              </div>
            </div>

            <!-- Narrative / Conclusion -->
            <div style="background: white; border: 1px solid var(--border-color); border-radius: 8px; overflow: hidden;">
              <div style="background: #f8fafc; padding: 0.75rem 1rem; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border-color);">
                <span style="font-weight: 700; font-size: 0.8rem; display: flex; align-items: center; gap: 0.5rem;"><span>✍️</span> FORMAL NARRATIVE & CONCLUSION</span>
                <label style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.75rem;"><input type="checkbox" checked> Include in Report</label>
              </div>
              <div style="padding: 1rem;">
                <textarea class="form-control" rows="4" placeholder="Enter the final professional conclusion, recommendations, or restrictions..."></textarea>
              </div>
            </div>

          </div>
        </div>
        <div class="modal-footer" style="padding: 1.5rem; background: #f8fafc; border-top: 1px solid var(--border-color);">
          <div style="flex-grow: 1; display: flex; align-items: center; gap: 1rem;">
             <button class="btn btn-secondary btn-sm" style="background: white;">⚡ Pull Latest Note</button>
             <span class="text-xs text-muted">Last pulled: Never</span>
          </div>
          <button class="btn btn-secondary modal-close">Discard</button>
          <button
            class="btn btn-primary"
            onclick="
              App.UI.showToast('Generating PDF & Registering Report...');
              App.UI.closeAllModals();
            "
            style="padding: 0.75rem 2rem; font-weight: 700; box-shadow: 0 4px 6px -1px rgba(59, 130, 246, 0.5);"
          >
            �️ Generate & Save Report
          </button>
        </div>
      </div>
    </div>

    <script src="../assets/js/app.js"></script>
  </body>
</html>

