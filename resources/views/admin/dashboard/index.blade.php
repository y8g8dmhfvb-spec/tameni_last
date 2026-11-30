@extends('admin.dashboard.layout.master')

@section('custom-style')
    <style>
        /* ── Live Pulse Badge ──────────────────────────────── */
        .live-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 14px;
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(40, 167, 69, 0.35);
            animation: pulse-live 2s infinite;
        }

        .live-badge.disconnected {
            background: linear-gradient(135deg, #dc3545, #e74c3c);
            box-shadow: 0 2px 8px rgba(220, 53, 69, 0.35);
            animation: none;
        }

        @keyframes pulse-live {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.7;
            }
        }

        /* ── Page Title Area ───────────────────────────────── */
        .dashboard-header {
            background: linear-gradient(135deg, #1a56db 0%, #3b82f6 100%);
            border-radius: 12px;
            padding: 20px 24px;
            margin-bottom: 20px;
            color: white;
            box-shadow: 0 4px 15px rgba(26, 86, 219, 0.25);
        }

        .dashboard-header h3 {
            font-size: 1.4rem;
            font-weight: 700;
            margin: 0;
        }

        .dashboard-header .subtitle {
            font-size: 0.85rem;
            opacity: 0.85;
            margin-top: 4px;
        }

        .event-indicator {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 8px;
            padding: 4px 12px;
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(4px);
        }

        /* ── Stat Card Enhancements ────────────────────────── */
        .stat-card {
            border: none;
            border-radius: 12px;
            transition: all 0.25s ease;
            box-shadow: 0 1px 6px rgba(0, 0, 0, 0.06);
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
        }

        .stat-card .stat-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 1.2rem;
        }

        .stat-card .stat-value {
            font-size: 1.75rem;
            font-weight: 800;
            line-height: 1;
            margin-bottom: 4px;
        }

        .stat-card .stat-label {
            font-size: 0.8rem;
            color: #667085;
            font-weight: 500;
        }

        .stat-card .stat-trend {
            font-size: 0.7rem;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 10px;
        }

        /* ── Quick Actions ─────────────────────────────────── */
        .quick-actions .btn {
            border-radius: 10px;
            font-weight: 500;
            padding: 8px 16px;
            font-size: 0.85rem;
            transition: all 0.2s ease;
        }

        .quick-actions .btn:hover {
            transform: translateY(-1px);
        }

        /* ── Table Card Enhancements ───────────────────────── */
        .clients-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 1px 6px rgba(0, 0, 0, 0.06);
            overflow: hidden;
        }

        .clients-card .card-header {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 16px 20px;
        }

        /* ── Date & Time Display ───────────────────────────── */
        .clock-widget {
            display: flex;
            align-items: center;
            gap: 8px;
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.85rem;
        }

        .clock-widget i {
            font-size: 1rem;
        }
    </style>
@endsection

@section('content')
    <div x-data="liveDashboardBridge"
        @client-event.window="$store.dashboard.lastEvent = $event.detail; $store.dashboard.lastEventAt = new Date()">

        {{-- Dashboard Header --}}
        <div class="dashboard-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h3><i class="fas fa-chart-line me-2"></i>لوحة التحكم</h3>
                <div class="subtitle">مراقبة العملاء والتسجيلات في الوقت الحقيقي</div>
            </div>
            <div class="d-flex align-items-center gap-3">
                {{-- Clock --}}
                <div class="clock-widget" x-data="{ time: '' }" x-init="setInterval(() => time = new Date().toLocaleTimeString('ar-SA', { hour: '2-digit', minute: '2-digit', second: '2-digit' }), 1000)">
                    <i class="fas fa-clock"></i>
                    <span x-text="time"></span>
                </div>
                {{-- Last event indicator --}}
                <template x-if="$store.dashboard.lastEventAt">
                    <span class="event-indicator"
                        x-text="'آخر حدث: ' + fmt.getTimeSinceActivity($store.dashboard.lastEventAt)"></span>
                </template>
                {{-- Live indicator --}}
                <span class="live-badge" id="live-indicator" x-data="{ connected: true }" x-init="if (window.Echo && window.Echo.connector && window.Echo.connector.pusher) {
                    let p = window.Echo.connector.pusher;
                    p.connection.bind('disconnected', () => { connected = false;
                        $el.classList.add('disconnected') });
                    p.connection.bind('connected', () => { connected = true;
                        $el.classList.remove('disconnected') });
                }"
                    x-text="connected ? '● مباشر' : '● غير متصل'">
                </span>
            </div>
        </div>

        @livewire('live-dashboard-stats')
        @livewire('live-clients-table')

    </div>
@endsection
