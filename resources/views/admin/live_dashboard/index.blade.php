@extends('admin.layouts.app')

@section('title', 'لوحة التحكم المباشرة')

@push('styles')
<style>
    .live-dashboard {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        padding: 20px;
    }

    .dashboard-header {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 30px;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .dashboard-header h1 {
        color: #fff;
        font-size: 32px;
        font-weight: bold;
        margin: 0;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
    }

    .stats-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 8px 16px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    .stat-card .icon {
        font-size: 40px;
        margin-bottom: 15px;
    }

    .stat-card.online .icon { color: #10b981; }
    .stat-card.total .icon { color: #3b82f6; }
    .stat-card.pending .icon { color: #f59e0b; }
    .stat-card.completed .icon { color: #8b5cf6; }

    .stat-card h3 {
        font-size: 36px;
        font-weight: bold;
        margin: 10px 0;
        color: #1f2937;
    }

    .stat-card p {
        color: #6b7280;
        font-size: 14px;
        margin: 0;
    }

    .main-table-container {
        background: rgba(255, 255, 255, 0.98);
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.1);
    }

    .table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .table-header h2 {
        font-size: 24px;
        font-weight: bold;
        color: #1f2937;
        margin: 0;
    }

    .refresh-btn {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: bold;
        transition: all 0.3s ease;
    }

    .refresh-btn:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
    }

    #usersTable {
        width: 100% !important;
    }

    #usersTable thead {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    #usersTable thead th {
        color: white !important;
        font-weight: bold;
        padding: 15px 10px !important;
        border: none !important;
        text-align: center;
    }

    #usersTable tbody tr {
        transition: all 0.3s ease;
    }

    #usersTable tbody tr:hover {
        background: rgba(102, 126, 234, 0.1);
        transform: scale(1.01);
    }

    #usersTable tbody td {
        padding: 12px 10px !important;
        vertical-align: middle;
        text-align: center;
    }

    .status-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .status-badge.online {
        background: #d1fae5;
        color: #065f46;
    }

    .status-badge.offline {
        background: #fee2e2;
        color: #991b1b;
    }

    .status-badge i {
        font-size: 8px;
    }

    .action-btn {
        padding: 6px 12px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 12px;
        font-weight: bold;
        transition: all 0.3s ease;
        margin: 0 3px;
    }

    .btn-card {
        background: #10b981;
        color: white;
    }

    .btn-card:hover {
        background: #059669;
        transform: scale(1.05);
    }

    .btn-info {
        background: #3b82f6;
        color: white;
    }

    .btn-info:hover {
        background: #2563eb;
        transform: scale(1.05);
    }

    .btn-delete {
        background: #ef4444;
        color: white;
    }

    .btn-delete:hover {
        background: #dc2626;
        transform: scale(1.05);
    }

    /* Card Control Modal */
    .modal-xl {
        max-width: 95%;
    }

    .card-control-modal .modal-content {
        border-radius: 20px;
        border: none;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    }

    .card-control-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px 30px;
        border-radius: 20px 20px 0 0;
    }

    .card-control-header h3 {
        font-size: 24px;
        font-weight: bold;
        margin: 0;
    }

    .control-tabs {
        display: flex;
        gap: 10px;
        padding: 20px 30px;
        background: #f9fafb;
        border-bottom: 2px solid #e5e7eb;
        flex-wrap: wrap;
    }

    .control-tab {
        padding: 10px 20px;
        border: 2px solid #3b82f6;
        background: white;
        color: #3b82f6;
        border-radius: 8px;
        cursor: pointer;
        font-weight: bold;
        transition: all 0.3s ease;
    }

    .control-tab:hover,
    .control-tab.active {
        background: #3b82f6;
        color: white;
    }

    .submissions-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        padding: 30px;
    }

    .submission-card {
        background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
        color: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 8px 16px rgba(0,0,0,0.2);
    }

    .submission-card h4 {
        font-size: 18px;
        font-weight: bold;
        margin-bottom: 15px;
        border-bottom: 2px solid rgba(255,255,255,0.3);
        padding-bottom: 10px;
    }

    .submission-card p {
        margin: 8px 0;
        font-size: 14px;
        line-height: 1.6;
    }

    .submission-card strong {
        font-weight: bold;
    }

    .data-sections {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
        padding: 30px;
        background: #f9fafb;
    }

    .data-section {
        background: white;
        padding: 20px;
        border-radius: 12px;
        border: 2px solid #e5e7eb;
    }

    .data-section h5 {
        font-size: 16px;
        font-weight: bold;
        color: #1f2937;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 2px solid #3b82f6;
    }

    .data-section .data-row {
        display: flex;
        justify-content: space-between;
        margin: 10px 0;
        padding: 8px 0;
        border-bottom: 1px solid #f3f4f6;
    }

    .data-section .data-row:last-child {
        border-bottom: none;
    }

    .data-section .data-label {
        font-weight: bold;
        color: #6b7280;
    }

    .data-section .data-value {
        color: #1f2937;
        font-weight: 500;
    }

    .control-buttons {
        display: flex;
        gap: 10px;
        padding: 20px 30px;
        background: #f9fafb;
        border-top: 2px solid #e5e7eb;
        flex-wrap: wrap;
        justify-content: center;
    }

    .control-btn {
        padding: 10px 20px;
        border: 2px solid;
        background: white;
        border-radius: 8px;
        cursor: pointer;
        font-weight: bold;
        transition: all 0.3s ease;
        min-width: 100px;
    }

    .control-btn.btn-primary {
        border-color: #3b82f6;
        color: #3b82f6;
    }

    .control-btn.btn-primary:hover {
        background: #3b82f6;
        color: white;
    }

    .control-btn.btn-success {
        border-color: #10b981;
        color: #10b981;
    }

    .control-btn.btn-success:hover {
        background: #10b981;
        color: white;
    }

    .control-btn.btn-warning {
        border-color: #f59e0b;
        color: #f59e0b;
    }

    .control-btn.btn-warning:hover {
        background: #f59e0b;
        color: white;
    }

    .control-btn.btn-danger {
        border-color: #ef4444;
        color: #ef4444;
    }

    .control-btn.btn-danger:hover {
        background: #ef4444;
        color: white;
    }

    /* Pulse Animation for Online Status */
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }

    .status-badge.online i {
        animation: pulse 2s infinite;
    }

    /* Loading Spinner */
    .loading-spinner {
        display: inline-block;
        width: 20px;
        height: 20px;
        border: 3px solid rgba(255,255,255,.3);
        border-radius: 50%;
        border-top-color: #fff;
        animation: spin 1s ease-in-out infinite;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }
</style>
@endpush

@section('content')
<div class="live-dashboard">
    <!-- Header -->
    <div class="dashboard-header">
        <h1>
            <i class="fas fa-satellite-dish"></i>
            لوحة الجلسات المباشرة
        </h1>
        <p style="color: rgba(255,255,255,0.9); margin: 10px 0 0 0; font-size: 16px;">
            <i class="fas fa-circle" style="color: #10b981; font-size: 10px;"></i>
            تحديث تلقائي كل 10 ثوانٍ
        </p>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-cards">
        <div class="stat-card online">
            <div class="icon">
                <i class="fas fa-users"></i>
            </div>
            <h3 id="onlineCount">{{ number_format($statistics['online']) }}</h3>
            <p>جلسات نشطة الآن</p>
        </div>

        <div class="stat-card total">
            <div class="icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <h3 id="totalCount">{{ number_format($statistics['total']) }}</h3>
            <p>إجمالي الجلسات</p>
        </div>

        <div class="stat-card pending">
            <div class="icon">
                <i class="fas fa-calendar-day"></i>
            </div>
            <h3 id="eventsTodayCount">{{ number_format($statistics['events_today']) }}</h3>
            <p>الأحداث اليوم</p>
        </div>

        <div class="stat-card completed">
            <div class="icon">
                <i class="fas fa-list"></i>
            </div>
            <h3 id="totalEventsCount">{{ number_format($statistics['total_events']) }}</h3>
            <p>إجمالي الأحداث</p>
        </div>
    </div>

    <!-- Main Users Table -->
    <div class="main-table-container">
        <div class="table-header">
            <h2>
                <i class="fas fa-list"></i>
                سجل الجلسات والنشاط
            </h2>
            <button class="refresh-btn" onclick="refreshData()">
                <i class="fas fa-sync-alt"></i>
                تحديث
            </button>
        </div>

        <table id="usersTable" class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>معرّف الجلسة</th>
                    <th>عنوان IP</th>
                    <th>المتصفح</th>
                    <th>المسار الحالي</th>
                    <th>الأحداث</th>
                    <th>الحالة</th>
                    <th>آخر نشاط</th>
                </tr>
            </thead>
            <tbody>
                <!-- Data will be loaded via AJAX -->
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
let sessionsTable;

document.addEventListener('DOMContentLoaded', function() {
  if (window.Echo) {
    window.Echo.private('admin.live').listen('.visitor.event', function(payload) {
        if (sessionsTable) {
            sessionsTable.ajax.reload(null, false);
        }
        window.dispatchEvent(new CustomEvent('visitor-event', { detail: payload }));
    });
  }
});

$(document).ready(function() {
    // render.text() only exists in newer DataTables; escape by hand otherwise.
    // One escaping function, used both as a column renderer and directly.
    const textRenderer = function(d) { return d == null ? '' : $('<div>').text(String(d)).html(); };

    sessionsTable = $('#usersTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("super_admin.live-dashboard.live-data") }}',
            dataSrc: 'data',
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'تعذر تحميل بيانات الجلسات',
                    text: 'تحقق من الاتصال ثم أعد المحاولة.'
                });
            }
        },
        columns: [
            { data: 'id', render: textRenderer },
            { data: 'session_id', render: textRenderer },
            { data: 'ip_address', render: textRenderer, defaultContent: '—' },
            { data: 'user_agent', render: textRenderer, defaultContent: '—' },
            { data: 'current_route', render: textRenderer, defaultContent: '—' },
            { data: 'event_count', render: textRenderer },
            {
                data: 'is_active',
                render: function(data) {
                    if (data) {
                        return '<span class="status-badge online"><i class="fas fa-circle"></i> نشطة</span>';
                    } else {
                        return '<span class="status-badge offline"><i class="fas fa-circle"></i> غير نشطة</span>';
                    }
                }
            },
            {
                data: 'last_activity',
                render: function(data) {
                    return data ? textRenderer(new Date(data).toLocaleString('ar-SA'), 'display') : '—';
                }
            }
        ],
        order: [[7, 'desc']],
        pageLength: 25,
        lengthMenu: [10, 25, 50, 100],
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/ar.json'
        },
        drawCallback: function(settings) {
            updateStatistics(settings.json);
        }
    });

    // Reverb '.visitor.event' reloads the table; the 10 s reload runs only while offline.
    (function(ms, fn) { var go = function() { window.LiveFallback ? window.LiveFallback.every(ms, fn) : setInterval(fn, ms); }; document.readyState === 'loading' ? document.addEventListener('DOMContentLoaded', go) : go(); })(10000, function() {
        sessionsTable.ajax.reload(null, false);
    });
});

function updateStatistics(data) {
    if (data && data.statistics) {
        $('#onlineCount').text(data.statistics.online);
        $('#totalCount').text(data.statistics.total);
        $('#eventsTodayCount').text(data.statistics.events_today);
        $('#totalEventsCount').text(data.statistics.total_events);
    }
}

function refreshData() {
    sessionsTable.ajax.reload(null, false);
}
</script>
@endpush
