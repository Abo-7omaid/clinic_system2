# BACKEND ALGORITHMS - Complete Clinic System

## Developer Implementation Guide

---

## 📄 **DOCTOR VISIT WORKSPACE** (`doctor/visit.html`)

### ON PAGE LOAD:

1. Verify user role = 'Doctor' (check session)
2. Get visit_id from URL parameter
3. Fetch complete visit data:
   - JOIN visits with patients, appointments
   - Get patient demographics, allergies, insurance
   - Get visit timeline (checkin, start, current duration)
4. Fetch patient history:
   - Previous visits with this doctor
   - Chronic conditions, medications
   - Recent lab results
5. Fetch active orders for this visit:
   - Lab orders, imaging, prescriptions
   - Status of each order
6. Return JSON with all data

### ACTION 1: SAVE CLINICAL NOTES (SOAP)

**Input:** visit_id, subjective, objective, assessment, plan, vitals
**Steps:**

1. Validate visit exists and status = 'In Progress'
2. INSERT or UPDATE clinical_notes:
   - visit_id
   - subjective (symptoms)
   - objective (exam findings + vitals)
   - assessment (diagnosis)
   - plan (treatment)
   - created_by = doctor_id
   - Auto-save every 30 seconds (draft)
3. Return success

### ACTION 2: CREATE DIAGNOSTIC ORDER

**Input:** visit_id, order_type (Lab/Imaging/Rx), test_name, priority, indication
**Steps:**

1. Validate visit is active
2. INSERT INTO orders:
   - visit_id, patient_id, doctor_id
   - order_type, test_name
   - priority (Routine/STAT)
   - indication (reason)
   - status = 'Pending'
   - ordered_at = NOW()
3. If order_type = 'Lab':
   - Send to lab system (API/HL7)
4. If order_type = 'Rx':
   - Check drug interactions
   - Check allergies
5. Return success + order_id

### ACTION 3: REVIEW RESULTS

**Input:** order_id, interpretation, next_step
**Steps:**

1. Validate order exists and status = 'Resulted'
2. UPDATE orders:
   - status = 'Reviewed'
   - reviewed_by = doctor_id
   - reviewed_at = NOW()
   - interpretation = interpretation
   - next_step = next_step
3. If critical result:
   - Flag for follow-up
   - Notify patient
4. Return success

### ACTION 4: COMPLETE VISIT

**Input:** visit_id, follow_up_required, follow_up_period
**Steps:**

1. Validate all required notes are saved
2. Check all orders are addressed
3. UPDATE visits:
   - status = 'Ready to Close'
   - follow_up_required = yes/no
   - follow_up_period = '1 week' / '2 weeks' etc
4. If follow_up_required:
   - Create follow_up_task
   - Suggest appointment booking
5. Notify reception to end visit (record end time)
6. Return success

### ACTION 5: END VISIT EARLY

**Input:** visit_id, reason
**Steps:**

1. UPDATE visits:
   - status = 'Completed Early'
   - early_end_reason = reason
2. Notify reception (creates gap alert)
3. Return success

**DATABASE TABLES:**

- clinical_notes (id, visit_id, subjective, objective, assessment, plan, vitals, created_by, created_at)
- orders (id, visit_id, patient_id, doctor_id, order_type, test_name, priority, indication, status, ordered_at, resulted_at, reviewed_at, interpretation)
- follow_up_tasks (id, visit_id, patient_id, doctor_id, due_date, status, notes)

---

## 📄 **ADMIN DASHBOARD** (`admin/dashboard.html`)

### ON PAGE LOAD:

1. Verify user role = 'Admin'
2. Fetch today's statistics:
   - Total appointments: COUNT from appointments WHERE date = TODAY
   - Checked in: COUNT from visits WHERE status IN ('Waiting', 'In Progress')
   - No-shows: COUNT from appointments WHERE status = 'No-show' AND date = TODAY
   - Completed: COUNT from visits WHERE status = 'Completed' AND date = TODAY
   - Pending results: COUNT from orders WHERE status = 'Resulted' AND reviewed_at IS NULL
3. Fetch recent activity log (last 20 actions):
   - SELECT from activity_log ORDER BY timestamp DESC LIMIT 20
4. System health checks:
   - Database connection status
   - Last backup time
   - Email service status
5. Return JSON

**DATABASE TABLES:**

- activity_log (id, user_id, action_type, entity_type, entity_id, description, timestamp, ip_address)
- system_health (service_name, status, last_check, message)

---

## 📄 **ADMIN DOCTORS MANAGEMENT** (`admin/doctors.html`)

### ON PAGE LOAD:

1. Verify role = 'Admin'
2. Fetch all doctors:
   - SELECT \* FROM doctors
   - JOIN with users table for login info
   - Include specialty, status, availability
3. Return JSON

### ACTION 1: ADD DOCTOR

**Input:** name, specialty, email, phone, schedule
**Steps:**

1. Validate email not already exists
2. INSERT INTO doctors (name, specialty, phone, status)
3. INSERT INTO users (email, role='Doctor', password_hash, doctor_id)
4. INSERT INTO doctor_schedules (doctor_id, day_of_week, start_time, end_time) for each day
5. Send welcome email with login credentials
6. Return success

### ACTION 2: EDIT DOCTOR

**Input:** doctor_id, updated_fields
**Steps:**

1. Validate doctor exists
2. UPDATE doctors SET fields WHERE id = doctor_id
3. Log change in activity_log
4. Return success

### ACTION 3: DEACTIVATE DOCTOR

**Input:** doctor_id
**Steps:**

1. Check for active appointments
2. UPDATE doctors SET status = 'Inactive'
3. UPDATE users SET status = 'Inactive' WHERE doctor_id = ?
4. Cancel future appointments (notify patients)
5. Return success

**DATABASE TABLES:**

- doctors (id, name, specialty, phone, status, license_number, created_at)
- doctor_schedules (id, doctor_id, day_of_week, start_time, end_time, is_available)

---

## 📄 **ADMIN APPOINTMENTS MANAGEMENT** (`admin/appointments.html`)

### ON PAGE LOAD:

1. Verify role = 'Admin'
2. Fetch appointments with filters:
   - Date range (default: today)
   - Doctor filter
   - Status filter
   - JOIN with patients, doctors
3. Return JSON

### ACTION 1: CREATE APPOINTMENT

**Input:** patient_id, doctor_id, date, time, type, reason
**Steps:**

1. Check doctor availability:
   - Query doctor_schedules for that day/time
   - Check for conflicts (existing appointments)
2. Check patient doesn't have overlapping appointment
3. INSERT INTO appointments:
   - patient_id, doctor_id, planned_date, planned_time
   - type, reason, status = 'Scheduled'
   - created_by = admin_id
4. Send confirmation email/SMS to patient
5. Return success + appointment_id

### ACTION 2: RESCHEDULE APPOINTMENT

**Input:** appointment_id, new_date, new_time, reason
**Steps:**

1. Validate new slot is available
2. UPDATE old appointment:
   - status = 'Rescheduled'
   - rescheduled_to = new_appointment_id
3. INSERT new appointment (copy of old with new date/time)
4. Link: old.rescheduled_to = new.id, new.rescheduled_from = old.id
5. Notify patient of change
6. Return success

### ACTION 3: CANCEL APPOINTMENT

**Input:** appointment_id, reason, cancelled_by
**Steps:**

1. UPDATE appointments:
   - status = 'Cancelled'
   - cancellation_reason = reason
   - cancelled_by = user_id
   - cancelled_at = NOW()
2. If has associated visit (checked in):
   - UPDATE visits SET status = 'Cancelled'
   - Remove from queue
3. Notify patient
4. Update doctor availability (free slot)
5. Return success

**DATABASE TABLES:**

- appointments (id, patient_id, doctor_id, planned_date, planned_time, type, reason, status, created_by, rescheduled_from, rescheduled_to, cancellation_reason, cancelled_by, cancelled_at)

---

## 📄 **ADMIN REPORTS** (`admin/reports.html`)

### ON PAGE LOAD:

1. Verify role = 'Admin'
2. Get date range from filters (default: this month)
3. Generate reports:

**REPORT 1: Doctor Workload**

```sql
SELECT
  doctor_id,
  COUNT(DISTINCT visit_id) as total_visits,
  COUNT(CASE WHEN status='Completed' THEN 1 END) as completed,
  AVG(duration_minutes) as avg_duration,
  AVG(delay_minutes) as avg_delay,
  (completed / total_scheduled * 100) as utilization_rate
FROM visits
WHERE visit_date BETWEEN ? AND ?
GROUP BY doctor_id
```

**REPORT 2: Appointment Outcomes**

```sql
SELECT
  status,
  COUNT(*) as count,
  (COUNT(*) / total * 100) as percentage
FROM appointments
WHERE planned_date BETWEEN ? AND ?
GROUP BY status
```

**REPORT 3: No-Show Analysis**

```sql
SELECT
  patient_id,
  COUNT(*) as no_show_count,
  patient.name,
  patient.phone
FROM appointments
WHERE status = 'No-show' AND planned_date BETWEEN ? AND ?
GROUP BY patient_id
HAVING no_show_count > 2
ORDER BY no_show_count DESC
```

4. Return JSON with all report data

---

## 📄 **PATIENT PORTAL - BOOK APPOINTMENT** (`patient/book.html`)

### ON PAGE LOAD:

1. Verify role = 'Patient'
2. Get patient_id from session
3. Fetch available doctors:
   - SELECT \* FROM doctors WHERE status = 'Active'
   - Group by specialty
4. Return JSON

### ACTION: SEARCH AVAILABLE SLOTS

**Input:** doctor_id (optional), specialty (optional), preferred_date
**Steps:**

1. Get doctors matching criteria
2. For each doctor:
   - Get schedule for that day
   - Get existing appointments for that day
   - Calculate available slots:
     ```
     schedule_slots = generate_slots(start_time, end_time, slot_duration=30min)
     booked_slots = get_booked_slots(doctor_id, date)
     available = schedule_slots - booked_slots
     ```
3. Return array of available slots per doctor

### ACTION: BOOK APPOINTMENT

**Input:** doctor_id, date, time, reason
**Steps:**

1. Double-check slot still available (race condition)
2. INSERT INTO appointments:
   - patient_id (from session)
   - doctor_id, planned_date, planned_time
   - type = 'Patient Booked'
   - reason, status = 'Scheduled'
3. Send confirmation email/SMS
4. Create calendar event (optional)
5. Return success + appointment details

**DATABASE TABLES:**

- appointment_slots (doctor_id, date, time_slot, is_available)

---

## 📄 **PATIENT PORTAL - MY APPOINTMENTS** (`patient/appointments.html`)

### ON PAGE LOAD:

1. Verify role = 'Patient'
2. Get patient_id from session
3. Fetch appointments:
   ```sql
   SELECT * FROM appointments
   WHERE patient_id = ?
   ORDER BY planned_date DESC, planned_time DESC
   ```
4. JOIN with doctors, visits (if exists)
5. Categorize:
   - Upcoming (date >= TODAY AND status = 'Scheduled')
   - Past (date < TODAY OR status IN ('Completed', 'Cancelled'))
6. Return JSON

### ACTION: CANCEL APPOINTMENT

**Input:** appointment_id, reason
**Steps:**

1. Validate appointment belongs to this patient
2. Check cancellation policy:
   - IF planned_date - TODAY < 24 hours:
     - Show warning about late cancellation fee
3. UPDATE appointments:
   - status = 'Cancelled'
   - cancellation_reason = reason
   - cancelled_by = patient_id
   - cancelled_at = NOW()
4. Send cancellation confirmation
5. Notify clinic/doctor
6. Return success

---

## 🔐 **SECURITY & VALIDATION (ALL PAGES)**

### Session Management:

1. Every page load: Validate session token
2. Check token expiry (e.g., 8 hours)
3. Verify role matches page access level
4. Log all access attempts

### Input Validation:

1. Sanitize all user inputs (prevent SQL injection)
2. Validate data types (dates, times, IDs)
3. Check foreign key constraints
4. Rate limiting on API calls

### Error Handling:

1. Never expose database errors to frontend
2. Log all errors with context
3. Return user-friendly messages
4. Track failed attempts (security)

---

## 📊 **DATABASE SCHEMA SUMMARY**

### Core Tables:

- **users** - Authentication
- **patients** - Patient demographics
- **doctors** - Doctor profiles
- **appointments** - Planned schedule
- **visits** - Actual execution
- **clinical_notes** - SOAP notes
- **orders** - Lab/imaging/Rx orders
- **queue** - Real-time waiting list

### Supporting Tables:

- **doctor_schedules** - Weekly availability
- **sessions** - Active user sessions
- **activity_log** - Audit trail
- **notifications** - Email/SMS queue
- **follow_up_tasks** - Pending follow-ups
- **gap_alerts** - Early completions

---

## 🔄 **API ENDPOINTS SUMMARY**

### Authentication:

- POST /api/login
- POST /api/logout
- POST /api/forgot-password
- POST /api/reset-password

### Reception:

- GET /api/reception/today-flow
- POST /api/reception/checkin
- POST /api/reception/walkin
- POST /api/reception/start-visit
- POST /api/reception/end-visit
- PUT /api/reception/queue/priority

### Doctor:

- GET /api/doctor/visit/{id}
- POST /api/doctor/notes/save
- POST /api/doctor/orders/create
- PUT /api/doctor/orders/review
- POST /api/doctor/visit/complete

### Admin:

- GET /api/admin/dashboard/stats
- GET /api/admin/doctors
- POST /api/admin/doctors/create
- PUT /api/admin/doctors/update
- GET /api/admin/appointments
- POST /api/admin/appointments/create
- PUT /api/admin/appointments/reschedule
- DELETE /api/admin/appointments/cancel
- GET /api/admin/reports/{type}

### Patient:

- GET /api/patient/appointments
- GET /api/patient/available-slots
- POST /api/patient/book
- DELETE /api/patient/cancel

---

**END OF BACKEND ALGORITHMS**
