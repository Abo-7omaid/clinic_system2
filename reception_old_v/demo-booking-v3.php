<!doctype html>
<html lang="en">

<head>
     <meta charset="UTF-8" />
     <meta name="viewport" content="width=device-width, initial-scale=1.0" />
     <title>Slide-Over Booking v3 - Clinic Portal</title>
     <link rel="stylesheet" href="../assets/css/styles.css" />
     <style>
          /* --- SLIDE-OVER PANEL STYLES --- */
          .booking-sidebar-overlay {
               position: fixed;
               top: 0;
               right: 0;
               width: 100%;
               height: 100%;
               background: rgba(0, 0, 0, 0.4);
               backdrop-filter: blur(4px);
               z-index: 1000;
               display: none;
               transition: opacity 0.3s ease;
          }

          .booking-sidebar-overlay.active {
               display: block;
          }

          .booking-panel {
               position: fixed;
               top: 0;
               right: -500px;
               width: 500px;
               height: 100%;
               background: white;
               box-shadow: -10px 0 30px rgba(0, 0, 0, 0.1);
               z-index: 1001;
               transition: right 0.4s cubic-bezier(0.16, 1, 0.3, 1);
               display: flex;
               flex-direction: column;
          }

          .booking-panel.active {
               right: 0;
          }

          .panel-header {
               padding: 1.25rem 1.5rem;
               background: #1e293b;
               color: white;
               display: flex;
               justify-content: space-between;
               align-items: center;
               position: relative;
          }

          /* --- SMALL TOP ERROR MESSAGE --- */
          .top-error-indicator {
               position: absolute;
               top: -40px;
               left: 1.5rem;
               right: 1.5rem;
               background: #ef4444;
               color: white;
               padding: 0.5rem 1rem;
               border-radius: 6px;
               font-size: 0.75rem;
               font-weight: 600;
               transition: top 0.3s ease;
               z-index: 1002;
               display: flex;
               align-items: center;
               gap: 0.5rem;
               box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
          }

          .top-error-indicator.visible {
               top: 10px;
          }

          .panel-body {
               padding: 1.5rem;
               overflow-y: auto;
               flex: 1;
          }

          .panel-footer {
               padding: 1.25rem 1.5rem;
               border-top: 1px solid var(--border-color);
               background: #f8fafc;
               display: flex;
               gap: 1rem;
          }

          /* --- FORM STYLES --- */
          .form-section-label {
               font-size: 0.7rem;
               font-weight: 800;
               color: var(--text-muted);
               text-transform: uppercase;
               letter-spacing: 1px;
               margin-bottom: 1rem;
               display: block;
               border-bottom: 1px solid #f1f5f9;
               padding-bottom: 0.5rem;
          }

          .input-group {
               margin-bottom: 1.25rem;
          }

          .field-label {
               font-size: 0.85rem;
               font-weight: 600;
               margin-bottom: 0.4rem;
               display: block;
               color: var(--text-main);
          }

          /* --- INPUT LIGHTING STATES --- */
          .input-wrapper {
               position: relative;
               width: 100%;
          }

          .modern-input.found {
               border-color: #10b981 !important;
               background: #f0fdf4 !important;
               box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1) !important;
          }

          .modern-input.is-new {
               border-color: #f59e0b !important;
               background: #fffbeb !important;
               box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.1) !important;
          }

          .input-icon-status {
               position: absolute;
               right: 1rem;
               top: 50%;
               transform: translateY(-50%);
               font-size: 0.9rem;
               display: none;
               pointer-events: none;
          }

          .modern-input.found+.input-icon-status {
               display: block;
               color: #10b981;
          }

          .modern-input {
               width: 100%;
               padding: 0.75rem 1rem;
               border: 2px solid #e2e8f0;
               border-radius: 10px;
               font-size: 0.95rem;
               transition: all 0.2s;
          }

          .modern-input:focus {
               outline: none;
               border-color: var(--primary);
               box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
          }

          /* --- DATE SCHEDULE GRID --- */
          .date-schedule-grid {
               display: grid;
               grid-template-columns: repeat(7, 1fr);
               gap: 0.5rem;
               margin-bottom: 1.5rem;
          }

          .date-box {
               aspect-ratio: 1;
               display: flex;
               flex-direction: column;
               align-items: center;
               justify-content: center;
               border-radius: 8px;
               font-size: 0.8rem;
               font-weight: 700;
               cursor: pointer;
               transition: all 0.2s;
               border: 2px solid transparent;
          }

          .date-box .day-name {
               font-size: 0.6rem;
               opacity: 0.7;
               text-transform: uppercase;
          }

          .date-box.available {
               background: #f0fdf4;
               color: #166534;
               border-color: #bbf7d0;
          }

          .date-box.available:hover {
               background: #dcfce7;
               transform: translateY(-2px);
          }

          .date-box.unavailable {
               background: #fef2f2;
               color: #991b1b;
               border-color: #fecaca;
               cursor: not-allowed;
               opacity: 0.6;
          }

          .date-box.selected {
               background: #1e40af !important;
               color: white !important;
               border-color: #1e40af !important;
               box-shadow: 0 4px 10px rgba(30, 64, 175, 0.3);
          }

          /* --- STATUS INDICATORS --- */
          .status-indicator {
               display: none !important;
          }

          /* Hidden as per request */

          .status-found {
               background: #f0fdf4;
               color: #166534;
               border: 1px solid #bbf7d0;
          }

          .status-new {
               background: #fffbeb;
               color: #92400e;
               border: 1px solid #fde68a;
          }

          /* --- SUMMARY CARD --- */
          .summary-card-overlay {
               position: absolute;
               inset: 0;
               background: rgba(255, 255, 255, 0.95);
               z-index: 1050;
               display: none;
               padding: 2rem;
               flex-direction: column;
               justify-content: center;
          }

          .summary-card {
               background: white;
               border-radius: 16px;
               padding: 2rem;
               box-shadow: 0 20px 50px rgba(0, 0, 0, 0.1);
               border: 1px solid #e2e8f0;
          }

          .summary-card h3 {
               margin: 0 0 1.5rem 0;
               font-size: 1.25rem;
               color: #1e293b;
               border-bottom: 2px solid #f1f5f9;
               padding-bottom: 0.75rem;
          }

          .summary-detail {
               margin-bottom: 1rem;
               display: flex;
               justify-content: space-between;
          }

          .summary-detail span:first-child {
               color: var(--text-muted);
               font-size: 0.875rem;
          }

          .summary-detail span:last-child {
               font-weight: 700;
               color: var(--text-main);
          }

          .btn-cancel {
               flex: 1;
               padding: 0.8rem;
               background: #f1f5f9;
               color: #475569;
               border: none;
               border-radius: 10px;
               font-weight: 600;
               cursor: pointer;
               transition: background 0.2s;
          }

          .btn-cancel:hover {
               background: #e2e8f0;
          }

          .btn-confirm {
               flex: 2;
               padding: 0.8rem;
               background: var(--primary);
               color: white;
               border: none;
               border-radius: 10px;
               font-weight: 700;
               cursor: pointer;
               transition: all 0.2s;
          }

          .btn-confirm:hover {
               background: #1d4ed8;
               transform: translateY(-1px);
          }

          /* Mock UI */
          .mock-bg {
               padding: 2rem;
               filter: blur(2px);
               pointer-events: none;
          }
     </style>
</head>

<body style="background: #f1f5f9; overflow: hidden">

     <div class="mock-bg">
          <h1>Dashboard Control Center</h1>
          <div style="background: white; height: 500px; border-radius: 12px"></div>
     </div>

     <!-- TRIGGER BUTTON FOR DEMO -->
     <div style="position: fixed; top: 20px; left: 20px; z-index: 2000">
          <button onclick="togglePanel(true)" class="btn btn-primary">Open Booking Panel</button>
     </div>

     <!-- OVERLAY -->
     <div id="overlay" class="booking-sidebar-overlay" onclick="togglePanel(false)"></div>

     <!-- PANEL -->
     <div id="panel" class="booking-panel">
          <!-- TOP ERROR INDICATOR -->
          <div id="topError" class="top-error-indicator">
               <span>⚠️</span> <span id="errorText">Please fill all required fields</span>
          </div>

          <div class="panel-header">
               <div>
                    <h2 style="margin:0; font-size: 1.1rem">New Appointment Booking</h2>
                    <p style="margin:0; font-size: 0.75rem; opacity: 0.7">Only One Doctor Available</p>
               </div>
               <button onclick="togglePanel(false)"
                    style="background:none; border:none; color:white; cursor:pointer; font-size:1.2rem">✕</button>
          </div>

          <div class="panel-body">
               <span class="form-section-label">1. Patient Identification</span>

               <!-- Identification Block -->
               <div style="display: flex; gap: 0.75rem; margin-bottom: 1rem;">
                    <div style="flex: 1.5;">
                         <label class="field-label">Full Name</label>
                         <div class="input-wrapper">
                              <input type="text" id="ptName" class="modern-input" placeholder="Full Name"
                                   oninput="unifiedSearch()">
                              <span class="input-icon-status">✅</span>
                         </div>
                    </div>
                    <div style="flex: 1;">
                         <label class="field-label">Phone Number</label>
                         <div class="input-wrapper">
                              <input type="tel" id="ptPhone" class="modern-input" placeholder="05..."
                                   oninput="unifiedSearch()">
                              <span class="input-icon-status">✅</span>
                         </div>
                    </div>
               </div>

               <span class="form-section-label" style="margin-top: 1.5rem">2. Schedule Selection</span>
               <label class="field-label">Available Dates (Next 7 Days)</label>
               <div class="date-schedule-grid" id="dateGrid">
                    <!-- Dates will be generated by JS -->
               </div>

               <span class="form-section-label" style="margin-top: 1rem">3. Booking Details</span>
               <div class="input-group">
                    <label class="field-label">Visit Type</label>
                    <select id="visitType" class="modern-input">
                         <option value="">Select Visit Type...</option>
                         <option value="General Consultation">General Consultation</option>
                         <option value="Follow-up">Follow-up</option>
                         <option value="Emergency Delivery">Emergency Delivery</option>
                         <option value="Result Review">Result Review</option>
                    </select>
               </div>

               <div class="input-group" style="margin-bottom: 0;">
                    <label class="field-label">Note (Optional)</label>
                    <textarea id="bookingNote" class="modern-input" style="height: 60px"
                         placeholder="Note for the doctor..."></textarea>
               </div>
          </div>

          <!-- SUMMARY CARD OVERLAY -->
          <div id="summaryOverlay" class="summary-card-overlay">
               <div class="summary-card">
                    <h3>Confirm Details</h3>
                    <div class="summary-detail"><span>Patient</span> <span id="sumName">--</span></div>
                    <div class="summary-detail"><span>Phone</span> <span id="sumPhone">--</span></div>
                    <div class="summary-detail"><span>Date</span> <span id="sumDate">--</span></div>
                    <div class="summary-detail"><span>Type</span> <span id="sumType">--</span></div>

                    <div style="display: flex; gap: 1rem; margin-top: 2rem">
                         <button class="btn-cancel" onclick="closeSummary()">Edit</button>
                         <button class="btn-confirm" onclick="finalProcess()">Confirm Booking</button>
                    </div>
               </div>
          </div>

          <div class="panel-footer">
               <button class="btn-cancel" onclick="togglePanel(false)">Cancel</button>
               <button class="btn-confirm" onclick="showSummary()">Book Appointment</button>
          </div>
     </div>

     <script>
          const dummyDb = [
               { id: 1, name: "Ahmed Al-Fahad", phone: "0501234567" },
               { id: 2, name: "Sarah Bin Salem", phone: "0559876543" }
          ];

          let selectedDate = null;

          function togglePanel(visible) {
               const panel = document.getElementById('panel');
               const overlay = document.getElementById('overlay');
               if (visible) {
                    overlay.style.display = 'block';
                    generateDates();
                    setTimeout(() => { panel.classList.add('active'); overlay.classList.add('active'); }, 10);
               } else {
                    panel.classList.remove('active');
                    overlay.classList.remove('active');
                    setTimeout(() => overlay.style.display = 'none', 400);
                    closeSummary();
                    hideError();
               }
          }

          function generateDates() {
               const grid = document.getElementById('dateGrid');
               grid.innerHTML = '';
               const days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
               const today = new Date();

               for (let i = 0; i < 7; i++) {
                    const date = new Date();
                    date.setDate(today.getDate() + i);

                    const isAvailable = (i !== 2 && i !== 5); // Mock: Tue and Fri unavailable
                    const dayName = days[date.getDay()];
                    const dateNum = date.getDate();

                    const box = document.createElement('div');
                    box.className = `date-box ${isAvailable ? 'available' : 'unavailable'}`;
                    box.innerHTML = `<span class="day-name">${dayName}</span> <span>${dateNum}</span>`;

                    if (isAvailable) {
                         box.onclick = () => selectDate(date.toDateString(), box);
                    }
                    grid.appendChild(box);
               }
          }

          function selectDate(dateStr, element) {
               document.querySelectorAll('.date-box').forEach(b => b.classList.remove('selected'));
               element.classList.add('selected');
               selectedDate = dateStr;
               hideError();
          }

          function unifiedSearch() {
               const nameEl = document.getElementById('ptName');
               const phoneEl = document.getElementById('ptPhone');
               const nameQ = nameEl.value.toLowerCase();
               const phoneQ = phoneEl.value;

               // Reset lighting states
               [nameEl, phoneEl].forEach(el => el.classList.remove('found', 'is-new'));

               if (nameQ.length < 3 && phoneQ.length < 3) return;

               const match = dummyDb.find(p => {
                    const nameMatch = nameQ.length >= 3 && p.name.toLowerCase().includes(nameQ);
                    const phoneMatch = phoneQ.length >= 3 && p.phone.includes(phoneQ);
                    return nameMatch || phoneMatch;
               });

               if (match) {
                    [nameEl, phoneEl].forEach(el => el.classList.add('found'));
                    // AUTO-FILL
                    if (nameQ.length >= 3 && phoneQ.length < 3) phoneEl.value = match.phone;
                    if (phoneQ.length >= 3 && nameQ.length < 3) nameEl.value = match.name;
               } else {
                    [nameEl, phoneEl].forEach(el => el.classList.add('is-new'));
               }
          }

          function showError(msg) {
               const err = document.getElementById('topError');
               document.getElementById('errorText').innerText = msg;
               err.classList.add('visible');
               setTimeout(hideError, 4000);
          }

          function hideError() {
               document.getElementById('topError').classList.remove('visible');
          }

          function showSummary() {
               const name = document.getElementById('ptName').value;
               const phone = document.getElementById('ptPhone').value;
               const type = document.getElementById('visitType').value;

               if (!name || !phone || !selectedDate || !type) {
                    showError("Missing information! Please complete the form.");
                    return;
               }

               document.getElementById('sumName').innerText = name;
               document.getElementById('sumPhone').innerText = phone;
               document.getElementById('sumDate').innerText = selectedDate;
               document.getElementById('sumType').innerText = type;

               document.getElementById('summaryOverlay').style.display = 'flex';
          }

          function closeSummary() {
               document.getElementById('summaryOverlay').style.display = 'none';
          }

          function finalProcess() {
               alert('Booking Confirmed Successfully! Clinic Database Updated.');
               togglePanel(false);
          }
     </script>
</body>

</html>