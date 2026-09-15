<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AI Product Suggestions</title>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<style>
    :root {
        --bg: #f4f5fb;
        --surface: #ffffff;
        --border: #e6e7f0;
        --text: #1b1d29;
        --text-dim: #6b6f80;
        --accent: #6d5bf6;
        --accent-2: #ff6b8b;
        --accent-grad: linear-gradient(135deg, #6d5bf6, #ff6b8b);
        --shadow: 0 10px 30px rgba(31, 30, 60, 0.08);
        --radius: 16px;
    }
    * { box-sizing: border-box; }
    body {
        margin: 0;
        min-height: 100vh;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Helvetica, Arial, sans-serif;
        background:
            radial-gradient(1200px 400px at 10% -10%, rgba(109, 91, 246, 0.12), transparent),
            radial-gradient(1000px 500px at 100% 0%, rgba(255, 107, 139, 0.10), transparent),
            var(--bg);
        color: var(--text);
        padding: 48px 20px 80px;
    }
    .wrap { max-width: 1000px; margin: 0 auto; }

    .hero { text-align: center; margin-bottom: 36px; }
    .hero .eyebrow {
        display: inline-block;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
        color: var(--accent);
        background: rgba(109, 91, 246, 0.1);
        padding: 6px 14px;
        border-radius: 999px;
        margin-bottom: 14px;
    }
    .hero h1 {
        margin: 0 0 10px;
        font-size: clamp(28px, 4vw, 40px);
        letter-spacing: -0.02em;
    }
    .hero p { margin: 0; color: var(--text-dim); font-size: 15.5px; }

    .panel {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        padding: 22px;
        margin-bottom: 32px;
    }
    .controls {
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
        align-items: center;
    }
    .field { flex: 1; min-width: 220px; }
    .field label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: var(--text-dim);
        text-transform: uppercase;
        letter-spacing: .04em;
        margin-bottom: 8px;
    }
    #topic {
        width: 100%;
        padding: 12px 14px;
        border-radius: 10px;
        border: 1px solid var(--border);
        background: var(--bg);
        font-size: 14.5px;
        color: var(--text);
        outline: none;
        transition: border-color .15s ease, box-shadow .15s ease;
    }
    #topic:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(109, 91, 246, .15); }

    .segmented {
        display: inline-flex;
        background: var(--bg);
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 4px;
        gap: 4px;
    }
    .segmented button {
        border: none;
        background: transparent;
        padding: 9px 16px;
        font-size: 13.5px;
        font-weight: 600;
        color: var(--text-dim);
        border-radius: 7px;
        cursor: pointer;
        transition: all .15s ease;
    }
    .segmented button.active {
        background: var(--surface);
        color: var(--text);
        box-shadow: 0 2px 6px rgba(31, 30, 60, 0.10);
    }

    #suggestBtn {
        border: none;
        background: var(--accent-grad);
        color: #fff;
        font-size: 14.5px;
        font-weight: 700;
        padding: 13px 24px;
        border-radius: 10px;
        cursor: pointer;
        box-shadow: 0 8px 20px rgba(109, 91, 246, .32);
        transition: transform .12s ease, box-shadow .12s ease, opacity .12s ease;
        white-space: nowrap;
    }
    #suggestBtn:hover { transform: translateY(-1px); box-shadow: 0 10px 24px rgba(109, 91, 246, .4); }
    #suggestBtn:active { transform: translateY(0); }
    #suggestBtn:disabled { opacity: .6; cursor: not-allowed; transform: none; }

    #status {
        min-height: 22px;
        color: var(--text-dim);
        font-size: 13.5px;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .spinner {
        width: 14px; height: 14px;
        border-radius: 50%;
        border: 2px solid rgba(109, 91, 246, .25);
        border-top-color: var(--accent);
        animation: spin .7s linear infinite;
        display: none;
    }
    .spinner.show { display: inline-block; }
    @keyframes spin { to { transform: rotate(360deg); } }

    #error {
        display: none;
        background: #fff1f2;
        border: 1px solid #ffd4d9;
        color: #b3231f;
        padding: 14px 16px;
        border-radius: 12px;
        font-size: 13.5px;
        white-space: pre-wrap;
        margin-bottom: 20px;
    }
    #error.show { display: block; }

    .grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
        gap: 18px;
    }
    .card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 14px;
        overflow: hidden;
        box-shadow: var(--shadow);
        transition: transform .18s ease, box-shadow .18s ease;
        opacity: 0;
        transform: translateY(10px);
        animation: rise .45s ease forwards;
    }
    .card:hover { transform: translateY(-4px); box-shadow: 0 16px 34px rgba(31, 30, 60, .14); }
    .card img { width: 100%; aspect-ratio: 4/3; object-fit: cover; display: block; background: var(--bg); }
    .card-body { padding: 14px 16px 18px; }
    .card-body h3 { margin: 0 0 6px; font-size: 15.5px; letter-spacing: -0.01em; }
    .card-body p { margin: 0; font-size: 13px; line-height: 1.5; color: var(--text-dim); }

    @keyframes rise { to { opacity: 1; transform: translateY(0); } }

    .skeleton-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 18px; }
    .skeleton-card { border-radius: 14px; overflow: hidden; border: 1px solid var(--border); background: var(--surface); }
    .skeleton-img { aspect-ratio: 4/3; background: linear-gradient(90deg, #eceefa 25%, #f6f7fc 37%, #eceefa 63%); background-size: 400% 100%; animation: shimmer 1.4s ease infinite; }
    .skeleton-line { height: 10px; margin: 14px 16px; border-radius: 6px; background: linear-gradient(90deg, #eceefa 25%, #f6f7fc 37%, #eceefa 63%); background-size: 400% 100%; animation: shimmer 1.4s ease infinite; }
    .skeleton-line.short { width: 55%; }
    @keyframes shimmer { 0% { background-position: 100% 0; } 100% { background-position: -100% 0; } }

    .empty { text-align: center; color: var(--text-dim); font-size: 14px; padding: 40px 0; }

    @media (max-width: 560px) {
        .controls { flex-direction: column; align-items: stretch; }
        #suggestBtn { width: 100%; }
    }
</style>
</head>
<body>
<div class="wrap">
    <div class="hero">
        <span class="eyebrow">AI Powered</span>
        <h1>What are you shopping for?</h1>
        <p>Describe an occasion or vibe and get product ideas with images, instantly.</p>
    </div>

    <div class="panel">
        <div class="controls">
            <div class="field">
                <label for="topic">Topic</label>
                <input type="text" id="topic" value="Christmas" placeholder="e.g. Christmas, birthday, home office">
            </div>
            <div class="field" style="flex: 0 0 auto;">
                <label>Model</label>
                <div class="segmented" id="providerToggle">
                    <button type="button" class="active" data-value="claude">Claude</button>
                    <button type="button" data-value="gemini">Gemini</button>
                </div>
            </div>
            <div class="field" style="flex: 0 0 auto; align-self: flex-end;">
                <button id="suggestBtn">✨ Suggest Products</button>
            </div>
        </div>
    </div>

    <div id="status"><span class="spinner" id="spinner"></span><span id="statusText"></span></div>
    <div id="error"></div>
    <div id="grid" class="grid"></div>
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
            let grid = $('#grid');
            let topic = $('#topic').val().trim() || 'Christmas';

            btn.prop('disabled', true);
            spinner.addClass('show');
            statusText.text(`Asking ${provider === 'claude' ? 'Claude' : 'Gemini'} for ideas...`);
            error.removeClass('show').text('');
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
                        grid.html('<div class="empty">No suggestions came back. Try a different topic.</div>');
                        return;
                    }

                    statusText.text(`${data.products.length} suggestions for "${topic}"`);
                    grid.html(data.products.map((p, i) => `
                        <div class="card" style="animation-delay: ${i * 0.05}s">
                            <img src="${p.image_url}" alt="${escapeHtml(p.name)}" loading="lazy">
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
                    error.addClass('show').text('Request failed: ' + message);
                },
                complete: function () {
                    btn.prop('disabled', false);
                    spinner.removeClass('show');
                }
            });
        });
    });
</script>
</body>
</html>
