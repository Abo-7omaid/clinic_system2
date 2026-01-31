<!doctype html>
<html lang="en">

<head>
     <meta charset="UTF-8" />
     <meta name="viewport" content="width=device-width, initial-scale=1.0" />
     <title>Booking - Clinic Portal</title>
     <link rel="stylesheet" href="../assets/css/styles.css" />
     <style>
          .booking-container {
               max-width: 900px;
               margin: 2rem auto;
          }

          .booking-card {
               background: white;
               border-radius: 20px;
               box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
               overflow: hidden;
               display: grid;
               grid-template-columns: 1.2fr 1fr;
          }

          /* Left Section: Form */
          .form-section {
               padding: 2.5rem;
               background: white;
          }

          /* Right Section: Summary/Design */
          .visual-section {
               background: linear-gradient(135deg, var(--primary) 0%, #1e40af 100%);
               padding: 2.5rem;
               color: white;
               display: flex;
               flex-direction: column;
               justify-content: center;
               position: relative;
          }

          .visual-section::before {
               content: "📅";
               position: absolute;
               top: -20px;
               right: -20px;
               font-size: 10rem;
               opacity: 0.1;
          }

          .form-title {
               font-size: 1.5rem;
               font-weight: 800;
               color: var(--text-main);
               margin-bottom: 0.5rem;
          }

          .form-subtitle {
               color: var(--text-muted);
               font-size: 0.875rem;
               margin-bottom: 2rem;
          }

          .input-group {
               margin-bottom: 1.5rem;
          }

          .input-label {
               font-size: 0.75rem;
               font-weight: 700;
               text-transform: uppercase;
               color: var(--text-secondary);
               margin-bottom: 0.5rem;
               display: block;
               letter-spacing: 0.5px;
          }

          .modern-input {
               width: 100%;
               padding: 0.8rem 1rem;
               border: 2px solid #f1f5f9;
               border-radius: 12px;
               font-size: 1rem;
               transition: all 0.2s;
               background: #f8fafc;
          }

          .modern-input:focus {
               border-color: var(--primary);
               background: white;
               outline: none;
               box-shadow: 0 4px 12px rgba(59, 130, 246, 0.1);
          }

          .status-pill {
               display: inline-flex;
               align-items: center;
               padding: 0.25rem 0.75rem;
               border-radius: 50px;
               font-size: 0.75rem;
               font-weight: 700;
               margin-top: 0.5rem;
          }

          .status-pill.new {
               background: #fee2e2;
               color: #dc2626;
          }

          .status-pill.existing {
               background: #dcfce7;
               color: #16a34a;
          }

          .summary-item {
               margin-bottom: 1.5rem;
               border-bottom: 1px solid rgba(255, 255, 255, 0.1);
               padding-bottom: 1rem;
          }

          .summary-label {
               font-size: 0.75rem;
               opacity: 0.7;
               text-transform: uppercase;
          }

          .summary-value {
               font-size: 1.25rem;
               font-weight: 700;
          }

          .btn-book {
               background: white;
               color: var(--primary);
               border: none;
               padding: 1rem;
               border-radius: 12px;
               font-weight: 800;
               font-size: 1.1rem;
               width: 100%;
               cursor: pointer;
               transition: transform 0.2s;
               margin-top: 1rem;
          }

          .btn-book:hover {
               transform: translateY(-2px);
               box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
          }

          /* New Patient Fields (Animated) */
          #new-patient-fields {
               overflow: hidden;
               transition: max-height 0.4s ease-out;
               max-height: 0;
          }

          #new-patient-fields.visible {
               max-height: 300px;
          }
     </style>
</head>

<body style="background: #f1f5f9; padding: 1rem">

     <div class="booking-container">
          <div style="margin-bottom: 1.5rem">
               <a href="dashboard-unified.php"
                    style="text-decoration: none; color: var(--text-secondary); font-weight: 600">← Back to
                    Dashboard</a>
          </div>

          <div class="booking-card">
               <!-- FORM SECTION -->
               <div class="form-section">
                    <h1 class="form-title">Book Appointment</h1>
                    <p class="form-subtitle">Search or add patient details below.</p>

                    <!-- 1. Phone Search -->
                    <div class="input-group">
                         <label class="input-label">Phone Number</label>
                         <input type="tel" id="phoneInput" class="modern-input" placeholder="05xxxxxxxx"
                              oninput="handlePhoneSearch(this.value)">
                         <div id="patientStatus"></div>
                    </div>

                    <!-- 2. Animated New Patient Fields -->
                    <div id="new-patient-fields">
                         <div class="input-group">
                              <label class="input-label">Patient Full Name</label>
                              <input type="text" id="nameInput" class="modern-input" placeholder="Enter Full Name">
                         </div>
                    </div>

                    <!-- 3. Date Selection -->
                    <div class="input-group">
                         <label class="input-label">Appointment Date</label>
                         <input type="date" id="dateInput" class="modern-input" value="2026-01-27"
                              onchange="updateSummary('date', this.value)">
                    </div>

                    <!-- 4. Visit Type -->
                    <div class="input-group">
                         <label class="input-label">Type of Visit</label>
                         <select class="modern-input" id="typeInput" onchange="updateSummary('type', this.value)">
                              <option value="Consultation">General Consultation</option>
                              <option value="Check-up">Routine Check-up</option>
                              <option value="Follow-up">Follow-up</option>
                              <option value="Emergency">Emergency</option>
                         </select>
                    </div>
               </div>

               <!-- VISUAL SUMMARY SECTION -->
               <div class="visual-section">
                    <h2 style="margin-bottom: 2rem; font-weight: 800">Booking Summary</h2>

                    <div class="summary-item">
                         <div class="summary-label">Patient</div>
                         <div class="summary-value" id="summary-name">Unknown</div>
                    </div>

                    <div class="summary-item">
                         <div class="summary-label">Appointment Date</div>
                         <div class="summary-value" id="summary-date">Jan 27, 2026</div>
                    </div>

                    <div class="summary-item">
                         <div class="summary-label">Visit Type</div>
                         <div class="summary-value" id="summary-type">Consultation</div>
                    </div>

                    <div style="margin-top: auto">
                         <button class="btn-book" onclick="submitBooking()">CONFIRM BOOKING</button>
                         <p style="text-align: center; font-size: 0.75rem; margin-top: 1rem; opacity: 0.6">Only one
                              doctor available (Default)</p>
                    </div>
               </div>
          </div>
     </div>

     <script>
          const existingPatients = {
               "0500000000": "Ahmed Al-Mansoori",
               "0555555555": "Sarah Williams"
          };

          function handlePhoneSearch(val) {
               const nameField = document.getElementById('new-patient-fields');
               const statusDiv = document.getElementById('patientStatus');
               const summaryName = document.getElementById('summary-name');

               if (val.length >= 10) {
                    if (existingPatients[val]) {
                         // Found existing
                         statusDiv.innerHTML = '<span class="status-pill existing">✓ Existing Patient Match</span>';
                         nameField.classList.remove('visible');
                         summaryName.innerText = existingPatients[val];
                    } else {
                         // New Patient
                         statusDiv.innerHTML = '<span class="status-pill new">! New Patient - Please enter name</span>';
                         nameField.classList.add('visible');
                         summaryName.innerText = "New Patient";
                         document.getElementById('nameInput').oninput = function () {
                              summaryName.innerText = this.value || "New Patient";
                         }
                    }
               } else {
                    statusDiv.innerHTML = '';
                    nameField.classList.remove('visible');
                    summaryName.innerText = "Unknown";
               }
          }

          function updateSummary(id, val) {
               if (id === 'date') {
                    const date = new Date(val);
                    document.getElementById('summary-date').innerText = date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
               } else {
                    document.getElementById('summary-' + id).innerText = val;
               }
          }

          function submitBooking() {
               const phone = document.getElementById('phoneInput').value;
               const name = existingPatients[phone] || document.getElementById('nameInput').value;

               if (!phone || (phone.length < 10)) return alert("Please enter a valid phone number.");
               if (!name) return alert("Please enter the patient's name.");

               alert("Booking Successful!\nPatient: " + name + "\nDate: " + document.getElementById('summary-date').innerText);
               window.location.href = 'dashboard-unified.php';
          }
     </script>
</body>

</html>