{{-- Live: Reverb events refresh this component through its echo-private listeners.
     The 10 s refresh runs only while the socket is not connected (no double refresh). --}}
<div x-data="{
    wsDown: true,
    timer: null,
    init() {
        const conn = window.Echo?.connector?.pusher?.connection;
        if (conn) {
            this.wsDown = conn.state !== 'connected';
            conn.bind('state_change', ({ current }) => { this.wsDown = current !== 'connected' });
        }
        this.timer = setInterval(() => { if (this.wsDown && !document.hidden) $wire.$refresh() }, 10000);
    },
    destroy() { clearInterval(this.timer) }
}">

    {{-- Stats Cards Row — 6 Cards with modern design --}}
    <div class="row g-3 mb-4">
        {{-- Active Clients --}}
        <div class="col-6 col-lg-2">
            <div class="card stat-card h-100" style="border-bottom: 3px solid #28a745;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-start justify-content-between">
                        <div>
                            <div class="stat-label mb-2">نشط الآن</div>
                            @if ($loading)
                                <div class="placeholder-glow"><span class="placeholder col-8"
                                        style="height: 28px;"></span></div>
                            @else
                                <div class="stat-value text-success">{{ number_format($activeCount) }}</div>
                            @endif
                        </div>
                        <div class="stat-icon" style="background: rgba(40, 167, 69, 0.1);">
                            <i class="fas fa-signal text-success"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mt-2">
                        <span class="stat-trend bg-success-lt text-success">
                            <i class="fas fa-circle" style="font-size: 6px;"></i> مباشر
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Clients --}}
        <div class="col-6 col-lg-2">
            <div class="card stat-card h-100" style="border-bottom: 3px solid #3b82f6;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-start justify-content-between">
                        <div>
                            <div class="stat-label mb-2">إجمالي العملاء</div>
                            @if ($loading)
                                <div class="placeholder-glow"><span class="placeholder col-8"
                                        style="height: 28px;"></span></div>
                            @else
                                <div class="stat-value text-primary">{{ number_format($totalClients) }}</div>
                            @endif
                        </div>
                        <div class="stat-icon" style="background: rgba(59, 130, 246, 0.1);">
                            <i class="fas fa-users text-primary"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mt-2">
                        <span class="stat-trend bg-primary-lt text-primary">
                            <i class="fas fa-database" style="font-size: 8px;"></i> الكل
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Today Clients --}}
        <div class="col-6 col-lg-2">
            <div class="card stat-card h-100" style="border-bottom: 3px solid #0dcaf0;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-start justify-content-between">
                        <div>
                            <div class="stat-label mb-2">تسجيلات اليوم</div>
                            @if ($loading)
                                <div class="placeholder-glow"><span class="placeholder col-8"
                                        style="height: 28px;"></span></div>
                            @else
                                <div class="stat-value text-info">{{ number_format($todayClients) }}</div>
                            @endif
                        </div>
                        <div class="stat-icon" style="background: rgba(13, 202, 240, 0.1);">
                            <i class="fas fa-calendar-day text-info"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mt-2">
                        <span class="stat-trend bg-info-lt text-info">
                            <i class="fas fa-calendar" style="font-size: 8px;"></i> اليوم
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Pending Approval --}}
        <div class="col-6 col-lg-2">
            <div class="card stat-card h-100" style="border-bottom: 3px solid #f59e0b;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-start justify-content-between">
                        <div>
                            <div class="stat-label mb-2">قيد المراجعة</div>
                            @if ($loading)
                                <div class="placeholder-glow"><span class="placeholder col-8"
                                        style="height: 28px;"></span></div>
                            @else
                                <div class="stat-value text-warning">{{ number_format($pendingApproval) }}</div>
                            @endif
                        </div>
                        <div class="stat-icon" style="background: rgba(245, 158, 11, 0.1);">
                            <i class="fas fa-hourglass-half text-warning"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mt-2">
                        <span class="stat-trend bg-warning-lt text-warning">
                            <i class="fas fa-clock" style="font-size: 8px;"></i> انتظار
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Blocked --}}
        <div class="col-6 col-lg-2">
            <div class="card stat-card h-100" style="border-bottom: 3px solid #ef4444;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-start justify-content-between">
                        <div>
                            <div class="stat-label mb-2">محظور</div>
                            @if ($loading)
                                <div class="placeholder-glow"><span class="placeholder col-8"
                                        style="height: 28px;"></span></div>
                            @else
                                <div class="stat-value text-danger">{{ number_format($blockedCount) }}</div>
                            @endif
                        </div>
                        <div class="stat-icon" style="background: rgba(239, 68, 68, 0.1);">
                            <i class="fas fa-ban text-danger"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mt-2">
                        <span class="stat-trend bg-danger-lt text-danger">
                            <i class="fas fa-shield-alt" style="font-size: 8px;"></i> أمان
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Visits --}}
        <div class="col-6 col-lg-2">
            <div class="card stat-card h-100" style="border-bottom: 3px solid #8b5cf6;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-start justify-content-between">
                        <div>
                            <div class="stat-label mb-2">الزيارات</div>
                            @if ($loading)
                                <div class="placeholder-glow"><span class="placeholder col-8"
                                        style="height: 28px;"></span></div>
                            @else
                                <div class="stat-value" style="color: #8b5cf6;">{{ number_format($totalVisits) }}</div>
                            @endif
                        </div>
                        <div class="stat-icon" style="background: rgba(139, 92, 246, 0.1);">
                            <i class="fas fa-eye" style="color: #8b5cf6;"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mt-2">
                        <span class="stat-trend" style="background: rgba(139, 92, 246, 0.1); color: #8b5cf6;">
                            <i class="fas fa-chart-bar" style="font-size: 8px;"></i> إحصائية
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Actions Section --}}
    @can('manage-clients')
        <div class="quick-actions mb-3">
            <div class="card stat-card">
                <div class="card-body p-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-bolt text-warning"></i>
                        <span class="fw-bold text-muted" style="font-size: 0.9rem;">إجراءات سريعة</span>
                    </div>
                    <div class="d-flex gap-2 flex-wrap">
                        <button wire:click="flushStats" wire:loading.attr="disabled"
                            class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-sync-alt me-1"></i>
                            <span wire:loading.remove wire:target="flushStats">تحديث الإحصائيات</span>
                            <span wire:loading wire:target="flushStats">جاري التحديث...</span>
                        </button>
                        <form action="{{ route('visitsDelete') }}" method="POST" class="d-inline"
                            onsubmit="return confirm('هل أنت متأكد من حذف جميع الزيارات؟')">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="fas fa-trash me-1"></i> حذف الزيارات
                            </button>
                        </form>
                        <form action="{{ route('notification_delete') }}" method="POST" class="d-inline"
                            onsubmit="return confirm('هل أنت متأكد من حذف جميع الإشعارات؟')">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="fas fa-bell-slash me-1"></i> حذف الإشعارات
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endcan
</div>
