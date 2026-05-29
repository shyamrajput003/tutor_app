<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Student free trial (dashboard / tests access)
    |--------------------------------------------------------------------------
    |
    | New students receive a one-time trial window. Does not replace paid
    | subscriptions (status active + valid expiry).
    |
    */
    'trial_days' => (int) env('STUDENT_TRIAL_DAYS', 3),

];
