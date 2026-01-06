/**
 * Golden Shield - Advanced Options Logic
 * Features: URL Validation, Live Connection Testing, and Verbose Reporting.
 */

const statusEl = document.getElementById('status');
const urlInput = document.getElementById('serverUrl');
const saveBtn = document.getElementById('save');

const showStatus = (msg, type = 'success') => {
    statusEl.textContent = msg;
    statusEl.className = type === 'success' ? 'status-success' : 'status-error';
    statusEl.style.opacity = '1';
};

const saveOptions = async () => {
    let url = urlInput.value.trim();

    // 1. Basic Format Validation
    if (!url) return showStatus('❌ Error: Gateway URL cannot be empty.', 'error');
    if (!url.startsWith('http')) return showStatus('❌ Invalid Format: URL must start with http/https', 'error');

    // Cleanup: remove trailing slash
    const cleanUrl = url.endsWith('/') ? url.slice(0, -1) : url;

    // 2. Verbose Connection Test
    showStatus('🔍 Testing connection to Shield Brain...', 'success');
    saveBtn.disabled = true;
    saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Verifying...';

    try {
        // We ping our /api/scan endpoint with an empty test payload
        const controller = new AbortController();
        const timeoutId = setTimeout(() => controller.abort(), 5000); // 5 second timeout

        const response = await fetch(`${cleanUrl}/api/scan`, {
            method: 'POST',
            headers: { 
                'Content-Type': 'application/json',
                'ngrok-skip-browser-warning': 'true' 
            },
            signal: controller.signal,
            body: JSON.stringify({ url: 'test-ping', content: 'ping' })
        });

        clearTimeout(timeoutId);

        if (response.ok) {
            // 3. Only Save if the Server Responds Successfully
            chrome.storage.sync.set({ serverUrl: cleanUrl }, () => {
                showStatus('🛡️ Deployment Successful: Gateway Online!', 'success');
                urlInput.style.borderColor = '#28a745';
                console.log("Shield Deployment: Synced to " + cleanUrl);
            });
        } else {
            throw new Error(`Server responded with status ${response.status}`);
        }
    } catch (err) {
        let errorMsg = '❌ Connection Failed: Server is unreachable.';
        if (err.name === 'AbortError') errorMsg = '❌ Error: Connection timed out.';
        
        showStatus(errorMsg, 'error');
        urlInput.style.borderColor = '#dc3545';
        console.error("Shield Setup Error:", err);
    } finally {
        saveBtn.disabled = false;
        saveBtn.innerHTML = '<i class="fas fa-save me-2"></i> Deploy Settings';
    }
};

const restoreOptions = () => {
    chrome.storage.sync.get({ serverUrl: '' }, (items) => {
        if (items.serverUrl) urlInput.value = items.serverUrl;
    });
};

document.addEventListener('DOMContentLoaded', restoreOptions);
saveBtn.addEventListener('click', saveOptions);