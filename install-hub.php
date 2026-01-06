<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Installation Hub | Golden Shield</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"/>
</head>
<body class="bg-slate-50 min-h-screen">

<div class="max-w-4xl mx-auto py-12 px-6">
    <div class="text-center mb-12">
        <h1 class="text-3xl font-bold text-slate-900 mb-2">Golden Shield Hub</h1>
        <p class="text-slate-600">Select a stable version for your device.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border-2 border-yellow-400 p-8 mb-8 relative overflow-hidden">
        <div class="absolute top-0 right-0 bg-yellow-400 text-yellow-900 text-xs font-bold px-4 py-1 rounded-bl-lg">
            RECOMMENDED
        </div>
        <div class="flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="flex items-center gap-6">
            <div class="w-16 h-16 bg-yellow-100 rounded-2xl flex items-center justify-center">
                <i class="fas fa-shield-alt text-yellow-600 text-3xl"></i>
            </div>
            <div>
                <h2 class="text-xl font-bold text-slate-800">Golden Shield v1.1.0 (Stable)</h2>
                <p class="text-sm text-slate-500">Universal Gateway Edition • Jan 6, 2026</p>
            </div>
        </div>
        <div class="flex gap-2">
            <a href="downloads/golden-shield-v1-1.crx" class="bg-slate-900 hover:bg-slate-800 text-white px-6 py-3 rounded-xl font-bold transition-all shadow-lg text-center">
                Download CRX
            </a>
            <a href="downloads/golden-shield-v1-1.zip" class="bg-slate-200 hover:bg-slate-300 text-slate-700 px-6 py-3 rounded-xl font-bold transition-all text-center">
                Download ZIP
            </a>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 bg-slate-100 border-b border-slate-200">
            <h3 class="font-bold text-slate-700">All Versions</h3>
        </div>
        <table class="w-full text-left border-collapse">
            <thead class="text-xs text-slate-400 uppercase bg-slate-50">
                <tr>
                    <th class="px-6 py-3">Version</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3">Compatibility</th>
                    <th class="px-6 py-3 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-slate-100">
                <tr>
                    <td class="px-6 py-4 font-semibold">v1.1.0</td>
                    <td class="px-6 py-4 text-green-600 font-bold">Stable</td>
                    <td class="px-6 py-4 text-slate-500 italic">Desktop / Mobile</td>
                    <td class="px-6 py-4 text-right">
                        <a href="#" class="text-blue-600 hover:underline">Download</a>
                    </td>
                </tr>
                <tr class="bg-slate-50/50">
                    <td class="px-6 py-4 font-semibold">v1.0.0</td>
                    <td class="px-6 py-4 text-slate-400">Legacy</td>
                    <td class="px-6 py-4 text-slate-500 italic">Chrome Only</td>
                    <td class="px-6 py-4 text-right text-slate-400">Archived</td>
                </tr>
            </tbody>
        </table>
    </div>
    
    <div class="mt-12 bg-blue-50 border border-blue-100 rounded-xl p-6">
    <h4 class="font-bold text-blue-900 mb-3"><i class="fas fa-info-circle me-2"></i>Critical Setup Steps</h4>
    <div class="grid md:grid-cols-4 gap-4 text-[10px] text-blue-800 leading-relaxed uppercase tracking-wider">
        <div>
            <p class="font-black mb-1">1. Install</p>
            <p>Drag the CRX into <code>chrome://extensions</code> (Developer Mode ON).</p>
        </div>
        <div>
            <p class="font-black mb-1">2. Open Options</p>
            <p>Right-click the Shield icon in your toolbar and select <b>Options</b>.</p>
        </div>
        <div>
            <p class="font-black mb-1">3. Set Gateway</p>
            <p>Paste the ngrok or server URL provided by the Admin.</p>
        </div>
        <div>
            <p class="font-black mb-1">4. Deploy</p>
            <p>Click <b>Deploy Settings</b>. Once you see the green check, you are protected!</p>
        </div>
    </div>
</div>
</div>
        <div class="mt-8 text-center">
    <p class="text-xs font-bold text-slate-400 mb-2 uppercase">Mobile Quick Access</p>
    <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=http://192.168.1.23:8000/install-hub.php" 
         alt="QR Code" class="mx-auto rounded-lg shadow-sm border border-slate-200">
    <p class="text-[10px] text-slate-400 mt-2">Scan to open this hub on your phone</p>
</div>
</body>
</html>