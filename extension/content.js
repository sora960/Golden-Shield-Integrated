// /home/makima/Lab/Projects/website-blocker/website-blocker/extension/content.js

const SERVER_HOST = 'unscorified-kaia-homelessly.ngrok-free.dev'; 
const currentUrl = window.location.href;

// Create the Status Banner
const statusBanner = document.createElement('div');
statusBanner.id = 'senior-guard-banner';
statusBanner.style.cssText = 'position:fixed; top:0; left:0; width:100%; height:8px; z-index:2147483647; background-color:orange; transition: all 0.5s ease;';

const startGuard = () => {
    if (document.body) {
        document.body.appendChild(statusBanner);
        initScan();
    } else {
        const observer = new MutationObserver(() => {
            if (document.body) {
                document.body.appendChild(statusBanner);
                initScan();
                observer.disconnect();
            }
        });
        observer.observe(document.documentElement, { childList: true });
    }
};

const initScan = () => {
    // 1. Detect if URL is a local network IP (192.168.x.x, 10.x.x.x, localhost)
    const isLocalIP = /^http:\/\/(127\.0\.0\.1|localhost|192\.168\.\d+\.\d+|10\.\d+\.\d+\.\d+)/.test(currentUrl);
    
    // 2. Detect if the page has our custom ignore attribute (added to blocked.php)
    const isIgnoredPage = document.body && document.body.dataset.shieldIgnore === "true";

    // 🛑 Avoid scanning Management Zones to prevent infinite loops
    if (currentUrl.includes(SERVER_HOST) || isLocalIP || isIgnoredPage) {
        statusBanner.style.backgroundColor = '#007bff'; // Management Blue
        console.log("Golden Shield: Admin/Local Zone - Scanning Paused");
        return;
    }

    runScan();
};

const runScan = () => {
    const payload = {
        url: currentUrl,
        content: document.body.innerText.substring(0, 5000) 
    };

    chrome.runtime.sendMessage({ action: "scanPage", payload: payload }, (response) => {
        // Handle Connection/Server Errors
        if (chrome.runtime.lastError || !response || response.action === 'ERROR') {
            console.error("Guard: Connection lost or Brain error");
            statusBanner.style.backgroundColor = 'black'; 
            return;
        }

        // Handle the Block Decision
        if (response.action === 'BLOCK') {
            statusBanner.style.backgroundColor = 'red';
            console.log("SHIELD ACTIVE: Blocking Page");
            
            /**
             * REDIRECT LOGIC:
             * We use the local IP and port 8000 for the Dashboard.
             * This ensures that even if scanning happens via ngrok (Port 3000),
             * the user is sent to the correct PHP Block Page (Port 8000).
             */
            const phpGateway = "http://192.168.1.23:8000"; 
            const blockUrl = `${phpGateway}/blocked.php?domain=${window.location.hostname}&category=${encodeURIComponent(response.category || 'Manual')}`;
            
            console.log("Redirecting to Shield Hub:", blockUrl);
            window.location.assign(blockUrl);

        } else {
            // Handle the Allow Decision
            statusBanner.style.backgroundColor = '#39ff14'; // Safe Green
            setTimeout(() => { 
                statusBanner.style.height = '0px'; 
                statusBanner.style.opacity = '0';
            }, 3000);
        }
    });
};

startGuard();