const express = require('express');
const cors = require('cors');
const db = require('./database'); 
const { analyzeContent } = require('./detector');
const app = express();
const PORT = 3000;

app.use(cors());
app.use(express.json());

let activeRules = []; // Store as an array of objects to keep category association

async function loadRules() {
    try {
        // Pull keyword AND category
        const [rows] = await db.query("SELECT keyword, category FROM keyword_blocks WHERE domain IS NULL AND keyword IS NOT NULL");
        
        activeRules = rows.map(row => ({
            keyword: row.keyword.toLowerCase(),
            category: row.category || 'Manual'
        }));
        
        console.log(" Scout Rules Synced (with categories):", activeRules);
    } catch (err) {
        console.error(" Sync Error:", err.message);
    }
}

// Load rules on startup
loadRules();

// Re-sync every 30 seconds
setInterval(loadRules, 30000);

// 2. The Core Scanning API
app.post('/api/scan', async (req, res) => {
    const { url, content } = req.body;
    
    // Extract domain for broad checking
    let domain = 'unknown';
    try { domain = new URL(url).hostname; } catch(e) {}

    try {
        // --- IMPROVED WHITELIST LOGIC ---
        // Check if the specific URL OR the whole domain is trusted
        const [whiteRows] = await db.query(
            "SELECT id FROM shield_whitelist WHERE url = ? OR url = ?", 
            [url, domain]
        );
        
        if (whiteRows.length > 0) {
            console.log(` Whitelist Hit (Broad): ${domain}`);
            return res.json({ action: 'ALLOW' });
        }
        // ---------------------------

        // If we get here, the site is NOT whitelisted. Start scanning.
        const analysis = analyzeContent(content, activeRules);
        
        if (analysis.isHarmful) {
            const matchedWord = analysis.match || 'Unknown';
            
            // We save the matched keyword in the 'details' column so the Review Center can show it
            const logSql = "INSERT INTO activity_logs (user_id, action, url, category, details) VALUES (?, ?, ?, ?, ?)";
            
            await db.query(logSql, [1, 'Blocked', url, analysis.category, matchedWord]); 
            return res.json({ action: 'BLOCK', category: analysis.category });
        }
        return res.json({ action: 'ALLOW' });

    } catch (err) {
        console.error("Brain Error:", err.message);
        res.status(500).json({ action: 'ERROR' });
    }
});

// 3. Start the Server
app.listen(PORT, '127.0.0.1', () => {
    console.log(`  Senior Guard API: Online on http://127.0.0.1:${PORT}`);
    console.log(` Use this for ngrok: ngrok http 127.0.0.1:3000`);
});