<?php

require_once __DIR__ . '/bootstrap.php';

use App\Services\AdminAuth;

if (isset($_GET['logout'])) {
    AdminAuth::logout();
    header('Location: admin-login.php');
    exit;
}

if (!AdminAuth::isLoggedIn()) {
    header('Location: admin-login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin · Customer Chat</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<style>
    :root {
        --bg: #f3f4fb;
        --surface: #ffffff;
        --surface-glass: rgba(255, 255, 255, 0.75);
        --border: #e7e8f2;
        --border-strong: #d9dbee;
        --text: #15161f;
        --text-dim: #686c80;
        --text-faint: #9497a8;
        --accent: #6d5bf6;
        --accent-grad: linear-gradient(135deg, #7c6bff 0%, #a05bf6 45%, #ff6b8b 100%);
        --accent-grad-soft: linear-gradient(135deg, rgba(109,91,246,.12), rgba(255,107,139,.12));
        --shadow-sm: 0 2px 8px rgba(23, 20, 60, 0.06);
        --shadow-md: 0 12px 30px rgba(23, 20, 60, 0.08);
        --shadow-lg: 0 24px 60px rgba(23, 20, 60, 0.16);
    }
    * { box-sizing: border-box; }
    body {
        margin: 0;
        height: 100vh;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        background: var(--bg);
        color: var(--text);
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }
    h1, h2, h3 { font-family: 'Plus Jakarta Sans', sans-serif; }

    /* Topbar */
    .topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 13px 22px;
        background: var(--surface);
        border-bottom: 1px solid var(--border);
        flex-shrink: 0;
        box-shadow: var(--shadow-sm);
        z-index: 2;
    }
    .brand { display: flex; align-items: center; gap: 10px; }
    .brand-mark {
        width: 32px; height: 32px;
        border-radius: 9px;
        background: var(--accent-grad);
        display: flex; align-items: center; justify-content: center;
        box-shadow: 0 6px 16px rgba(109, 91, 246, .35);
        flex-shrink: 0;
    }
    .brand-mark svg { width: 17px; height: 17px; }
    .brand-text { display: flex; flex-direction: column; line-height: 1.25; }
    .brand-text .name { font-weight: 800; font-size: 14.5px; letter-spacing: -0.01em; }
    .brand-text .tag { font-size: 11px; color: var(--text-faint); font-weight: 600; text-transform: uppercase; letter-spacing: .06em; }

    .topbar-right { display: flex; align-items: center; gap: 12px; }
    .live-badge {
        font-size: 12px; font-weight: 600; color: var(--text-dim);
        background: var(--bg); border: 1px solid var(--border);
        padding: 7px 13px; border-radius: 999px;
        display: flex; align-items: center; gap: 6px;
    }
    .live-badge .dot { width: 6px; height: 6px; border-radius: 50%; background: #2ecc71; box-shadow: 0 0 0 3px rgba(46, 204, 113, .18); animation: pulse 2s infinite; }
    @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: .5; } }
    .logout-btn {
        display: flex; align-items: center; gap: 6px;
        color: var(--text-dim); font-size: 13px; font-weight: 700;
        text-decoration: none; padding: 8px 14px; border-radius: 9px;
        border: 1px solid var(--border-strong); background: var(--surface);
        transition: all .15s ease;
    }
    .logout-btn:hover { color: #ab2430; border-color: #ffd3d6; background: #fff3f3; }
    .logout-btn svg { width: 14px; height: 14px; }

    /* Layout */
    .layout { flex: 1; display: flex; min-height: 0; }

    .sidebar { width: 310px; flex-shrink: 0; background: var(--surface); border-right: 1px solid var(--border); display: flex; flex-direction: column; }
    .sidebar-head { padding: 16px 16px 12px; flex-shrink: 0; }
    .sidebar-head h2 { font-size: 13px; margin: 0 0 10px; color: var(--text-faint); text-transform: uppercase; letter-spacing: .06em; font-weight: 700; }
    .search-shell { position: relative; }
    .search-shell svg { position: absolute; left: 11px; top: 50%; transform: translateY(-50%); width: 14px; height: 14px; color: var(--text-faint); }
    .search-shell input {
        width: 100%; padding: 9px 12px 9px 32px; border-radius: 9px;
        border: 1.5px solid var(--border-strong); font-family: inherit; font-size: 13px; outline: none;
    }
    .search-shell input:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(109,91,246,.14); }

    .conv-list { flex: 1; overflow-y: auto; }
    .conv-item { display: flex; gap: 11px; padding: 13px 16px; border-bottom: 1px solid var(--border); cursor: pointer; transition: background .12s ease; position: relative; }
    .conv-item:hover { background: #f8f8fc; }
    .conv-item.active { background: var(--accent-grad-soft); }
    .conv-item.active::before { content: ''; position: absolute; left: 0; top: 10px; bottom: 10px; width: 3px; border-radius: 3px; background: var(--accent-grad); }
    .conv-avatar {
        width: 38px; height: 38px; border-radius: 10px; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-weight: 800; font-size: 14px;
    }
    .conv-meta { flex: 1; min-width: 0; }
    .conv-name-row { display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-bottom: 3px; }
    .conv-name { font-size: 13.5px; font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .conv-time { font-size: 10.5px; color: var(--text-faint); flex-shrink: 0; }
    .conv-preview-row { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
    .conv-preview { font-size: 12.5px; color: var(--text-dim); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .unread-badge {
        background: var(--accent-grad); color: #fff; font-size: 10.5px; font-weight: 800;
        min-width: 18px; height: 18px; border-radius: 999px;
        display: inline-flex; align-items: center; justify-content: center; padding: 0 5px; flex-shrink: 0;
    }
    .empty-sidebar { padding: 50px 20px; color: var(--text-faint); font-size: 13px; text-align: center; }
    .empty-sidebar svg { width: 28px; height: 28px; margin-bottom: 10px; color: var(--border-strong); }

    /* Chat pane */
    .chat-pane { flex: 1; display: flex; flex-direction: column; min-width: 0; background: var(--bg); }
    .chat-header { display: flex; align-items: center; gap: 12px; padding: 14px 24px; border-bottom: 1px solid var(--border); background: var(--surface); flex-shrink: 0; }
    .chat-header .conv-avatar { width: 36px; height: 36px; font-size: 13px; }
    .chat-header h2 { font-size: 14.5px; margin: 0; }
    .chat-header .sub { font-size: 11.5px; color: var(--text-faint); font-family: 'SFMono-Regular', Consolas, monospace; margin-top: 2px; }

    .chat-messages { flex: 1; overflow-y: auto; padding: 22px 24px; display: flex; flex-direction: column; gap: 4px; }
    .bubble-row { display: flex; gap: 8px; margin-top: 10px; }
    .bubble-row.admin { justify-content: flex-end; }
    .bubble-row .conv-avatar { width: 26px; height: 26px; font-size: 11px; align-self: flex-end; }
    .bubble-col { max-width: 62%; display: flex; flex-direction: column; }
    .bubble-row.admin .bubble-col { align-items: flex-end; }
    .bubble {
        padding: 10px 14px; border-radius: 15px; font-size: 13.5px; line-height: 1.55;
        white-space: pre-wrap; word-break: break-word; box-shadow: var(--shadow-sm);
    }
    .bubble-row.customer .bubble { background: var(--surface); border: 1px solid var(--border); border-bottom-left-radius: 4px; }
    .bubble-row.admin .bubble { background: var(--accent-grad); color: #fff; border-bottom-right-radius: 4px; }
    .bubble-time { font-size: 10.5px; color: var(--text-faint); margin-top: 4px; padding: 0 3px; }

    .composer { display: flex; align-items: flex-end; gap: 10px; padding: 16px 24px; border-top: 1px solid var(--border); background: var(--surface); flex-shrink: 0; }
    .composer textarea {
        flex: 1; resize: none; border: 1.5px solid var(--border-strong); border-radius: 12px;
        padding: 12px 15px; font-family: inherit; font-size: 13.5px; outline: none; max-height: 100px;
        transition: border-color .15s ease, box-shadow .15s ease;
    }
    .composer textarea:focus { border-color: var(--accent); box-shadow: 0 0 0 4px rgba(109,91,246,.14); }
    .composer button {
        border: none; background: var(--accent-grad); color: #fff;
        width: 42px; height: 42px; border-radius: 12px; cursor: pointer; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center;
        box-shadow: 0 8px 18px rgba(109, 91, 246, .3);
        transition: transform .12s ease;
    }
    .composer button:hover:not(:disabled) { transform: translateY(-2px); }
    .composer button:disabled { opacity: .55; cursor: not-allowed; }

    .no-conv { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; color: var(--text-faint); font-size: 14px; gap: 14px; }
    .no-conv .icon-wrap {
        width: 64px; height: 64px; border-radius: 18px; background: var(--accent-grad-soft);
        display: flex; align-items: center; justify-content: center;
    }
    .no-conv .icon-wrap svg { width: 28px; height: 28px; color: var(--accent); }
    .no-conv strong { color: var(--text); font-size: 15px; font-family: 'Plus Jakarta Sans', sans-serif; }
</style>
</head>
<body>
    <div class="topbar">
        <div class="brand">
            <span class="brand-mark"><svg viewBox="0 0 24 24" fill="none"><path d="M12 2l2.4 7.2L22 12l-7.6 2.8L12 22l-2.4-7.2L2 12l7.6-2.8L12 2z" fill="#fff"/></svg></span>
            <span class="brand-text"><span class="name">ProductAI</span><span class="tag">Admin Inbox</span></span>
        </div>
        <div class="topbar-right">
            <span class="live-badge"><span class="dot"></span> Live</span>
            <a class="logout-btn" href="admin.php?logout=1">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/></svg>
                Log out
            </a>
        </div>
    </div>

    <div class="layout">
        <div class="sidebar">
            <div class="sidebar-head">
                <h2>Conversations</h2>
                <div class="search-shell">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>
                    <input type="text" id="convSearch" placeholder="Search visitors...">
                </div>
            </div>
            <div class="conv-list" id="sidebar">
                <div class="empty-sidebar">Loading conversations…</div>
            </div>
        </div>
        <div class="chat-pane" id="chatPane">
            <div class="no-conv">
                <div class="icon-wrap"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg></div>
                <strong>Select a conversation</strong>
                <span>Pick a visitor from the left to start replying</span>
            </div>
        </div>
    </div>

<script>
$(function () {
    let conversations = [];
    let activeId = null;
    let lastMessageId = 0;
    let searchTerm = '';

    const AVATAR_COLORS = [
        'linear-gradient(135deg, #7c6bff, #a05bf6)',
        'linear-gradient(135deg, #30c9c9, #6de0c4)',
        'linear-gradient(135deg, #ff8aa3, #ff6b8b)',
        'linear-gradient(135deg, #ffb84f, #ff8a65)',
        'linear-gradient(135deg, #4285f4, #9b72cb)',
    ];

    function escapeHtml(str) {
        return $('<div>').text(str ?? '').html();
    }

    function initials(name) {
        if (!name) return 'V';
        return name.trim().slice(0, 1).toUpperCase();
    }

    function avatarColor(id) {
        return AVATAR_COLORS[id % AVATAR_COLORS.length];
    }

    function timeAgo(dateStr) {
        let diff = (Date.now() - new Date(dateStr.replace(' ', 'T') + 'Z').getTime()) / 1000;
        if (diff < 60) return 'just now';
        if (diff < 3600) return Math.floor(diff / 60) + 'm ago';
        if (diff < 86400) return Math.floor(diff / 3600) + 'h ago';
        return Math.floor(diff / 86400) + 'd ago';
    }

    function renderSidebar() {
        let sidebar = $('#sidebar');
        let filtered = conversations.filter(c =>
            !searchTerm || (c.visitor_name || '').toLowerCase().includes(searchTerm) || String(c.id).includes(searchTerm)
        );

        if (!filtered.length) {
            sidebar.html(`
                <div class="empty-sidebar">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                    <div>${conversations.length ? 'No matches found.' : 'No conversations yet.'}</div>
                </div>
            `);
            return;
        }

        sidebar.html(filtered.map(c => {
            let name = c.visitor_name || ('Visitor #' + c.id);
            return `
                <div class="conv-item ${c.id === activeId ? 'active' : ''}" data-id="${c.id}">
                    <span class="conv-avatar" style="background:${avatarColor(c.id)}">${initials(c.visitor_name)}</span>
                    <div class="conv-meta">
                        <div class="conv-name-row">
                            <span class="conv-name">${escapeHtml(name)}</span>
                            <span class="conv-time">${timeAgo(c.updated_at)}</span>
                        </div>
                        <div class="conv-preview-row">
                            <span class="conv-preview">${escapeHtml(c.last_message || 'No messages yet')}</span>
                            ${c.unread_count > 0 ? `<span class="unread-badge">${c.unread_count}</span>` : ''}
                        </div>
                    </div>
                </div>
            `;
        }).join(''));
    }

    function renderMessages(messages, append) {
        let pane = $('#chatMessages');
        let html = messages.map(m => {
            let conv = conversations.find(c => c.id === activeId);
            let avatar = m.sender === 'customer'
                ? `<span class="conv-avatar" style="background:${avatarColor(activeId)}">${initials(conv ? conv.visitor_name : '')}</span>`
                : '';
            return `
                <div class="bubble-row ${m.sender}">
                    ${avatar}
                    <div class="bubble-col">
                        <div class="bubble">${escapeHtml(m.body)}</div>
                        <div class="bubble-time">${timeAgo(m.created_at)}</div>
                    </div>
                </div>
            `;
        }).join('');

        if (append) {
            pane.append(html);
        } else {
            pane.html(html);
        }

        messages.forEach(m => { if (m.id > lastMessageId) lastMessageId = m.id; });
        pane.scrollTop(pane[0].scrollHeight);
    }

    function openConversation(id) {
        activeId = id;
        lastMessageId = 0;
        renderSidebar();

        let conv = conversations.find(c => c.id === id);
        $('#chatPane').html(`
            <div class="chat-header">
                <span class="conv-avatar" style="background:${avatarColor(id)}">${initials(conv.visitor_name)}</span>
                <div>
                    <h2>${escapeHtml(conv.visitor_name || ('Visitor #' + id))}</h2>
                    <div class="sub">${escapeHtml(conv.visitor_id)}</div>
                </div>
            </div>
            <div class="chat-messages" id="chatMessages"></div>
            <div class="composer">
                <textarea id="replyInput" rows="1" placeholder="Type a reply..."></textarea>
                <button id="replyBtn" aria-label="Send">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 2L11 13"/><path d="M22 2l-7 20-4-9-9-4 20-7z"/></svg>
                </button>
            </div>
        `);

        $.ajax({
            url: 'chat.php', type: 'POST', contentType: 'application/json',
            data: JSON.stringify({ action: 'admin_messages', conversation_id: id, after_id: 0 }),
            success: data => renderMessages(data.messages || [], false)
        });

        $('#replyBtn').on('click', sendReply);
        $('#replyInput').on('keydown', function (e) {
            if (e.which === 13 && !e.shiftKey) { e.preventDefault(); sendReply(); }
        });
    }

    function sendReply() {
        let input = $('#replyInput');
        let body = input.val().trim();
        if (!body || !activeId) return;

        $('#replyBtn').prop('disabled', true);

        $.ajax({
            url: 'chat.php', type: 'POST', contentType: 'application/json',
            data: JSON.stringify({ action: 'admin_send', conversation_id: activeId, body }),
            success: function (data) {
                input.val('');
                renderMessages([data.message], true);
                refreshSidebar();
            },
            error: function (xhr) {
                alert('Failed to send: ' + (JSON.parse(xhr.responseText || '{}').error || xhr.status));
            },
            complete: function () {
                $('#replyBtn').prop('disabled', false);
            }
        });
    }

    function pollMessages() {
        if (!activeId) return;
        $.ajax({
            url: 'chat.php', type: 'POST', contentType: 'application/json',
            data: JSON.stringify({ action: 'admin_messages', conversation_id: activeId, after_id: lastMessageId }),
            success: function (data) {
                if (data.messages && data.messages.length) {
                    renderMessages(data.messages, true);
                }
            }
        });
    }

    function refreshSidebar() {
        $.ajax({
            url: 'chat.php', type: 'POST', contentType: 'application/json',
            data: JSON.stringify({ action: 'admin_list' }),
            success: function (data) {
                conversations = data.conversations || [];
                renderSidebar();
            }
        });
    }

    $('#sidebar').on('click', '.conv-item', function () {
        openConversation(parseInt($(this).data('id'), 10));
    });

    $('#convSearch').on('input', function () {
        searchTerm = $(this).val().trim().toLowerCase();
        renderSidebar();
    });

    refreshSidebar();
    setInterval(refreshSidebar, 5000);
    setInterval(pollMessages, 3000);
});
</script>
</body>
</html>
