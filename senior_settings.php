<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Golden Shield User Setting</title>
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
    footer button i {
      margin-bottom: 0.25rem;
      font-size: 1.25rem;
    }
    footer button:hover:not([aria-current="page"]) {
      background-color: #f3f4f6;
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
          <div
            class="absolute top-0 left-0 h-3 w-7 rounded-full bg-blue-600"
            style="left: 25%;"
          ></div>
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

  <main class="flex-grow p-6 max-w-7xl mx-auto">
    <section class="bg-white rounded-lg border border-[#cbd5e1] p-6 shadow-sm max-w-5xl mx-auto">
      <h1 class="text-2xl font-extrabold flex items-center gap-2 mb-3 text-black">
        <i class="fas fa-cog text-[#2563eb]"></i>
        <span id="settingsTitle">Settings</span>
      </h1>

      <div class="flex items-center gap-2 mb-4 text-[#2563eb] font-semibold text-sm">
        <i class="fas fa-sliders-h"></i>
        <span id="fontSizeTitle">Font Size Adjustment</span>
      </div>

      <div class="flex items-center gap-2 mb-1 text-xs text-[#6b7280]">
        <span id="smallerLabel">Smaller</span>
        <input id="fontSizeSlider" type="range" min="75" max="200" value="100" class="flex-grow h-2 rounded-lg accent-[#2563eb]" aria-label="Font size adjustment slider" oninput="updateFontSize(this.value)"/>
        <span id="largerLabel">Larger</span>
        <span id="fontSizePercent" class="bg-[#dbeafe] text-[#2563eb] text-xs font-semibold px-2 py-0.5 rounded-md select-none">100%</span>
      </div>
      <p id="fontSizeDescription" class="text-xs text-[#6b7280] mb-6 max-w-3xl">
        Adjust the slider to make text larger or smaller across the entire
        application.
      </p>

      <h2 id="languageAccessibilityTitle" class="text-base font-semibold mb-3 text-black">
        Language &amp; Accessibility
      </h2>

      <div class="mb-6 max-w-md">
        <label for="language" id="languageLabel" class="block text-xs font-semibold mb-1 text-black">Language</label>
        <select id="language" name="language" class="w-full rounded-md border border-[#cbd5e1] px-3 py-2 text-sm text-black focus:outline-none focus:ring-2 focus:ring-[#2563eb]" onchange="changeLanguage(this.value)">
          <option value="en">English</option>
          <option value="tl">Tagalog</option>
        </select>
      </div>

      <div class="max-w-md space-y-6">
        <!-- <div class="flex justify-between items-center">
          <div>
            <p id="highContrastTitle" class="text-xs font-semibold text-black mb-0.5">
              High Contrast Mode
            </p>
            <p id="highContrastDescription" class="text-xs text-[#6b7280]">Increase contrast for better visibility</p>
          </div>
          <label for="highContrast" class="relative inline-flex items-center cursor-pointer">
            <input type="checkbox" id="highContrast" class="sr-only peer" aria-checked="false"/>
            <div class="w-11 h-6 bg-gray-200 rounded-full peer peer-focus:ring-4 peer-focus:ring-[#2563eb] peer-checked:bg-[#2563eb] transition"></div>
            <div class="absolute left-1 top-1 bg-white w-4 h-4 rounded-full transition peer-checked:translate-x-5"></div>
          </label>
        </div> -->
      </div>
    </section>
  </main>

  <footer class="fixed bottom-0 left-0 w-full bg-white border-t border-[#e6e8f0] flex justify-around items-center py-3 text-center text-xs sm:text-sm text-slate-900 z-10">
    <a href="senior_dashboard.php" class="flex flex-col items-center px-4 py-2 sm:px-5 sm:py-3">
      <i class="fas fa-home mb-1"></i>
      <span id="footerHome">Home</span>
    </a>
    <a href="senior_announcements.php" class="flex flex-col items-center px-4 py-2 sm:px-5 sm:py-3">
      <i class="fas fa-bullhorn mb-1"></i>
      <span id="footerAnnouncements">Announcements</span>
    </a>
    <a href="senior_settings.php" class="flex flex-col items-center text-[#2563eb] font-semibold bg-[#2563eb] bg-opacity-20 rounded-lg px-4 py-2 sm:px-5 sm:py-3">
      <i class="fas fa-cog mb-1"></i>
      <span id="footerSettings">Settings</span>
    </a>
    <a href="senior_help.php" class="flex flex-col items-center px-4 py-2 sm:px-5 sm:py-3">
      <i class="fas fa-question-circle mb-1"></i>
      <span id="footerHelp">Help</span>
    </a>
    <a href="senior_faq.php" class="flex flex-col items-center px-4 py-2 sm:px-5 sm:py-3">
      <i class="far fa-comment-alt mb-1"></i>
      <span id="footerFaq">FAQ</span>
    </a>
    <a href="logout.php" class="flex flex-col items-center px-4 py-2 sm:px-5 sm:py-3">
      <i class="fas fa-sign-out-alt mb-1"></i>
      <span id="footerLogout">Logout</span>
    </a>
  </footer>

  <script>
    function updateFontSize(value) {
      const scale = 0.75 + ((value - 75) / 125) * 1.25;
      document.documentElement.style.setProperty("font-size", scale + "rem");
      document.getElementById("fontSizePercent").textContent = value + "%";
    }

    // Language translation system
    const translations = {
      en: {
        settingsTitle: "Settings",
        fontSizeTitle: "Font Size Adjustment",
        smallerLabel: "Smaller",
        largerLabel: "Larger",
        fontSizeDescription: "Adjust the slider to make text larger or smaller across the entire application.",
        languageAccessibilityTitle: "Language & Accessibility",
        languageLabel: "Language",
        highContrastTitle: "High Contrast Mode",
        highContrastDescription: "Increase contrast for better visibility",
        footerHome: "Home",
        footerAnnouncements: "Announcements",
        footerSettings: "Settings",
        footerHelp: "Help",
        footerFaq: "FAQ",
        footerLogout: "Logout"
      },
      tl: {
        settingsTitle: "Mga Setting",
        fontSizeTitle: "Pag-aayos ng Laki ng Font",
        smallerLabel: "Mas Maliit",
        largerLabel: "Mas Malaki",
        fontSizeDescription: "I-adjust ang slider upang palakihin o paliitin ang teksto sa buong aplikasyon.",
        languageAccessibilityTitle: "Wika at Accessibility",
        languageLabel: "Wika",
        highContrastTitle: "Mataas na Contrast Mode",
        highContrastDescription: "Dagdagan ang contrast para mas malinaw makita",
        footerHome: "Home",
        footerAnnouncements: "Mga Anunsyo",
        footerSettings: "Mga Setting",
        footerHelp: "Tulong",
        footerFaq: "FAQ",
        footerLogout: "Logout"
      }
    };

    // Apply translations on page load
    window.onload = () => {
      const savedLang = localStorage.getItem("language") || "en";
      document.getElementById("language").value = savedLang;
      applyTranslation(savedLang);
    };

    function changeLanguage(lang) {
      localStorage.setItem("language", lang); // save choice
      applyTranslation(lang);
    }

    function applyTranslation(lang) {
      const t = translations[lang];

      // Update all text elements with translations
      document.getElementById("settingsTitle").textContent = t.settingsTitle;
      document.getElementById("fontSizeTitle").textContent = t.fontSizeTitle;
      document.getElementById("smallerLabel").textContent = t.smallerLabel;
      document.getElementById("largerLabel").textContent = t.largerLabel;
      document.getElementById("fontSizeDescription").textContent = t.fontSizeDescription;
      document.getElementById("languageAccessibilityTitle").textContent = t.languageAccessibilityTitle;
      document.getElementById("languageLabel").textContent = t.languageLabel;
      document.getElementById("highContrastTitle").textContent = t.highContrastTitle;
      document.getElementById("highContrastDescription").textContent = t.highContrastDescription;
      
      // Footer translations
      document.getElementById("footerHome").textContent = t.footerHome;
      document.getElementById("footerAnnouncements").textContent = t.footerAnnouncements;
      document.getElementById("footerSettings").textContent = t.footerSettings;
      document.getElementById("footerHelp").textContent = t.footerHelp;
      document.getElementById("footerFaq").textContent = t.footerFaq;
      document.getElementById("footerLogout").textContent = t.footerLogout;
    }
  </script>
</body>
</html>