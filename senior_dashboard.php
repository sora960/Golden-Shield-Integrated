<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Golden Shield User Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="icon" type="image/x-icon" href="{{ url_for('static', filename='logo.png') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet"/>
  <style>
    body {
      font-family: "Inter", sans-serif;
      margin: 0;
      padding-bottom: 64px; /* space for fixed footer */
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
    .gov-site-card {
      transition: all 0.2s ease;
    }
    .gov-site-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    .speech-active {
      background-color: #3B82F6 !important;
      color: white !important;
    }
  </style>
  <script>
    let zoomLevel = 1;
    let speechSynthesis = window.speechSynthesis;
    let isSpeaking = false;
    let currentUtterance = null;

    function showProtection(level) {
      const easy = document.getElementById("easyProtection");
      const moderate = document.getElementById("moderateProtection");
      const hard = document.getElementById("hardProtection");
      if (level === "easy") {
        easy.classList.remove("hidden");
        moderate.classList.add("hidden");
        hard.classList.add("hidden");
      } else if (level === "moderate") {
        easy.classList.add("hidden");
        moderate.classList.remove("hidden");
        hard.classList.add("hidden");
      } else if (level === "hard") {
        easy.classList.add("hidden");
        moderate.classList.add("hidden");
        hard.classList.remove("hidden");
      } else {
        easy.classList.remove("hidden");
        moderate.classList.add("hidden");
        hard.classList.add("hidden");
      }
    }

    function zoomContent(increment) {
      zoomLevel += increment;
      if (zoomLevel < 0.5) zoomLevel = 0.5;
      if (zoomLevel > 3) zoomLevel = 3;
      const main = document.querySelector("main");
      main.style.transform = `scale(${zoomLevel})`;
      // Update zoom percentage display
      const zoomText = document.getElementById("zoomText");
      if (zoomText) {
        zoomText.textContent = Math.round(zoomLevel * 100) + "%";
      }
    }

    function toggleSpeech() {
      const speechButton = document.getElementById("speechButton");
      const speechIcon = document.getElementById("speechIcon");
      
      if (isSpeaking) {
        // Stop speaking
        speechSynthesis.cancel();
        isSpeaking = false;
        speechButton.classList.remove("speech-active");
        speechIcon.classList.remove("fa-volume-mute");
        speechIcon.classList.add("fa-volume-up");
      } else {
        // Start speaking
        speakAllContent();
        isSpeaking = true;
        speechButton.classList.add("speech-active");
        speechIcon.classList.remove("fa-volume-up");
        speechIcon.classList.add("fa-volume-mute");
      }
    }

    function speakAllContent() {
      // Don't narrate if language is Tagalog
      if (currentLanguage === "tl") {
        return;
      }

      // Get all text content from the page
      const mainContent = document.querySelector('main');
      const footerContent = document.querySelector('footer');
      
      // Extract text from main content
      let allText = extractTextFromElement(mainContent);
      
      // Extract text from footer
      allText += ' ' + extractTextFromElement(footerContent);
      
      // Clean up text (remove extra spaces, etc.)
      allText = allText.replace(/\s+/g, ' ').trim();
      
      // Create utterance
      currentUtterance = new SpeechSynthesisUtterance(allText);
      
      // Set voice properties
      currentUtterance.rate = 0.8;
      currentUtterance.pitch = 0.8;
      currentUtterance.volume = 1;
      
      // Find a suitable voice
      const voices = speechSynthesis.getVoices();
      const englishVoice = voices.find(voice => voice.lang.includes('en'));
      if (englishVoice) {
        currentUtterance.voice = englishVoice;
      }
      
      // Set up event listeners
      currentUtterance.onend = function() {
        isSpeaking = false;
        const speechButton = document.getElementById("speechButton");
        const speechIcon = document.getElementById("speechIcon");
        speechButton.classList.remove("speech-active");
        speechIcon.classList.remove("fa-volume-miute");
        speechIcon.classList.add("fa-volume-up");
      };
      
      currentUtterance.onerror = function() {
        isSpeaking = false;
        const speechButton = document.getElementById("speechButton");
        const speechIcon = document.getElementById("speechIcon");
        speechButton.classList.remove("speech-active");
        speechIcon.classList.remove("fa-volume-mute");
        speechIcon.classList.add("fa-volume-up");
        // alert("You stop the audio. Please try again.");
      };
      
      // Speak the text
      speechSynthesis.speak(currentUtterance);
    }

    function extractTextFromElement(element) {
      let text = '';
      
      // Skip hidden elements and interactive elements that shouldn't be read
      if (element.offsetParent === null || 
          element.classList.contains('hidden') || 
          element.tagName === 'SCRIPT' || 
          element.tagName === 'STYLE') {
        return text;
      }
      
      // If element is an image, use alt text
      if (element.tagName === 'IMG' && element.alt) {
        return element.alt + '. ';
      }
      
      // If element has aria-label, use that
      if (element.hasAttribute('aria-label')) {
        return element.getAttribute('aria-label') + '. ';
      }
      
      // Process child nodes
      const children = element.childNodes;
      for (let i = 0; i < children.length; i++) {
        const child = children[i];
        
        if (child.nodeType === Node.TEXT_NODE) {
          text += child.textContent + ' ';
        } else if (child.nodeType === Node.ELEMENT_NODE) {
          text += extractTextFromElement(child);
        }
      }
      
      return text;
    }

    // Initialize speech synthesis when the page loads
    document.addEventListener('DOMContentLoaded', function() {
      // Load voices when they become available
      if (speechSynthesis.onvoiceschanged !== undefined) {
        speechSynthesis.onvoiceschanged = function() {
          // Voices are loaded
        };
      }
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
      <!-- <button id="speechButton" aria-label="Read content" class="w-8 h-8 sm:w-10 sm:h-10 rounded-full border border-blue-300 flex items-center justify-center text-blue-600 hover:bg-blue-50 focus:outline-none" onclick="toggleSpeech()">
        <i id="speechIcon" class="fas fa-volume-up fa-lg"></i>
      </button> -->
      <!-- <button aria-label="Call" class="w-8 h-8 sm:w-10 sm:h-10 rounded-full border border-red-300 flex items-center justify-center text-red-400 hover:bg-red-50 focus:outline-none">
        <i class="fas fa-phone fa-lg"></i>
      </button> -->
    </nav>
  </header>

  <main>
    <section class="border border-blue-300 rounded-lg p-4 sm:p-6 bg-white" style="box-shadow: 0 0 0 1px #bfdbfe;">
      <h2 class="text-xl sm:text-2xl font-semibold flex items-center space-x-2 select-none">
        <!-- Shield icon in heading -->
        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-blue-600 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 2L4 5v6c0 5.25 3.75 10 8 11 4.25-1 8-5.75 8-11V5l-8-3z"></path>
        </svg>
        <span id="safetyStatusTitle">Browsing Safety Status</span>
      </h2>
<div id="safetyStatus" class="border border-green-300 rounded-lg bg-green-50 text-green-600 text-base sm:text-lg font-medium py-4 sm:py-6 flex items-center justify-center select-none mt-4">
    <svg class="w-8 h-8 sm:w-10 sm:h-10 mr-3 sm:mr-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4"></path>
        <circle cx="12" cy="12" r="10" stroke-linecap="round" stroke-linejoin="round"></circle>
    </svg>
    <span id="safetyStatusText">Safe</span>
</div>

<!-- Responsive video with play button overlay -->
<div class="relative w-full max-w-2xl mt-4 mx-auto">
    <video id="safetyVideo" class="w-full h-auto rounded-lg border" controls>
        <source src="safety-demo.mp4" type="video/mp4">
        Your browser does not support the video tag.
    </video>

    <!-- Play button overlay -->
    <button id="playButton" 
        class="absolute inset-0 flex items-center justify-center text-white bg-black/50 rounded-lg">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-20 h-20" viewBox="0 0 24 24" fill="currentColor">
            <path d="M8 5v14l11-7z"/>
        </svg>
    </button>
</div>

<script>
    const video = document.getElementById("safetyVideo");
    const playButton = document.getElementById("playButton");

    playButton.addEventListener("click", () => {
        video.play();
        playButton.style.display = "none"; // hide button when playing
    });

    video.addEventListener("pause", () => {
        playButton.style.display = "flex"; // show button when paused
    });

    video.addEventListener("play", () => {
        playButton.style.display = "none"; // hide button when playing
    });
</script>




      <div class="border border-blue-300 rounded-lg bg-blue-100 p-3 sm:p-4 text-gray-800 select-text mt-6">
        <h3 class="font-semibold flex items-center space-x-2 mb-2 select-none text-blue-700 text-sm sm:text-base">
          <svg class="w-4 h-4 sm:w-5 sm:h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <circle cx="12" cy="12" r="10" stroke-linecap="round" stroke-linejoin="round"></circle>
            <line x1="12" y1="16" x2="12" y2="12" stroke-linecap="round" stroke-linejoin="round"></line>
            <line x1="12" y1="8" x2="12" y2="8" stroke-linecap="round" stroke-linejoin="round"></line>
          </svg>
          <span id="safetyTipsTitle">Browsing Safety Tips</span>
        </h3>
        <ul class="list-disc list-inside space-y-1 text-xs sm:text-sm">
          <li id="tip1">Always check for the padlock icon in your browser</li>
          <li id="tip2">Never share personal information on unfamiliar websites</li>
          <li id="tip3">Be cautious of pop-up windows asking for information</li>
          <li id="tip4">If you're unsure about a website, ask for help</li>
        </ul>
      </div>
    </section>

    <!-- Philippine Government Websites -->
    <div class="border border-blue-300 rounded-xl p-6 sm:p-8 shadow-lg bg-white mt-10 mx-auto" style="max-width: 768px;">
      <h2 class="text-xl sm:text-2xl font-extrabold mb-6 select-none flex items-center">
        <i class="fas fa-landmark mr-3 text-blue-600"></i>
        <span id="govSitesTitle">Philippine Government Websites</span>
      </h2>
      <p id="govSitesDesc" class="text-gray-600 mb-6 text-sm sm:text-base">
        Quick access to official Philippine government websites with direct links. Click on any website to visit.
      </p>
      
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <!-- SSS -->
        <a href="https://www.sss.gov.ph" target="_blank" class="gov-site-card border border-gray-200 rounded-lg p-4 flex items-center hover:bg-blue-50 transition-colors">
          <div class="bg-blue-100 p-3 rounded-full mr-4">
            <i class="fas fa-id-card-alt text-blue-600 text-xl"></i>
          </div>
          <div>
            <h3 class="font-semibold text-blue-700">SSS</h3>
            <p class="text-sm text-gray-600" id="sssDesc">Social Security System</p>
          </div>
        </a>
        
        <!-- PhilHealth -->
        <a href="https://www.philhealth.gov.ph" target="_blank" class="gov-site-card border border-gray-200 rounded-lg p-4 flex items-center hover:bg-blue-50 transition-colors">
          <div class="bg-green-100 p-3 rounded-full mr-4">
            <i class="fas fa-heartbeat text-green-600 text-xl"></i>
          </div>
          <div>
            <h3 class="font-semibold text-green-700">PhilHealth</h3>
            <p class="text-sm text-gray-600" id="philhealthDesc">Philippine Health Insurance</p>
          </div>
        </a>
        
        <!-- Pag-IBIG -->
        <a href="https://www.pagibigfund.gov.ph" target="_blank" class="gov-site-card border border-gray-200 rounded-lg p-4 flex items-center hover:bg-blue-50 transition-colors">
          <div class="bg-red-100 p-3 rounded-full mr-4">
            <i class="fas fa-home text-red-600 text-xl"></i>
          </div>
          <div>
            <h3 class="font-semibold text-red-700">Pag-IBIG Fund</h3>
            <p class="text-sm text-gray-600" id="pagibigDesc">Home Development Mutual Fund</p>
          </div>
        </a>
        
        <!-- BIR -->
        <a href="https://www.bir.gov.ph" target="_blank" class="gov-site-card border border-gray-200 rounded-lg p-4 flex items-center hover:bg-blue-50 transition-colors">
          <div class="bg-purple-100 p-3 rounded-full mr-4">
            <i class="fas fa-file-invoice-dollar text-purple-600 text-xl"></i>
          </div>
          <div>
            <h3 class="font-semibold text-purple-700">BIR</h3>
            <p class="text-sm text-gray-600" id="birDesc">Bureau of Internal Revenue</p>
          </div>
        </a>
        
        <!-- DFA -->
        <a href="https://www.dfa.gov.ph" target="_blank" class="gov-site-card border border-gray-200 rounded-lg p-4 flex items-center hover:bg-blue-50 transition-colors">
          <div class="bg-yellow-100 p-3 rounded-full mr-4">
            <i class="fas fa-passport text-yellow-600 text-xl"></i>
          </div>
          <div>
            <h3 class="font-semibold text-yellow-700">DFA</h3>
            <p class="text-sm text-gray-600" id="dfaDesc">Department of Foreign Affairs</p>
          </div>
        </a>
        
        <!-- PSA -->
        <a href="https://psa.gov.ph" target="_blank" class="gov-site-card border border-gray-200 rounded-lg p-4 flex items-center hover:bg-blue-50 transition-colors">
          <div class="bg-indigo-100 p-3 rounded-full mr-4">
            <i class="fas fa-chart-bar text-indigo-600 text-xl"></i>
          </div>
          <div>
            <h3 class="font-semibold text-indigo-700">PSA</h3>
            <p class="text-sm text-gray-600" id="psaDesc">Philippine Statistics Authority</p>
          </div>
        </a>
        
        <!-- NBI -->
        <a href="https://www.nbi.gov.ph" target="_blank" class="gov-site-card border border-gray-200 rounded-lg p-4 flex items-center hover:bg-blue-50 transition-colors">
          <div class="bg-gray-100 p-3 rounded-full mr-4">
            <i class="fas fa-shield-alt text-gray-600 text-xl"></i>
          </div>
          <div>
            <h3 class="font-semibold text-gray-700">NBI</h3>
            <p class="text-sm text-gray-600" id="nbiDesc">National Bureau of Investigation</p>
          </div>
        </a>
        
        <!-- PAGASA -->
        <a href="https://www.pagasa.dost.gov.ph" target="_blank" class="gov-site-card border border-gray-200 rounded-lg p-4 flex items-center hover:bg-blue-50 transition-colors">
          <div class="bg-teal-100 p-3 rounded-full mr-4">
            <i class="fas fa-cloud-sun text-teal-600 text-xl"></i>
          </div>
          <div>
            <h3 class="font-semibold text-teal-700">PAGASA</h3>
            <p class="text-sm text-gray-600" id="pagasaDesc">Weather Forecasting</p>
          </div>
        </a>
      </div>
      
      <div class="mt-6 text-center">
        <button onclick="toggleMoreSites()" class="text-blue-600 hover:text-blue-800 font-medium flex items-center justify-center mx-auto">
          <span id="moreSitesText">Show More</span>
          <i class="fas fa-chevron-down ml-2 text-sm" id="moreSitesIcon"></i>
        </button>
      </div>
      
      <!-- Additional sites (hidden by default) -->
      <div id="moreGovSites" class="hidden mt-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <!-- GSIS -->
          <a href="https://www.gsis.gov.ph" target="_blank" class="gov-site-card border border-gray-200 rounded-lg p-4 flex items-center hover:bg-blue-50 transition-colors">
            <div class="bg-pink-100 p-3 rounded-full mr-4">
              <i class="fas fa-user-tie text-pink-600 text-xl"></i>
            </div>
            <div>
              <h3 class="font-semibold text-pink-700">GSIS</h3>
              <p class="text-sm text-gray-600" id="gsisDesc">Government Service Insurance</p>
            </div>
          </a>
          
          <!-- Comelec -->
          <a href="https://comelec.gov.ph" target="_blank" class="gov-site-card border border-gray-200 rounded-lg p-4 flex items-center hover:bg-blue-50 transition-colors">
            <div class="bg-orange-100 p-3 rounded-full mr-4">
              <i class="fas fa-vote-yea text-orange-600 text-xl"></i>
            </div>
            <div>
              <h3 class="font-semibold text-orange-700">COMELEC</h3>
              <p class="text-sm text-gray-600" id="comelecDesc">Commission on Elections</p>
            </div>
          </a>
          
          <!-- DepEd -->
          <a href="https://www.deped.gov.ph" target="_blank" class="gov-site-card border border-gray-200 rounded-lg p-4 flex items-center hover:bg-blue-50 transition-colors">
            <div class="bg-blue-100 p-3 rounded-full mr-4">
              <i class="fas fa-graduation-cap text-blue-600 text-xl"></i>
            </div>
            <div>
              <h3 class="font-semibold text-blue-700">DepEd</h3>
              <p class="text-sm text-gray-600" id="depedDesc">Department of Education</p>
            </div>
          </a>
          
          <!-- DOH -->
          <a href="https://doh.gov.ph" target="_blank" class="gov-site-card border border-gray-200 rounded-lg p-4 flex items-center hover:bg-blue-50 transition-colors">
            <div class="bg-green-100 p-3 rounded-full mr-4">
              <i class="fas fa-plus-square text-green-600 text-xl"></i>
            </div>
            <div>
              <h3 class="font-semibold text-green-700">DOH</h3>
              <p class="text-sm text-gray-600" id="dohDesc">Department of Health</p>
            </div>
          </a>
        </div>
      </div>
    </div>
  </main>

  <footer class="fixed bottom-0 left-0 w-full bg-white border-t border-[#e6e8f0] flex justify-around items-center py-3 text-center text-xs sm:text-sm text-slate-900 z-10">
    <a href="senior_dashboard.php" class="flex flex-col items-center text-[#2563eb] font-semibold bg-[#2563eb] bg-opacity-20 rounded-lg px-4 py-2 sm:px-5 sm:py-3">
      <i class="fas fa-home mb-1"></i>
      <span id="footerHome">Home</span>
    </a>
    <a href="senior_announcements.php" class="flex flex-col items-center px-4 py-2 sm:px-5 sm:py-3">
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
    // Language translation system
    const translations = {
      en: {
        safetyStatusTitle: "Browsing Safety Status",
        safetyStatusText: "Safe",
        safetyTipsTitle: "Browsing Safety Tips",
        tip1: "Always check for the padlock icon in your browser",
        tip2: "Never share personal information on unfamiliar websites",
        tip3: "Be cautious of pop-up windows asking for information",
        tip4: "If you're unsure about a website, ask for help",
        govSitesTitle: "Philippine Government Websites",
        govSitesDesc: "Quick access to official Philippine government websites with direct links. Click on any website to visit.",
        sssDesc: "Social Security System",
        philhealthDesc: "Philippine Health Insurance",
        pagibigDesc: "Home Development Mutual Fund",
        birDesc: "Bureau of Internal Revenue",
        dfaDesc: "Department of Foreign Affairs",
        psaDesc: "Philippine Statistics Authority",
        nbiDesc: "National Bureau of Investigation",
        pagasaDesc: "Weather Forecasting",
        gsisDesc: "Government Service Insurance",
        comelecDesc: "Commission on Elections",
        depedDesc: "Department of Education",
        dohDesc: "Department of Health",
        moreSitesText: "Show More",
        footerHome: "Home",
        footerAnnouncements: "Announcements",
        footerSettings: "Settings",
        footerHelp: "Help",
        footerFaq: "FAQ",
        footerLogout: "Logout"
      },
      tl: {
        safetyStatusTitle: "Katayuan ng Kaligtasan sa Pagba-browse",
        safetyStatusText: "Ligtas",
        safetyTipsTitle: "Mga Tip sa Kaligtasan sa Pagba-browse",
        tip1: "Laging suriin ang padlock icon sa iyong browser",
        tip2: "Huwag magbahagi ng personal na impormasyon sa hindi pamilyar na mga website",
        tip3: "Mag-ingat sa mga pop-up window na humihingi ng impormasyon",
        tip4: "Kung hindi ka sigurado sa isang website, humingi ng tulong",
        govSitesTitle: "Mga Website ng Pamahalaan ng Pilipinas",
        govSitesDesc: "Mabilis na pag-access sa mga opisyal na website ng pamahalaan ng Pilipinas na may direktang mga link. I-click ang anumang website upang bisitahin.",
        sssDesc: "Social Security System",
        philhealthDesc: "Philippine Health Insurance",
        pagibigDesc: "Home Development Mutual Fund",
        birDesc: "Bureau of Internal Revenue",
        dfaDesc: "Department of Foreign Affairs",
        psaDesc: "Philippine Statistics Authority",
        nbiDesc: "National Bureau of Investigation",
        pagasaDesc: "Weather Forecasting",
        gsisDesc: "Government Service Insurance",
        comelecDesc: "Commission on Elections",
        depedDesc: "Department of Education",
        dohDesc: "Department of Health",
        moreSitesText: "Magpakita ng Higit Pa",
        footerHome: "Home",
        footerAnnouncements: "Mga Anunsyo",
        footerSettings: "Mga Setting",
        footerHelp: "Tulong",
        footerFaq: "FAQ",
        footerLogout: "Logout"
      }
    };

    // Current language
    let currentLanguage = "en";

    // Apply translations on page load
    window.onload = () => {
      const savedLang = localStorage.getItem("language") || "en";
      currentLanguage = savedLang;
      applyTranslation(savedLang);
    };

    function applyTranslation(lang) {
      currentLanguage = lang;
      const t = translations[lang];
      
      // Update all text elements with translations
      document.getElementById("safetyStatusTitle").textContent = t.safetyStatusTitle;
      document.getElementById("safetyStatusText").textContent = t.safetyStatusText;
      document.getElementById("safetyTipsTitle").textContent = t.safetyTipsTitle;
      document.getElementById("tip1").textContent = t.tip1;
      document.getElementById("tip2").textContent = t.tip2;
      document.getElementById("tip3").textContent = t.tip3;
      document.getElementById("tip4").textContent = t.tip4;
      document.getElementById("govSitesTitle").textContent = t.govSitesTitle;
      document.getElementById("govSitesDesc").textContent = t.govSitesDesc;
      document.getElementById("sssDesc").textContent = t.sssDesc;
      document.getElementById("philhealthDesc").textContent = t.philhealthDesc;
      document.getElementById("pagibigDesc").textContent = t.pagibigDesc;
      document.getElementById("birDesc").textContent = t.birDesc;
      document.getElementById("dfaDesc").textContent = t.dfaDesc;
      document.getElementById("psaDesc").textContent = t.psaDesc;
      document.getElementById("nbiDesc").textContent = t.nbiDesc;
      document.getElementById("pagasaDesc").textContent = t.pagasaDesc;
      document.getElementById("gsisDesc").textContent = t.gsisDesc;
      document.getElementById("comelecDesc").textContent = t.comelecDesc;
      document.getElementById("depedDesc").textContent = t.depedDesc;
      document.getElementById("dohDesc").textContent = t.dohDesc;
      document.getElementById("moreSitesText").textContent = t.moreSitesText;
      
      // Footer translations
      document.getElementById("footerHome").textContent = t.footerHome;
      document.getElementById("footerAnnouncements").textContent = t.footerAnnouncements;
      document.getElementById("footerSettings").textContent = t.footerSettings;
      document.getElementById("footerHelp").textContent = t.footerHelp;
      document.getElementById("footerFaq").textContent = t.footerFaq;
      document.getElementById("footerLogout").textContent = t.footerLogout;

      // Update speech button visibility
      toggleSpeechButton(lang);
    }

    function toggleSpeechButton(lang) {
      const speechButton = document.getElementById("speechButton");
      if (speechButton) {
        if (lang === "tl") {
          speechButton.style.display = "none";
        } else {
          speechButton.style.display = "flex";
        }
      }
    }

    function toggleMoreSites() {
      const moreSites = document.getElementById('moreGovSites');
      const moreSitesText = document.getElementById('moreSitesText');
      const moreSitesIcon = document.getElementById('moreSitesIcon');
      
      if (moreSites.classList.contains('hidden')) {
        moreSites.classList.remove('hidden');
        moreSitesText.textContent = translations[currentLanguage].moreSitesText === "Show More" ? "Show Less" : "Magpakita ng Mas Kaunti";
        moreSitesIcon.classList.remove('fa-chevron-down');
        moreSitesIcon.classList.add('fa-chevron-up');
      } else {
        moreSites.classList.add('hidden');
        moreSitesText.textContent = translations[currentLanguage].moreSitesText;
        moreSitesIcon.classList.remove('fa-chevron-up');
        moreSitesIcon.classList.add('fa-chevron-down');
      }
    }

    function checkSiteAccess(website) {
      fetch('/check_access', {
          method: 'POST',
          headers: {
              'Content-Type': 'application/json'
          },
          body: JSON.stringify({ website: website })
      })
      .then(response => {
          const safetyStatusText = document.getElementById("safetyStatusText");
          const safetyStatusDiv = document.getElementById("safetyStatus");

          if (response.status === 403) {
              return response.json().then(data => {
                  alert(data.message);
                  if (data.message.includes("Moderate")) {
                      safetyStatusText.textContent = currentLanguage === "en" ? "Moderate" : "Katamtaman";
                      safetyStatusDiv.classList.remove("bg-green-50", "text-green-600");
                      safetyStatusDiv.classList.add("bg-yellow-100", "text-yellow-800");
                  } else if (data.message.includes("Hard")) {
                      safetyStatusText.textContent = currentLanguage === "en" ? "Hard" : "Mahigpit";
                      safetyStatusDiv.classList.remove("bg-green-50", "text-green-600");
                      safetyStatusDiv.classList.add("bg-red-100", "text-red-700");
                  }
              });
          } else {
              alert(currentLanguage === "en" ? "Access granted." : "Pinapayagan ang pag-access.");
              safetyStatusText.textContent = currentLanguage === "en" ? "Safe" : "Ligtas";
              safetyStatusDiv.classList.remove("bg-yellow-100", "text-yellow-800", "bg-red-100", "text-red-700");
              safetyStatusDiv.classList.add("bg-green-50", "text-green-600");
          }
      })
      .catch(error => {
          console.error('Error:', error);
      });
    }
  </script>
</body>
</html>