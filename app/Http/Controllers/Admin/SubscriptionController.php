<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SubscriptionController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) ($request->get('per_page', 15));

        $query = Subscription::query()
            ->with(['user', 'package'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('user_type'), fn ($q) => $q->where('user_type', $request->user_type))
            ->when($request->filled('payment_method'), fn ($q) => $q->where('payment_method', $request->payment_method))
            ->when($request->filled('package_id'), fn ($q) => $q->where('package_id', $request->package_id))
            ->when($request->filled('search'), function ($q) use ($request) {
                $s = trim((string) $request->search);
                $q->where(function ($qq) use ($s) {
                    $qq->where('subscription_number', 'like', "%{$s}%")
                        ->orWhere('package_name', 'like', "%{$s}%")
                        ->orWhere('transaction_id', 'like', "%{$s}%")
                        ->orWhereHas('user', function ($u) use ($s) {
                            $u->where('name', 'like', "%{$s}%")
                                ->orWhere('email', 'like', "%{$s}%")
                                ->orWhere('phone', 'like', "%{$s}%");
                        });
                });
            })
            ->latest();

        $subscriptions = $query->paginate($perPage)->withQueryString();

        $stats = [
            'total' => Subscription::count(),
            'active' => Subscription::whereIn('status', ['active', 'trial'])->count(),
            'pending' => Subscription::where('status', 'pending')->count(),
            'cancelled' => Subscription::where('status', 'cancelled')->count(),
            'revenue' => (float) Subscription::whereIn('status', ['active', 'trial'])
                ->sum('amount_paid'),
        ];

        return view('admin.subscriptions.index', compact('subscriptions', 'stats'));
    }

    public function active(Request $request)
    {
        $request->merge(['status' => $request->input('status', 'active')]);
        return $this->index($request);
    }

    public function expiringSoon(Request $request)
    {
        $days = (int) ($request->get('days', 7));
        $perPage = (int) ($request->get('per_page', 15));

        $subscriptions = Subscription::query()
            ->with(['user', 'package'])
            ->where('status', 'active')
            ->whereNotNull('expires_at')
            ->whereBetween('expires_at', [now(), now()->addDays($days)])
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        $stats = [
            'days' => $days,
            'count' => $subscriptions->total(),
        ];

        return view('admin.subscriptions.expiring', compact('subscriptions', 'stats'));
    }

    public function show(Subscription $subscription)
    {
        $subscription->load(['user', 'package', 'accessItems']);
        return view('admin.subscriptions.show', compact('subscription'));
    }

    public function cancel(Request $request, Subscription $subscription)
    {
        $reason = $request->input('reason');
        $subscription->cancel($reason);

        return redirect()
            ->route('admin.subscriptions.show', $subscription->id)
            ->with('success', 'Subscription cancelled successfully.');
    }

    public function toggleAutoRenew(Subscription $subscription)
    {
        $subscription->update(['auto_renew' => !$subscription->auto_renew]);

        return redirect()
            ->route('admin.subscriptions.show', $subscription->id)
            ->with('success', 'Auto renew updated.');
    }

    public function revenueReport(Request $request)
    {
        $days = (int) ($request->get('days', 30));

        $rows = Subscription::query()
            ->whereIn('status', ['active', 'trial'])
            ->where('created_at', '>=', now()->subDays($days))
            ->selectRaw('DATE(created_at) as day, COUNT(*) as orders, SUM(amount_paid) as revenue')
            ->groupBy('day')
            ->orderBy('day', 'desc')
            ->get();

        $totals = [
            'orders' => (int) $rows->sum('orders'),
            'revenue' => (float) $rows->sum('revenue'),
            'days' => $days,
        ];

        return view('admin.subscriptions.reports.revenue', compact('rows', 'totals'));
    }

    public function popularPackages(Request $request)
    {
        $days = (int) ($request->get('days', 90));

        $rows = Subscription::query()
            ->where('created_at', '>=', now()->subDays($days))
            ->select('package_id', 'package_name')
            ->selectRaw('COUNT(*) as purchases')
            ->selectRaw('SUM(amount_paid) as revenue')
            ->groupBy('package_id', 'package_name')
            ->orderByDesc('purchases')
            ->limit(50)
            ->get();

        $totals = [
            'days' => $days,
            'packages' => $rows->count(),
            'purchases' => (int) $rows->sum('purchases'),
            'revenue' => (float) $rows->sum('revenue'),
        ];

        return view('admin.subscriptions.reports.popular', compact('rows', 'totals'));
    }
}

