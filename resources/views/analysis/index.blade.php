@extends('layouts.app')

@section('title', 'AI Business Analysis')

@section('content')
<div class="ai-container">
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>

    <div class="content-wrapper">
        <div class="page-header animate-fade-down">
            <div>
                <h1 class="page-title text-gradient">AI Consultant</h1>
                <p class="page-subtitle">Analisis data & Chat cerdas untuk bisnis Anda.</p>
            </div>
            <div class="status-badge"><span class="dot"></span> Gemini AI Ready</div>
        </div>

        <div class="glass-card main-card animate-fade-up">
            
            <!-- STATE 1: WELCOME -->
            <div id="welcomeState" class="state-content">
                <div class="icon-wrapper pulse-animation"><i class="fa-solid fa-brain"></i></div>
                <h2>Mulai Sesi Konsultasi</h2>
                <p>AI akan menganalisis data 30 hari terakhir. Setelah itu, Anda bisa bertanya apa saja terkait strategi bisnis.</p>
                <button onclick="startAnalysis()" class="btn-magic">
                    <span class="btn-text">Analisis Bisnis Saya</span>
                    <span class="btn-glow"></span>
                </button>
            </div>

            <!-- STATE 2: LOADING -->
            <div id="loadingState" class="state-content" style="display: none;">
                <div class="loader-ring"><div></div><div></div><div></div><div></div></div>
                <h3 class="loading-title">AI Sedang Berpikir...</h3>
                <p id="loadingText" class="loading-subtitle">Menghubungkan ke Neural Network...</p>
            </div>

            <!-- STATE 3: RESULT & CHAT -->
            <div id="resultState" class="state-content" style="display: none; width: 100%;">
                
                <!-- Hasil Analisis Awal -->
                <div class="result-header">
                    <h3 style="color: white; margin:0;"><i class="fa-solid fa-file-invoice"></i> Laporan Awal</h3>
                    <button onclick="resetAnalysis()" class="btn btn-sm btn-outline"><i class="fa-solid fa-rotate-left"></i> Ulang</button>
                </div>
                <div id="aiContent" class="markdown-content custom-scroll" style="max-height: 400px; overflow-y: auto; margin-bottom: 30px; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 20px;"></div>

                <!-- Chat Interface -->
                <div class="chat-section">
                    <h3 style="color: var(--primary); margin-bottom: 15px;"><i class="fa-solid fa-comments"></i> Diskusi Lanjutan</h3>
                    
                    <div id="chatHistory" class="chat-history custom-scroll">
                        <!-- Chat bubbles akan muncul disini -->
                        <div class="chat-bubble ai">
                            Halo! Saya sudah menganalisis data di atas. Ada yang ingin Anda tanyakan lebih detail? Misalnya "Buatkan ide promo untuk produk terlaris".
                        </div>
                    </div>

                    <div class="chat-input-area">
                        <input type="text" id="userInput" class="chat-input" placeholder="Ketik pertanyaan Anda disini..." onkeypress="handleEnter(event)">
                        <button onclick="sendChat()" class="btn btn-primary btn-icon" style="width: 45px; height: 45px;">
                            <i class="fa-solid fa-paper-plane"></i>
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    /* ... (Style Global dari sebelumnya tetap ada, tambahkan style chat ini) ... */

    /* Chat Styling */
    .chat-section {
        background: rgba(0,0,0,0.2);
        border-radius: 16px;
        padding: 20px;
        border: 1px solid rgba(255,255,255,0.05);
    }

    .chat-history {
        height: 300px;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 15px;
        margin-bottom: 15px;
        padding-right: 10px;
    }

    .chat-bubble {
        max-width: 80%;
        padding: 12px 16px;
        border-radius: 12px;
        font-size: 14px;
        line-height: 1.5;
        position: relative;
        animation: popIn 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    
    @keyframes popIn { from { transform: scale(0.8); opacity: 0; } to { transform: scale(1); opacity: 1; } }

    .chat-bubble.ai {
        align-self: flex-start;
        background: rgba(255,255,255,0.1);
        color: #e9d5ff;
        border-bottom-left-radius: 2px;
        border: 1px solid rgba(255,255,255,0.1);
    }

    .chat-bubble.user {
        align-self: flex-end;
        background: linear-gradient(135deg, var(--secondary), var(--primary));
        color: white;
        border-bottom-right-radius: 2px;
        box-shadow: 0 4px 15px rgba(139, 92, 246, 0.3);
    }

    .chat-input-area {
        display: flex;
        gap: 10px;
        position: relative;
    }

    .chat-input {
        flex: 1;
        background: rgba(0,0,0,0.3);
        border: 1px solid rgba(255,255,255,0.1);
        padding: 12px 20px;
        border-radius: 50px;
        color: white;
        outline: none;
        transition: 0.3s;
    }
    .chat-input:focus {
        border-color: var(--primary);
        box-shadow: 0 0 15px rgba(139, 92, 246, 0.2);
    }

    /* Style markdown list di dalam chat bubble */
    .chat-bubble ul { padding-left: 20px; margin: 5px 0; }
    .chat-bubble strong { color: white; font-weight: 700; }

    /* Reuse style from previous response for layout... */
    .ai-container { position: relative; min-height: 80vh; background-color: var(--bg-dark); border-radius: 24px; overflow: hidden; padding: 40px; }
    .glass-card { background: rgba(20, 10, 35, 0.7); backdrop-filter: blur(20px); border: 1px solid rgba(168, 85, 247, 0.2); border-radius: 24px; padding: 40px; min-height: 450px; display: flex; flex-direction: column; align-items: center; }
    .state-content { width: 100%; max-width: 800px; text-align: center; }
    #resultState { text-align: left; }
    
    /* Variables fallback if not in layout */
    :root { --bg-dark: #0f0a1e; --primary: #a855f7; --secondary: #7e22ce; }
    .text-gradient { background: linear-gradient(to right, #fff, #d8b4fe); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-weight: 800; font-size: 32px; }
    .icon-wrapper { width: 100px; height: 100px; background: linear-gradient(135deg, #7e22ce, #a855f7); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 40px; color: white; margin: 0 auto 24px; }
    .btn-magic { background: linear-gradient(90deg, #7e22ce, #a855f7); border: none; padding: 16px 40px; border-radius: 50px; color: white; font-weight: 700; font-size: 16px; cursor: pointer; margin-top: 20px; }
    .orb { position: absolute; border-radius: 50%; filter: blur(80px); opacity: 0.6; z-index: 0; }
    .orb-1 { width: 300px; height: 300px; background: #a855f7; top: -50px; left: -50px; }
    .orb-2 { width: 400px; height: 400px; background: #581c87; bottom: -100px; right: -100px; }
    .content-wrapper { position: relative; z-index: 2; width: 100%; display: flex; flex-direction: column; align-items: center; }
    .page-header { width: 100%; max-width: 800px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
    .status-badge { background: rgba(168, 85, 247, 0.1); border: 1px solid #a855f7; padding: 6px 16px; border-radius: 20px; font-size: 12px; color: #a855f7; }
    .dot { width: 8px; height: 8px; background: #22c55e; border-radius: 50%; display:inline-block; margin-right:5px; }
    
    /* Loading */
    .loader-ring { display: inline-block; position: relative; width: 80px; height: 80px; margin-bottom: 20px; }
    .loader-ring div { box-sizing: border-box; display: block; position: absolute; width: 64px; height: 64px; margin: 8px; border: 4px solid #a855f7; border-radius: 50%; animation: ring 1.2s cubic-bezier(0.5, 0, 0.5, 1) infinite; border-color: #a855f7 transparent transparent transparent; }
    .loader-ring div:nth-child(1) { animation-delay: -0.45s; }
    .loader-ring div:nth-child(2) { animation-delay: -0.3s; }
    .loader-ring div:nth-child(3) { animation-delay: -0.15s; }
    @keyframes ring { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
</style>

<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    function startAnalysis() {
        document.getElementById('welcomeState').style.display = 'none';
        document.getElementById('loadingState').style.display = 'block';
        
        fetch('{{ route("analysis.generate") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({})
        })
        .then(res => res.json())
        .then(data => {
            if(data.status === 'success') {
                document.getElementById('loadingState').style.display = 'none';
                document.getElementById('resultState').style.display = 'block';
                document.getElementById('aiContent').innerHTML = data.analysis;
            } else {
                alert('Error: ' + data.message);
                resetAnalysis();
            }
        })
        .catch(err => { alert('Gagal menghubungkan ke AI'); resetAnalysis(); });
    }

    function sendChat() {
        const input = document.getElementById('userInput');
        const message = input.value.trim();
        if(!message) return;

        // 1. Add User Bubble
        addBubble(message, 'user');
        input.value = '';
        
        // 2. Add Loading Bubble
        const loadingId = 'loading-' + Date.now();
        addBubble('<i class="fa-solid fa-circle-notch fa-spin"></i> Sedang mengetik...', 'ai', loadingId);

        // 3. Send to API
        fetch('{{ route("analysis.chat") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ message: message })
        })
        .then(res => res.json())
        .then(data => {
            // Remove loading
            document.getElementById(loadingId).remove();
            
            if(data.status === 'success') {
                addBubble(data.reply, 'ai');
            } else {
                addBubble('Maaf, terjadi kesalahan: ' + data.message, 'ai');
            }
        })
        .catch(err => {
            document.getElementById(loadingId).remove();
            addBubble('Gagal terhubung ke server.', 'ai');
        });
    }

    function addBubble(text, type, id = null) {
        const history = document.getElementById('chatHistory');
        const bubble = document.createElement('div');
        bubble.className = `chat-bubble ${type}`;
        if(id) bubble.id = id;
        bubble.innerHTML = text;
        history.appendChild(bubble);
        history.scrollTop = history.scrollHeight; // Auto scroll to bottom
    }

    function handleEnter(e) {
        if(e.key === 'Enter') sendChat();
    }

    function resetAnalysis() {
        document.getElementById('resultState').style.display = 'none';
        document.getElementById('loadingState').style.display = 'none';
        document.getElementById('welcomeState').style.display = 'block';
    }
</script>
@endsection