<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AI Product Suggestions</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<style>
    :root {
        --bg: #f3f4fb;
        --surface: #ffffff;
        --surface-glass: rgba(255, 255, 255, 0.72);
        --border: #e7e8f2;
        --border-strong: #d9dbee;
        --text: #15161f;
        --text-dim: #686c80;
        --text-faint: #9497a8;
        --accent: #6d5bf6;
        --accent-ink: #4c3dd1;
        --accent-2: #ff6b8b;
        --accent-3: #30c9c9;
        --accent-grad: linear-gradient(135deg, #7c6bff 0%, #a05bf6 45%, #ff6b8b 100%);
        --accent-grad-soft: linear-gradient(135deg, rgba(109,91,246,.12), rgba(255,107,139,.12));
        --shadow-sm: 0 2px 8px rgba(23, 20, 60, 0.06);
        --shadow-md: 0 12px 30px rgba(23, 20, 60, 0.08);
        --shadow-lg: 0 24px 60px rgba(23, 20, 60, 0.16);
        --radius-lg: 22px;
        --radius-md: 14px;
        --radius-sm: 10px;
    }
    * { box-sizing: border-box; }
    html { scroll-behavior: smooth; }
    body {
        margin: 0;
        min-height: 100vh;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Helvetica, Arial, sans-serif;
        background: var(--bg);
        color: var(--text);
        overflow-x: hidden;
        position: relative;
    }
    h1, h2, h3 { font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; }

    /* Ambient background */
    .bg-orbs { position: fixed; inset: 0; z-index: -1; overflow: hidden; pointer-events: none; }
    .bg-orbs span {
        position: absolute;
        border-radius: 50%;
        filter: blur(70px);
        opacity: .55;
        animation: float 16s ease-in-out infinite;
    }
    .bg-orbs span:nth-child(1) { width: 480px; height: 480px; top: -160px; left: -120px; background: radial-gradient(circle, #a79bff, transparent 70%); }
    .bg-orbs span:nth-child(2) { width: 420px; height: 420px; top: 10%; right: -140px; background: radial-gradient(circle, #ffb3c4, transparent 70%); animation-delay: -5s; }
    .bg-orbs span:nth-child(3) { width: 380px; height: 380px; bottom: -180px; left: 30%; background: radial-gradient(circle, #9fe8e8, transparent 70%); animation-delay: -10s; }
    @keyframes float {
        0%, 100% { transform: translate(0, 0) scale(1); }
        50% { transform: translate(30px, -24px) scale(1.06); }
    }

    .topbar {
        max-width: 1080px;
        margin: 0 auto;
        padding: 26px 20px 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .brand { display: flex; align-items: center; gap: 10px; font-weight: 700; font-size: 15px; letter-spacing: -0.01em; }
    .brand-mark {
        width: 32px; height: 32px;
        border-radius: 9px;
        background: var(--accent-grad);
        display: flex; align-items: center; justify-content: center;
        box-shadow: 0 6px 16px rgba(109, 91, 246, .35);
        flex-shrink: 0;
    }
    .brand-mark svg { width: 17px; height: 17px; }
    .topbar-badge {
        font-size: 12px;
        font-weight: 600;
        color: var(--text-dim);
        background: var(--surface-glass);
        border: 1px solid var(--border);
        padding: 7px 13px;
        border-radius: 999px;
        backdrop-filter: blur(8px);
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .topbar-badge .dot { width: 6px; height: 6px; border-radius: 50%; background: #2ecc71; box-shadow: 0 0 0 3px rgba(46, 204, 113, .18); }

    .wrap { max-width: 1080px; margin: 0 auto; padding: 56px 20px 90px; position: relative; }

    .hero-grid {
        display: grid;
        grid-template-columns: 1.05fr 0.95fr;
        align-items: center;
        gap: 28px;
        margin-bottom: 40px;
    }
    .hero { text-align: left; }
    .hero .eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .06em;
        text-transform: uppercase;
        color: var(--accent-ink);
        background: var(--accent-grad-soft);
        border: 1px solid rgba(109, 91, 246, .18);
        padding: 7px 15px;
        border-radius: 999px;
        margin-bottom: 20px;
    }
    .hero h1 {
        margin: 0 0 14px;
        font-size: clamp(32px, 5vw, 48px);
        font-weight: 800;
        letter-spacing: -0.03em;
        line-height: 1.12;
    }
    .hero h1 .grad {
        background: var(--accent-grad);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }
    .hero p { margin: 0; max-width: 460px; color: var(--text-dim); font-size: 16px; line-height: 1.6; }

    .hero-art { position: relative; display: flex; justify-content: center; align-items: center; }
    .hero-art svg { width: 100%; max-width: 380px; height: auto; }
    .hero-art .float-chip {
        position: absolute;
        display: flex;
        align-items: center;
        gap: 8px;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 9px 12px;
        box-shadow: var(--shadow-md);
        font-size: 11.5px;
        font-weight: 700;
        color: var(--text);
        animation: bob 4.5s ease-in-out infinite;
    }
    .hero-art .float-chip .swatch { width: 20px; height: 20px; border-radius: 6px; flex-shrink: 0; }
    .hero-art .chip-1 { top: 6%; left: -4%; animation-delay: 0s; }
    .hero-art .chip-1 .swatch { background: linear-gradient(135deg, #7c6bff, #a05bf6); }
    .hero-art .chip-2 { bottom: 10%; right: -6%; animation-delay: -2.2s; }
    .hero-art .chip-2 .swatch { background: linear-gradient(135deg, #30c9c9, #6de0c4); }
    @keyframes bob { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }

    @media (max-width: 760px) {
        .hero-grid { grid-template-columns: 1fr; text-align: center; }
        .hero { text-align: center; }
        .hero p { margin: 0 auto; }
        .hero-art { order: -1; margin-bottom: 8px; }
        .hero-art svg { max-width: 260px; }
        .hero-art .float-chip { display: none; }
    }

    .panel {
        background: var(--surface-glass);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-lg);
        padding: 26px;
        margin-bottom: 40px;
    }
    .controls {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        align-items: flex-end;
    }
    .field { flex: 1; min-width: 230px; }
    .field label {
        display: block;
        font-size: 11.5px;
        font-weight: 700;
        color: var(--text-faint);
        text-transform: uppercase;
        letter-spacing: .07em;
        margin-bottom: 9px;
    }
    .input-shell {
        position: relative;
        display: flex;
        align-items: center;
    }
    .input-shell svg {
        position: absolute;
        left: 14px;
        width: 16px; height: 16px;
        color: var(--text-faint);
        pointer-events: none;
    }
    #topic {
        width: 100%;
        padding: 13px 14px 13px 40px;
        border-radius: var(--radius-sm);
        border: 1.5px solid var(--border-strong);
        background: var(--surface);
        font-family: inherit;
        font-size: 14.5px;
        color: var(--text);
        outline: none;
        transition: border-color .15s ease, box-shadow .15s ease;
    }
    #topic:focus { border-color: var(--accent); box-shadow: 0 0 0 4px rgba(109, 91, 246, .14); }

    .segmented {
        display: inline-flex;
        background: var(--surface);
        border: 1.5px solid var(--border-strong);
        border-radius: var(--radius-sm);
        padding: 4px;
        gap: 4px;
    }
    .segmented button {
        display: flex;
        align-items: center;
        gap: 7px;
        border: none;
        background: transparent;
        padding: 8px 14px 8px 8px;
        font-family: inherit;
        font-size: 13.5px;
        font-weight: 600;
        color: var(--text-dim);
        border-radius: 8px;
        cursor: pointer;
        transition: all .15s ease;
    }
    .segmented button .avatar {
        width: 20px; height: 20px;
        border-radius: 6px;
        display: flex; align-items: center; justify-content: center;
        font-size: 10.5px;
        font-weight: 800;
        color: #fff;
        flex-shrink: 0;
    }
    .segmented button[data-value="claude"] .avatar { background: linear-gradient(135deg, #d97757, #c05621); }
    .segmented button[data-value="gemini"] .avatar { background: linear-gradient(135deg, #4285f4, #9b72cb, #d96570); }
    .segmented button.active {
        background: var(--bg);
        color: var(--text);
        box-shadow: inset 0 0 0 1.5px var(--border-strong);
    }

    #suggestBtn {
        position: relative;
        overflow: hidden;
        border: none;
        background: var(--accent-grad);
        color: #fff;
        font-family: inherit;
        font-size: 14.5px;
        font-weight: 700;
        padding: 14px 26px;
        border-radius: var(--radius-sm);
        cursor: pointer;
        box-shadow: 0 10px 24px rgba(109, 91, 246, .35);
        transition: transform .12s ease, box-shadow .12s ease, opacity .12s ease;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    #suggestBtn::after {
        content: '';
        position: absolute;
        top: 0; left: -75%;
        width: 50%; height: 100%;
        background: linear-gradient(120deg, transparent, rgba(255,255,255,.35), transparent);
        transform: skewX(-20deg);
        transition: left .5s ease;
    }
    #suggestBtn:hover::after { left: 125%; }
    #suggestBtn:hover { transform: translateY(-2px); box-shadow: 0 14px 30px rgba(109, 91, 246, .45); }
    #suggestBtn:active { transform: translateY(0); }
    #suggestBtn:disabled { opacity: .6; cursor: not-allowed; transform: none; }

    #status {
        min-height: 34px;
        color: var(--text-dim);
        font-size: 13.5px;
        font-weight: 500;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 9px;
    }
    #statusText:not(:empty) {
        background: var(--surface);
        border: 1px solid var(--border);
        padding: 7px 14px;
        border-radius: 999px;
        box-shadow: var(--shadow-sm);
    }
    .spinner {
        width: 14px; height: 14px;
        border-radius: 50%;
        border: 2px solid rgba(109, 91, 246, .22);
        border-top-color: var(--accent);
        animation: spin .7s linear infinite;
        display: none;
        flex-shrink: 0;
    }
    .spinner.show { display: inline-block; }
    @keyframes spin { to { transform: rotate(360deg); } }

    #error {
        display: none;
        align-items: flex-start;
        gap: 12px;
        background: #fff3f3;
        border: 1px solid #ffd3d6;
        color: #ab2430;
        padding: 16px 18px;
        border-radius: var(--radius-md);
        font-size: 13.5px;
        line-height: 1.55;
        white-space: pre-wrap;
        margin-bottom: 24px;
        box-shadow: var(--shadow-sm);
    }
    #error.show { display: flex; }
    #error svg { width: 18px; height: 18px; flex-shrink: 0; margin-top: 1px; }

    .results-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        min-height: 20px;
    }

    .grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: 20px;
    }
    .card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        overflow: hidden;
        box-shadow: var(--shadow-md);
        transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
        opacity: 0;
        transform: translateY(14px);
        animation: rise .5s cubic-bezier(.22,.9,.3,1) forwards;
    }
    .card:hover { transform: translateY(-6px); box-shadow: var(--shadow-lg); border-color: var(--border-strong); }
    .card-media { position: relative; aspect-ratio: 4/3; overflow: hidden; background: var(--bg); }
    .card-media img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform .35s ease; }
    .card:hover .card-media img { transform: scale(1.06); }
    .card-media::after {
        content: '';
        position: absolute; inset: 0;
        background: linear-gradient(to top, rgba(10, 8, 30, .45), transparent 45%);
        opacity: 0;
        transition: opacity .2s ease;
    }
    .card:hover .card-media::after { opacity: 1; }
    .card-index {
        position: absolute; top: 10px; left: 10px;
        width: 24px; height: 24px;
        border-radius: 7px;
        background: rgba(15, 14, 28, .55);
        backdrop-filter: blur(4px);
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        display: flex; align-items: center; justify-content: center;
    }
    .card-body { padding: 15px 17px 19px; }
    .card-body h3 { margin: 0 0 7px; font-size: 15.5px; font-weight: 700; letter-spacing: -0.01em; line-height: 1.3; }
    .card-body p { margin: 0; font-size: 13px; line-height: 1.55; color: var(--text-dim); }

    @keyframes rise { to { opacity: 1; transform: translateY(0); } }

    .skeleton-card { border-radius: var(--radius-md); overflow: hidden; border: 1px solid var(--border); background: var(--surface); box-shadow: var(--shadow-sm); }
    .skeleton-img { aspect-ratio: 4/3; background: linear-gradient(90deg, #eceefa 25%, #f6f7fc 37%, #eceefa 63%); background-size: 400% 100%; animation: shimmer 1.4s ease infinite; }
    .skeleton-line { height: 10px; margin: 16px 17px; border-radius: 6px; background: linear-gradient(90deg, #eceefa 25%, #f6f7fc 37%, #eceefa 63%); background-size: 400% 100%; animation: shimmer 1.4s ease infinite; }
    .skeleton-line.short { width: 55%; }
    @keyframes shimmer { 0% { background-position: 100% 0; } 100% { background-position: -100% 0; } }

    .empty {
        text-align: center;
        color: var(--text-dim);
        font-size: 14px;
        padding: 60px 20px;
        background: var(--surface);
        border: 1px dashed var(--border-strong);
        border-radius: var(--radius-md);
    }
    .empty svg { width: 34px; height: 34px; color: var(--text-faint); margin-bottom: 12px; }

    footer {
        text-align: center;
        margin-top: 64px;
        padding-top: 24px;
        border-top: 1px solid var(--border);
        color: var(--text-faint);
        font-size: 12.5px;
    }

    @media (max-width: 560px) {
        .controls { flex-direction: column; align-items: stretch; }
        #suggestBtn { width: 100%; justify-content: center; }
        .hero { margin-bottom: 30px; }
    }

    /* Live chat widget */
    .chat-widget-btn {
        position: fixed; bottom: 24px; right: 24px; z-index: 50;
        width: 58px; height: 58px; border-radius: 50%;
        background: var(--accent-grad);
        display: flex; align-items: center; justify-content: center;
        box-shadow: 0 14px 30px rgba(109, 91, 246, .4);
        cursor: pointer; border: none; color: #fff;
        transition: transform .15s ease;
    }
    .chat-widget-btn:hover { transform: translateY(-3px); }
    .chat-widget-btn svg { width: 24px; height: 24px; }
    .chat-unread-dot {
        position: absolute; top: 2px; right: 2px; width: 13px; height: 13px;
        border-radius: 50%; background: #ff3b5c; border: 2px solid #fff; display: none;
    }
    .chat-unread-dot.show { display: block; }

    .chat-panel {
        position: fixed; bottom: 96px; right: 24px; z-index: 50;
        width: 340px; max-width: calc(100vw - 32px);
        height: 480px; max-height: calc(100vh - 140px);
        background: var(--surface);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--border);
        display: flex; flex-direction: column; overflow: hidden;
        opacity: 0; transform: translateY(16px) scale(.97);
        pointer-events: none;
        transition: opacity .2s ease, transform .2s ease;
    }
    .chat-panel.open { opacity: 1; transform: translateY(0) scale(1); pointer-events: auto; }

    .chat-panel-header {
        padding: 14px 16px;
        background: var(--accent-grad);
        color: #fff;
        display: flex; align-items: center; justify-content: space-between;
        flex-shrink: 0;
    }
    .chat-panel-header .title { font-weight: 700; font-size: 14px; display: flex; align-items: center; gap: 8px; }
    .chat-panel-header .title .dot { width: 7px; height: 7px; border-radius: 50%; background: #6effa1; box-shadow: 0 0 0 3px rgba(255,255,255,.25); }
    .chat-panel-header button { background: rgba(255,255,255,.18); border: none; color: #fff; width: 26px; height: 26px; border-radius: 7px; cursor: pointer; display: flex; align-items: center; justify-content: center; }

    .chat-panel-messages { flex: 1; overflow-y: auto; padding: 16px; display: flex; flex-direction: column; gap: 10px; background: var(--bg); }
    .chat-bubble-row { display: flex; }
    .chat-bubble-row.me { justify-content: flex-end; }
    .chat-bubble { max-width: 78%; padding: 9px 13px; border-radius: 13px; font-size: 13px; line-height: 1.5; white-space: pre-wrap; word-break: break-word; box-shadow: var(--shadow-sm); }
    .chat-bubble-row.other .chat-bubble { background: #fff; border: 1px solid var(--border); border-bottom-left-radius: 4px; }
    .chat-bubble-row.me .chat-bubble { background: var(--accent-grad); color: #fff; border-bottom-right-radius: 4px; }

    .chat-panel-composer { display: flex; gap: 8px; padding: 12px; border-top: 1px solid var(--border); background: #fff; flex-shrink: 0; }
    .chat-panel-composer input { flex: 1; border: 1.5px solid var(--border-strong); border-radius: 10px; padding: 9px 12px; font-family: inherit; font-size: 13px; outline: none; }
    .chat-panel-composer input:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(109, 91, 246, .14); }
    .chat-panel-composer button { border: none; background: var(--accent-grad); color: #fff; width: 38px; height: 38px; border-radius: 10px; cursor: pointer; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .chat-panel-composer button:disabled { opacity: .55; cursor: not-allowed; }

    .chat-panel-empty { text-align: center; color: var(--text-faint); font-size: 12.5px; padding: 30px 10px; }

    @media (max-width: 420px) {
        .chat-panel { right: 16px; bottom: 88px; }
        .chat-widget-btn { right: 16px; }
    }
</style>
</head>
<body>
<div class="bg-orbs"><span></span><span></span><span></span></div>

<div class="topbar">
    <div class="brand">
        <span class="brand-mark">
            <svg viewBox="0 0 24 24" fill="none"><path d="M12 2l2.4 7.2L22 12l-7.6 2.8L12 22l-2.4-7.2L2 12l7.6-2.8L12 2z" fill="#fff"/></svg>
        </span>
        ProductAI
    </div>
    <div class="topbar-badge"><span class="dot"></span> Claude &amp; Gemini connected</div>
</div>

<div class="wrap">
    <div class="hero-grid">
        <div class="hero">
            <span class="eyebrow">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.4 7.2L22 12l-7.6 2.8L12 22l-2.4-7.2L2 12l7.6-2.8L12 2z"/></svg>
                AI Powered Suggestions
            </span>
            <h1>What are you <span class="grad">shopping</span> for?</h1>
            <p>Describe an occasion or a vibe and get curated product ideas with images, generated instantly.</p>
        </div>
        <div class="hero-art">
            <span class="float-chip chip-1"><span class="swatch"></span>Gift idea found</span>
            <span class="float-chip chip-2"><span class="swatch"></span>96% match</span>
            <svg viewBox="0 0 360 400" fill="none" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <linearGradient id="backdrop" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0%" stop-color="#ebe7ff"/>
                        <stop offset="100%" stop-color="#ffe3ea"/>
                    </linearGradient>
                    <linearGradient id="dress" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#8a77ff"/>
                        <stop offset="100%" stop-color="#6d5bf6"/>
                    </linearGradient>
                    <linearGradient id="bag" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#ff8aa3"/>
                        <stop offset="100%" stop-color="#ff6b8b"/>
                    </linearGradient>
                </defs>

                <circle cx="180" cy="190" r="170" fill="url(#backdrop)"/>
                <ellipse cx="178" cy="366" rx="100" ry="14" fill="#d9d4f5" opacity=".6"/>

                <!-- legs -->
                <rect x="148" y="266" width="24" height="86" rx="12" fill="#2c2a4a"/>
                <rect x="186" y="266" width="24" height="86" rx="12" fill="#39376a"/>
                <rect x="140" y="344" width="40" height="16" rx="8" fill="#15131f"/>
                <rect x="180" y="344" width="40" height="16" rx="8" fill="#15131f"/>

                <!-- dress / torso -->
                <path d="M130 170c0-28 22-46 50-46s50 18 50 46l14 102c2 14-9 26-23 26H139c-14 0-25-12-23-26l14-102z" fill="url(#dress)"/>

                <!-- right arm holding bag -->
                <path d="M206 182c18 4 30 20 32 40l4 34" stroke="#8a77ff" stroke-width="20" stroke-linecap="round"/>
                <!-- left arm -->
                <path d="M152 182c-16 6-26 22-26 42" stroke="#8a77ff" stroke-width="20" stroke-linecap="round"/>

                <!-- head -->
                <circle cx="180" cy="104" r="40" fill="#ffcfa8"/>
                <path d="M138 100c0-26 19-48 42-48s42 19 42 42c-10-6-16-16-18-16-10 10-28 14-44 12-8-1-16 2-22 10z" fill="#3a2b22"/>
                <circle cx="166" cy="106" r="3.2" fill="#2c2217"/>
                <circle cx="194" cy="106" r="3.2" fill="#2c2217"/>
                <path d="M168 120c6 5 16 5 22 0" stroke="#b5673f" stroke-width="3" stroke-linecap="round" fill="none"/>

                <!-- shopping bag -->
                <g transform="translate(236,214) rotate(6)">
                    <rect x="-28" y="0" width="56" height="58" rx="8" fill="url(#bag)"/>
                    <path d="M-16 0c0-14 8-24 16-24s16 10 16 24" stroke="#d94f72" stroke-width="7" fill="none" stroke-linecap="round"/>
                    <path d="M12 2l2.4 7.2L22 12l-7.6 2.8L12 22l-2.4-7.2L2 12l7.6-2.8L12 2z" fill="#fff" opacity=".9" transform="translate(-13,16) scale(0.9)"/>
                </g>

                <!-- sparkles -->
                <path d="M70 90l3.6 10.8L84 104l-10.4 3.2L70 118l-3.6-10.8L56 104l10.4-3.2z" fill="#ffb84f" opacity=".85"/>
                <path d="M298 150l2.6 7.8L308 160l-7.4 2.2L298 170l-2.6-7.8L288 160l7.4-2.2z" fill="#30c9c9" opacity=".85"/>
                <circle cx="60" cy="230" r="5" fill="#ff8aa3" opacity=".8"/>
                <circle cx="300" cy="90" r="4" fill="#8a77ff" opacity=".8"/>
            </svg>
        </div>
    </div>

    <div class="panel">
        <div class="controls">
            <div class="field">
                <label for="topic">Topic</label>
                <div class="input-shell">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>
                    <input type="text" id="topic" value="Christmas" placeholder="e.g. Christmas, birthday, home office">
                </div>
            </div>
            <div class="field" style="flex: 0 0 auto;">
                <label>Model</label>
                <div class="segmented" id="providerToggle">
                    <button type="button" class="active" data-value="claude"><span class="avatar">C</span>Claude</button>
                    <button type="button" data-value="gemini"><span class="avatar">G</span>Gemini</button>
                </div>
            </div>
            <div class="field" style="flex: 0 0 auto;">
                <label style="visibility:hidden;">Go</label>
                <button id="suggestBtn">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.4 7.2L22 12l-7.6 2.8L12 22l-2.4-7.2L2 12l7.6-2.8L12 2z"/></svg>
                    Suggest Products
                </button>
            </div>
        </div>
    </div>

    <div id="status"><span class="spinner" id="spinner"></span><span id="statusText"></span></div>
    <div id="error">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="13"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        <span id="errorText"></span>
    </div>
    <div id="grid" class="grid"></div>

    <footer>Powered by the Claude &amp; Gemini APIs · Results are AI-generated, double check before purchasing.</footer>
</div>

<button class="chat-widget-btn" id="chatToggleBtn" type="button" aria-label="Chat with us">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
    <span class="chat-unread-dot" id="chatUnreadDot"></span>
</button>

<div class="chat-panel" id="chatPanel">
    <div class="chat-panel-header">
        <div class="title"><span class="dot"></span>Chat with us</div>
        <button type="button" id="chatCloseBtn" aria-label="Close chat">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
    </div>
    <div class="chat-panel-messages" id="chatPanelMessages">
        <div class="chat-panel-empty">Say hello — our team typically replies within a few minutes.</div>
    </div>
    <div class="chat-panel-composer">
        <input type="text" id="chatMsgInput" placeholder="Type a message...">
        <button type="button" id="chatSendBtn" aria-label="Send">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 2L11 13"/><path d="M22 2l-7 20-4-9-9-4 20-7z"/></svg>
        </button>
    </div>
</div>

<script>
    $(function () {
        let provider = 'claude';

        $('#providerToggle').on('click', 'button', function () {
            provider = $(this).data('value');
            $('#providerToggle button').removeClass('active');
            $(this).addClass('active');
        });

        function skeletonCards(count) {
            return new Array(count).fill(`
                <div class="skeleton-card">
                    <div class="skeleton-img"></div>
                    <div class="skeleton-line"></div>
                    <div class="skeleton-line short"></div>
                </div>
            `).join('');
        }

        function escapeHtml(str) {
            return $('<div>').text(str ?? '').html();
        }

        $('#suggestBtn').on('click', function () {
            let btn = $(this);
            let spinner = $('#spinner');
            let statusText = $('#statusText');
            let error = $('#error');
            let errorText = $('#errorText');
            let grid = $('#grid');
            let topic = $('#topic').val().trim() || 'Christmas';

            btn.prop('disabled', true);
            spinner.addClass('show');
            statusText.text(`Asking ${provider === 'claude' ? 'Claude' : 'Gemini'} for ideas...`);
            error.removeClass('show');
            errorText.text('');
            grid.html(skeletonCards(6));

            $.ajax({
                url: 'ajax.php',
                type: 'POST',
                contentType: 'application/json',
                data: JSON.stringify({ topic, provider }),
                success: function (data) {
                    if (data.error) {
                        throw new Error(data.error);
                    }

                    if (!data.products || !data.products.length) {
                        statusText.text('');
                        grid.html('<div class="empty"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg><div>No suggestions came back. Try a different topic.</div></div>');
                        return;
                    }

                    statusText.text(`${data.products.length} suggestions for "${topic}"`);
                    grid.html(data.products.map((p, i) => `
                        <div class="card" style="animation-delay: ${i * 0.05}s">
                            <div class="card-media">
                                <span class="card-index">${i + 1}</span>
                                <img src="${p.image_url}" alt="${escapeHtml(p.name)}" loading="lazy">
                            </div>
                            <div class="card-body">
                                <h3>${escapeHtml(p.name)}</h3>
                                <p>${escapeHtml(p.description)}</p>
                            </div>
                        </div>
                    `).join(''));
                },
                error: function (xhr) {
                    let message = 'HTTP ' + xhr.status;
                    try {
                        let data = JSON.parse(xhr.responseText);
                        message = data.error || message;
                    } catch (e) {}
                    statusText.text('');
                    grid.html('');
                    error.addClass('show');
                    errorText.text('Request failed: ' + message);
                },
                complete: function () {
                    btn.prop('disabled', false);
                    spinner.removeClass('show');
                }
            });
        });
    });

    $(function () {
        const VISITOR_KEY = 'productaiVisitorId';
        const SEEN_KEY = 'productaiLastSeenMessageId';

        let visitorId = localStorage.getItem(VISITOR_KEY);
        if (!visitorId) {
            visitorId = 'v' + Date.now().toString(36) + Math.random().toString(36).slice(2, 10);
            localStorage.setItem(VISITOR_KEY, visitorId);
        }

        let lastMessageId = parseInt(localStorage.getItem(SEEN_KEY) || '0', 10);
        let isOpen = false;
        let started = false;

        function markSeen(messages) {
            messages.forEach(function (m) {
                if (m.id > lastMessageId) {
                    lastMessageId = m.id;
                    localStorage.setItem(SEEN_KEY, lastMessageId);
                }
            });
        }

        function renderMessages(messages, append) {
            let pane = $('#chatPanelMessages');
            if (!append) pane.empty();

            messages.forEach(function (m) {
                pane.find('.chat-panel-empty').remove();
                let row = $('<div>').addClass('chat-bubble-row').addClass(m.sender === 'customer' ? 'me' : 'other');
                $('<div>').addClass('chat-bubble').text(m.body).appendTo(row);
                pane.append(row);
            });

            markSeen(messages);
            pane.scrollTop(pane[0].scrollHeight);
        }

        function poll() {
            $.ajax({
                url: 'chat.php', type: 'POST', contentType: 'application/json',
                data: JSON.stringify({ action: 'customer_poll', visitor_id: visitorId, after_id: lastMessageId }),
                success: function (data) {
                    if (!data.messages || !data.messages.length) return;

                    if (isOpen) {
                        renderMessages(data.messages, true);
                    } else {
                        if (data.messages.some(m => m.sender === 'admin')) {
                            $('#chatUnreadDot').addClass('show');
                        }
                        markSeen(data.messages);
                    }
                }
            });
        }

        function startConversation() {
            if (started) return;
            started = true;

            $.ajax({
                url: 'chat.php', type: 'POST', contentType: 'application/json',
                data: JSON.stringify({ action: 'customer_start', visitor_id: visitorId }),
                success: function (data) {
                    renderMessages(data.messages || [], false);
                    setInterval(poll, 3000);
                }
            });
        }

        function sendMessage() {
            let input = $('#chatMsgInput');
            let body = input.val().trim();
            if (!body) return;

            input.val('');
            $('#chatSendBtn').prop('disabled', true);

            $.ajax({
                url: 'chat.php', type: 'POST', contentType: 'application/json',
                data: JSON.stringify({ action: 'customer_send', visitor_id: visitorId, body }),
                success: function (data) { renderMessages([data.message], true); },
                complete: function () { $('#chatSendBtn').prop('disabled', false); }
            });
        }

        $('#chatToggleBtn').on('click', function () {
            isOpen = !$('#chatPanel').hasClass('open');
            $('#chatPanel').toggleClass('open', isOpen);
            if (isOpen) {
                $('#chatUnreadDot').removeClass('show');
                startConversation();
            }
        });

        $('#chatCloseBtn').on('click', function () {
            isOpen = false;
            $('#chatPanel').removeClass('open');
        });

        $('#chatSendBtn').on('click', sendMessage);
        $('#chatMsgInput').on('keydown', function (e) {
            if (e.which === 13) { e.preventDefault(); sendMessage(); }
        });
    });
</script>
</body>
</html>
