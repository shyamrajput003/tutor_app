<?php

namespace App\Services;

use App\Models\Admin\Course\Course;
use App\Models\CoursePayment;
use App\Models\EstorePayment;
use App\Models\EstoreProduct;
use App\Models\InstructorPayment;
use App\Models\RequirementPayment;
use App\Models\Subscription;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class AdminPaymentAggregatorService
{
    public const SOURCES = [
        'course' => 'Courses',
        'estore' => 'E-Store',
        'instructor' => 'Instructor Unlock',
        'requirement' => 'Requirements',
        'package_student' => 'Student Packages',
        'package_teacher' => 'Teacher Packages',
    ];

    public function summary(?string $source = null): array
    {
        $rows = $this->buildCollection(new Request(['source' => $source]));

        $successful = $rows->where('normalized_status', 'success');

        return [
            'total' => $rows->count(),
            'success' => $successful->count(),
            'pending' => $rows->where('normalized_status', 'pending')->count(),
            'failed' => $rows->where('normalized_status', 'failed')->count(),
            'success_amount' => (float) $successful->sum('amount'),
        ];
    }

    public function paginate(Request $request): LengthAwarePaginator
    {
        $perPage = max(10, min(100, (int) $request->get('per_page', 20)));
        $rows = $this->buildCollection($request);
        $page = max(1, (int) $request->get('page', 1));
        $total = $rows->count();
        $items = $rows->slice(($page - 1) * $perPage, $perPage)->values();

        return new LengthAwarePaginator(
            $items,
            $total,
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );
    }

    protected function buildCollection(Request $request): Collection
    {
        $source = $request->filled('source') ? (string) $request->source : null;
        $items = collect();

        if (! $source || $source === 'course') {
            $items = $items->merge($this->loadCoursePayments());
        }
        if (! $source || $source === 'estore') {
            $items = $items->merge($this->loadEstorePayments());
        }
        if (! $source || $source === 'instructor') {
            $items = $items->merge($this->loadInstructorPayments());
        }
        if (! $source || $source === 'requirement') {
            $items = $items->merge($this->loadRequirementPayments());
        }
        if (! $source || $source === 'package_student') {
            $items = $items->merge($this->loadSubscriptionPayments('student', 'package_student'));
        }
        if (! $source || $source === 'package_teacher') {
            $items = $items->merge($this->loadSubscriptionPayments('teacher', 'package_teacher'));
        }

        return $this->applyFilters($items, $request)
            ->sortByDesc(fn ($r) => $r->created_at instanceof Carbon ? $r->created_at->timestamp : strtotime((string) $r->created_at))
            ->values();
    }

    protected function loadCoursePayments(): Collection
    {
        return CoursePayment::query()
            ->with(['course:id,title', 'user:id,name,email,phone'])
            ->latest('id')
            ->limit(1000)
            ->get()
            ->map(function (CoursePayment $p) {
                return $this->row(
                    'course',
                    $p->id,
                    $p->course_id,
                    $p->course?->title ?? ('Course #' . $p->course_id),
                    $p->user?->name ?: ($p->name ?: 'Guest'),
                    $p->user?->email ?: $p->email,
                    $p->user?->phone ?: $p->phone,
                    (float) $p->amount,
                    $p->status,
                    $this->normalizeStatus($p->status, 'success'),
                    $p->payment_gateway,
                    $p->transaction_id,
                    $p->gateway_payment_id,
                    $p->created_at
                );
            });
    }

    protected function loadEstorePayments(): Collection
    {
        return EstorePayment::query()
            ->with(['product:id,title', 'user:id,name,email,phone'])
            ->latest('id')
            ->limit(1000)
            ->get()
            ->map(function (EstorePayment $p) {
                return $this->row(
                    'estore',
                    $p->id,
                    $p->product_id,
                    $p->product?->title ?? ('Product #' . $p->product_id),
                    $p->user?->name ?: ($p->name ?: 'Guest'),
                    $p->user?->email ?: $p->email,
                    $p->user?->phone ?: $p->phone,
                    (float) $p->amount,
                    $p->status,
                    $this->normalizeStatus($p->status, 'success'),
                    $p->payment_gateway,
                    $p->transaction_id,
                    $p->gateway_payment_id ?: $p->razorpay_payment_id,
                    $p->created_at
                );
            });
    }

    protected function loadInstructorPayments(): Collection
    {
        return InstructorPayment::query()
            ->with(['teacher:id,name,email,phone', 'user:id,name,email,phone'])
            ->latest('id')
            ->limit(1000)
            ->get()
            ->map(function (InstructorPayment $p) {
                return $this->row(
                    'instructor',
                    $p->id,
                    $p->teacher_id,
                    $p->teacher?->name ?? ('Teacher #' . $p->teacher_id),
                    $p->user?->name ?: ($p->name ?: 'Guest'),
                    $p->user?->email ?: $p->email,
                    $p->user?->phone ?: $p->phone,
                    (float) $p->amount,
                    $p->status,
                    $this->normalizeStatus($p->status, 'success'),
                    $p->payment_gateway,
                    $p->transaction_id,
                    $p->gateway_payment_id,
                    $p->created_at
                );
            });
    }

    protected function loadRequirementPayments(): Collection
    {
        return RequirementPayment::query()
            ->with(['user:id,name,email,phone', 'requirement:id'])
            ->latest('id')
            ->limit(1000)
            ->get()
            ->map(function (RequirementPayment $p) {
                return $this->row(
                    'requirement',
                    $p->id,
                    $p->requirement_id,
                    'Requirement #' . $p->requirement_id,
                    $p->user?->name ?? 'Guest',
                    $p->user?->email,
                    $p->user?->phone,
                    (float) $p->amount,
                    $p->status,
                    $this->normalizeStatus($p->status, 'completed'),
                    $p->payment_gateway,
                    $p->transaction_id ?: $p->razorpay_order_id,
                    $p->payment_gateway_transaction_id ?: $p->razorpay_payment_id,
                    $p->created_at
                );
            });
    }

    protected function loadSubscriptionPayments(string $userType, string $sourceType): Collection
    {
        return Subscription::query()
            ->with(['user:id,name,email,phone'])
            ->where('user_type', $userType)
            ->where(function ($q) {
                $q->where('amount_paid', '>', 0)
                    ->orWhereNotNull('transaction_id')
                    ->orWhereIn('status', ['active', 'trial', 'pending', 'cancelled']);
            })
            ->latest('id')
            ->limit(1000)
            ->get()
            ->map(function (Subscription $s) use ($sourceType) {
                $normalized = in_array($s->status, ['active', 'trial'], true)
                    ? 'success'
                    : ($s->status === 'pending' ? 'pending' : 'failed');

                return $this->row(
                    $sourceType,
                    $s->id,
                    $s->package_id,
                    $s->package_name ?? ('Package #' . $s->package_id),
                    $s->user?->name ?? ('User #' . $s->user_id),
                    $s->user?->email,
                    $s->user?->phone,
                    (float) $s->amount_paid,
                    $s->status,
                    $normalized,
                    $s->payment_method,
                    $s->transaction_id,
                    $s->metadata['payu']['mihpayid'] ?? null,
                    $s->created_at
                );
            });
    }

    protected function row(
        string $sourceType,
        int $id,
        $referenceId,
        string $referenceLabel,
        ?string $payerName,
        ?string $payerEmail,
        ?string $payerPhone,
        float $amount,
        ?string $rawStatus,
        string $normalizedStatus,
        ?string $gateway,
        ?string $transactionId,
        ?string $gatewayId,
        $createdAt
    ): object {
        return (object) [
            'uid' => $sourceType . '-' . $id,
            'id' => $id,
            'source_type' => $sourceType,
            'source_label' => self::SOURCES[$sourceType] ?? ucfirst($sourceType),
            'reference_id' => $referenceId,
            'reference_label' => $referenceLabel,
            'payer_display' => $payerName ?: 'Guest',
            'payer_email_display' => $payerEmail,
            'payer_phone_display' => $payerPhone,
            'amount' => $amount,
            'raw_status' => $rawStatus,
            'normalized_status' => $normalizedStatus,
            'payment_gateway' => $gateway,
            'transaction_id' => $transactionId,
            'gateway_id' => $gatewayId,
            'created_at' => $createdAt,
        ];
    }

    protected function normalizeStatus(?string $status, string $successValue): string
    {
        $status = strtolower((string) $status);

        if ($status === $successValue || $status === 'success') {
            return 'success';
        }

        if ($status === 'pending') {
            return 'pending';
        }

        return 'failed';
    }

    protected function applyFilters(Collection $items, Request $request): Collection
    {
        if ($request->filled('status')) {
            $items = $items->where('normalized_status', (string) $request->status);
        }

        if ($request->filled('date_from')) {
            $from = Carbon::parse($request->date_from)->startOfDay();
            $items = $items->filter(fn ($r) => Carbon::parse($r->created_at)->gte($from));
        }

        if ($request->filled('date_to')) {
            $to = Carbon::parse($request->date_to)->endOfDay();
            $items = $items->filter(fn ($r) => Carbon::parse($r->created_at)->lte($to));
        }

        if ($request->filled('search')) {
            $s = strtolower(trim((string) $request->search));
            $items = $items->filter(function ($r) use ($s) {
                $haystack = strtolower(implode(' ', array_filter([
                    (string) $r->id,
                    (string) $r->reference_id,
                    $r->reference_label,
                    $r->payer_display,
                    $r->payer_email_display,
                    $r->payer_phone_display,
                    $r->transaction_id,
                    $r->gateway_id,
                    $r->source_label,
                ])));

                return str_contains($haystack, $s);
            });
        }

        return $items;
    }
}
