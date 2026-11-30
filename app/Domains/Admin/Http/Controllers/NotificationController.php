<?php

namespace App\Domains\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Domains\Admin\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Notification Controller — Admin notification management.
 *
 * Handles AJAX notification retrieval for the admin dashboard.
 * Extracted from App\Http\Controllers\NotificationController as part of Phase 4 DDD refactoring.
 */
class NotificationController extends Controller
{
    /**
     * Get unread notifications — AJAX.
     * Returns rendered HTML view with notification content and count.
     */
    public function getUnreadNotificationsAjax(Request $request): JsonResponse
    {
        $service = app(NotificationService::class);
        $notifications = $service->latestUnread();

        $content = view('admin.dashboard.notifications.get_notifications_content', [
            'notifications' => $notifications,
        ])->render();

        return response()->json([
            'status' => '1',
            'counter' => $service->unreadCount(),
            'content' => $content,
        ]);
    }
}
