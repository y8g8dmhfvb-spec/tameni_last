<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>مراقبة الزوار المباشرة</title>
    
    <!-- Bootstrap 5.3 RTL -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .session-card {
            transition: all 0.3s;
            border-right: 4px solid transparent;
        }
        .session-card.new-event {
            background: #fff3cd !important;
            border-right-color: #ffc107;
            animation: pulse 1s ease-in-out;
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.02); }
        }
        .badge-event {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
        }
        .connection-status {
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 1000;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: bold;
        }
        .connection-status.connected {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .connection-status.disconnected {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .connection-status.connecting {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        .card-data {
            font-family: 'Courier New', monospace;
            background: #f1f3f5;
            padding: 8px;
            border-radius: 4px;
            font-size: 0.85rem;
        }
        .stats-card {
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .notification-permission {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1050;
            max-width: 400px;
        }
    </style>
</head>
<body>
    <div class="container-fluid py-4">
        <div class="row mb-4">
            <div class="col">
                <h1 class="h3 mb-0">
                    <i class="bi bi-activity"></i>
                    مراقبة الزوار المباشرة
                </h1>
                <p class="text-muted mb-0">تتبع نشاط الزوار في الوقت الفعلي</p>
            </div>
            <div class="col-auto">
                <button class="btn btn-outline-primary" id="toggleSound">
                    <i class="bi bi-volume-up-fill"></i>
                    الأصوات: تشغيل
                </button>
                
                {{-- Push Notifications Component (Protected by Gate) --}}
                @can('enable-push-notifications')
                    <x-pusher-beams />
                @endcan
                
                <button class="btn btn-outline-secondary" id="refreshBtn">
                    <i class="bi bi-arrow-clockwise"></i>
                    تحديث
                </button>
            </div>
        </div>

        <!-- Connection Status -->
        <div class="connection-status connecting" id="connectionStatus">
            <i class="bi bi-wifi"></i>
            <span id="statusText">جاري الاتصال...</span>
        </div>

        <!-- Notification Permission Alert -->
        <div class="alert alert-info alert-dismissible fade notification-permission" id="notificationAlert" style="display:none;">
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            <h6 class="alert-heading">
                <i class="bi bi-bell-fill"></i>
                تفعيل الإشعارات الفورية
            </h6>
            <p class="mb-2">احصل على إشعارات فورية حتى عند تصغير المتصفح</p>
            <button class="btn btn-sm btn-success" id="requestPermissionBtn">
                <i class="bi bi-check-circle"></i>
                تفعيل الآن
            </button>
        </div>

        <!-- Statistics -->
        <div class="row mb-4" id="statsContainer">
            <div class="col-md-3">
                <div class="card stats-card border-0 bg-primary text-white">
                    <div class="card-body">
                        <h6 class="card-title">الزوار النشطون</h6>
                        <h2 class="mb-0" id="activeCount">0</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card border-0 bg-success text-white">
                    <div class="card-body">
                        <h6 class="card-title">بطاقات جديدة</h6>
                        <h2 class="mb-0" id="cardsCount">0</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card border-0 bg-warning text-white">
                    <div class="card-body">
                        <h6 class="card-title">نماذج</h6>
                        <h2 class="mb-0" id="formsCount">0</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card border-0 bg-info text-white">
                    <div class="card-body">
                        <h6 class="card-title">آخر تحديث</h6>
                        <h6 class="mb-0" id="lastUpdate">--:--</h6>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sessions Table -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-people-fill"></i>
                    الجلسات النشطة
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="sessionsTable">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 150px">IP</th>
                                <th>الصفحة الحالية</th>
                                <th style="width: 120px">النوع</th>
                                <th>آخر نشاط</th>
                                <th>البطاقات</th>
                                <th style="width: 180px">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody id="sessionsBody">
                            <tr>
                                <td colspan="6" class="text-center text-muted py-5">
                                    <div class="spinner-border text-primary" role="status">
                                        <span class="visually-hidden">جاري التحميل...</span>
                                    </div>
                                    <p class="mt-3">جاري تحميل البيانات...</p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Pusher Beams SDK (Required for Push Notifications Component) -->
    <script src="https://js.pusher.com/beams/1.0/push-notifications-cdn.js"></script>
    <!-- Pusher Channels SDK -->
    <script src="https://js.pusher.com/8.4/pusher.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // ==================== Configuration ====================
        const BROADCAST_DRIVER = '{{ config('broadcasting.default', 'pusher') }}';
        const PUSHER_KEY = '{{ config('broadcasting.connections.pusher.key', '') }}';
        const PUSHER_CLUSTER = '{{ config('broadcasting.connections.pusher.options.cluster', 'ap2') }}';
        const REVERB_KEY = '{{ config('broadcasting.connections.reverb.key', '') }}';
        const REVERB_HOST = '{{ config('broadcasting.connections.reverb.options.host', '') }}';
        const REVERB_PORT = '{{ config('broadcasting.connections.reverb.options.port', 8080) }}';
        const REVERB_SCHEME = '{{ config('broadcasting.connections.reverb.options.scheme', 'https') }}';
        const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.content || '';

        // ==================== State ====================
        let sessions = {};
        let soundEnabled = true;
        let audioContext = null;
        let pusher = null;
        let echo = null;

        // ==================== Audio System ====================
        function initAudio() {
            audioContext = new (window.AudioContext || window.webkitAudioContext)();
        }

        function playBeep(type) {
            if (!soundEnabled || !audioContext) return;

            const oscillator = audioContext.createOscillator();
            const gainNode = audioContext.createGain();

            oscillator.connect(gainNode);
            gainNode.connect(audioContext.destination);

            switch(type) {
                case 'NEW_VISITOR':
                    oscillator.frequency.value = 800;
                    gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
                    oscillator.start();
                    oscillator.stop(audioContext.currentTime + 0.1);
                    setTimeout(() => {
                        const osc2 = audioContext.createOscillator();
                        const gain2 = audioContext.createGain();
                        osc2.connect(gain2);
                        gain2.connect(audioContext.destination);
                        osc2.frequency.value = 1000;
                        gain2.gain.setValueAtTime(0.3, audioContext.currentTime);
                        osc2.start();
                        osc2.stop(audioContext.currentTime + 0.1);
                    }, 150);
                    break;
                case 'FORM':
                    oscillator.frequency.value = 600;
                    gainNode.gain.setValueAtTime(0.2, audioContext.currentTime);
                    oscillator.start();
                    oscillator.stop(audioContext.currentTime + 0.05);
                    break;
                case 'CARD':
                    oscillator.frequency.value = 500;
                    gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
                    oscillator.start();
                    oscillator.stop(audioContext.currentTime + 0.15);
                    setTimeout(() => {
                        const osc2 = audioContext.createOscillator();
                        const gain2 = audioContext.createGain();
                        osc2.connect(gain2);
                        gain2.connect(audioContext.destination);
                        osc2.frequency.value = 700;
                        gain2.gain.setValueAtTime(0.3, audioContext.currentTime);
                        osc2.start();
                        osc2.stop(audioContext.currentTime + 0.15);
                    }, 180);
                    break;
                case 'NAFATH':
                    oscillator.frequency.value = 1200;
                    gainNode.gain.setValueAtTime(0.4, audioContext.currentTime);
                    oscillator.start();
                    oscillator.stop(audioContext.currentTime + 0.3);
                    break;
            }
        }

        // ==================== Pusher & Reverb WebSocket ====================
        function initPusher() {
            Pusher.logToConsole = false;

            const isReverb = BROADCAST_DRIVER === 'reverb' || (!PUSHER_KEY && Boolean(REVERB_KEY));
            const activeKey = isReverb ? REVERB_KEY : PUSHER_KEY;

            if (!activeKey) {
                console.warn('⚠️ Broadcasting key not configured');
                updateConnectionStatus('disconnected', 'غير مهيأ');
                return;
            }

            const pusherOptions = {
                authEndpoint: '/broadcasting/auth',
                auth: {
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                }
            };

            if (isReverb) {
                pusherOptions.wsHost = REVERB_HOST || window.location.hostname;
                pusherOptions.wsPort = parseInt(REVERB_PORT, 10) || 8080;
                pusherOptions.wssPort = parseInt(REVERB_PORT, 10) || 8080;
                pusherOptions.forceTLS = REVERB_SCHEME === 'https';
                pusherOptions.enabledTransports = ['ws', 'wss'];
                pusherOptions.disableStats = true;
            } else {
                pusherOptions.cluster = PUSHER_CLUSTER || 'ap2';
                pusherOptions.encrypted = true;
            }

            try {
                pusher = new Pusher(activeKey, pusherOptions);

                // Subscribe to private channel with auth
                const channel = pusher.subscribe('private-admin.live');

                channel.bind('pusher:subscription_succeeded', () => {
                    updateConnectionStatus('connected', 'متصل');
                });

                channel.bind('pusher:subscription_error', (status) => {
                    console.error('Subscription authorization failed:', status);
                    updateConnectionStatus('disconnected', 'خطأ في المصادقة');
                });

                channel.bind('visitor.event', (data) => {
                    handleNewEvent(data);
                });

                pusher.connection.bind('connected', () => {
                    updateConnectionStatus('connected', 'متصل');
                });

                pusher.connection.bind('disconnected', () => {
                    updateConnectionStatus('disconnected', 'غير متصل');
                });

                pusher.connection.bind('error', (err) => {
                    console.error('WebSocket connection error:', err);
                    updateConnectionStatus('disconnected', 'خطأ في الاتصال');
                });
            } catch (err) {
                console.error('Error initializing Pusher/Reverb:', err);
                updateConnectionStatus('disconnected', 'فشل الاتصال');
            }
        }

        // ==================== Event Handling ====================
        function handleNewEvent(data) {
            playBeep(data.kind);

            // Update session
            sessions[data.sid] = data;

            // Render sessions
            renderSessions();
            updateStats();

            // Highlight new event
            const row = document.querySelector(`tr[data-sid="${data.sid}"]`);
            if (row) {
                row.classList.add('new-event');
                setTimeout(() => row.classList.remove('new-event'), 3000);
            }
        }

        // ==================== Rendering ====================
        function renderSessions() {
            const tbody = document.getElementById('sessionsBody');
            const sessionArray = Object.values(sessions).sort((a, b) => 
                new Date(b.updated_at) - new Date(a.updated_at)
            );

            if (sessionArray.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            لا توجد جلسات نشطة حالياً
                        </td>
                    </tr>
                `;
                return;
            }

            tbody.innerHTML = sessionArray.map(session => {
                const kindBadge = getKindBadge(session.kind);
                const cards = session.cards || [];
                const cardsDisplay = cards.length > 0 
                    ? `<span class="badge bg-success">${cards.length} بطاقة</span>`
                    : '<span class="text-muted">-</span>';

                return `
                    <tr data-sid="${session.sid}" class="session-card">
                        <td><code>${session.ip}</code></td>
                        <td>
                            <small class="text-truncate d-block" style="max-width: 300px;">
                                ${session.current_page || '-'}
                            </small>
                        </td>
                        <td>${kindBadge}</td>
                        <td>
                            <small>${session.latest_event || session.kind}</small><br>
                            <small class="text-muted">${formatTime(session.updated_at)}</small>
                        </td>
                        <td>${cardsDisplay}</td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-success" onclick="approveSession('${session.session_id}')">
                                    <i class="bi bi-check-circle"></i> موافقة
                                </button>
                                <button class="btn btn-danger" onclick="rejectSession('${session.session_id}')">
                                    <i class="bi bi-x-circle"></i> رفض
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        function getKindBadge(kind) {
            const badges = {
                'NEW_VISITOR': '<span class="badge bg-primary">زائر جديد</span>',
                'FORM': '<span class="badge bg-warning">نموذج</span>',
                'CARD': '<span class="badge bg-success">بطاقة</span>',
                'NAFATH': '<span class="badge bg-info">نفاذ</span>'
            };
            return badges[kind] || `<span class="badge bg-secondary">${kind}</span>`;
        }

        function formatTime(timestamp) {
            const date = new Date(timestamp);
            return date.toLocaleTimeString('ar-SA', { hour: '2-digit', minute: '2-digit' });
        }

        function updateStats() {
            document.getElementById('activeCount').textContent = Object.keys(sessions).length;
            document.getElementById('cardsCount').textContent = Object.values(sessions)
                .filter(s => s.kind === 'CARD').length;
            document.getElementById('formsCount').textContent = Object.values(sessions)
                .filter(s => s.kind === 'FORM').length;
            document.getElementById('lastUpdate').textContent = new Date()
                .toLocaleTimeString('ar-SA', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        }

        function updateConnectionStatus(status, text) {
            const statusEl = document.getElementById('connectionStatus');
            const statusText = document.getElementById('statusText');
            
            statusEl.className = `connection-status ${status}`;
            statusText.textContent = text;
        }

        // ==================== Actions ====================
        async function approveSession(sessionId) {
            try {
                const response = await fetch(`/super_admin/live/${sessionId}/card/approve`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    }
                });
                if (response.ok) {
                    alert('تمت الموافقة بنجاح');
                }
            } catch (error) {
                console.error('Error:', error);
            }
        }

        async function rejectSession(sessionId) {
            try {
                const response = await fetch(`/super_admin/live/${sessionId}/card/reject`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    }
                });
                if (response.ok) {
                    alert('تم الرفض بنجاح');
                }
            } catch (error) {
                console.error('Error:', error);
            }
        }

        async function loadBootstrap() {
            try {
                const response = await fetch('/super_admin/live/bootstrap');
                const data = await response.json();
                
                sessions = {};
                data.forEach(session => {
                    sessions[session.sid] = session;
                });
                
                renderSessions();
                updateStats();
            } catch (error) {
                console.error('Error loading bootstrap:', error);
            }
        }

        // ==================== Event Listeners ====================
        document.getElementById('toggleSound').addEventListener('click', function() {
            soundEnabled = !soundEnabled;
            this.innerHTML = soundEnabled 
                ? '<i class="bi bi-volume-up-fill"></i> الأصوات: تشغيل'
                : '<i class="bi bi-volume-mute-fill"></i> الأصوات: إيقاف';
        });

        document.getElementById('refreshBtn').addEventListener('click', loadBootstrap);

        // ==================== Initialize ====================
        document.addEventListener('DOMContentLoaded', async () => {
            initAudio();
            initPusher();
            await loadBootstrap();
            // Push notifications handled by <x-pusher-beams /> component
        });
    </script>
</body>
</html>
