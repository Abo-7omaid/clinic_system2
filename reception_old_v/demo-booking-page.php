<!doctype html>
<html lang="en">

<head>
     <meta charset="UTF-8" />
     <meta name="viewport" content="width=device-width, initial-scale=1.0" />
     <title>Demo: Dedicated Booking Calendar - Clinic Portal</title>
     <link rel="stylesheet" href="../assets/css/styles.css" />
     <style>
          .booking-layout {
               display: grid;
               grid-template-columns: 380px 1fr;
               height: calc(100vh - 100px);
               gap: 1.5rem;
          }

          /* Sidebar Form */
          .booking-form-card {
               background: white;
               border-radius: 16px;
               padding: 1.5rem;
               box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
               display: flex;
               flex-direction: column;
               height: 100%;
          }

          /* Calendar Grid */
          .calendar-container {
               background: white;
               border-radius: 16px;
               box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
               display: flex;
               flex-direction: column;
               overflow: hidden;
          }

          .calendar-header {
               padding: 1rem 1.5rem;
               border-bottom: 1px solid var(--border-color);
               display: flex;
               justify-content: space-between;
               align-items: center;
          }

          .calendar-grid {
               flex: 1;
               display: grid;
               grid-template-columns: 80px repeat(3, 1fr);
               /* Time + 3 Doctors */
               overflow-y: auto;
          }

          .grid-label {
               padding: 1rem;
               background: #f8fafc;
               border-bottom: 1px solid var(--border-color);
               border-right: 1px solid var(--border-color);
               font-weight: 700;
               text-align: center;
               position: sticky;
               top: 0;
               z-index: 10;
          }

          .time-col {
               background: #f8fafc;
               border-right: 1px solid var(--border-color);
               font-size: 0.75rem;
               font-weight: 600;
               color: var(--text-muted);
               text-align: center;
               padding: 1rem 0.5rem;
          }

          .slot {
               height: 80px;
               border-right: 1px solid #f1f5f9;
               border-bottom: 1px solid #f1f5f9;
               position: relative;
               cursor: pointer;
               transition: background 0.2s;
          }

          .slot:hover {
               background: #f0f9ff;
          }

          .slot.booked {
               background: #f1f5f9;
               cursor: default;
          }

          /* Appointment Tags */
          .appointment-card {
               position: absolute;
               top: 5px;
               left: 5px;
               right: 5px;
               bottom: 5px;
               background: #dbeafe;
               border-left: 4px solid #2563eb;
               border-radius: 6px;
               padding: 0.5rem;
               font-size: 0.75rem;
               box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
          }

          .appointment-card.consult {
               background: #dcfce7;
               border-color: #16a34a;
          }

          .appointment-card.urgent {
               background: #fee2e2;
               border-color: #dc2626;
          }

          /* Form Steps */
          .step-badge {
               width: 24px;
               height: 24px;
               background: #e2e8f0;
               color: #64748b;
               border-radius: 50%;
               display: flex;
               align-items: center;
               justify-content: center;
               font-size: 0.75rem;
               font-weight: 700;
               margin-right: 0.75rem;
          }

          .step-active .step-badge {
               background: var(--primary);
               color: white;
          }

          .form-section {
               margin-bottom: 2rem;
          }
     </style>
</head>

<body style="background: #f1f5f9; padding: 2rem">

     <!-- BACK BUTTON FOR USER -->
     <a href="dashboard-unified.php"
          style="position:fixed; top:20px; right:20px; z-index:2000; background:white; padding:10px 20px; border-radius:50px; box-shadow:0 4px 6px rgba(0,0,0,0.1); text-decoration:none; color:var(--text-main); font-weight:600">←
          Back to Dashboard</a>

     <header style="margin-bottom: 2rem">
          <h1 style="font-size: 1.75rem; font-weight: 800">Advanced Appointment Scheduling</h1>
          <p style="color: var(--text-muted)">Visual Capacity & Resource Management</p>
     </header>

     <div class="booking-layout">
          <!-- LEFT: THE FORM -->
          <div class="booking-form-card">
               <h2 style="font-size: 1.1rem; margin-bottom: 1.5rem; display: flex; align-items: center">
                    <span
                         style="background: var(--primary-light); color: var(--primary); padding: 5px 10px; border-radius: 8px; margin-right: 10px">📝</span>
                    New Booking
               </h2>

               <div class="form-section step-active">
                    <label style="display: flex; align-items: center; margin-bottom: 0.75rem; font-weight: 700">
                         <span class="step-badge">1</span> Search Patient
                    </label>
                    <div style="position: relative">
                         <input type="text" class="form-control" placeholder="Search name or 05x..."
                              style="padding-left: 2.5rem">
                         <span style="position: absolute; left: 1rem; top: 12px; opacity: 0.5">🔍</span>
                    </div>
               </div>

               <div class="form-section">
                    <label style="display: flex; align-items: center; margin-bottom: 0.75rem; font-weight: 700">
                         <span class="step-badge">2</span> Booking Details
                    </label>
                    <div class="form-group">
                         <label class="form-label">Visit Reason</label>
                         <select class="form-control">
                              <option>General Consultation</option>
                              <option>Routine Checkup</option>
                              <option>Vaccination</option>
                         </select>
                    </div>
                    <div class="form-group">
                         <label class="form-label">Note</label>
                         <textarea class="form-control" rows="2" placeholder="Additional notes..."></textarea>
                    </div>
               </div>

               <div
                    style="margin-top: auto; padding: 1.5rem; background: #f8fafc; border-radius: 12px; border: 1px dashed #cbd5e1">
                    <div
                         style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700; margin-bottom: 10px">
                         Selection from Calendar</div>
                    <div style="font-weight: 700; color: var(--primary)">Dr. Sarah Wilson</div>
                    <div style="font-size: 1.25rem; font-weight: 800">Today • 11:30 AM</div>
               </div>

               <button class="btn btn-primary btn-lg" style="margin-top: 1.5rem; width: 100%">
                    Save Appointment
               </button>
          </div>

          <!-- RIGHT: THE CALENDAR -->
          <div class="calendar-container">
               <div class="calendar-header">
                    <div style="display: flex; align-items: center; gap: 1rem">
                         <button class="btn btn-secondary btn-sm">Today</button>
                         <div style="font-weight: 700; font-size: 1.1rem">Monday, Jan 26, 2026</div>
                    </div>
                    <div style="display: flex; gap: 0.5rem">
                         <button class="btn btn-secondary btn-sm">Day</button>
                         <button class="btn btn-secondary btn-sm" style="background: white">Week</button>
                    </div>
               </div>

               <div class="calendar-grid">
                    <!-- Labels -->
                    <div class="grid-label">Time</div>
                    <div class="grid-label">Dr. Sarah Wilson</div>
                    <div class="grid-label">Dr. James Chen</div>
                    <div class="grid-label">Dr. Emily Brooks</div>

                    <!-- Row: 09:00 -->
                    <div class="time-col">09:00</div>
                    <div class="slot booked">
                         <div class="appointment-card consult">
                              <strong>John Doe</strong><br>Follow-up
                         </div>
                    </div>
                    <div class="slot"></div>
                    <div class="slot"></div>

                    <!-- Row: 10:00 -->
                    <div class="time-col">10:00</div>
                    <div class="slot"></div>
                    <div class="slot booked">
                         <div class="appointment-card">
                              <strong>Jane Smith</strong><br>Checkup
                         </div>
                    </div>
                    <div class="slot"></div>

                    <!-- Row: 11:00 -->
                    <div class="time-col">11:00</div>
                    <div class="slot" style="background: #eff6ff">
                         <div
                              style="position: absolute; inset: 0; border: 2px dashed var(--primary); background: rgba(59, 130, 246, 0.05); display: flex; align-items: center; justify-content: center; font-size: 0.7rem; color: var(--primary); font-weight: 700">
                              SELECTED</div>
                    </div>
                    <div class="slot"></div>
                    <div class="slot booked">
                         <div class="appointment-card urgent">
                              <strong>Michael B.</strong><br>Emergency!
                         </div>
                    </div>

                    <!-- Row: 12:00 -->
                    <div class="time-col">12:00</div>
                    <div class="slot"></div>
                    <div class="slot"></div>
                    <div class="slot"></div>

                    <!-- Row: 13:00 -->
                    <div class="time-col">13:00</div>
                    <div class="slot"></div>
                    <div class="slot"></div>
                    <div class="slot"></div>
               </div>
          </div>
     </div>
</body>

</html>