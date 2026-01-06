// Function to get the current server URL from storage
async function getServerUrl() {
    const result = await chrome.storage.sync.get(['serverUrl']);
    // FALLBACK: If storage is empty (new install), use your live ngrok link
    // If the user sets a custom URL in Options, it will override this.
    return result.serverUrl || 'https://unscorified-kaia-homelessly.ngrok-free.dev';
}

chrome.runtime.onMessage.addListener((message, sender, sendResponse) => {
    if (message.action === 'scanPage') {
        getServerUrl().then(baseUrl => {
            const scanUrl = `${baseUrl}/api/scan`;
            
            fetch(scanUrl, {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/json',
                    'ngrok-skip-browser-warning': 'true' 
                },
                body: JSON.stringify(message.payload)
            })
            .then(res => res.json())
            .then(data => {
                // Return the baseUrl so content.js can redirect to the correct blocked.php
                data.savedServerUrl = baseUrl; 
                sendResponse(data);
            })
            .catch(err => {
                console.error("Fetch Error:", err);
                sendResponse({ action: 'ERROR', error: err.message });
            });
        });
        return true; // Keep the message channel open for async fetch
    }
});