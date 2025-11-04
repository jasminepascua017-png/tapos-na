<?php
require_once 'connection.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <link rel="shortcut icon" type="image/png" href="helloyihyun.png">
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Company Attendance Tracker</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="logo.css">

  <style>
    /* === Chatbot Floating Button === */
    #chatbotIcon {
      position: fixed;
      bottom: 25px;
      right: 25px;
      background: #007bff;
      color: white;
      border-radius: 50%;
      width: 75px;
      height: 75px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 36px;
      cursor: pointer;
      box-shadow: 0 4px 10px rgba(0,0,0,0.3);
      transition: transform 0.2s ease;
      z-index: 9999;
    }
    #chatbotIcon:hover { transform: scale(1.1); }


    /* === Report Button === */
    #reportBtn {
      position: fixed;
      bottom: 195px; /* above About Us button */
      right: 25px;
      width: 75px;
      height: 75px;
      border-radius: 50%;
      background: #ffc107;
      color: black;
      font-size: 36px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      box-shadow: 0 4px 10px rgba(0,0,0,0.3);
      z-index: 9999;
      border: none;
    }
    #reportBtn:hover { background: #e0a800; }

    /* === Chatbot Container === */
    #chatbotContainer {
      position: fixed;
      bottom: 115px;
      right: 25px;
      width: 340px;
      height: 460px;
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.3);
      display: flex;
      flex-direction: column;
      overflow: hidden;
      z-index: 9999;
    }

    .hidden { display: none !important; }

    /* Header */
    #chatbotHeader {
      background: #007bff;
      color: white;
      padding: 14px;
      text-align: center;
      font-weight: bold;
      position: relative;
      font-size: 16px;
    }
    #chatbotHeader span#closeChat {
      position: absolute;
      right: 10px;
      top: 10px;
      cursor: pointer;
      font-size: 18px;
    }

    /* Messages */
    #chatbotMessages {
      flex: 1;
      padding: 12px;
      background: #f9f9f9;
      overflow-y: auto;
      font-size: 14px;
      display: flex;
      flex-direction: column;
    }
    .chat-user {
      align-self: flex-end;
      background: #007bff;
      color: white;
      padding: 8px 12px;
      border-radius: 12px 12px 0 12px;
      margin: 6px 0;
      max-width: 80%;
      word-wrap: break-word;
    }
    .chat-bot {
      align-self: flex-start;
      background: #e0e0e0;
      color: #333;
      padding: 8px 12px;
      border-radius: 12px 12px 12px 0;
      margin: 6px 0;
      max-width: 80%;
      word-wrap: break-word;
    }

    /* Input area */
    #chatbotInputArea {
      display: flex;
      flex-direction: column;
      border-top: 1px solid #ddd;
      padding: 10px;
      background: #fff;
    }
    #chatbotInput {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 8px;
      outline: none;
      margin-bottom: 8px;
      font-size: 14px;
    }
    #chatbotSend {
      width: 100%;
      padding: 10px;
      background: #007bff;
      color: white;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-weight: bold;
    }
    #chatbotSend:hover { background: #0056b3; }

  

    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    @keyframes slideDown {
      from { transform: translateY(-30px); opacity: 0; }
      to { transform: translateY(0); opacity: 1; }
    }

    /* ===== Fixes for attendance dropdown styles (kept) ===== */
    #attendanceUser {
      color: #000 !important;
      background-color: #fff !important;
      border: 1px solid #00e0ff !important;
      font-weight: 500;
    }
    #attendanceUser option {
      color: #000 !important;
      background-color: #fff !important;
    }

    #attendanceUser {
      color: #00e0ff !important;
      background-color: #112240 !important;
      border: 1px solid #00e0ff !important;
    }
    #attendanceUser option {
      color: #00e0ff !important;
      background-color: #0a192f !important;
    }




    
    /* ajust refresh btn */

    #chatbotHeader {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding-right: 30px; /* ⬅️ dagdagan para may space sa kanan */
  gap: 8px;
}

.chatbot-icons {
  display: flex;
  align-items: center;
  gap: 10px; /* space between refresh & close */
}

#refreshChat, #closeChat {
  font-size: 20px;
  cursor: pointer;
  width: 22px;
  height: 22px;
  display: flex;
  align-items: center;
  justify-content: center;
}

#closeChat {
  margin-left: 4px; /* ⬅️ dagdag na konting layo sa refresh */
}

#refreshChat:hover, #closeChat:hover {
  opacity: 0.7;
  transform: scale(1.1);
  transition: 0.2s;
}

#refreshChat {
  margin-top: -5px; /* adjust upward until pantay */
}








/* === REPORT ERROR MODAL === */
#reportModal {
  display: none;
  position: fixed;
  inset: 0; /* shorthand for top:0; right:0; bottom:0; left:0 */
  background: rgba(0, 0, 0, 0.5);
  justify-content: center;
  align-items: center;
  z-index: 10000;
}

#reportModal.show {
  display: flex;
  animation: fadeIn 0.3s ease;
}

#reportModal .report-box {
  background: white;
  padding: 20px;
  border-radius: 12px;
  width: 300px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
  text-align: center;
  animation: slideDown 0.3s ease;
}

#reportModal h3 {
  color: #007bff;
  margin-bottom: 10px;
}

#reportText {
  width: 100%;
  height: 80px;
  border: 1px solid #ccc;
  border-radius: 8px;
  padding: 8px;
  resize: none;
  margin-bottom: 10px;
}

#submitReport, #closeReport {
  width: 100%;
  padding: 10px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  margin-top: 5px;
  font-weight: bold;
}

#submitReport {
  background: #007bff;
  color: white;
}
#submitReport:hover { background: #0056b3; }

#closeReport {
  background: #ccc;
}
#closeReport:hover { background: #999; }










/*   DELETE */
/* === ABOUT US Floating Button === */
#aboutUsBtn {
  position: fixed;
  bottom: 110px; /* between chatbot and report */
  right: 25px;
  width: 70px;
  height: 70px;
  border-radius: 50%;
  background: linear-gradient(135deg, #28a745, #20c997);
  color: #fff;
  font-size: 32px;
  font-weight: bold;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  box-shadow: 0 6px 18px rgba(0, 0, 0, 0.25);
  z-index: 9999;
  transition: all 0.3s ease;
}
#aboutUsBtn:hover {
  transform: scale(1.12);
  background: linear-gradient(135deg, #218838, #17a589);
}

/* === ABOUT US Panel === */
#aboutUsPanel {
  position: fixed;
  bottom: 200px;
  right: 110px;
  background: #ffffff;
  border-radius: 16px;
  padding: 20px;
  width: 250px;
  box-shadow: 0 6px 18px rgba(0, 0, 0, 0.25);
  z-index: 9999;
  animation: fadeIn 0.3s ease;
  border: 1px solid #e0e0e0;
}
#aboutUsPanel h3 {
  text-align: center;
  color: #007bff;
  font-size: 20px;
  font-weight: 700;
  margin-bottom: 15px;
  letter-spacing: 0.5px;
}
#aboutUsPanel ul {
  list-style: none;
  padding: 0;
  margin: 0;
}
#aboutUsPanel li {
  padding: 10px;
  text-align: center;
  border-radius: 10px;
  cursor: pointer;
  transition: all 0.3s ease;
  font-weight: 600;
  color: #333;
  background-color: #f8f9fa;
  margin-bottom: 8px;
}
#aboutUsPanel li:hover {
  background: linear-gradient(135deg, #007bff, #00b4d8);
  color: #fff;
  transform: scale(1.03);
}

/* === Developer Popup === */
.popup-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.6);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 10000;
  backdrop-filter: blur(4px);
}
.popup-overlay.hidden {
  display: none;
}

.popup-box.dev-box {
  background: #ffffff;
  border-radius: 16px;
  padding: 25px;
  width: 340px;
  text-align: center;
  position: relative;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
  animation: slideDown 0.4s ease;
  border: 1px solid #e5e5e5;
}
.popup-box.dev-box img {
  width: 130px;
  height: 130px;
  border-radius: 50%;
  object-fit: cover;
  margin-bottom: 12px;
  border: 4px solid #007bff;
  box-shadow: 0 4px 10px rgba(0, 123, 255, 0.4);
}
.popup-box.dev-box h4 {
  font-size: 20px;
  color: #007bff;
  font-weight: 700;
  margin-bottom: 6px;
}
.popup-box.dev-box p {
  font-size: 15px;
  color: #555;
  margin-bottom: 10px;
  line-height: 1.5;
}
#closeDevPopup {
  position: absolute;
  top: 10px;
  right: 15px;
  cursor: pointer;
  font-size: 24px;
  color: #888;
  transition: color 0.3s ease;
}
#closeDevPopup:hover {
  color: #ff4d4d;
}

/* === Animations === */
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}

@keyframes slideDown {
  from { opacity: 0; transform: translateY(-30px); }
  to { opacity: 1; transform: translateY(0); }
}


/* PHOTO CIRCLE */

#devPhoto {
  width: 150px;
  height: 150px;
  object-fit: cover;
  border-radius: 50%;
  border: 3px solid #000;
  margin-bottom: 10px;
}

  </style>
</head>

<body>
<!-- ✅ FIXED LOGO HEADER -->
  <div class="logo-header">
    <img src="yihyun90.png" alt="Company Logo">
  </div>

<div class="container">

  <!-- USER LOGIN/REGISTER -->
  <div id="userPage" class="auth-container">
    <div class="auth-box">
      <!-- LOGIN -->
      <div class="form-box" id="loginForm">
        <h2>LOGIN</h2>
        <form action="login.php" method="POST" id="loginFormElement">
          <input type="text" name="username" id="loginUsername" placeholder="username" required>
          <input type="password" name="password" id="loginPassword" placeholder="password" required>
          <button class="btn primary" id="loginBtn" type="submit">Login</button>
        </form>
        <p>Don't have an account? <button id="tabRegister" class="switch-btn" type="button">Sign up</button></p>
        <p class="link" id="goToAdminLogin">Admin Login</p>
      </div>

      <!-- REGISTER -->
      <div class="form-box hidden fade" id="registerForm">
        <h2>REGISTER</h2>
        <form action="register.php" method="POST" id="registerFormElement">
          <input type="text" name="username" id="regUsername" placeholder="username" required>
          <input type="password" name="password" id="regPassword" placeholder="password" required>
          <button class="btn secondary" id="registerBtn" type="submit">Register</button>
        </form>
        <p>Already have an account? <button id="tabLogin" class="switch-btn" type="button">Login</button></p>
      </div>

      <div class="welcome-side" id="userWelcome">
      </div>
    </div>
  </div>

  <!-- USER TRACKER -->
  <div id="trackerPage" class="hidden">
    <h2 class="center-text">WORKFORCE ATTENDANCE</h2>
    <p class="center-text">Welcome, <span id="currentUser"></span> 🚀</p>
    <select id="status">
      <option value="Present">Present</option>
    </select>
    <button class="btn primary" id="markBtn">Attendance</button>

    <h3>Your Attendance</h3>
    <table id="attendanceTable">
      <tr><th>Date</th><th>Status</th><th>Approved</th><th>On Leave</th><th>Absent</th></tr>
    </table>

    <button class="btn danger" id="logoutBtn">Logout</button>
  </div>

  <!-- ADMIN LOGIN -->
  <div id="adminLoginPage" class="auth-container hidden">
    <div class="auth-box">
      <div class="form-box" id="adminForm">
        <h2>ADMIN LOGIN</h2>
        <input type="text" id="adminUsername" placeholder="Admin Username">
        <input type="password" id="adminPassword" placeholder="Admin Password">
        <button class="btn primary" id="adminLoginBtn">Login as Admin</button>
        <p><button id="backToUserLogin" class="switch-btn">Back to User Login</button></p>
      </div>
      <div class="welcome-side admin-welcome">
      </div>
    </div>
  </div>

  <!-- ADMIN PAGE -->
  <div id="adminPage" class="hidden">
    <h2>Admin Panel - Employee Attendance</h2>
    <table id="adminTable">
      <tr>
        <th>Employee</th>
        <th>Status</th>
        <th>Date</th>
        <th>Approved</th>
        <th>On Leave</th>
        <th>Absent</th>
        <th>Action</th>
      </tr>
    </table>

    <h3>Set Attendance</h3>
    <select id="attendanceUser"></select>
    <input type="date" id="attendanceDate" value="">
    <select id="attendanceStatus">
      <option value="">Select Status</option>
      <option value="Present">Present</option>
      <option value="On Leave">On Leave</option>
      <option value="Absent">Absent</option>
    </select>
    <button class="btn primary" id="setAttendanceBtn">Set Attendance</button>

    <button class="btn primary" id="viewCountBtn">View Attendance Summary</button>
    <button class="btn warning" id="viewReportsBtn">View User Reports</button>
    <button class="btn danger" id="adminLogout">Logout</button>
  </div>

  <!-- ADMIN SUMMARY -->
  <div id="attendanceSummaryPage" class="hidden">
    <div class="summary-header">
      <h2>Admin Attendance Summary</h2>
      <select id="summaryDateFilter"></select>
    </div>
    <table id="summaryTable" class="summary-table">
      <tr>
        <th>Name</th>
        <th>Status</th>
        <th>Approved</th>
        <th>On Leave</th>
        <th>Absent</th>
      </tr>
    </table>
    <button class="btn danger" id="backToAdminBtn">Back to Admin</button>
  </div>

  <!-- POPUPS -->
  <div id="editPopup" class="hidden popup-overlay">
    <div class="popup-box">
      <h3 id="editPopupText"></h3>
      <div class="popup-actions">
        <button class="approve-btn">Approve</button>
        <button class="unapprove-btn">Unapprove</button>
        <button class="change-date-btn">Change Date</button>
        <button class="cancel-btn">Cancel</button>
      </div>
    </div>
  </div>

  <div id="popup" class="hidden"></div>

  <div id="deleteConfirmPopup" class="hidden popup-overlay">
    <div class="popup-box">
      <h3>Are you sure you want to delete this user?</h3>
      <div class="popup-actions">
        <button id="confirmDeleteBtn" class="btn danger">Yes</button>
        <button id="cancelDeleteBtn" class="btn secondary">No</button>
      </div>
    </div>
  </div>
</div>

<!-- === CHATBOT & ABOUT US & REPORT === -->
<div id="chatbotIcon">🤖</div>
<div id="reportBtn">⚠️</div>


<!-- ✅ NEW: ABOUT US Floating Button -->
<div id="aboutUsBtn">👥</div>

<!-- ✅ NEW: ABOUT US Panel -->
<div id="aboutUsPanel" class="hidden">
  <h3>About Us</h3>
  <ul>
    <li data-member="yihyun">Yihyun</li>
    <li data-member="jasmine">Jasmine</li>
    <li data-member="john">John</li>
  </ul>
</div>

<!-- ✅ NEW: Developer Popup -->
<div id="devPopup" class="hidden popup-overlay">
  <div class="popup-box dev-box">
    <span id="closeDevPopup">&times;</span>
    <img id="devPhoto" src="" alt="Developer Photo">
    <h3 id="devName"></h3>
    <p id="devPosition"></p>
    <p id="devDescription"></p>
  </div>
</div>


<div id="chatbotContainer" class="hidden">
  <div id="chatbotHeader">
    Chatbot ng Group 9 🤖 
    <span id="refreshChat" style="margin-right: 10px; cursor: pointer;">🔄</span>
    <span id="closeChat" style="cursor: pointer;">✖</span>
  </div>
  <div id="chatbotMessages"></div>
  <div id="chatbotInputArea">
    <input type="text" id="chatbotInput" placeholder="Type your question...">
    <button id="chatbotSend">Send</button>
  </div>
</div>





<!-- Report Modal -->
<div id="reportModal">
  <div id="reportContent">
    <h3>Report an Error</h3>
    <textarea id="reportText" placeholder="Describe the error..."></textarea>
    <button id="submitReport">Submit</button>
    <button id="closeReport">Cancel</button>
  </div>
</div>

<!-- ADMIN REPORTS MODAL -->
<div id="reportsModal" class="hidden" style="position:fixed;top:0;left:0;width:100%;height:100%;
background:rgba(0,0,0,0.5);display:flex;justify-content:center;align-items:center;z-index:20000;">
  <div style="background:#fff;padding:20px;border-radius:12px;width:90%;max-width:700px;">
    <h2>User Reports</h2>
    <table id="reportsTable" style="width:100%;border-collapse:collapse;margin-top:10px;">
      <tr>
        <th>User</th>
        <th>Report</th>
        <th>Date</th>
      </tr>
    </table>
    <button style="margin-top:10px;" class="btn danger" id="closeReportsBtn">Close</button>
  </div>
</div>

<script src="script.js"></script>

<script>
document.addEventListener("DOMContentLoaded", () => {

  // === REPORT BUTTON (USER SIDE) ===
  const reportBtn = document.getElementById("reportBtn");
  const reportModal = document.getElementById("reportModal");
  const closeReport = document.getElementById("closeReport");
  const submitReport = document.getElementById("submitReport");
  const reportText = document.getElementById("reportText");

  if (reportBtn) reportBtn.addEventListener("click", () => reportModal.classList.add("show"));
  if (closeReport) closeReport.addEventListener("click", () => reportModal.classList.remove("show"));

  if (submitReport) {
    submitReport.addEventListener("click", () => {
      const text = reportText.value.trim();
      if (text === "") return alert("Please describe the error.");

      fetch("save_report.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "report=" + encodeURIComponent(text)
      })
      .then(res => res.text())
      .then(response => {
        response = response.trim(); // REMOVE HIDDEN WHITESPACE
        if (response === "success") {
          alert("Report submitted! ✅");
          reportText.value = "";
          reportModal.classList.remove("show");
        } else {
          alert("❌ Error submitting report: " + response);
        }
      }).catch(err => {
        console.error(err);
        alert("❌ Error submitting report.");
      });
    });
  }

}); // ← **IMPORTANT! DON'T DELETE THIS**

  // === ADMIN REPORT VIEWER ===
const viewReportsBtn = document.getElementById("viewReportsBtn");
const reportsModal = document.getElementById("reportsModal");
const closeReportsBtn = document.getElementById("closeReportsBtn");
const reportsTable = document.getElementById("reportsTable");

if (viewReportsBtn) {
  viewReportsBtn.addEventListener("click", () => {
    fetch("get_reports.php")
      .then(res => res.json())
      .then(data => {
        reportsTable.innerHTML = `
          <tr>
            <th>User</th>
            <th>Report</th>
            <th>Date</th>
          </tr>
        `;

        data.forEach(r => {
          const row = document.createElement("tr");
          row.innerHTML = `
            <td>${r.username}</td>
            <td>${r.report_text}</td>
            <td>${r.date_submitted}</td>
          `;
          reportsTable.appendChild(row);
        });

        reportsModal.classList.remove("hidden");
      }).catch(err => {
        console.error(err);
        alert("Error loading reports.");
      });
  });
}

if (closeReportsBtn) {
  closeReportsBtn.addEventListener("click", () => {
    reportsModal.classList.add("hidden");
  });
}

// === CHATBOT (REPLACED WITH YOUR PROVIDED BOT LOGIC, adapted to page IDs) ===
const chatbotIcon = document.getElementById('chatbotIcon');
const chatbotContainer = document.getElementById('chatbotContainer');
const chatbotMessages = document.getElementById('chatbotMessages');
const chatbotInput = document.getElementById('chatbotInput');
const chatbotSend = document.getElementById('chatbotSend');
const closeChat = document.getElementById('closeChat');

let chatHistory = [];

function renderMessages() {
  chatbotMessages.innerHTML = '';
  chatHistory.forEach(m => {
    const msg = document.createElement('div');
    msg.className = m.sender === 'user' ? 'chat-user' : 'chat-bot';
    msg.textContent = m.text;
    chatbotMessages.appendChild(msg);
  });
  chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
}

function addMessage(sender, text) {
  chatHistory.push({ sender, text });
  renderMessages();
}

// This is the keyword-based generateResponse you provided (kept and slightly adapted)
function generateResponse(input) {
  const text = input.toLowerCase();

  if (/\b(hello|hi|hey|good day|sup)\b/.test(text))
    return "Hello there! 👋 Welcome to the Workforce Presence Tracker. How can I assist you today?";
  if (/\b(who.*(made|created|developed|built|behind)|creator|developer|author|programmer)\b/.test(text))
    return "This Workforce Presence Tracker system was developed by our dedicated Web Development Team 👨‍💻👩‍💻.";
  if (/\b(about|what is|explain|project|system|tracker)\b/.test(text))
    return "The Workforce Presence Tracker is a web-based attendance monitoring system that helps track employee presence efficiently 🕒.";
  if (/\b(purpose|goal|objective|why|reason)\b/.test(text))
    return "The goal of this project is to simplify and digitize attendance tracking for organizations 📊.";
  if (/\b(team|members|developers|designer|people behind|contributors)\b/.test(text))
    return "Our team consists of skilled web developers, designers, and a project manager working together with passion 💪.";
  if (/\b(technology|technologies|tools|language|framework|stack|used)\b/.test(text))
    return "We built this project using HTML, CSS, and JavaScript for the frontend, and PHP + MySQL for the backend 💻.";
  if (/\b(feature|features|functions|capabilities|what can it do)\b/.test(text))
    return "Our system includes login, attendance tracking, employee management, and an admin dashboard ⚙️.";
  if (/\b(contact|reach|email|message|communicate)\b/.test(text))
    return "You can reach our team via our official contact page or email 📩.";
  if (/\b(error|bug|problem|issue|crash|fix)\b/.test(text))
    return "If you encounter any issues, please refresh the page or contact our technical support 🧑‍🔧.";
  if (/\b(where|located|from|office)\b/.test(text))
    return "Our development team collaborates remotely from various locations 🌍.";
  if (/\b(how).*(work|function|operate|process)\b/.test(text))
    return "The system automatically records employee logins and logouts and updates the admin dashboard in real time ⏱️.";
  if (/\b(login|register|sign in|sign up|account)\b/.test(text))
    return "Employees can securely log in or register using their account credentials 🔐.";
  if (/\b(admin|administrator|manager|control)\b/.test(text))
    return "The admin manages employee data, attendance logs, and approves absences or leaves 🧾.";
  if (/\b(attendance|present|absent|on leave|tracker)\b/.test(text))
    return "The attendance module automatically tracks which employees are present, on leave, or absent 📅.";
  if (/\b(database|data|storage|records|save)\b/.test(text))
    return "All records are securely stored in a MySQL database with proper authentication 🔒.";
  if (/\b(version|update|release)\b/.test(text))
    return "This is version 1.0 of our Workforce Presence Tracker chatbot 🤖. Stay tuned for updates!";
  if (/\b(thank|thanks|thank you)\b/.test(text))
    return "You're very welcome! 😊 Always happy to help.";
  if (/\b(bye|goodbye|see you|take care)\b/.test(text))
    return "Goodbye! 👋 Have a productive day ahead!";
  if (/\b(good morning)\b/.test(text))
    return "Good morning! ☀️ Hope your day is going great!";
  if (/\b(good night)\b/.test(text))
    return "Good night! 🌙 Rest well! 😴";

  return "Hmm 🤔 I’m not sure I understand that. You can ask me about the project, the team, or its features!";
}

// CHATBOT toggle (open/close) and initial greeting
chatbotIcon.addEventListener('click', () => {
  chatbotContainer.classList.toggle('hidden');
  if (!chatbotContainer.classList.contains('hidden')) {
    if (chatHistory.length === 0) {
      addMessage('bot', '👋 Hello! I am your helper bot. Ask me about login, register, or attendance!');
    } else {
      renderMessages();
    }
    chatbotInput.focus();
  }
});

closeChat.addEventListener('click', () => chatbotContainer.classList.add('hidden'));

// Send with Enter key
chatbotInput.addEventListener('keydown', (e) => {
  if (e.key === 'Enter') {
    const userMessage = chatbotInput.value.trim();
    if (!userMessage) return;
    addMessage('user', userMessage);
    let botResponse = generateResponse(userMessage);
    addMessage('bot', botResponse);
    chatbotInput.value = '';
  }
});

// Send with Send button
chatbotSend.addEventListener('click', () => {
  const text = chatbotInput.value.trim();
  if (!text) return;
  addMessage('user', text);
  chatbotInput.value = '';
  setTimeout(() => {
    addMessage('bot', generateResponse(text));
  }, 500);
});

// === CHAT REFRESH BUTTON ===
const refreshChat = document.getElementById("refreshChat");

refreshChat.addEventListener("click", () => {
  chatbotMessages.innerHTML = ""; // Clear chat display
  chatHistory = []; // Reset stored messages

  // Optional: Show greeting again after refresh
  addMessage('bot', '👋 Hello again! I am your helper bot. How can I assist you?');
});



  const aboutUsBtn = document.getElementById("aboutUsBtn");
  const aboutUsPanel = document.getElementById("aboutUsPanel");
  const devPopup = document.getElementById("devPopup");
  const closeDevPopup = document.getElementById("closeDevPopup");
  const devPhoto = document.getElementById("devPhoto");
  const devName = document.getElementById("devName");
  const devPosition = document.getElementById("devPosition");
  const devDescription = document.getElementById("devDescription");

  // Developer Data
  const developers = {
    yihyun: {
      photo: "yihyun1222.png",
      name: "Yihyun Kim",
      position: "UI/UX Designer",
      description: "Yihyun focuses on the visual design and user experience of the system, ensuring a clean and intuitive interface."
    },
    jasmine: {
      photo: "jasmine.jpg",
      name: "Jasmine Esto",
      position: "Front-end Developer",
      description: "Jasmine specializes in crafting responsive layouts and smooth interactions using HTML, CSS, and JavaScript."
    },
    john: {
      photo: "john.jpg",
      name: "John Reyes",
      position: "Back-end Developer",
      description: "John manages the PHP and MySQL integration to make sure all data is securely processed and stored."
    }
  };

  // Toggle About Us panel
  aboutUsBtn.addEventListener("click", () => {
    aboutUsPanel.classList.toggle("hidden");
  });

  // Click on member name
  aboutUsPanel.querySelectorAll("li").forEach(li => {
    li.addEventListener("click", () => {
      const member = developers[li.dataset.member];
      if (!member) return;

      devPhoto.src = member.photo;
      devName.textContent = member.name;
      devPosition.textContent = member.position;
      devDescription.textContent = member.description;

      devPopup.classList.remove("hidden");
    });
  });

  // Close popup
  closeDevPopup.addEventListener("click", () => devPopup.classList.add("hidden"));
  devPopup.addEventListener("click", (e) => {
    if (e.target === devPopup) devPopup.classList.add("hidden");
  });



</script>
</body>
</html>