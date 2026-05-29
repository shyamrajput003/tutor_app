<?php

namespace App\View\Composers;

use App\Models\AdminNotification;
use Illuminate\View\View;

class AdminLayoutComposer
{
    public function compose(View $view): void
    {
        $paymentNotifications = AdminNotification::payment()
            ->latest()
            ->limit(8)
            ->get();

        $unreadPaymentNotifications = AdminNotification::payment()->unread()->count();

        $view->with(compact('paymentNotifications', 'unreadPaymentNotifications'));
    }
}
