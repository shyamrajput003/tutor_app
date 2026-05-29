<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentNotificationSetting extends Model
{
    protected $fillable = [
        'notify_course',
        'notify_estore',
        'notify_instructor',
        'notify_requirement',
        'notify_package_student',
        'notify_package_teacher',
        'notify_on_success',
        'notify_on_failed',
        'min_amount',
    ];

    protected $casts = [
        'notify_course' => 'boolean',
        'notify_estore' => 'boolean',
        'notify_instructor' => 'boolean',
        'notify_requirement' => 'boolean',
        'notify_package_student' => 'boolean',
        'notify_package_teacher' => 'boolean',
        'notify_on_success' => 'boolean',
        'notify_on_failed' => 'boolean',
        'min_amount' => 'decimal:2',
    ];

    public static function current(): self
    {
        $settings = static::query()->first();

        if ($settings) {
            return $settings;
        }

        return static::query()->create([]);
    }

    public function isSourceEnabled(string $sourceType): bool
    {
        return match ($sourceType) {
            'course' => (bool) $this->notify_course,
            'estore' => (bool) $this->notify_estore,
            'instructor' => (bool) $this->notify_instructor,
            'requirement' => (bool) $this->notify_requirement,
            'package_student' => (bool) $this->notify_package_student,
            'package_teacher' => (bool) $this->notify_package_teacher,
            default => true,
        };
    }

    public function isEventEnabled(string $event): bool
    {
        return match ($event) {
            'success' => (bool) $this->notify_on_success,
            'failed' => (bool) $this->notify_on_failed,
            default => false,
        };
    }
}
