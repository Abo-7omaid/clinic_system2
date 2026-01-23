# Functional Requirements Document - Clinic Management System

## 1. Overview

The Clinic Management System is a comprehensive platform designed to streamline medical practice operations, from patient registration and appointment scheduling to clinical documentation and report management.

## 2. User Roles & Authentication

### 2.1 Role Definitions

- **Admin**: System-wide access, manages clinic structure, staff, and system health.
- **Reception**: Manages patient flow, check-ins, walk-ins, and appointments.
- **Doctor**: Manages patient files, reports, clinical notes, and diagnostic orders.
- **Patient**: Views their own profile, books and manages their appointments.

### 2.2 Functional Requirements

- **Secure Login**: System must authenticate users via email and hashed passwords.
- **Role-Based Access Control (RBAC)**: System must enforce permissions based on the user's assigned role.
- **Password Management**:
  - Users can request a password reset.
  - System generates a secure, time-limited token sent via email for password recovery.
- **Session Tracking**: System logs last login time and tracks active sessions.

## 3. Personnel & Department Management

- **Department Management**: Admin can create and manage clinic departments (e.g., Cardiology, Pediatrics).
- **Doctor Profiles**:
  - Admin can create doctor accounts linked to specific departments.
  - Profiles include license number, specialty, bio, and contact information.

## 4. Patient Management

- **Patient Registration**: Reception or Patients can create profiles including name, contact info, DOB, gender, and address.
- **Account Linking**: Each patient profile is linked to a unique user account for portal access.

## 5. Scheduling & Appointments

- **Doctor Availability**:
  - Doctors/Admin can set weekly recurring schedule templates.
  - Define slot durations (e.g., 30 minutes) for appointment blocks.
- **Clinic Holidays**: Admin can define holiday dates where the clinic is closed, affecting all doctor schedules.
- **Appointment Lifecycle**:
  - Users can book, complete, or cancel appointments.
  - **Rescheduling**: System allows rescheduling by linking the old appointment to a new entry.
  - **Cancellation**: System records the reason, time, and person who cancelled.

## 6. Patient Flow & Queue Management

- **Check-in Process**: Reception marks arriving patients as "Checked-in" with an arrival timestamp.
- **Queue Control**:
  - System assigns a queue position to checked-in patients.
  - Reception can prioritize patients within the queue.
- **Visit Status Tracking**:
  - System tracks visit stages: `waiting`, `in_progress`, `holding`, `completed`, `cancelled`.
- **Walk-in Support**: System allows creating visits for patients arriving without a pre-scheduled appointment.

## 7. Clinical Documentation (SOAP)

- Doctors can record clinical notes for each visit using the professional SOAP format:
  - **Subjective**: Patient's reported symptoms.
  - **Objective**: Doctor's exam findings and observations.
  - **Assessment**: Diagnosis and clinical impressions.
  - **Plan**: Proposed treatment and management.

## 8. Patient File & Reporting System

- **Centralized Patient File**:
  - Doctors can open a specific "Master File" for each patient.
  - Each file is assigned a unique, trackable File Number.
- **Multiple Reports**:
  - Within a single Patient File, doctors can generate multiple separate medical reports.
  - Reports can be linked to specific clinic visits for historical context.
  - Supports long-form text for detailed medical reporting.

## 9. Diagnostic & Pharmacy Orders

- **Order Creation**: Doctors can issue orders for Laboratory tests, Imaging, or Pharmacy prescriptions.
- **Urgency Levels**: Orders can be marked as `Routine` or `STAT` (Urgent).
- **Result Management**:
  - Track orders from `pending` to `resulted`.
  - Doctors can review results, providing interpretation and defining the "Next Step" for the patient.

## 10. Notifications & Auditing

- **Notifications**: System maintains a queue for Email, SMS, or In-App alerts for appointment reminders and updates.
- **Activity Audit**: System logs all critical actions (action type, user, timestamp, IP address) into a central activity log for security and accountability.

## 11. Accounting & Financial Management

- **Service Catalog**:
  - Admin can define a list of billable services (e.g., Consultation, Ultrasound, Lab Tests) with default pricing.
- **Invoicing System**:
  - Reception/Admin can generate invoices for patients, linked to visits or standalone.
  - Supports detailed line items with quantities and unit prices.
  - Tracks invoice status: `draft`, `issued`, `partially_paid`, `paid`, `cancelled`, `refunded`.
- **Payment Processing**:
  - System records payments against invoices, supporting multiple payment methods (Cash, Card, Transfer, etc.).
  - Supports partial payments and tracking of outstanding balances.
- **Expense Tracking**:
  - Clinic can record operational expenses (Rent, Supplies, Salaries, etc.) with category classification.
- **Unified Cash Ledger**:
  - System maintains a centralized journal (Cash Ledger) for every single "Cash In" (Payment) and "Cash Out" (Expense/Refund).
  - Provides a single source of truth for auditing and financial reporting.
- **Refund Management**:
  - System allows processing refunds for patient payments, which are automatically recorded in the cash ledger as "Cash Out".
