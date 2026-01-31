<!doctype html>
<html lang="en">

<head>
     <meta charset="UTF-8" />
     <meta name="viewport" content="width=device-width, initial-scale=1.0" />
     <title>Demo: Slide-Over Booking - Clinic Portal</title>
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
               /* Initially hidden */
               transition: opacity 0.3s ease;
          }

          .booking-sidebar-overlay.active {
               display: block;
          }

          .booking-panel {
               position: fixed;
               top: 0;
               right: -450px;
               /* Hidden start state */
               width: 450px;
               height: 100%;
               background: white;
               box-shadow: -10px 0 30px rgba(0, 0, 0, 0.1);
               z-index: 1001;
               transition: right 0.4s cubic-bezier(0.16, 1, 0.3, 1);
               display: flex;
               flex-direction: column;
               padding-bottom: 2rem;
          }

          .booking-panel.active {
               right: 0;
          }

          .panel-header {
               padding: 1.5rem;
               background: var(--primary);
               color: white;
               display: flex;
               justify-content: space-between;
               align-items: center;
          }

          .panel-body {
               padding: 1.5rem;
               overflow-y: auto;
               flex: 1;
          }

          .panel-footer {
               padding: 1.5rem;
               border-top: 1px solid var(--border-color);
               background: #f8fafc;
          }

          /* Form Enhancement */
          .fast-form-group {
               margin-bottom: 1.5rem;
          }

          .fast-label {
               display: block;
               font-size: 0.75rem;
               font-weight: 700;
               color: var(--text-muted);
               text-transform: uppercase;
               margin-bottom: 0.5rem;
               letter-spacing: 0.5px;
          }

          .doctor-selection {
               display: grid;
               grid-template-columns: repeat(3, 1fr);
               gap: 0.75rem;
          }

          .doctor-chip {
               border: 2px solid #f1f5f9;
               border-radius: 12px;
               padding: 0.75rem;
               text-align: center;
               cursor: pointer;
               transition: all 0.2s;
          }

          .doctor-chip:hover {
               border-color: var(--primary-light);
               background: var(--primary-light);
          }

          .doctor-chip.selected {
               border-color: var(--primary);
               background: #eff6ff;
          }

          .doctor-chip img {
               width: 40px;
               height: 40px;
               border-radius: 50%;
               margin-bottom: 0.5rem;
          }

          .time-grid {
               display: grid;
               grid-template-columns: repeat(4, 1fr);
               gap: 0.5rem;
          }

          .time-slot {
               padding: 0.5rem;
               text-align: center;
               border: 1px solid var(--border-color);
               border-radius: 6px;
               font-size: 0.875rem;
               cursor: pointer;
          }

          .time-slot:hover {
               background: #f8fafc;
          }

          .time-slot.selected {
               background: var(--primary);
               color: white;
               border-color: var(--primary);
          }

          .time-slot.taken {
               background: #f1f5f9;
               color: #cbd5e1;
               cursor: not-allowed;
               text-decoration: line-through;
          }

          /* Mock Dashboard Styles */
          .mock-dash {
               padding: 2rem;
               opacity: 0.5;
               /* Fade out dashboard to focus on panel */
               pointer-events: none;
          }
     </style>
</head>

<body style="background: #f1f5f9; overflow: hidden">
     <!-- BACK BUTTON FOR USER -->
     <a href="dashboard-unified.php"
          style="position:fixed; top:20px; left:20px; z-index:2000; background:white; padding:10px 20px; border-radius:50px; box-shadow:0 4px 6px rgba(0,0,0,0.1); text-decoration:none; color:var(--text-main); font-weight:600">←
          Back to Real Dashboard</a>

     <!-- THE DASHBOARD (Blurred behind panel) -->
     <div class="mock-dash">
          <h1 style="margin-bottom: 1rem">Reception Dashboard</h1>
          <div style="display: grid; grid-template-columns: 1fr 1.5fr; gap: 2rem">
               <div class="card" style="height: 400px">Queue List Mockup</div>
               <div class="card" style="height: 400px">Statistics Mockup</div>
          </div>
     </div>

     <!-- TRIGGER BUTTON (Visible for demo) -->
     <div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%)">
          <button onclick="togglePanel(true)" class="btn btn-primary btn-lg"
               style="padding: 1.5rem 3rem; font-size: 1.5rem; box-shadow: 0 10px 40px rgba(59, 130, 246, 0.4)">
               📞 Incoming Call! Click to Book
          </button>
     </div>

     <!-- THE SLIDE-OVER OVERLAY -->
     <div id="panelOverlay" class="booking-sidebar-overlay" onclick="togglePanel(false)"></div>

     <!-- THE SLIDE-OVER PANEL -->
     <div id="bookingPanel" class="booking-panel">
          <div class="panel-header">
               <div>
                    <h2 style="margin: 0; font-size: 1.25rem">Quick Appointment</h2>
                    <p style="margin: 0; opacity: 0.8; font-size: 0.8rem">New Incoming Booking</p>
               </div>
               <button onclick="togglePanel(false)"
                    style="background: none; border: none; color: white; cursor: pointer; font-size: 1.5rem">✕</button>
          </div>

          <div class="panel-body">
               <!-- STEP 1: IDENTIFY -->
               <div class="fast-form-group">
                    <label class="fast-label">1. Patient Information</label>
                    <div style="display: flex; gap: 0.5rem; margin-bottom: 0.75rem">
                         <input type="tel" class="form-control" placeholder="Phone Number (e.g. 05...)" style="flex: 1"
                              value="0556781234">
                         <button class="btn btn-secondary" style="padding: 0 1rem">🔍</button>
                    </div>
                    <div
                         style="background: #f0fdf4; border: 1px solid #bbf7d0; padding: 0.75rem; border-radius: 8px; display: flex; align-items: center; gap: 0.75rem">
                         <div
                              style="width: 32px; height: 32px; background: #22c55e; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.8rem">
                              ✓</div>
                         <div>
                              <div style="font-weight: 700; font-size: 0.9rem">Known Patient: Ahmed Al-Fahad</div>
                              <div style="font-size: 0.75rem; color: #166534">Last visit: 3 months ago</div>
                         </div>
                    </div>
               </div>

               <!-- STEP 2: DOCTOR -->
               <div class="fast-form-group">
                    <label class="fast-label">2. Select Doctor</label>
                    <div class="doctor-selection">
                         <div class="doctor-chip selected">
                              <div
                                   style="background: #e2e8f0; height: 40px; width: 40px; border-radius: 50%; margin: 0 auto 0.5rem; display: flex; align-items: center; justify-content: center">
                                   👨‍⚕️</div>
                              <div style="font-size: 0.75rem; font-weight: 600">Dr. Wilson</div>
                         </div>
                         <div class="doctor-chip">
                              <div
                                   style="background: #e2e8f0; height: 40px; width: 40px; border-radius: 50%; margin: 0 auto 0.5rem; display: flex; align-items: center; justify-content: center">
                                   👩‍⚕️</div>
                              <div style="font-size: 0.75rem; font-weight: 600">Dr. Brooks</div>
                         </div>
                         <div class="doctor-chip">
                              <div
                                   style="background: #e2e8f0; height: 40px; width: 40px; border-radius: 50%; margin: 0 auto 0.5rem; display: flex; align-items: center; justify-content: center">
                                   👨‍⚕️</div>
                              <div style="font-size: 0.75rem; font-weight: 600">Dr. Chen</div>
                         </div>
                    </div>
               </div>

               <!-- STEP 3: DATE & TIME -->
               <div class="fast-form-group">
                    <label class="fast-label">3. Select Time (Today, Jan 26)</label>
                    <div class="time-grid">
                         <div class="time-slot taken">09:00</div>
                         <div class="time-slot taken">09:30</div>
                         <div class="time-slot">10:00</div>
                         <div class="time-slot selected">10:30</div>
                         <div class="time-slot">11:00</div>
                         <div class="time-slot taken">11:30</div>
                         <div class="time-slot">12:00</div>
                         <div class="time-slot">12:30</div>
                    </div>
               </div>

               <!-- STEP 4: TYPE -->
               <div class="fast-form-group">
                    <label class="fast-label">4. Visit Type</label>
                    <div style="display: flex; gap: 0.5rem">
                         <button class="btn btn-secondary btn-sm"
                              style="flex: 1; background: #eff6ff; color: #2563eb; border-color: #bfdbfe">Consultancy</button>
                         <button class="btn btn-secondary btn-sm" style="flex: 1">Check-up</button>
                         <button class="btn btn-secondary btn-sm" style="flex: 1">Follow-up</button>
                    </div>
               </div>
          </div>

          <div class="panel-footer">
               <button onclick="saveBooking()" class="btn btn-primary w-full"
                    style="padding: 1rem; font-size: 1.1rem; font-weight: 700">
                    Confirm Booking 🚀
               </button>
          </div>
     </div>

     <script>
          function togglePanel(show) {
               const panel = document.getElementById('bookingPanel');
               const overlay = document.getElementById('panelOverlay');
               if (show) {
                    overlay.style.display = 'block';
                    setTimeout(() => {
                         overlay.classList.add('active');
                         panel.classList.add('active');
                    }, 10);
               } else {
                    panel.classList.remove('active');
                    overlay.classList.remove('active');
                    setTimeout(() => {
                         overlay.style.display = 'none';
                    }, 300);
               }
          }

          function saveBooking() {
               alert('Success! Appointment booked for Ahmed Al-Fahad at 10:30 AM.');
               togglePanel(false);
          }

          // Open by default for the demo
          setTimeout(() => togglePanel(true), 500);
     </script>
</body>

</html>