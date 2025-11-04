document.addEventListener('DOMContentLoaded', () => {
    const chatIcon = document.getElementById('chatIcon');
    const chatContainer = document.getElementById('chatContainer');
    const closeChat = document.getElementById('closeChat');
    const refreshChat = document.getElementById('refreshChat');
    const sendBtn = document.getElementById('sendBtn');
    const userInput = document.getElementById('userInput');
    const chatBody = document.getElementById('chatBody');

    // Toggle chat visibility
    chatIcon.addEventListener('click', () => {
      chatContainer.classList.toggle('show');
    });

    closeChat.addEventListener('click', () => {
      chatContainer.classList.remove('show');
    });

    // 🔁 Refresh Chat Button
    refreshChat.addEventListener('click', () => {
      chatBody.innerHTML = `<div class="bot-message">👋 Hello! How can I help you today?</div>`;
      userInput.value = '';
    });

    sendBtn.addEventListener('click', sendMessage);
    userInput.addEventListener('keypress', (e) => {
      if (e.key === 'Enter') sendMessage();
    });

    function sendMessage() {
      const message = userInput.value.trim();
      if (message === '') return;

      appendMessage('user', message);
      userInput.value = '';

      setTimeout(() => {
        const response = generateResponse(message);
        appendMessage('bot', response);
      }, 700);
    }

    function appendMessage(sender, text) {
      const msgDiv = document.createElement('div');
      msgDiv.classList.add(sender === 'user' ? 'user-message' : 'bot-message');
      msgDiv.textContent = text;
      chatBody.appendChild(msgDiv);
      chatBody.scrollTop = chatBody.scrollHeight;
    }

    // 🧠 Keyword-based chatbot logic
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
  });