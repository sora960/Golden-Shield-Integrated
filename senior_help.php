<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Golden Shield User Help</title>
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
      zoom: 120%;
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

    // Narration logic
    function narrateDescriptions() {
      const descriptions = [
        "Getting Started with Golden Shield: Golden Shield is a website filtering and monitoring system designed to keep you safe online. Your guardian has set up this system to protect you from harmful websites and content.",
        "Main Server - Pi-hole: The system uses Pi-hole as the main server. Pi-hole acts as a network-wide ad blocker and filtering engine that blocks unwanted domains before they reach your devices.",
        "Website Blocking: Golden Shield prevents access to harmful, inappropriate, or distracting websites, ensuring a safer browsing experience for all users.",
        "Monitoring Activity: The system records browsing activities, which allows administrators to see attempted connections to blocked websites.",
        "User Management: The system supports multiple accounts, including administrators and senior citizens, each with dedicated dashboards and access rights.",
        "Custom Rules: Administrators can add or remove domains from the block list, giving flexibility to adjust filters based on user needs.",
        "Secure Access: User login and sessions are managed with role-based access, ensuring that only authorized people can make changes."
      ];

      // Use Web Speech API to speak descriptions sequentially
      if (!('speechSynthesis' in window)) {
        alert("Sorry, your browser does not support speech synthesis.");
        return;
      }

      const synth = window.speechSynthesis;
      synth.cancel(); // Cancel any ongoing speech

      let index = 0;

      function speakNext() {
        if (index >= descriptions.length) return;
        const utterance = new SpeechSynthesisUtterance(descriptions[index]);
        utterance.rate = 1;
        utterance.pitch = 1;
        utterance.onend = () => {
          index++;
          speakNext();
        };
        synth.speak(utterance);
      }

      speakNext();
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

  <main class="flex-grow p-6 max-w-7xl mx-auto bg-[#eaf3ff] min-h-screen">
    <div class="max-w-5xl mx-auto">
      <section class="mt-6 rounded-lg border border-[#a9c5ff] bg-white p-8" aria-label="Help Guide Section">
        <h1 class="flex items-center gap-2 text-2xl font-extrabold text-black mb-3">
          <span class="flex justify-center items-center rounded-full border-2 border-[#2a6de0] text-[#2a6de0] font-bold w-8 h-8" aria-hidden="true">
            ?
          </span>
          <span id="helpTitle">Help Guide</span>
        </h1>
        <p id="helpDescription" class="text-base font-normal text-black mb-8 max-w-3xl">
          Welcome to the Golden Shield Help Guide. Here you'll find information on
          how to use the system and troubleshoot common issues.
        </p>

        <div class="divide-y divide-gray-300 max-w-3xl" id="accordion">
          <details class="py-4">
            <summary class="flex items-center justify-between cursor-pointer font-semibold text-base text-black select-none">
            <div class="flex items-center gap-2">
              <span id="gettingStartedTitle">Getting Started with Golden Shield</span>
              <!-- Speaker button right after the span -->
              <button type="button"
                class="text-black text-sm cursor-pointer"
                onclick="event.stopPropagation(); narrateSection(this)">
                <i class="fas fa-volume-up"></i>
              </button>
            </div>
              <i class="fas fa-chevron-down text-black"></i>
            </summary>
            <div class="mt-4 text-black text-base font-normal space-y-2">
              <p id="gettingStartedDesc1">
                Golden Shield is a website filtering and monitoring system designed to keep you safe online. Your guardian has set up this system to protect you from harmful websites and content.
              </p>
              <p id="gettingStartedDesc2">The main features you'll see on your home screen are:</p>
              <ul class="list-disc list-inside space-y-1">
                <li id="feature1">Safety Status - Shows if your browsing is currently safe</li>
                <li id="feature2">Main Server (Pi-hole) - A network-wide filtering engine that blocks harmful or unwanted domains.</li>
                <li id="feature3">Website Blocking - Prevents access to harmful, inappropriate, or distracting websites</li>
                <li id="feature4">Activity Monitoring - Keeps a log of browsing attempts, including blocked websites</li>
                <li id="feature5">User Management - Supports multiple accounts like administrators and senior citizens</li>
                <li id="feature6">Custom Rules - Allows administrators to add or remove websites from the block list</li>
                <li id="feature7">Secure Access - Ensures only authorized users can make changes to the system</li>
              </ul>
            </div>
          </details>

          <details class="py-4">
            <summary class="flex items-center justify-between cursor-pointer font-semibold text-base text-black select-none">
              <div class="flex items-center gap-2">
              <span id="websiteAccessTitle">Why Can't I Access Certain Websites?</span>
              <!-- Speaker button right after the span -->
              <button type="button"
                class="text-black text-sm cursor-pointer"
                onclick="event.stopPropagation(); narrateSection(this)">
                <i class="fas fa-volume-up"></i>
              </button>
            </div>
              <i class="fas fa-chevron-down text-black"></i>
            </summary>
            <div class="mt-4 text-black text-base font-normal space-y-2">
              <p id="websiteAccessDesc1">
                If you try to visit a website and see a message that it's blocked, this means Golden Shield has determined the website may be harmful or inappropriate.
              </p>
              <p id="websiteAccessDesc2">Websites can be blocked for several reasons:</p>
              <ul class="list-disc list-inside space-y-1">
                <li id="reason1">The website contains adult content</li>
                <li id="reason2">The website may contain malware or viruses</li>
                <li id="reason3">The website is related to gambling or other restricted activities</li>
                <li id="reason4">The website is not on the allowed domain list which means it is restricted to access.</li>
              </ul>
              <p id="websiteAccessDesc3">If you believe a website has been blocked incorrectly, please use the FAQ chatbot or contact your guardian.</p>
            </div>
          </details>

          <details class="py-4">
            <summary class="flex items-center justify-between cursor-pointer font-semibold text-base text-black select-none">
              <div class="flex items-center gap-2">
              <span id="voiceAssistantTitle">Using the Voice Assistant</span>
              <!-- Speaker button right after the span -->
              <button type="button"
                class="text-black text-sm cursor-pointer"
                onclick="event.stopPropagation(); narrateSection(this)">
                <i class="fas fa-volume-up"></i>
              </button>
            </div>
              <i class="fas fa-chevron-down text-black"></i>
            </summary>
            <div class="mt-4 text-black text-base font-normal space-y-2">
              <p id="voiceAssistantDesc1">
                Golden Shield includes a voice assistant feature to help you use the system more easily. The voice assistant can read text on the screen for you.
              </p>
              <p id="voiceAssistantDesc2">To use the voice assistant:</p>
              <ul class="list-disc list-inside space-y-1">
                <li id="step1">Click the speaker icon () in the top right corner of the screen to activate the voice assistant</li>
                <li id="step2">Click the speaker icons next to text to have that specific text read aloud</li>
                <li id="step3">In the FAQ section, all assistant responses have a speaker icon you can click to hear the response</li>
              </ul>
              <p id="voiceAssistantDesc3">The voice assistant is designed to make Golden Shield more accessible and easier to use.</p>
            </div>
          </details>
        </div>
      </section>
    </div>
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
    <a href="senior_settings.php" class="flex flex-col items-center px-4 py-2 sm:px-5 sm:py-3">
      <i class="fas fa-cog mb-1"></i>
      <span id="footerSettings">Settings</span>
    </a>
    <a href="senior_help.php" class="flex flex-col items-center text-[#2563eb] font-semibold bg-[#2563eb] bg-opacity-20 rounded-lg px-4 py-2 sm:px-5 sm:py-3">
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
      helpTitle: "Help Guide",
      helpDescription: "Welcome to the Golden Shield Help Guide. Here you'll find information on how to use the system and troubleshoot common issues.",
      gettingStartedTitle: "Getting Started with Golden Shield",
      gettingStartedDesc1: "Golden Shield is a website filtering and monitoring system designed to keep you safe online. Your guardian has set up this system to protect you from harmful websites and content.",
      gettingStartedDesc2: "The main features you'll see on your home screen are:",
      feature1: "Safety Status - Shows if your browsing is currently safe",
      feature2: "Main Server (Pi-hole) - A network-wide filtering engine that blocks harmful or unwanted domains.",
      feature3: "Website Blocking - Prevents access to harmful, inappropriate, or distracting websites",
      feature4: "Activity Monitoring - Keeps a log of browsing attempts, including blocked websites",
      feature5: "User Management - Supports multiple accounts like administrators and senior citizens",
      feature6: "Custom Rules - Allows administrators to add or remove websites from the block list",
      feature7: "Secure Access - Ensures only authorized users can make changes to the system",
      websiteAccessTitle: "Why Can't I Access Certain Websites?",
      websiteAccessDesc1: "If you try to visit a website and see a message that it's blocked, this means Golden Shield has determined the website may be harmful or inappropriate.",
      websiteAccessDesc2: "Websites can be blocked for several reasons:",
      reason1: "The website contains adult content",
      reason2: "The website may contain malware or viruses",
      reason3: "The website is related to gambling or other restricted activities",
      reason4: "The website is not on the allowed domain list which means it is restricted to access.",
      websiteAccessDesc3: "If you believe a website has been blocked incorrectly, please use the FAQ chatbot or contact your guardian.",
      voiceAssistantTitle: "Using the Voice Assistant",
      voiceAssistantDesc1: "Golden Shield includes a voice assistant feature to help you use the system more easily. The voice assistant can read text on the screen for you.",
      voiceAssistantDesc2: "To use the voice assistant:",
      step1: "Click the speaker icon () in the top right corner of the screen to activate the voice assistant",
      step2: "Click the speaker icons next to text to have that specific text read aloud",
      step3: "In the FAQ section, all assistant responses have a speaker icon you can click to hear the response",
      voiceAssistantDesc3: "The voice assistant is designed to make Golden Shield more accessible and easier to use.",
      footerHome: "Home",
      footerAnnouncements: "Announcements",
      footerSettings: "Settings",
      footerHelp: "Help",
      footerFaq: "FAQ",
      footerLogout: "Logout"
    },
    tl: {
      helpTitle: "Gabay sa Tulong",
      helpDescription: "Maligayang pagdating sa Gabay sa Tulong ng Golden Shield. Dito makakahanap ka ng impormasyon kung paano gamitin ang sistema at malutas ang mga karaniwang isyu.",
      gettingStartedTitle: "Pagsisimula sa Golden Shield",
      gettingStartedDesc1: "Ang Golden Shield ay isang sistema ng pagsala at pagsubaybay ng website na idinisenyo upang panatilihing ligtas ka online. Itinakda ng iyong tagapag-alaga ang sistemang ito upang protektahan ka mula sa mga nakakapinsalang website at nilalaman.",
      gettingStartedDesc2: "Ang mga pangunahing tampok na makikita mo sa iyong home screen ay:",
      feature1: "Katayuan ng Kaligtasan - Ipinapakita kung ligtas ang iyong pagba-browse sa kasalukuyan",
      feature2: "Pangunahing Server (Pi-hole) - Isang pambuong-network na filtering engine na humaharang sa mga nakakapinsala o hindi gustong domain.",
      feature3: "Pagharang sa Website - Pinipigilan ang pag-access sa mga nakakapinsala, hindi angkop, o nakakaabala na mga website",
      feature4: "Pagsusubaybay sa Aktibidad - Nagpapanatili ng talaan ng mga pagtatangkang mag-browse, kabilang ang mga naharang na website",
      feature5: "Pamamahala ng User - Sumusuporta sa maraming account tulad ng mga administrator at senior citizen",
      feature6: "Mga Pasadyang Panuntunan - Pinapayagan ang mga administrator na magdagdag o mag-alis ng mga website mula sa listahan ng mga hinaharangan",
      feature7: "Ligtas na Pag-access - Tinitiyak na ang mga awtorisadong user lamang ang maaaring gumawa ng mga pagbabago sa sistema",
      websiteAccessTitle: "Bakit Hindi Ko Ma-access ang Ilang Mga Website?",
      websiteAccessDesc1: "Kung susubukan mong bisitahin ang isang website at makakita ng mensahe na ito ay naharang, nangangahulugan ito na natukoy ng Golden Shield na ang website ay maaaring nakakapinsala o hindi angkop.",
      websiteAccessDesc2: "Ang mga website ay maaaring harangan para sa ilang mga kadahilanan:",
      reason1: "Ang website ay naglalaman ng adult content",
      reason2: "Ang website ay maaaring naglalaman ng malware o virus",
      reason3: "Ang website ay nauugnay sa pagsusugal o iba pang mga paghihigpit na aktibidad",
      reason4: "Ang website ay wala sa listahan ng mga pinapayagang domain na nangangahulugang ito ay ipinagbabawal na ma-access.",
      websiteAccessDesc3: "Kung naniniwala ka na ang isang website ay hindi tama ang pagharang, mangyaring gamitin ang FAQ chatbot o makipag-ugnayan sa iyong tagapag-alaga.",
      voiceAssistantTitle: "Paggamit ng Voice Assistant",
      voiceAssistantDesc1: "Ang Golden Shield ay may kasamang voice assistant feature upang matulungan kang gamitin ang sistema nang mas madali. Mababasa ng voice assistant ang teksto sa screen para sa iyo.",
      voiceAssistantDesc2: "Upang gamitin ang voice assistant:",
      step1: "I-click ang speaker icon () sa kanang itaas na sulok ng screen upang i-activate ang voice assistant",
      step2: "I-click ang mga speaker icon sa tabi ng teksto upang mapabasa nang malakas ang partikular na teksto",
      step3: "Sa seksyon ng FAQ, ang lahat ng mga tugon ng assistant ay may speaker icon na maaari mong i-click upang marinig ang tugon",
      voiceAssistantDesc3: "Ang voice assistant ay idinisenyo upang gawing mas accessible at mas madaling gamitin ang Golden Shield.",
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
    document.getElementById("helpTitle").textContent = t.helpTitle;
    document.getElementById("helpDescription").textContent = t.helpDescription;
    document.getElementById("gettingStartedTitle").textContent = t.gettingStartedTitle;
    document.getElementById("gettingStartedDesc1").textContent = t.gettingStartedDesc1;
    document.getElementById("gettingStartedDesc2").textContent = t.gettingStartedDesc2;
    document.getElementById("feature1").textContent = t.feature1;
    document.getElementById("feature2").textContent = t.feature2;
    document.getElementById("feature3").textContent = t.feature3;
    document.getElementById("feature4").textContent = t.feature4;
    document.getElementById("feature5").textContent = t.feature5;
    document.getElementById("feature6").textContent = t.feature6;
    document.getElementById("feature7").textContent = t.feature7;
    document.getElementById("websiteAccessTitle").textContent = t.websiteAccessTitle;
    document.getElementById("websiteAccessDesc1").textContent = t.websiteAccessDesc1;
    document.getElementById("websiteAccessDesc2").textContent = t.websiteAccessDesc2;
    document.getElementById("reason1").textContent = t.reason1;
    document.getElementById("reason2").textContent = t.reason2;
    document.getElementById("reason3").textContent = t.reason3;
    document.getElementById("reason4").textContent = t.reason4;
    document.getElementById("websiteAccessDesc3").textContent = t.websiteAccessDesc3;
    document.getElementById("voiceAssistantTitle").textContent = t.voiceAssistantTitle;
    document.getElementById("voiceAssistantDesc1").textContent = t.voiceAssistantDesc1;
    document.getElementById("voiceAssistantDesc2").textContent = t.voiceAssistantDesc2;
    document.getElementById("step1").textContent = t.step1;
    document.getElementById("step2").textContent = t.step2;
    document.getElementById("step3").textContent = t.step3;
    document.getElementById("voiceAssistantDesc3").textContent = t.voiceAssistantDesc3;
    
    // Footer translations
    document.getElementById("footerHome").textContent = t.footerHome;
    document.getElementById("footerAnnouncements").textContent = t.footerAnnouncements;
    document.getElementById("footerSettings").textContent = t.footerSettings;
    document.getElementById("footerHelp").textContent = t.footerHelp;
    document.getElementById("footerFaq").textContent = t.footerFaq;
    document.getElementById("footerLogout").textContent = t.footerLogout;

    // Show or hide speaker icons based on language
    toggleSpeakerIcons(lang);
  }

  function toggleSpeakerIcons(lang) {
    const speakerButtons = document.querySelectorAll('button[onclick*="narrateSection"]');
    
    if (lang === "tl") {
      // Hide speaker icons for Tagalog
      speakerButtons.forEach(button => {
        button.style.display = "none";
      });
    } else {
      // Show speaker icons for English
      speakerButtons.forEach(button => {
        button.style.display = "inline-block";
      });
    }
  }

  function narrateSection(element) {
    // Don't narrate if language is Tagalog
    if (currentLanguage === "tl") {
      return;
    }

    if (!('speechSynthesis' in window)) {
      alert("Sorry, your browser does not support speech synthesis.");
      return;
    }

    const synth = window.speechSynthesis;
    synth.cancel(); // stop any ongoing narration

    // Find the section content (everything inside the next sibling <div>)
    const sectionContent = element.closest("summary").nextElementSibling;
    if (!sectionContent) return;

    const text = sectionContent.innerText.trim();
    if (text.length === 0) return;

    const utterance = new SpeechSynthesisUtterance(text);
    utterance.rate = 1;
    utterance.pitch = 1;
    synth.speak(utterance);
  }

  // Narration logic - updated to check language
  function narrateDescriptions() {
    // Don't narrate if language is Tagalog
    if (currentLanguage === "tl") {
      return;
    }

    const descriptions = [
      "Getting Started with Golden Shield: Golden Shield is a website filtering and monitoring system designed to keep you safe online. Your guardian has set up this system to protect you from harmful websites and content.",
      "Main Server - Pi-hole: The system uses Pi-hole as the main server. Pi-hole acts as a network-wide ad blocker and filtering engine that blocks unwanted domains before they reach your devices.",
      "Website Blocking: Golden Shield prevents access to harmful, inappropriate, or distracting websites, ensuring a safer browsing experience for all users.",
      "Monitoring Activity: The system records browsing activities, which allows administrators to see attempted connections to blocked websites.",
      "User Management: The system supports multiple accounts, including administrators and senior citizens, each with dedicated dashboards and access rights.",
      "Custom Rules: Administrators can add or remove domains from the block list, giving flexibility to adjust filters based on user needs.",
      "Secure Access: User login and sessions are managed with role-based access, ensuring that only authorized people can make changes."
    ];

    // Use Web Speech API to speak descriptions sequentially
    if (!('speechSynthesis' in window)) {
      alert("Sorry, your browser does not support speech synthesis.");
      return;
    }

    const synth = window.speechSynthesis;
    synth.cancel(); // Cancel any ongoing speech

    let index = 0;

    function speakNext() {
      if (index >= descriptions.length) return;
      const utterance = new SpeechSynthesisUtterance(descriptions[index]);
      utterance.rate = 1;
      utterance.pitch = 1;
      utterance.onend = () => {
        index++;
        speakNext();
      };
      synth.speak(utterance);
    }

    speakNext();
  }
</script>
</body>
</html>