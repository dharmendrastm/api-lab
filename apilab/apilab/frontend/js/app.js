/* ============================================================
   API Security Testing Lab - Dashboard Styles
   Dark theme with cybersecurity aesthetic
   ============================================================ */

:root {
    --bg-primary: #0a0a1a;
    --bg-secondary: #12122a;
    --bg-card: #1a1a3e;
    --bg-input: #0d0d25;
    --accent: #e94560;
    --accent-hover: #ff6b81;
    --accent-green: #00d4aa;
    --accent-yellow: #ffd93d;
    --accent-blue: #4ecdc4;
    --text-primary: #e8e8f0;
    --text-secondary: #8888aa;
    --text-muted: #555577;
    --border: #2a2a4e;
    --success: #00d4aa;
    --danger: #e94560;
    --warning: #ffd93d;
    --info: #4ecdc4;
    --shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
    --radius: 10px;
    --transition: all 0.3s ease;
}

* { margin: 0; padding: 0; box-sizing: border-box; }

body {
    font-family: 'Segoe UI', 'Inter', -apple-system, sans-serif;
    background: var(--bg-primary);
    color: var(--text-primary);
    min-height: 100vh;
    line-height: 1.6;
}

/* ---- Layout ---- */
.app-container {
    display: flex;
    min-height: 100vh;
}

/* ---- Sidebar ---- */
.sidebar {
    width: 260px;
    background: var(--bg-secondary);
    border-right: 1px solid var(--border);
    display: flex;
    flex-direction: column;
    position: fixed;
    height: 100vh;
    z-index: 100;
    transition: var(--transition);
}

.sidebar-header {
    padding: 20px;
    border-bottom: 1px solid var(--border);
    text-align: center;
}

.sidebar-header h1 {
    font-size: 18px;
    color: var(--accent);
    letter-spacing: 1px;
}

.sidebar-header .subtitle {
    font-size: 11px;
    color: var(--text-muted);
    margin-top: 4px;
}

.sidebar-nav {
    flex: 1;
    padding: 10px 0;
    overflow-y: auto;
}

.nav-section {
    padding: 8px 20px 4px;
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: 2px;
    color: var(--text-muted);
}

.nav-item {
    display: flex;
    align-items: center;
    padding: 10px 20px;
    color: var(--text-secondary);
    cursor: pointer;
    transition: var(--transition);
    border-left: 3px solid transparent;
    gap: 10px;
    font-size: 14px;
}

.nav-item:hover {
    background: rgba(233, 69, 96, 0.1);
    color: var(--text-primary);
    border-left-color: var(--accent);
}

.nav-item.active {
    background: rgba(233, 69, 96, 0.15);
    color: var(--accent);
    border-left-color: var(--accent);
}

.nav-item .icon { width: 20px; text-align: center; font-size: 16px; }

/* Mode Toggle */
.mode-toggle {
    padding: 15px 20px;
    border-top: 1px solid var(--border);
}

.mode-toggle label {
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
    font-size: 13px;
}

.mode-indicator {
    display: inline-block;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: var(--danger);
    animation: pulse 2s infinite;
}

.mode-indicator.secure {
    background: var(--success);
    animation: none;
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.4; }
}

.toggle-switch {
    position: relative;
    width: 44px;
    height: 22px;
}

.toggle-switch input {
    opacity: 0;
    width: 0;
    height: 0;
}

.toggle-slider {
    position: absolute;
    cursor: pointer;
    inset: 0;
    background: var(--danger);
    border-radius: 22px;
    transition: var(--transition);
}

.toggle-slider:before {
    content: '';
    position: absolute;
    height: 16px;
    width: 16px;
    left: 3px;
    bottom: 3px;
    background: white;
    border-radius: 50%;
    transition: var(--transition);
}

.toggle-switch input:checked + .toggle-slider {
    background: var(--success);
}

.toggle-switch input:checked + .toggle-slider:before {
    transform: translateX(22px);
}

/* ---- Main Content ---- */
.main-content {
    flex: 1;
    margin-left: 260px;
    padding: 20px 30px;
    min-height: 100vh;
}

/* ---- Top Bar ---- */
.top-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 1px solid var(--border);
}

.top-bar h2 { font-size: 22px; font-weight: 600; }

.user-info {
    display: flex;
    align-items: center;
    gap: 12px;
}

.user-badge {
    background: var(--bg-card);
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 13px;
    border: 1px solid var(--border);
}

.btn {
    padding: 8px 18px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 13px;
    font-weight: 500;
    transition: var(--transition);
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.btn-primary {
    background: var(--accent);
    color: white;
}
.btn-primary:hover { background: var(--accent-hover); }

.btn-success {
    background: var(--success);
    color: var(--bg-primary);
}

.btn-outline {
    background: transparent;
    color: var(--text-primary);
    border: 1px solid var(--border);
}
.btn-outline:hover {
    border-color: var(--accent);
    color: var(--accent);
}

.btn-danger {
    background: var(--danger);
    color: white;
}

.btn-sm { padding: 5px 12px; font-size: 12px; }

/* ---- Cards ---- */
.card {
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: var(--shadow);
}

.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
    padding-bottom: 10px;
    border-bottom: 1px solid var(--border);
}

.card-header h3 { font-size: 16px; font-weight: 600; }

/* ---- Stats Grid ---- */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    margin-bottom: 25px;
}

.stat-card {
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 18px;
    text-align: center;
}

.stat-card .stat-value {
    font-size: 28px;
    font-weight: 700;
    color: var(--accent);
}

.stat-card .stat-label {
    font-size: 12px;
    color: var(--text-secondary);
    margin-top: 4px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* ---- Grid Layouts ---- */
.grid-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.grid-3 {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
}

/* ---- Forms / Inputs ---- */
.form-group {
    margin-bottom: 12px;
}

.form-group label {
    display: block;
    font-size: 12px;
    color: var(--text-secondary);
    margin-bottom: 4px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

input, select, textarea {
    width: 100%;
    padding: 10px 14px;
    background: var(--bg-input);
    border: 1px solid var(--border);
    border-radius: 6px;
    color: var(--text-primary);
    font-size: 14px;
    font-family: inherit;
    transition: var(--transition);
}

input:focus, select:focus, textarea:focus {
    outline: none;
    border-color: var(--accent);
    box-shadow: 0 0 0 3px rgba(233, 69, 96, 0.15);
}

textarea {
    resize: vertical;
    min-height: 80px;
    font-family: 'JetBrains Mono', 'Fira Code', monospace;
}

/* ---- API Tester ---- */
.api-tester {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.request-bar {
    display: flex;
    gap: 8px;
    margin-bottom: 12px;
}

.method-select {
    width: 120px;
    flex-shrink: 0;
    font-weight: 600;
}

.method-select option[value="GET"] { color: var(--accent-blue); }
.method-select option[value="POST"] { color: var(--accent-green); }
.method-select option[value="PUT"] { color: var(--accent-yellow); }
.method-select option[value="DELETE"] { color: var(--danger); }

.url-input { flex: 1; }

.send-btn {
    flex-shrink: 0;
    background: var(--accent);
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
    transition: var(--transition);
}
.send-btn:hover { background: var(--accent-hover); }

.response-panel {
    background: var(--bg-input);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    overflow: hidden;
}

.response-header {
    display: flex;
    justify-content: space-between;
    padding: 10px 14px;
    background: var(--bg-secondary);
    border-bottom: 1px solid var(--border);
    font-size: 13px;
}

.status-badge {
    padding: 2px 10px;
    border-radius: 10px;
    font-size: 12px;
    font-weight: 600;
}
.status-2xx { background: rgba(0, 212, 170, 0.2); color: var(--success); }
.status-4xx { background: rgba(255, 217, 61, 0.2); color: var(--warning); }
.status-5xx { background: rgba(233, 69, 96, 0.2); color: var(--danger); }

.response-body {
    padding: 14px;
    max-height: 500px;
    overflow-y: auto;
    font-family: 'JetBrains Mono', 'Fira Code', monospace;
    font-size: 13px;
    line-height: 1.5;
    white-space: pre-wrap;
    word-break: break-word;
}

/* ---- Tabs ---- */
.tabs {
    display: flex;
    border-bottom: 1px solid var(--border);
    margin-bottom: 12px;
}

.tab {
    padding: 8px 16px;
    cursor: pointer;
    font-size: 13px;
    color: var(--text-secondary);
    border-bottom: 2px solid transparent;
    transition: var(--transition);
}

.tab:hover { color: var(--text-primary); }
.tab.active {
    color: var(--accent);
    border-bottom-color: var(--accent);
}

/* ---- Tables ---- */
table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    padding: 10px 14px;
    text-align: left;
    border-bottom: 1px solid var(--border);
    font-size: 13px;
}

th {
    color: var(--text-secondary);
    text-transform: uppercase;
    font-size: 11px;
    letter-spacing: 1px;
    background: var(--bg-secondary);
}

tr:hover { background: rgba(233, 69, 96, 0.05); }

/* ---- Challenge Cards ---- */
.challenge-card {
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 16px;
    margin-bottom: 12px;
    transition: var(--transition);
}

.challenge-card:hover {
    border-color: var(--accent);
    transform: translateY(-2px);
}

.challenge-card.completed {
    border-color: var(--success);
    background: rgba(0, 212, 170, 0.05);
}

.difficulty-badge {
    padding: 2px 10px;
    border-radius: 10px;
    font-size: 11px;
    font-weight: 600;
}

.difficulty-Easy { background: rgba(0, 212, 170, 0.2); color: var(--success); }
.difficulty-Medium { background: rgba(255, 217, 61, 0.2); color: var(--warning); }
.difficulty-Hard { background: rgba(233, 69, 96, 0.2); color: var(--danger); }

.category-badge {
    padding: 2px 10px;
    border-radius: 10px;
    font-size: 11px;
    background: rgba(78, 205, 196, 0.15);
    color: var(--info);
}

/* ---- Hints Panel ---- */
.hint-panel {
    background: rgba(255, 217, 61, 0.05);
    border: 1px solid rgba(255, 217, 61, 0.2);
    border-radius: var(--radius);
    padding: 14px;
    margin-top: 10px;
}

.hint-panel .hint-title {
    color: var(--warning);
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 6px;
}

.hint-panel .hint-text {
    color: var(--text-secondary);
    font-size: 13px;
}

/* ---- Login Page ---- */
.login-container {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
    background: linear-gradient(135deg, var(--bg-primary), #0d0d30);
}

.login-box {
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 40px;
    width: 100%;
    max-width: 420px;
    box-shadow: var(--shadow);
}

.login-box h2 {
    text-align: center;
    color: var(--accent);
    margin-bottom: 8px;
}

.login-box .subtitle {
    text-align: center;
    color: var(--text-muted);
    font-size: 13px;
    margin-bottom: 25px;
}

.login-box .form-group { margin-bottom: 16px; }

.login-box .btn {
    width: 100%;
    padding: 12px;
    font-size: 15px;
    margin-top: 8px;
}

.login-footer {
    text-align: center;
    margin-top: 16px;
    font-size: 13px;
    color: var(--text-muted);
}

.login-footer a {
    color: var(--accent);
    text-decoration: none;
}

.login-footer a:hover { text-decoration: underline; }

/* ---- Request History ---- */
.history-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 12px;
    border-bottom: 1px solid var(--border);
    cursor: pointer;
    font-size: 13px;
    transition: var(--transition);
}

.history-item:hover { background: rgba(233, 69, 96, 0.05); }

.method-badge {
    padding: 2px 8px;
    border-radius: 4px;
    font-size: 11px;
    font-weight: 700;
    min-width: 55px;
    text-align: center;
}
.method-GET { background: rgba(78, 205, 196, 0.2); color: var(--info); }
.method-POST { background: rgba(0, 212, 170, 0.2); color: var(--success); }
.method-PUT { background: rgba(255, 217, 61, 0.2); color: var(--warning); }
.method-DELETE { background: rgba(233, 69, 96, 0.2); color: var(--danger); }

/* ---- Scrollbar ---- */
::-webkit-scrollbar { width: 8px; height: 8px; }
::-webkit-scrollbar-track { background: var(--bg-primary); }
::-webkit-scrollbar-thumb { background: var(--border); border-radius: 4px; }
::-webkit-scrollbar-thumb:hover { background: var(--text-muted); }

/* ---- Alerts ---- */
.alert {
    padding: 12px 16px;
    border-radius: 6px;
    margin-bottom: 12px;
    font-size: 13px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.alert-danger { background: rgba(233, 69, 96, 0.1); border: 1px solid rgba(233, 69, 96, 0.3); color: var(--danger); }
.alert-success { background: rgba(0, 212, 170, 0.1); border: 1px solid rgba(0, 212, 170, 0.3); color: var(--success); }
.alert-warning { background: rgba(255, 217, 61, 0.1); border: 1px solid rgba(255, 217, 61, 0.3); color: var(--warning); }
.alert-info { background: rgba(78, 205, 196, 0.1); border: 1px solid rgba(78, 205, 196, 0.3); color: var(--info); }

/* ---- Key-Value Editor ---- */
.kv-row {
    display: flex;
    gap: 8px;
    margin-bottom: 6px;
}

.kv-row input { flex: 1; padding: 7px 10px; font-size: 13px; }

.kv-remove {
    width: 32px;
    height: 32px;
    border: 1px solid var(--border);
    background: transparent;
    color: var(--danger);
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* ---- Settings Grid ---- */
.settings-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 12px;
}

.setting-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 16px;
    background: var(--bg-secondary);
    border: 1px solid var(--border);
    border-radius: 8px;
}

.setting-info h4 {
    font-size: 14px;
    margin-bottom: 2px;
}

.setting-info p {
    font-size: 11px;
    color: var(--text-muted);
}

/* ---- Toast Notifications ---- */
.toast-container {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 9999;
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.toast {
    padding: 12px 20px;
    border-radius: 8px;
    font-size: 13px;
    box-shadow: var(--shadow);
    animation: slideIn 0.3s ease;
    max-width: 350px;
}

@keyframes slideIn {
    from { transform: translateX(100%); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}

/* ---- Responsive ---- */
@media (max-width: 1024px) {
    .api-tester { grid-template-columns: 1fr; }
    .grid-2 { grid-template-columns: 1fr; }
}

@media (max-width: 768px) {
    .sidebar {
        transform: translateX(-100%);
        position: fixed;
    }
    .sidebar.open { transform: translateX(0); }
    .main-content { margin-left: 0; }
    .stats-grid { grid-template-columns: repeat(2, 1fr); }
}

/* ---- Page sections (hidden by default) ---- */
.page { display: none; }
.page.active { display: block; }

/* ---- Code block ---- */
.code-block {
    background: var(--bg-input);
    border: 1px solid var(--border);
    border-radius: 6px;
    padding: 14px;
    font-family: 'JetBrains Mono', 'Fira Code', monospace;
    font-size: 13px;
    overflow-x: auto;
    white-space: pre;
    color: var(--accent-green);
}

/* ---- Flag input ---- */
.flag-input-group {
    display: flex;
    gap: 8px;
    margin-top: 10px;
}
.flag-input-group input { flex: 1; }
