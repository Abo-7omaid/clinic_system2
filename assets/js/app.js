/**
 * Clinic System - Main Logic (Simulation)
 * Handles dummy data, state management, and shared UI behaviors.
 */

const App = {
  init() {
    this.Data.init();
    this.UI.init();
    this.UI.highlightNav();
  },

  // --- Dummy Data Store ---
  Data: {
    init() {
      if (!localStorage.getItem("clinic_initialized")) {
        this.seed();
      }
    },

    seed() {
      const today = new Date().toISOString().split("T")[0];

      const doctors = [
        {
          id: 1,
          name: "Dr. Sarah Wilson",
          specialty: "Cardiology",
          status: "Active",
        },
        {
          id: 2,
          name: "Dr. James Chen",
          specialty: "General Practice",
          status: "Active",
        },
        {
          id: 3,
          name: "Dr. Emily Brooks",
          specialty: "Pediatrics",
          status: "Active",
        },
      ];

      const patients = [
        {
          id: 101,
          name: "John Doe",
          age: 45,
          phone: "555-0101",
          lastVisit: "2023-12-10",
        },
        {
          id: 102,
          name: "Jane Smith",
          age: 32,
          phone: "555-0102",
          lastVisit: "2023-11-05",
        },
        {
          id: 103,
          name: "Michael Brown",
          age: 28,
          phone: "555-0103",
          lastVisit: "New",
        },
        {
          id: 104,
          name: "Alice Cooper",
          age: 60,
          phone: "555-0104",
          lastVisit: "2023-12-20",
        },
      ];

      const appointments = [
        // Today's schedule
        {
          id: 501,
          patientId: 101,
          doctorId: 1,
          date: today,
          time: "09:00",
          type: "Checkup",
          status: "Completed",
        },
        {
          id: 502,
          patientId: 102,
          doctorId: 1,
          date: today,
          time: "10:00",
          type: "Follow-up",
          status: "In Progress",
        },
        {
          id: 503,
          patientId: 103,
          doctorId: 2,
          date: today,
          time: "09:30",
          type: "Consultation",
          status: "Waiting",
        },
        {
          id: 504,
          patientId: 104,
          doctorId: 3,
          date: today,
          time: "11:00",
          type: "Emergency",
          status: "Scheduled",
        },
      ];

      localStorage.setItem("clinic_doctors", JSON.stringify(doctors));
      localStorage.setItem("clinic_patients", JSON.stringify(patients));
      localStorage.setItem("clinic_appointments", JSON.stringify(appointments));
      localStorage.setItem("clinic_initialized", "true");
      console.log("Clinic System: Data Seeded");
    },

    get(key) {
      return JSON.parse(localStorage.getItem(`clinic_${key}`)) || [];
    },

    add(key, item) {
      const data = this.get(key);
      item.id = Date.now(); // Simple ID
      data.push(item);
      localStorage.setItem(`clinic_${key}`, JSON.stringify(data));
      return item;
    },

    update(key, id, updates) {
      const data = this.get(key);
      const index = data.findIndex((i) => i.id == id);
      if (index !== -1) {
        data[index] = { ...data[index], ...updates };
        localStorage.setItem(`clinic_${key}`, JSON.stringify(data));
      }
    },
  },

  // --- UI Helpers ---
  UI: {
    init() {
      // Global Modal Close handlers
      document
        .querySelectorAll(".modal-close, .modal-overlay")
        .forEach((el) => {
          el.addEventListener("click", (e) => {
            if (e.target === el) this.closeAllModals();
          });
        });
    },

    highlightNav() {
      const path = window.location.pathname;
      document.querySelectorAll(".nav-item").forEach((item) => {
        const href = item.getAttribute("href");
        if (href && path.includes(href)) {
          item.classList.add("active");
        }
      });
    },

    openModal(modalId) {
      const modal = document.getElementById(modalId);
      if (modal) modal.classList.add("active");
    },

    closeAllModals() {
      document
        .querySelectorAll(".modal-overlay")
        .forEach((m) => m.classList.remove("active"));
    },

    showToast(message, type = "success") {
      const toast = document.createElement("div");
      toast.className = `toast toast-${type}`;
      toast.style.cssText = `
                position: fixed; bottom: 20px; right: 20px;
                background: ${type === "success" ? "#10b981" : "#ef4444"};
                color: white; padding: 1rem; border-radius: 8px;
                box-shadow: 0 4px 6px rgba(0,0,0,0.1);
                z-index: 9999; animation: slideIn 0.3s ease;
            `;
      toast.textContent = message;
      document.body.appendChild(toast);
      setTimeout(() => {
        toast.style.opacity = "0";
        setTimeout(() => toast.remove(), 300);
      }, 3000);
    },

    // Helper to generate status badge HTML
    getStatusBadge(status) {
      const colors = {
        Scheduled: "blue",
        Waiting: "yellow",
        "In Progress": "blue",
        Completed: "green",
        Cancelled: "red",
        "No-show": "gray",
      };
      const color = colors[status] || "gray";
      return `<span class="badge badge-${color}">${status}</span>`;
    },
  },
};

// Auto-init on load
document.addEventListener("DOMContentLoaded", () => App.init());

