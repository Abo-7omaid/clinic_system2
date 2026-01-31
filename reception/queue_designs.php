<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Waiting Queue Design Concepts</title>
    <link rel="stylesheet" href="../assets/css/medical-theme.css" />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <style>
      :root {
        --primary-glow: rgba(79, 70, 229, 0.4);
      }
      body {
        background-color: #f3f4f6;
        padding: 2rem;
        font-family: "Inter", sans-serif;
        min-height: 100vh;
      }
      .preview-nav {
        display: flex;
        gap: 1rem;
        margin-bottom: 2rem;
        justify-content: center;
      }
      .preview-btn {
        padding: 0.75rem 1.5rem;
        background: white;
        border: 1px solid #ddd;
        border-radius: 50px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.2s;
      }
      .preview-btn.active {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
        box-shadow: 0 4px 12px var(--primary-glow);
      }
      .design-section {
        display: none;
        max-width: 800px;
        margin: 0 auto;
      }
      .design-section.active {
        display: block;
        animation: fadeIn 0.3s ease;
      }
      @keyframes fadeIn {
        from {
          opacity: 0;
          transform: translateY(10px);
        }
        to {
          opacity: 1;
          transform: translateY(0);
        }
      }

      /* --- TIMELINE STREAM STYLES --- */
      .timeline-stream {
        position: relative;
        padding-left: 2rem;
        /* Ensure line connects nicely */
        padding-bottom: 1rem;
      }
      /* The Vertical Line */
      .timeline-stream::before {
        content: "";
        position: absolute;
        left: 15px; /* Center with 32px indicators */
        top: 1rem;
        bottom: 0;
        width: 2px;
        background: linear-gradient(to bottom, var(--success) 0%, #e2e8f0 40%);
        z-index: 0;
      }

      .stream-card {
        background: white;
        border-radius: 12px;
        padding: 1rem 1.25rem;
        margin-bottom: 1rem;
        position: relative;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        display: flex;
        align-items: center;
        justify-content: space-between;
        z-index: 1; /* Base z-index */
        transition:
          transform 0.2s,
          box-shadow 0.2s;
        /* Prevent breaking layout */
        flex-wrap: nowrap;
        gap: 1rem;
      }
      /* Z-Index Fix: High z-index when menu is open */
      .stream-card.menu-open {
        z-index: 100 !important;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
      }

      .stream-card:hover {
        transform: translateX(5px);
      }

      .stream-indicator {
        position: absolute;
        left: -2.3rem; /* Align with line */
        width: 32px;
        height: 32px;
        background: white;
        border: 2px solid #cbd5e1;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
        z-index: 2; /* Sit on top of line */
        font-weight: 700;
        color: #64748b;
      }

      /* Active State */
      .stream-card.active-visit {
        border: 2px solid var(--success);
        background: linear-gradient(to right, #f0fdf4, white);
      }
      .stream-card.active-visit .stream-indicator {
        background: var(--success);
        border-color: var(--success);
        color: white;
        box-shadow: 0 0 0 4px #dcfce7;
        animation: pulse-green 2s infinite;
      }

      /* Next Up State */
      .stream-card.next-up .stream-indicator {
        border-color: var(--warning);
        color: var(--warning);
        background: #fffbeb;
        box-shadow: 0 0 0 4px #fef3c7;
      }

      @keyframes pulse-green {
        0% {
          box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.4);
        }
        70% {
          box-shadow: 0 0 0 10px rgba(16, 185, 129, 0);
        }
        100% {
          box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
        }
      }

      /* Actions Area */
      .card-actions {
        display: flex;
        gap: 0.5rem;
        align-items: center;
        /* Prevent wrapping */
        flex-shrink: 0;
      }

      .btn-icon {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        border: 1px solid #e2e8f0;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        color: #64748b;
        transition: all 0.2s;
        position: relative;
      }
      .btn-icon:hover {
        background: #f1f5f9;
        color: #1e293b;
        border-color: #cbd5e1;
      }

      .btn-emergency-icon {
        color: #cbd5e1;
        border-color: #e2e8f0;
      }
      .btn-emergency-icon:hover {
        color: #ef4444;
        border-color: #fca5a5;
        background: #fef2f2;
      }

      /* Dropdown Menu - Fixed Z-Index Context */
      .dropdown-menu {
        display: none;
        position: absolute;
        right: 0;
        top: 100%; /* Just below the button */
        margin-top: 5px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        width: 180px;
        padding: 0.5rem 0;
        border: 1px solid #e2e8f0;
        z-index: 1000; /* High z-index */
        transform-origin: top right;
      }
      .dropdown-menu.show {
        display: block;
        animation: fadeInMenu 0.1s ease;
      }
      @keyframes fadeInMenu {
        from {
          opacity: 0;
          transform: translateY(-5px);
        }
        to {
          opacity: 1;
          transform: translateY(0);
        }
      }
      .menu-item {
        padding: 0.6rem 1rem;
        font-size: 0.85rem;
        color: #334155;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: background 0.1s;
      }
      .menu-item:hover {
        background: #f8fafc;
      }
      .menu-item.danger {
        color: #ef4444;
      }
      .menu-item.danger:hover {
        background: #fef2f2;
      }

      .patient-info {
        flex: 1;
        /* Handle long names gracefully */
        min-width: 0;
      }
      .text-truncate {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
      }

      /* --- Other Options Simplified Styles (kept for fallback) --- */
      .split-board {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
      }
      .board-col {
        background: #f8fafc;
        border-radius: 16px;
        padding: 1rem;
        border: 1px solid #e2e8f0;
      }
      .premium-grid-container {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
      }
      .floating-row {
        padding: 1rem;
        border: 1px solid #f1f5f9;
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.5rem;
        background: white;
        border-radius: 8px;
      }
    </style>
  </head>
  <body onclick="closeAllDropdowns(event)">
    <div class="preview-nav">
      <button class="preview-btn active" onclick="showOption(1)">
        Option 1: Timeline Stream
      </button>
      <button class="preview-btn" onclick="showOption(2)">
        Option 2: Split Board
      </button>
      <button class="preview-btn" onclick="showOption(3)">
        Option 3: Data Grid
      </button>
    </div>

    <!-- OPTION 1: TIMELINE STREAM - FINAL -->
    <div id="opt-1" class="design-section active">
      <div
        style="
          background: white;
          padding: 2rem;
          border-radius: 20px;
          box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
          border: 1px solid #f1f5f9;
        "
      >
        <div
          style="
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
          "
        >
          <h3 style="margin: 0; font-size: 1.25rem; color: #1e293b">
            ⏳ Live Queue
          </h3>
          <div style="display: flex; gap: 0.5rem">
            <span
              class="badge badge-warning"
              style="
                background: #fffbeb;
                color: #b45309;
                padding: 0.25rem 0.75rem;
                border-radius: 50px;
                font-size: 0.8rem;
                font-weight: 600;
              "
              >4 Waiting</span
            >
            <button
              class="btn btn-outline btn-sm"
              style="
                font-size: 0.8rem;
                padding: 0.4rem 0.8rem;
                border-radius: 8px;
              "
            >
              + Walk-in
            </button>
          </div>
        </div>

        <div class="timeline-stream">
          <!-- 1. Active Doctor Visit -->
          <div class="stream-card active-visit">
            <div class="stream-indicator">▶</div>
            <div class="patient-info">
              <div
                style="
                  color: var(--success);
                  font-size: 0.7rem;
                  font-weight: 800;
                  letter-spacing: 0.5px;
                  text-transform: uppercase;
                "
              >
                In Progress
              </div>
              <div
                class="text-truncate"
                style="
                  font-weight: 700;
                  font-size: 1.1rem;
                  margin-bottom: 0.1rem;
                "
              >
                Jane Smith
              </div>
              <div style="color: #64748b; font-size: 0.85rem">
                Dr. Wilson • Cardiology
              </div>
            </div>
            <!-- Right side timer -->
            <div style="text-align: right; flex-shrink: 0">
              <div
                style="
                  font-family: monospace;
                  font-weight: 700;
                  color: var(--success);
                  font-size: 1.1rem;
                "
              >
                14:20
              </div>
              <div style="font-size: 0.7rem; color: #94a3b8; font-weight: 600">
                DURATION
              </div>
            </div>
          </div>

          <!-- 2. Next Up (Action Focus) -->
          <div class="stream-card next-up" id="card-1">
            <div class="stream-indicator">1</div>
            <div class="patient-info">
              <div
                style="
                  color: var(--warning);
                  font-size: 0.7rem;
                  font-weight: 800;
                  letter-spacing: 0.5px;
                  text-transform: uppercase;
                "
              >
                Up Next
              </div>
              <div
                class="text-truncate"
                style="font-weight: 700; font-size: 1.05rem"
              >
                Michael Brown
              </div>
              <div style="color: #64748b; font-size: 0.85rem">
                Wait:
                <span style="color: #d97706; font-weight: 600">25m</span> • Dr.
                Chen
              </div>
            </div>

            <div class="card-actions">
              <button
                class="btn btn-primary"
                style="
                  background: var(--primary);
                  color: white;
                  border: none;
                  border-radius: 50px;
                  padding: 0.5rem 1.25rem;
                  font-size: 0.85rem;
                  font-weight: 600;
                  box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.2);
                  cursor: pointer;
                "
              >
                Call Phone
              </button>

              <button
                class="btn-icon btn-emergency-icon"
                title="Mark Emergency"
                onclick="AppMock.toggleEmergency(this)"
              >
                ⚡
              </button>

              <div style="position: relative">
                <button class="btn-icon" onclick="toggleMenu(event, 'menu-1')">
                  ⋮
                </button>
                <div class="dropdown-menu" id="menu-1">
                  <div class="menu-item" onclick="AppMock.action('Snooze')">
                    ⏳ Snooze (Away)
                  </div>
                  <div class="menu-item" onclick="AppMock.action('Edit')">
                    📝 Edit Details
                  </div>
                  <div
                    style="height: 1px; background: #f1f5f9; margin: 4px 0"
                  ></div>
                  <div
                    class="menu-item danger"
                    onclick="AppMock.action('Remove')"
                  >
                    ❌ Remove
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- 3. Waiting -->
          <div class="stream-card" id="card-2">
            <div class="stream-indicator">2</div>
            <div class="patient-info">
              <div class="text-truncate" style="font-weight: 600">
                Alice Cooper
              </div>
              <div style="color: #64748b; font-size: 0.85rem">
                Emergency Check
              </div>
            </div>

            <div class="card-actions">
              <div
                style="
                  font-size: 0.85rem;
                  font-weight: 600;
                  color: #64748b;
                  margin-right: 0.5rem;
                "
              >
                ~10m
              </div>

              <button
                class="btn-icon btn-emergency-icon"
                title="Mark Emergency"
                onclick="AppMock.toggleEmergency(this)"
              >
                ⚡
              </button>

              <div style="position: relative">
                <button class="btn-icon" onclick="toggleMenu(event, 'menu-2')">
                  ⋮
                </button>
                <div class="dropdown-menu" id="menu-2">
                  <div class="menu-item" onclick="AppMock.action('Snooze')">
                    ⏳ Snooze
                  </div>
                  <div
                    class="menu-item danger"
                    onclick="AppMock.action('Remove')"
                  >
                    ❌ Remove
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- 4. Waiting -->
          <div class="stream-card" id="card-3">
            <div class="stream-indicator">3</div>
            <div class="patient-info">
              <div class="text-truncate" style="font-weight: 600">
                Robert Fox
              </div>
              <div style="color: #64748b; font-size: 0.85rem">Dr. Chen</div>
            </div>
            <div class="card-actions">
              <div
                style="
                  font-size: 0.85rem;
                  font-weight: 600;
                  color: #64748b;
                  margin-right: 0.5rem;
                "
              >
                ~35m
              </div>
              <button
                class="btn-icon btn-emergency-icon"
                title="Mark Emergency"
                onclick="AppMock.toggleEmergency(this)"
              >
                ⚡
              </button>
              <div style="position: relative">
                <button class="btn-icon" onclick="toggleMenu(event, 'menu-3')">
                  ⋮
                </button>
                <div class="dropdown-menu" id="menu-3">
                  <div class="menu-item">⏳ Snooze</div>
                  <div class="menu-item danger">❌ Remove</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Toast -->
      <div
        id="toast"
        style="
          position: fixed;
          bottom: 2rem;
          right: 2rem;
          background: #1e293b;
          color: white;
          padding: 1rem;
          border-radius: 8px;
          display: none;
          z-index: 2000;
        "
      >
        Action Completed
      </div>
    </div>

    <!-- Option 2 and 3 placeholders hidden for brevity but structure maintained -->
    <div id="opt-2" class="design-section">
      <h2 style="text-align: center">Option 2 Hidden</h2>
    </div>
    <div id="opt-3" class="design-section">
      <h2 style="text-align: center">Option 3 Hidden</h2>
    </div>

    <script>
      const AppMock = {
        toggleEmergency: function (btn) {
          const card = btn.closest(".stream-card");
          // visual toggle
          if (btn.style.color === "rgb(239, 68, 68)") {
            btn.style.color = "";
            btn.style.background = "";
            btn.style.borderColor = "";
            showToast("Demoted from Emergency");
          } else {
            btn.style.color = "#ef4444";
            btn.style.background = "#fef2f2";
            btn.style.borderColor = "#fca5a5";
            showToast("⚡ Marked as Emergency! Moved to Top.");
            // In real app, re-sort list here
          }
        },
        action: function (name) {
          showToast(name + " action triggered");
        },
      };

      function showOption(n) {
        document
          .querySelectorAll(".design-section")
          .forEach((el) => el.classList.remove("active"));
        document
          .querySelectorAll(".preview-btn")
          .forEach((el) => el.classList.remove("active"));
        document.getElementById("opt-" + n).classList.add("active");
        const buttons = document.querySelectorAll(".preview-btn");
        if (buttons[n - 1]) buttons[n - 1].classList.add("active");
      }

      function toggleMenu(e, menuId) {
        e.stopPropagation();

        // 1. Close all other menus first
        document.querySelectorAll(".dropdown-menu").forEach((el) => {
          if (el.id !== menuId) el.classList.remove("show");
        });
        document
          .querySelectorAll(".stream-card")
          .forEach((c) => c.classList.remove("menu-open"));

        // 2. Open this one
        const menu = document.getElementById(menuId);
        const card = menu.closest(".stream-card");

        if (menu) {
          menu.classList.add("show");
          if (card) {
            card.classList.add("menu-open"); // Fixes Z-index stacking
          }
        }
      }

      function closeAllDropdowns(e) {
        document
          .querySelectorAll(".dropdown-menu")
          .forEach((el) => el.classList.remove("show"));
        document
          .querySelectorAll(".stream-card")
          .forEach((c) => c.classList.remove("menu-open"));
      }

      function showToast(msg) {
        const t = document.getElementById("toast");
        t.textContent = msg;
        t.style.display = "block";
        setTimeout(() => (t.style.display = "none"), 2500);
      }
    </script>
  </body>
</html>

