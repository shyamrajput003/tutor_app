<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;
use App\Models\PaymentNotificationSetting;
use App\Services\AdminPaymentAggregatorService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(
        protected AdminPaymentAggregatorService $aggregator
    ) {
    }

    public function index(Request $request)
    {
        try {
            $payments = $this->aggregator->paginate($request);
            $summary = $this->aggregator->summary($request->filled('source') ? (string) $request->source : null);
            $sources = AdminPaymentAggregatorService::SOURCES;
            $settings = PaymentNotificationSetting::current();
        } catch (\Throwable $e) {
            report($e);

            return view('admin.payments.index', [
                'payments' => new \Illuminate\Pagination\LengthAwarePaginator([], 0, 20),
                'summary' => ['total' => 0, 'success' => 0, 'pending' => 0, 'failed' => 0, 'success_amount' => 0],
                'sources' => AdminPaymentAggregatorService::SOURCES,
                'settings' => new PaymentNotificationSetting(),
                'loadError' => 'Could not load payments. Run: php artisan migrate --force',
            ]);
        }

        return view('admin.payments.index', compact('payments', 'summary', 'sources', 'settings'));
    }

    public function updateNotificationSettings(Request $request)
    {
        $validated = $request->validate([
            'notify_course' => 'nullable|boolean',
            'notify_estore' => 'nullable|boolean',
            'notify_instructor' => 'nullable|boolean',
            'notify_requirement' => 'nullable|boolean',
            'notify_package_student' => 'nullable|boolean',
            'notify_package_teacher' => 'nullable|boolean',
            'notify_on_success' => 'nullable|boolean',
            'notify_on_failed' => 'nullable|boolean',
            'min_amount' => 'nullable|numeric|min:0',
        ]);

        $settings = PaymentNotificationSetting::current();
        $settings->update([
            'notify_course' => $request->boolean('notify_course'),
            'notify_estore' => $request->boolean('notify_estore'),
            'notify_instructor' => $request->boolean('notify_instructor'),
            'notify_requirement' => $request->boolean('notify_requirement'),
            'notify_package_student' => $request->boolean('notify_package_student'),
            'notify_package_teacher' => $request->boolean('notify_package_teacher'),
            'notify_on_success' => $request->boolean('notify_on_success'),
            'notify_on_failed' => $request->boolean('notify_on_failed'),
            'min_amount' => $validated['min_amount'] ?? 0,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Payment notification settings saved.',
            ]);
        }

        return back()->with('success', 'Payment notification settings saved.');
    }

    public function notifications(Request $request)
    {
        $limit = min(20, max(5, (int) $request->get('limit', 8)));

        $notifications = AdminNotification::payment()
            ->latest()
            ->limit($limit)
            ->get();

        $unreadCount = AdminNotification::payment()->unread()->count();

        return response()->json([
            'success' => true,
            'unread_count' => $unreadCount,
            'notifications' => $notifications->map(fn ($n) => [
                'id' => $n->id,
                'title' => $n->title,
                'message' => $n->message,
                'is_read' => $n->read_at !== null,
                'time' => $n->created_at?->diffForHumans(),
                'amount' => $n->meta['amount'] ?? null,
                'source' => AdminPaymentAggregatorService::SOURCES[$n->source_type] ?? $n->source_type,
            ]),
        ]);
    }

    public function markNotificationRead(AdminNotification $notification)
    {
        $notification->markAsRead();

        return response()->json(['success' => true]);
    }

    public function markAllNotificationsRead()
    {
        AdminNotification::payment()->unread()->update(['read_at' => now()]);

        return response()->json(['success' => true]);
    }

    public function notificationsIndex(Request $request)
    {
        $notifications = AdminNotification::payment()
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.payments.notifications', compact('notifications'));
    }
}
