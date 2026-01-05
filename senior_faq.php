<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Golden Shield User FAQ</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="icon" type="image/x-icon" href="{{ url_for('static', filename='logo.png') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet"/>
  <style>
    body {
      font-family: "Inter", sans-serif;
      margin: 0;
      padding-bottom: 64px; /* space for fixed bottom footer */
      background-color: #e6f0ff;
      color: black;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      zoom: 125%;
    }
    main {
      flex-grow: 1;
      max-width: 900px;
      margin-left: auto;
      margin-right: auto;
      padding: 1.5rem;
      width: 100%;
      box-sizing: border-box;
      overflow-y: auto;
      transition: transform 0.2s ease;
      transform-origin: top center;
      min-height: 600px;
      height: 600px;
      display: flex;
      flex-direction: column;
    }
    #chatContainer {
      border: 1px solid #e5e7eb;
      border-radius: 0.5rem;
      padding: 0.75rem;
      color: black;
      max-width: 100%;
      flex-grow: 1;
      overflow-y: auto;
      display: flex;
      flex-direction: column;
      margin-bottom: 0.5rem;
    }
    footer {
      position: fixed;
      bottom: 0;
      left: 0;
      width: 100%;
      background-color: white;
      border-top: 1px solid #e6e8f0;
      display: flex;
      justify-content: space-around;
      align-items: center;
      padding: 0.75rem 0;
      text-align: center;
      font-size: 0.75rem;
      color: #374151; /* text-slate-900 */
      z-index: 10;
    }
    footer button {
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 0.5rem 1.25rem;
      font-size: 0.875rem;
      color: #374151;
      background: none;
      border: none;
      cursor: pointer;
      border-radius: 0.5rem;
      transition: background-color 0.2s ease;
    }
    footer button[aria-current="page"] {
      color: #2563eb;
      font-weight: 600;
      background-color: rgba(37, 99, 235, 0.125);
    }
    footer button:hover:not([aria-current="page"]) {
      background-color: #f3f4f6;
    }
    footer button i {
      margin-bottom: 0.25rem;
      font-size: 1.25rem;
    }
    @media (min-width: 640px) {
      footer {
        font-size: 0.875rem;
        padding: 1rem 0;
      }
      footer button {
        padding: 0.75rem 1.25rem;
        font-size: 1rem;
      }
      footer button i {
        font-size: 1.5rem;
      }
    }
    #inputArea {
      display: flex;
      gap: 0.5rem;
      border-top: 1px solid #e5e7eb;
      padding-top: 0.5rem;
      background: white;
      flex-shrink: 0;
      order: 1;
    }
    #questionInput {
      flex-grow: 1;
      border: 1px solid #e5e7eb;
      border-radius: 0.375rem 0 0 0.375rem;
      padding: 0.75rem 1rem;
      font-size: 0.875rem;
      color: #6b7280;
      outline: none;
    }
    #questionInput:focus {
      border-color: #3b82f6;
      box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.5);
    }
    #sendButton {
      background-color: #2563eb;
      color: white;
      padding: 0 1rem;
      border-radius: 0 0.375rem 0.375rem 0;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      border: none;
      transition: background-color 0.2s ease;
      height: 48px; /* increased height */
      min-width: 48px;
    }
    #sendButton:hover {
      background-color: #1e40af;
    }
    #quickButtons {
      display: flex;
      gap: 0.5rem;
      margin-top: 0.5rem;
      background: white;
      padding-top: 0.5rem;
      border-top: 1px solid #e5e7eb;
      flex-shrink: 0;
      order: 0;
    }
    #quickButtons button {
      flex-grow: 1;
      border: 1px solid #e5e7eb;
      border-radius: 0.375rem;
      padding: 0.5rem 0.75rem;
      font-size: 0.875rem;
      font-weight: 600;
      color: black;
      background: white;
      cursor: pointer;
      transition: background-color 0.2s ease;
      text-align: center;
    }
    #quickButtons button:hover {
      background-color: #f9fafb;
    }
  </style>
  <script>
    let zoomLevel = 1;
    function zoomContent(increment) {
      zoomLevel += increment;
      if (zoomLevel < 0.5) zoomLevel = 0.5;
      if (zoomLevel > 3) zoomLevel = 3;
      const main = document.querySelector("main");
      main.style.transform = `scale(${zoomLevel})`;
      const zoomText = document.getElementById("zoomText");
      if (zoomText) {
        zoomText.textContent = Math.round(zoomLevel * 100) + "%";
      }
    }

    function setInputValue(text) {
      const input = document.getElementById('questionInput');
      input.value = text;
      input.focus();
    }

function handleSubmit(event) {
  event.preventDefault();
  const input = document.getElementById('questionInput');
  const chatContainer = document.getElementById('chatContainer');
  const question = input.value.trim();
  if (!question) return;

  const savedLang = localStorage.getItem("language") || "en";
  const t = translations[savedLang];

  // User bubble
  const userBubble = document.createElement('div');
  userBubble.className = 'self-end bg-blue-600 text-white rounded-lg px-4 py-2 max-w-[80%] mb-2 flex justify-between items-center';
  userBubble.innerHTML = `<span>${question}</span>`;
  if (savedLang === "en") {
    userBubble.innerHTML += `<i class="fas fa-volume-up ml-2 cursor-pointer text-white opacity-75 hover:opacity-100"
           onclick="readMessage('${question.replace(/'/g, "\\'")}')"></i>`;
  }
  chatContainer.appendChild(userBubble);

  // Answer
  let answer = t.answers.default;
  if (question === t.quick1) answer = t.answers.quick1;
  else if (question === t.quick2) answer = t.answers.quick2;

  // Bot bubble
  const botBubble = document.createElement('div');
  botBubble.className = 'self-start bg-gray-200 text-black rounded-lg px-4 py-2 max-w-[80%] mb-2 flex justify-between items-center';
  botBubble.innerHTML = `<span>${answer}</span>`;
  if (savedLang === "en") {
    botBubble.innerHTML += `<i class="fas fa-volume-up ml-2 cursor-pointer text-gray-500 hover:text-gray-700"
           onclick="readMessage('${answer.replace(/'/g, "\\'")}')"></i>`;
  }
  chatContainer.appendChild(botBubble);

  chatContainer.scrollTop = chatContainer.scrollHeight;
  input.value = '';
  input.focus();
}

  </script>
</head>
<body>
  <header class="flex items-center justify-between px-4 sm:px-6 md:px-8 py-4 border-b border-gray-200 bg-white">
    <div class="flex items-center space-x-2">
      <svg class="w-5 h-5 sm:w-6 sm:h-6 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 2L4 5v6c0 5.25 3.75 10 8 11 4.25-1 8-5.75 8-11V5l-8-3z"></path>
      </svg>
      <span class="font-semibold text-blue-600 text-base sm:text-lg select-none">Golden Shield</span>
    </div>
    <nav class="flex items-center space-x-2 sm:space-x-4 text-blue-600">
      <button aria-label="Menu" class="text-blue-600 hover:text-blue-700 focus:outline-none">
        <i class="fas fa-list-ul fa-lg"></i>
      </button>
      <button aria-label="Zoom out" class="w-7 h-7 sm:w-8 sm:h-8 rounded-full border border-blue-200 flex items-center justify-center text-blue-600 hover:bg-blue-50 focus:outline-none" onclick="zoomContent(-0.1)">
        <span class="text-xl sm:text-2xl leading-none select-none">−</span>
      </button>
      <div class="hidden sm:flex items-center space-x-2 px-2 select-none">
        <div class="w-14 h-3 rounded-full bg-blue-200 relative">
          <div class="absolute top-0 left-0 h-3 w-7 rounded-full bg-blue-600" style="left: 25%;"></div>
        </div>
      </div>
      <button aria-label="Zoom in" class="w-7 h-7 sm:w-8 sm:h-8 rounded-full border border-blue-200 flex items-center justify-center text-blue-600 hover:bg-blue-50 focus:outline-none" onclick="zoomContent(0.1)">
        <span class="text-xl sm:text-2xl leading-none select-none">+</span>
      </button>
      <span id="zoomText" class="text-xs sm:text-sm select-none">100%</span>
      <!-- <button aria-label="Sound" class="w-8 h-8 sm:w-10 sm:h-10 rounded-full border border-blue-300 flex items-center justify-center text-blue-600 hover:bg-blue-50 focus:outline-none" onclick="narrateDescriptions()">
        <i class="fas fa-volume-up fa-lg"></i>
      </button> -->
      <!-- <button aria-label="Call" class="w-8 h-8 sm:w-10 sm:h-10 rounded-full border border-red-300 flex items-center justify-center text-red-400 hover:bg-red-50 focus:outline-none">
        <i class="fas fa-phone fa-lg"></i>
      </button> -->
    </nav>
  </header>

    <main class="flex-grow p-6 max-w-[900px] mx-auto bg-white min-h-[600px] h-[600px] flex flex-col">
    <div id="chatContainer" class="border border-gray-200 rounded-lg p-3 text-sm text-black max-w-full flex-1 overflow-y-auto flex flex-col mb-2" aria-live="polite">
      <h2 style="font-size: 25px; font-weight: bold;">
        <i class="far fa-comment-alt mb-1"></i> Frequently Asked Questions
      </h2><br>

      <div class="bg-gray-100 rounded-lg px-4 py-2 max-w-[80%] mb-2 flex justify-between items-center">
        <span>Hello! I'm here to help you with any questions about Golden Shield. What would you like to know?</span>
        <i class="fas fa-volume-up ml-2 cursor-pointer text-gray-500 hover:text-gray-700"
           onclick="readMessage(this.previousElementSibling.innerText)"></i>
      </div>
    </div>

    <div id="quickButtons" class="flex gap-2 w-full mb-2 order-1">
      <button type="button"></button>
      <button type="button"></button>
    </div>


    <form id="questionForm" class="flex items-center max-w-full order-0" onsubmit="handleSubmit(event)">
      <input id="questionInput" type="text" placeholder="Type your question here..." class="flex-grow border border-gray-200 rounded-l-lg py-3 px-4 text-sm text-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500" autocomplete="off" />
      <button id="sendButton" type="submit" aria-label="Send question">
        <i class="fas fa-paper-plane text-white"></i>
      </button>
    </form>
  </main>

  <footer class="fixed bottom-0 left-0 w-full bg-white border-t border-[#e6e8f0] flex justify-around items-center py-3 text-center text-xs sm:text-sm text-slate-900 z-10">
    <a href="senior_dashboard.php" class="flex flex-col items-center px-4 py-2">
      <i class="fas fa-home mb-1"></i> Home
    </a>
    <a href="senior_announcements.php" class="flex flex-col items-center px-4 py-2">
      <i class="fas fa-bullhorn mb-1"></i> Announcements
    </a>
    <a href="senior_settings.php" class="flex flex-col items-center px-4 py-2">
      <i class="fas fa-cog mb-1"></i> Settings
    </a>
    <a href="senior_help.php" class="flex flex-col items-center px-4 py-2">
      <i class="fas fa-question-circle mb-1"></i> Help
    </a>
    <a href="senior_faq.php" class="flex flex-col items-center text-[#2563eb] font-semibold bg-[#2563eb] bg-opacity-20 rounded-lg px-4 py-2">
      <i class="far fa-comment-alt mb-1"></i> FAQ
    </a>
    <a href="logout.php" class="flex flex-col items-center px-4 py-2">
      <i class="fas fa-sign-out-alt mb-1"></i> Logout
    </a>
  </footer>

  <script>
    const translations = {
      en: {
        faqTitle: "Frequently Asked Questions",
        faqIntro: "Hello! I'm here to help you with any questions about Golden Shield. What would you like to know?",
        quick1: "Why can't I access certain websites?",
        quick2: "What is Government Website?",
        answers: {
          quick1: "Some websites may be blocked because they are flagged as harmful, unsafe, or restricted by your guardian's filtering settings.",
          quick2: "An official government website is a site managed and maintained by a government agency or authority, providing accurate and trustworthy information or services. It usually ends with domains like .gov or its country-specific equivalent, ensuring authenticity and credibility.",
          default: "Sorry, I don't have an answer for that right now."
        },
        footer: { home:"Home", announcements:"Announcements", settings:"Settings", help:"Help", faq:"FAQ", logout:"Logout" },
        lang: "en-US"
      },
      tl: {
        faqTitle: "Mga Madalas Itanong",
        faqIntro: "Kamusta! Narito ako upang tulungan ka sa anumang tanong tungkol sa Golden Shield. Ano ang nais mong malaman?",
        quick1: "Bakit hindi ko ma-access ang ilang website?",
        quick2: "Ano ang Website ng Pamahalaan?",
        answers: {
          quick1: "Maaaring hinarangan ang ilang website dahil natukoy silang mapanganib, hindi ligtas, o pinigilan ayon sa mga setting ng sistema.",
          quick2: "Ang isang opisyal na website ng pamahalaan ay pinamamahalaan ng isang ahensya ng gobyerno at nagbibigay ng maaasahang impormasyon o serbisyo. Kadalasan nagtatapos ito sa .gov o katumbas na domain ng bansa.",
          default: "Paumanhin, wala pa akong sagot para doon sa ngayon."
        },
        footer: { home:"Bahay", announcements:"Mga Anunsyo", settings:"Mga Setting", help:"Tulong", faq:"FAQ", logout:"Logout" },
        lang: "fil-PH"
      }
    };

    function readMessage(text) {
      const savedLang = localStorage.getItem("language") || "en";
      if (savedLang === "tl") return; // Disable speech in Tagalog

      if ('speechSynthesis' in window) {
        const utterance = new SpeechSynthesisUtterance(text);
        utterance.lang = translations[savedLang].lang;
        speechSynthesis.cancel();
        speechSynthesis.speak(utterance);
      }
    }

    function setInputValue(text) {
      const input = document.getElementById('questionInput');
      input.value = text;
      input.focus();
    }

    function handleSubmit(event) {
      event.preventDefault();
      const input = document.getElementById('questionInput');
      const chatContainer = document.getElementById('chatContainer');
      const question = input.value.trim();
      if (!question) return;

      const savedLang = localStorage.getItem("language") || "en";
      const t = translations[savedLang];

      // User bubble with audio
      const userBubble = document.createElement('div');
      userBubble.className = 'self-end bg-blue-600 text-white rounded-lg px-4 py-2 max-w-[80%] mb-2 flex justify-between items-center';
      userBubble.innerHTML = `<span>${question}</span>
        <i class="fas fa-volume-up ml-2 cursor-pointer text-white opacity-75 hover:opacity-100"
           onclick="readMessage('${question.replace(/'/g, "\\'")}')"></i>`;
      chatContainer.appendChild(userBubble);

      // Answer
      let answer = t.answers.default;
      if (question === t.quick1) answer = t.answers.quick1;
      else if (question === t.quick2) answer = t.answers.quick2;

      // Bot bubble with audio
      const botBubble = document.createElement('div');
      botBubble.className = 'self-start bg-gray-200 text-black rounded-lg px-4 py-2 max-w-[80%] mb-2 flex justify-between items-center';
      botBubble.innerHTML = `<span>${answer}</span>
        <i class="fas fa-volume-up ml-2 cursor-pointer text-gray-500 hover:text-gray-700"
           onclick="readMessage('${answer.replace(/'/g, "\\'")}')"></i>`;
      chatContainer.appendChild(botBubble);

      chatContainer.scrollTop = chatContainer.scrollHeight;
      input.value = '';
      input.focus();
    }

function applyTranslation(lang) {
  const t = translations[lang];

  // FAQ Title
  const faqTitle = document.querySelector("#chatContainer h2");
  if (faqTitle) faqTitle.innerHTML = `<i class="far fa-comment-alt mb-1"></i> ${t.faqTitle}`;

  // Intro
  const introMsg = document.querySelector("#chatContainer .bg-gray-100 span");
  const introIcon = document.querySelector("#chatContainer .bg-gray-100 i");
  if (introMsg) introMsg.innerText = t.faqIntro;

  if (introIcon) {
    if (lang === "tl") {
      introIcon.style.display = "none"; // hide speaker
    } else {
      introIcon.style.display = "inline-block";
    }
  }

  // Quick buttons
  const quickBtns = document.querySelectorAll("#quickButtons button");
  if (quickBtns.length >= 2) {
    quickBtns[0].innerText = t.quick1;
    quickBtns[0].onclick = () => setInputValue(t.quick1);
    quickBtns[1].innerText = t.quick2;
    quickBtns[1].onclick = () => setInputValue(t.quick2);
  }

  // Footer
  const footerLinks = document.querySelectorAll("footer a");
  if (footerLinks.length >= 6) {
    footerLinks[0].lastChild.textContent = t.footer.home;
    footerLinks[1].lastChild.textContent = t.footer.announcements;
    footerLinks[2].lastChild.textContent = t.footer.settings;
    footerLinks[3].lastChild.textContent = t.footer.help;
    footerLinks[4].lastChild.textContent = t.footer.faq;
    footerLinks[5].lastChild.textContent = t.footer.logout;
  }
}

    window.onload = () => {
      const savedLang = localStorage.getItem("language") || "en";
      applyTranslation(savedLang);
    };
  </script>
</body>
</html>
