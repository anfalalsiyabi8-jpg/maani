const stats = [
    { label: "Active medications", value: 4, note: "Medication reminders for today" },
    { label: "Upcoming appointments", value: 3, note: "Doctor visits awaiting completion" },
    { label: "Open prescriptions", value: 2, note: "Ready for pharmacy handoff" },
    { label: "Emergency alerts", value: 1, note: "Monitoring and response status" }
];

const medications = [
    { id: 1, name: "Metformin", dosage: "500 mg", time: "08:00 AM", notes: "After breakfast", taken: false },
    { id: 2, name: "Vitamin D", dosage: "1000 IU", time: "10:00 AM", notes: "With water", taken: true },
    { id: 3, name: "Aspirin", dosage: "81 mg", time: "01:00 PM", notes: "After lunch", taken: false },
    { id: 4, name: "Lisinopril", dosage: "10 mg", time: "08:00 PM", notes: "Monitor blood pressure", taken: false }
];

const appointments = [
    { doctor: "Dr. Sarah Ahmed", specialty: "Cardiology", date: "19 Apr 2026", time: "11:00 AM", status: "confirmed" },
    { doctor: "Dr. Imran Patel", specialty: "General Checkup", date: "21 Apr 2026", time: "09:30 AM", status: "pending" },
    { doctor: "Dr. Laila Noor", specialty: "Neurology", date: "24 Apr 2026", time: "02:15 PM", status: "completed" }
];

const prescriptions = [
    { title: "Blood pressure refill", doctor: "Dr. Sarah Ahmed", pharmacy: "Silver Line Pharmacy", details: "Lisinopril 10 mg for 30 days" },
    { title: "Supplements", doctor: "Dr. Imran Patel", pharmacy: "CarePlus Pharmacy", details: "Vitamin D and calcium support" }
];

const reports = [
    { title: "Monthly user activity", tag: "Admin", description: "Registrations, logins, and profile updates across the platform." },
    { title: "Medication adherence", tag: "Clinical", description: "Tracks taken versus pending medicine schedules for elderly users." },
    { title: "Appointment flow", tag: "Doctor", description: "Summarizes confirmations, pending requests, and completed visits." },
    { title: "Emergency response log", tag: "SOS", description: "Records alert creation, location sharing, and response confirmation." }
];

const messages = [
    { sender: "doctor", text: "Please remember to bring your latest blood pressure readings tomorrow.", meta: "Dr. Sarah Ahmed • 9:20 AM" },
    { sender: "user", text: "I have added them to my notes. Thank you, doctor.", meta: "You • 9:24 AM" }
];

const emergencyLog = [
    "Location sharing is available.",
    "Primary caregiver is connected.",
    "Nearest emergency response channel is on standby."
];

function setActiveNav() {
    const currentPage = document.body.dataset.page;
    if (!currentPage) {
        return;
    }

    document.querySelectorAll(".nav-item").forEach((link) => {
        if (link.dataset.page === currentPage) {
            link.classList.add("active");
        }
    });
}

function renderStats() {
    const statsGrid = document.getElementById("stats-grid");
    if (!statsGrid) {
        return;
    }

    statsGrid.innerHTML = stats.map((item) => `
        <article class="metric-card">
            <p>${item.label}</p>
            <strong>${item.value}</strong>
            <span class="small-note">${item.note}</span>
        </article>
    `).join("");
}

function renderMedicationCards() {
    const medicationList = document.getElementById("medication-list");
    const sidebarReminders = document.getElementById("sidebar-reminders");
    if (!medicationList) {
        return;
    }

    medicationList.innerHTML = medications.map((med) => `
        <article class="list-card item-row">
            <div>
                <div class="med-time">${med.time}</div>
                <h4>${med.name} • ${med.dosage}</h4>
                <p class="small-note">${med.notes}</p>
            </div>
            <div class="button-row">
                <button class="checkbox-btn ${med.taken ? "is-done" : ""}" data-med-id="${med.id}" aria-label="Mark ${med.name} as taken"></button>
                <span>${med.taken ? "Taken" : "Pending"}</span>
            </div>
        </article>
    `).join("");

    if (sidebarReminders) {
        sidebarReminders.textContent = `${medications.filter((med) => !med.taken).length} active`;
    }
}

function renderAppointments() {
    const appointmentList = document.getElementById("appointment-list");
    if (!appointmentList) {
        return;
    }

    appointmentList.innerHTML = appointments.map((appt) => `
        <article class="timeline-card">
            <h4>${appt.doctor}</h4>
            <p class="small-note">${appt.specialty}</p>
            <p>${appt.date} at ${appt.time}</p>
            <span class="status-pill ${appt.status}">${appt.status}</span>
        </article>
    `).join("");
}

function renderPrescriptions() {
    const prescriptionList = document.getElementById("prescription-list");
    if (!prescriptionList) {
        return;
    }

    prescriptionList.innerHTML = prescriptions.map((item) => `
        <article class="timeline-card">
            <h4>${item.title}</h4>
            <p class="small-note">${item.doctor}</p>
            <p>${item.details}</p>
            <span class="small-note">Pharmacy: ${item.pharmacy}</span>
        </article>
    `).join("");
}

function renderReports() {
    const reportList = document.getElementById("report-list");
    if (!reportList) {
        return;
    }

    reportList.innerHTML = reports.map((report) => `
        <article class="timeline-card">
            <span class="tag-pill">${report.tag}</span>
            <h4>${report.title}</h4>
            <p class="small-note">${report.description}</p>
        </article>
    `).join("");
}

function renderMessages() {
    const messageThread = document.getElementById("message-thread");
    if (!messageThread) {
        return;
    }

    messageThread.innerHTML = messages.map((message) => `
        <article class="message-bubble ${message.sender}">
            <p>${message.text}</p>
            <span class="message-meta">${message.meta}</span>
        </article>
    `).join("");
}

function renderEmergencyLog() {
    const emergencyLogList = document.getElementById("emergency-log");
    if (!emergencyLogList) {
        return;
    }
    emergencyLogList.innerHTML = emergencyLog.map((entry) => `<li>${entry}</li>`).join("");
}

function updateTime() {
    const liveTime = document.getElementById("live-time");
    if (!liveTime) {
        return;
    }
    const now = new Date();
    liveTime.textContent = now.toLocaleTimeString([], { hour: "2-digit", minute: "2-digit" });
}

function setupNavToggle() {
    const toggle = document.querySelector("[data-nav-toggle]");
    if (!toggle) {
        return;
    }

    toggle.addEventListener("click", () => {
        const open = document.body.classList.toggle("sidebar-open");
        toggle.setAttribute("aria-expanded", open ? "true" : "false");
    });

    document.addEventListener("click", (event) => {
        if (!document.body.classList.contains("sidebar-open")) {
            return;
        }

        const sidebar = document.getElementById("app-sidebar");
        if (!sidebar) {
            return;
        }

        const clickedInsideSidebar = sidebar.contains(event.target);
        const clickedToggle = toggle.contains(event.target);
        if (!clickedInsideSidebar && !clickedToggle) {
            document.body.classList.remove("sidebar-open");
            toggle.setAttribute("aria-expanded", "false");
        }
    });
}

document.addEventListener("click", (event) => {
    const medButton = event.target.closest("[data-med-id]");
    if (medButton) {
        const medId = Number(medButton.dataset.medId);
        const medication = medications.find((item) => item.id === medId);
        if (medication) {
            medication.taken = !medication.taken;
            renderMedicationCards();
        }
    }

    if (event.target.id === "sos-btn") {
        const emergencyState = document.getElementById("emergency-state");
        if (emergencyState) {
            emergencyState.textContent = "Status: SOS alert sent";
        }
        emergencyLog.splice(0, emergencyLog.length,
            "SOS alert created for User ID 1042.",
            "Location shared with emergency response team.",
            "Doctor and caregiver notified.",
            "Awaiting response confirmation."
        );
        renderEmergencyLog();
    }

    if (event.target.id === "clear-sos-btn") {
        const emergencyState = document.getElementById("emergency-state");
        if (emergencyState) {
            emergencyState.textContent = "Status: Monitoring";
        }
        emergencyLog.splice(0, emergencyLog.length,
            "Location sharing is available.",
            "Primary caregiver is connected.",
            "Nearest emergency response channel is on standby."
        );
        renderEmergencyLog();
    }
});

document.addEventListener("submit", (event) => {
    if (event.target.id !== "message-form") {
        return;
    }

    event.preventDefault();
    const messageInput = document.getElementById("message-input");
    const text = messageInput.value.trim();
    if (!text) {
        return;
    }

    messages.push({
        sender: "user",
        text,
        meta: `You • ${new Date().toLocaleTimeString([], { hour: "2-digit", minute: "2-digit" })}`
    });

    renderMessages();
    messageInput.value = "";
});

setActiveNav();
renderStats();
renderMedicationCards();
renderAppointments();
renderPrescriptions();
renderReports();
renderMessages();
renderEmergencyLog();
updateTime();
setupNavToggle();
setInterval(updateTime, 1000);
