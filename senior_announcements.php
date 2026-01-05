<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Golden Shield Announcements</title>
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
      max-width: 768px; /* max width for larger screens */
      margin-left: auto;
      margin-right: auto;
      padding: 1.5rem;
      width: 100%;
      box-sizing: border-box;
      overflow-y: auto;
      transition: transform 0.2s ease;
      transform-origin: top center;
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
    .announcement-card {
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .announcement-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    .loading {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 200px;
    }
    .loading-spinner {
      border: 4px solid #f3f3f3;
      border-top: 4px solid #2563eb;
      border-radius: 50%;
      width: 40px;
      height: 40px;
      animation: spin 1s linear infinite;
    }
    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
  </style>
  <script>
    let zoomLevel = 1;
    let currentLanguage = "en";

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

    // Function to fetch announcements from the database
    async function fetchAnnouncements() {
      try {
        // Show loading state
        document.getElementById('announcements-container').innerHTML = `
          <div class="loading">
            <div class="loading-spinner"></div>
          </div>
        `;
        
        // In a real implementation, this would be an API endpoint that queries your database
        // For demonstration, we'll use a simulated API call
        const response = await fetch('api/announcements.php');
        
        if (!response.ok) {
          throw new Error('Failed to fetch announcements');
        }
        
        const announcements = await response.json();
        displayAnnouncements(announcements);
      } catch (error) {
        console.error('Error fetching announcements:', error);
        document.getElementById('announcements-container').innerHTML = `
          <div class="text-center py-8">
            <i class="fas fa-exclamation-triangle text-yellow-500 text-4xl mb-4"></i>
            <p class="text-gray-700" id="errorMessage">Unable to load announcements. Please try again later.</p>
            <button onclick="fetchAnnouncements()" class="mt-4 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
              <span id="retryButton">Retry</span>
            </button>
          </div>
        `;
      }
    }

    // Function to display announcements
    function displayAnnouncements(announcements) {
      const container = document.getElementById('announcements-container');
      
      if (announcements.length === 0) {
        container.innerHTML = `
          <div class="text-center py-8">
            <i class="far fa-bell text-gray-400 text-4xl mb-4"></i>
            <p class="text-gray-700" id="noAnnouncementsMessage">No announcements at this time.</p>
          </div>
        `;
        return;
      }
      
      container.innerHTML = announcements.map(announcement => `
        <div class="announcement-card bg-white rounded-lg border border-[#a9c5ff] p-6 mb-4">
          <div class="flex justify-between items-start mb-3">
            <h3 class="text-lg font-semibold text-blue-800">${announcement.title}</h3>
            <span class="text-sm text-gray-500">${formatDate(announcement.date)}</span>
          </div>
          <p class="text-gray-700 mb-4">${announcement.content}</p>
          ${announcement.important ? `
            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4">
              <div class="flex">
                <div class="flex-shrink-0">
                  <i class="fas fa-exclamation-circle text-yellow-400"></i>
                </div>
                <div class="ml-3">
                  <p class="text-sm text-yellow-700">
                    <strong id="importantLabel">Important:</strong> ${announcement.important_note || 'Please read this announcement carefully.'}
                  </p>
                </div>
              </div>
            </div>
          ` : ''}
        </div>
      `).join('');
    }

    // Function to format date
    function formatDate(dateString) {
      const options = { year: 'numeric', month: 'short', day: 'numeric' };
      return new Date(dateString).toLocaleDateString(undefined, options);
    }

    // Function to narrate a specific announcement
    function narrateAnnouncement(title, content) {
      // Don't narrate if language is Tagalog
      if (currentLanguage === "tl") {
        return;
      }

      if (!('speechSynthesis' in window)) {
        alert("Sorry, your browser does not support speech synthesis.");
        return;
      }
      
      const synth = window.speechSynthesis;
      synth.cancel(); // Cancel any ongoing speech
      
      const utterance = new SpeechSynthesisUtterance(`${title}. ${content}`);
      utterance.rate = 1;
      utterance.pitch = 1;
      synth.speak(utterance);
    }

    // Fetch announcements when page loads
    document.addEventListener('DOMContentLoaded', function() {
      const savedLang = localStorage.getItem("language") || "en";
      currentLanguage = savedLang;
      applyTranslation(savedLang);
      fetchAnnouncements();
    });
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
      <!-- <button aria-label="Sound" class="w-8 h-8 sm:w-10 sm:h-10 rounded-full border border-blue-300 flex items-center justify-center text-blue-600 hover:bg-blue-50 focus:outline-none">
        <i class="fas fa-volume-up fa-lg"></i>
      </button> -->
    </nav>
  </header>

  <main class="flex-grow p-6 max-w-7xl mx-auto bg-[#eaf3ff] min-h-screen">
    <div class="max-w-5xl mx-auto">
      <section class="mt-6 rounded-lg border border-[#a9c5ff] bg-white p-8" aria-label="Announcements Section">
        <h1 class="flex items-center gap-2 text-2xl font-extrabold text-black mb-3">
          <span class="flex justify-center items-center rounded-full border-2 border-[#2a6de0] text-[#2a6de0] font-bold w-8 h-8" aria-hidden="true">
            <i class="fas fa-bullhorn text-sm"></i>
          </span>
          <span id="announcementsTitle">Announcements</span>
        </h1>
        <p id="announcementsDescription" class="text-base font-normal text-black mb-8 max-w-3xl">
          Important updates and notifications from Golden Shield. Stay informed about the latest changes and improvements to your protection.
        </p>

        <div id="announcements-container">
          <!-- Announcements will be loaded here dynamically -->
        </div>
      </section>
    </div>
  </main>

  <footer class="fixed bottom-0 left-0 w-full bg-white border-t border-[#e6e8f0] flex justify-around items-center py-3 text-center text-xs sm:text-sm text-slate-900 z-10">
    <a href="senior_dashboard.php" class="flex flex-col items-center px-4 py-2 sm:px-5 sm:py-3">
      <i class="fas fa-home mb-1"></i>
      <span id="footerHome">Home</span>
    </a>
    <a href="senior_announcements.php" class="flex flex-col items-center text-[#2563eb] font-semibold bg-[#2563eb] bg-opacity-20 rounded-lg px-4 py-2 sm:px-5 sm:py-3">
      <i class="fas fa-bullhorn mb-1"></i>
      <span id="footerAnnouncements">Announcements</span>
    </a>
    <a href="senior_settings.php" class="flex flex-col items-center px-4 py-2 sm:px-5 sm:py-3">
      <i class="fas fa-cog mb-1"></i>
      <span id="footerSettings">Settings</span>
    </a>
    <a href="senior_help.php" class="flex flex-col items-center px-4 py-2 sm:px-5 sm:py-3">
      <i class="fas fa-question-circle mb-1"></i>
      <span id="footerHelp">Help</span>
    </a>
    <a href="logout.php" class="flex flex-col items-center px-4 py-2 sm:px-5 sm:py-3">
      <i class="fas fa-sign-out-alt mb-1"></i>
      <span id="footerLogout">Logout</span>
    </a>
  </footer>

  <script>
    // Language translation system
    const translations = {
      en: {
        announcementsTitle: "Announcements",
        announcementsDescription: "Important updates and notifications from Golden Shield. Stay informed about the latest changes and improvements to your protection.",
        errorMessage: "Unable to load announcements. Please try again later.",
        retryButton: "Retry",
        noAnnouncementsMessage: "No announcements at this time.",
        importantLabel: "Important:",
        footerHome: "Home",
        footerAnnouncements: "Announcements",
        footerSettings: "Settings",
        footerHelp: "Help",
        footerLogout: "Logout"
      },
      tl: {
        announcementsTitle: "Mga Anunsyo",
        announcementsDescription: "Mahahalagang update at notification mula sa Golden Shield. Manatiling informed sa mga pinakabagong pagbabago at pagpapabuti sa iyong proteksyon.",
        errorMessage: "Hindi ma-load ang mga anunsyo. Pakisubukan muli mamaya.",
        retryButton: "Subukan Muli",
        noAnnouncementsMessage: "Walang anunsyo sa ngayon.",
        importantLabel: "Mahalaga:",
        footerHome: "Home",
        footerAnnouncements: "Mga Anunsyo",
        footerSettings: "Mga Setting",
        footerHelp: "Tulong",
        footerLogout: "Logout"
      }
    };

    function applyTranslation(lang) {
      currentLanguage = lang;
      const t = translations[lang];
      
      // Update all text elements with translations
      document.getElementById("announcementsTitle").textContent = t.announcementsTitle;
      document.getElementById("announcementsDescription").textContent = t.announcementsDescription;
      
      // Update error message if it exists
      const errorMessage = document.getElementById("errorMessage");
      if (errorMessage) errorMessage.textContent = t.errorMessage;
      
      // Update retry button if it exists
      const retryButton = document.getElementById("retryButton");
      if (retryButton) retryButton.textContent = t.retryButton;
      
      // Update no announcements message if it exists
      const noAnnouncementsMessage = document.getElementById("noAnnouncementsMessage");
      if (noAnnouncementsMessage) noAnnouncementsMessage.textContent = t.noAnnouncementsMessage;
      
      // Update important label if it exists
      const importantLabels = document.querySelectorAll("#importantLabel");
      importantLabels.forEach(label => {
        label.textContent = t.importantLabel;
      });
      
      // Footer translations
      document.getElementById("footerHome").textContent = t.footerHome;
      document.getElementById("footerAnnouncements").textContent = t.footerAnnouncements;
      document.getElementById("footerSettings").textContent = t.footerSettings;
      document.getElementById("footerHelp").textContent = t.footerHelp;
      document.getElementById("footerLogout").textContent = t.footerLogout;
    }
  </script>
</body>
</html>