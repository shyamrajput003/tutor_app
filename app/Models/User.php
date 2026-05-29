<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\SoftDeletes; // Add this line
use Illuminate\Support\Facades\Storage;
use App\Models\Subscription;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes; // Add SoftDeletes trait

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'slug',
        'email',
        'phone',
        'password',
        'type',
        'is_active',
        'last_login_at',
        'last_login_ip',
        'avatar',
        'profile_image', // Add this
        'address',
        'city',
        'state',
        'country',
        'zip_code',
        'date_of_birth',
        'gender',
        'bio',
        'qualification', // For teachers
        'experience', // For teachers
        'specialization', // For teachers
        'parent_name', // For students
        'parent_phone', // Add this
        'parent_email', // Add this
        'grade', // For students
        'school', // For students
        'institute_name',
        'institute_type',
        'registration_number',
        'established_year',
        'affiliation',
        'website',
        'student_trial_started_at',
        'student_trial_ends_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
            'date_of_birth' => 'date',
            'deleted_at' => 'datetime', // Add this for soft deletes
            'student_trial_started_at' => 'datetime',
            'student_trial_ends_at' => 'datetime',
        ];
    }

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function (User $user) {
            if ($user->type === 'teacher') {
                if ($user->shouldRegenerateInstructorSlug()) {
                    $user->slug = static::makeUniqueInstructorSlug($user);
                }
            } elseif (empty($user->slug)) {
                $user->slug = static::generateUniqueSlug($user->name);
            }
        });
    }

    public function shouldRegenerateInstructorSlug(): bool
    {
        if ($this->type !== 'teacher') {
            return false;
        }

        if (empty($this->slug)) {
            return true;
        }

        return $this->isDirty([
            'name',
            'specialization',
            'address',
            'city',
            'state',
            'zip_code',
        ]);
    }

    public static function assignUniqueInstructorSlug(self $teacher): string
    {
        $slug = static::makeUniqueInstructorSlug($teacher);

        if ($teacher->exists && $teacher->slug !== $slug) {
            $teacher->forceFill(['slug' => $slug])->saveQuietly();
        }

        return $slug;
    }

    public static function makeUniqueInstructorSlug(self $teacher): string
    {
        $base = generateInstructorUrl($teacher);
        $slug = $base;
        $counter = 1;

        while (
            static::withTrashed()
                ->where('slug', $slug)
                ->when($teacher->exists, fn ($query) => $query->where('id', '!=', $teacher->id))
                ->exists()
        ) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    public function publicInstructorSlug(): string
    {
        if ($this->type !== 'teacher') {
            return $this->slug ?: static::generateUniqueSlug($this->name);
        }

        return $this->slug ?: static::assignUniqueInstructorSlug($this);
    }

    /**
     * Generate unique slug for user.
     */
    protected static function generateUniqueSlug($name)
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        while (static::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * User types constants
     */
    public const TYPES = [
        'student' => 'Student',
        'teacher' => 'Teacher/Tutor',
        'admin' => 'Administrator',
        'parent' => 'Parent',
        'staff' => 'Staff',
        'school' => 'School',
    ];

    /**
     * Login by user type
     */
    public static function loginByType(string $type, array $credentials): bool
    {
        return auth()->attempt([
            'email'     => $credentials['email'],
            'password'  => $credentials['password'],
            'type'      => $type,
            'is_active' => true,
        ]);
    }

    /**
     * Check user type helpers
     */
    public function isAdmin(): bool
    {
        return $this->type === 'admin';
    }

    public function isTeacher(): bool
    {
        return $this->type === 'teacher';
    }

    public function isStudent(): bool
    {
        return $this->type === 'student';
    }

    public function isParent(): bool
    {
        return $this->type === 'parent';
    }

    public function isStaff(): bool
    {
        return $this->type === 'staff';
    }

    /**
     * Get type label
     */
    public function getTypeLabel(): string
    {
        return self::TYPES[$this->type] ?? ucfirst($this->type);
    }

    /**
     * Get avatar URL (students/teachers/admin may store images under different public paths).
     */
    public function getAvatarUrl(): string
    {
        if (!empty($this->profile_image)) {
            $raw = trim((string) $this->profile_image);

            if (filter_var($raw, FILTER_VALIDATE_URL)) {
                return $raw;
            }

            $normalized = ltrim(str_replace('\\', '/', $raw), '/');
            $base = basename($normalized);

            $diskPublicPaths = array_unique(array_filter([
                $normalized !== '' && Str::startsWith($normalized, 'uploads/profiles') ? $normalized : null,
                'uploads/profiles/' . $base,
            ]));

            foreach ($diskPublicPaths as $diskPath) {
                if ($diskPath && Storage::disk('public')->exists($diskPath)) {
                    return Storage::disk('public')->url($diskPath);
                }
            }

            $candidates = array_filter(array_unique([
                $normalized !== '' ? $normalized : null,
                'storage/uploads/profiles/' . $base,
                'storage/profiles/' . $base,
                'uploads/profiles/' . $base,
                'uploads/avatar/student/' . $base,
                'uploads/avatar/teacher/' . $base,
                'uploads/avatars/' . $base,
            ]));

            foreach ($candidates as $relPath) {
                $fullPath = public_path($relPath);
                if ($relPath !== '' && is_file($fullPath)) {
                    return asset($relPath);
                }
            }

            if ($normalized !== '' && Str::startsWith($normalized, 'avatars/')) {
                $rel = 'storage/' . $normalized;
                if (is_file(public_path($rel))) {
                    return asset($rel);
                }
            }

            return static::fallbackGeneratedAvatarUrl($this->name, $this->type);
        }

        return static::fallbackGeneratedAvatarUrl($this->name, $this->type);
    }

    protected static function fallbackGeneratedAvatarUrl(string $name, ?string $type = null): string
    {
        $colors = [
            'admin' => 'FF6B6B',
            'teacher' => '4ECDC4',
            'student' => '45B7D1',
            'parent' => '96CEB4',
            'staff' => 'FFEAA7',
        ];

        $color = $colors[$type ?? ''] ?? '4e54c8';

        return 'https://ui-avatars.com/api/?name=' . rawurlencode($name)
            . '&background=' . $color . '&color=fff&size=512';
    }

    /**
     * Get profile image URL (alias for getAvatarUrl)
     */
    public function getProfileImageUrlAttribute(): string
    {
        return $this->getAvatarUrl();
    }

    /**
     * First name only (for public teacher listings).
     */
    public function getFirstNameAttribute(): string
    {
        $name = trim((string) ($this->name ?? ''));

        if ($name === '') {
            return '';
        }

        return Str::before($name, ' ') ?: $name;
    }

    /**
     * Active paid package (status active, not expired). Hides free dashboard trial banner.
     */
    public function hasPaidStudentSubscription(): bool
    {
        if ($this->type !== 'student') {
            return false;
        }

        return Subscription::where('user_id', $this->id)
            ->where('status', 'active')
            ->where(function ($q) {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->exists();
    }

    /**
     * Subscription row with status "trial" (package-level trial from checkout flow).
     */
    public function hasActiveSubscriptionTrialMode(): bool
    {
        if ($this->type !== 'student') {
            return false;
        }

        return Subscription::where('user_id', $this->id)
            ->where('status', 'trial')
            ->where(function ($q) {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->exists();
    }

    /**
     * One-time student dashboard trial window (config student.trial_days).
     */
    public function hasActiveStudentTrial(): bool
    {
        if ($this->type !== 'student') {
            return false;
        }
        if ($this->hasPaidStudentSubscription()) {
            return false;
        }
        if ($this->student_trial_started_at === null || $this->student_trial_ends_at === null) {
            return false;
        }

        return now()->greaterThanOrEqualTo($this->student_trial_started_at)
            && now()->lessThanOrEqualTo($this->student_trial_ends_at);
    }

    /**
     * Can access paid tests: paid sub, package trial, or dashboard free trial.
     */
    public function studentHasPremiumTestAccess(): bool
    {
        return $this->hasPaidStudentSubscription()
            || $this->hasActiveSubscriptionTrialMode()
            || $this->hasActiveStudentTrial();
    }

    public function ensureStudentTrialStarted(): void
    {
        if ($this->type !== 'student') {
            return;
        }
        if ($this->student_trial_started_at !== null) {
            return;
        }
        if ($this->hasPaidStudentSubscription()) {
            return;
        }
        if ($this->hasActiveSubscriptionTrialMode()) {
            return;
        }

        $days = max(1, (int) config('student.trial_days', 3));

        $this->forceFill([
            'student_trial_started_at' => now(),
            'student_trial_ends_at' => now()->addDays($days),
        ])->saveQuietly();
    }

    /**
     * Scope for active users
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope by type
     */
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Filter scope with all conditions
     */
    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? false, function($query, $search) {
            $query->where(function($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%')
                    ->orWhere('phone', 'like', '%' . $search . '%')
                    ->orWhere('school', 'like', '%' . $search . '%')
                    ->orWhere('parent_name', 'like', '%' . $search . '%');
            });
        });

        $query->when($filters['status'] ?? false, function($query, $status) {
            $query->where('is_active', $status === 'active');
        });

        $query->when($filters['date_from'] ?? false, function($query, $dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        });

        $query->when($filters['date_to'] ?? false, function($query, $dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        });

        $query->when($filters['grade'] ?? $filters['class'] ?? false, function ($query, $grade) {
            $query->where('grade', 'like', '%' . trim($grade) . '%');
        });

        $query->when($filters['city'] ?? false, function ($query, $city) {
            $query->where('city', 'like', '%' . trim($city) . '%');
        });

        $query->when($filters['locality'] ?? false, function ($query, $locality) {
            $term = '%' . trim($locality) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('address', 'like', $term)
                    ->orWhere('city', 'like', $term);
            });
        });

        $query->when($filters['pincode'] ?? false, function ($query, $pincode) {
            $query->where('zip_code', 'like', '%' . trim($pincode) . '%');
        });

        $query->when($filters['school'] ?? false, function($query, $school) {
            $query->where('school', $school);
        });

        $query->when($filters['gender'] ?? false, function($query, $gender) {
            $query->where('gender', $gender);
        });

        $query->when($filters['has_tests'] ?? false, function($query, $hasTests) {
            if ($hasTests === 'yes') {
                $query->has('testAttempts');
            } elseif ($hasTests === 'no') {
                $query->doesntHave('testAttempts');
            }
        });

        $query->when($filters['test_count_from'] ?? false, function($query, $count) {
            $query->has('testAttempts', '>=', $count);
        });

        $query->when($filters['test_count_to'] ?? false, function($query, $count) {
            $query->has('testAttempts', '<=', $count);
        });

        $query->when($filters['last_login_from'] ?? false, function($query, $date) {
            $query->whereDate('last_login_at', '>=', $date);
        });

        $query->when($filters['last_login_to'] ?? false, function($query, $date) {
            $query->whereDate('last_login_at', '<=', $date);
        });

        $query->when($filters['trashed'] ?? false, function($query, $trashed) {
            if ($trashed === 'with') {
                $query->withTrashed();
            } elseif ($trashed === 'only') {
                $query->onlyTrashed();
            }
        });

        return $query;
    }

    /**
     * Relationship with test attempts
     */
    public function testAttempts()
    {
        return $this->hasMany(\App\Models\Student\TestAttempt::class, 'user_id');
    }

    /**
     * Get total tests attempted count
     */
    public function getTotalTestsAttribute()
    {
        return $this->testAttempts()->where('is_completed', true)->count();
    }

    /**
     * Get passed tests count
     */
    public function getPassedTestsAttribute()
    {
        return $this->testAttempts()->where('is_completed', true)->where('is_passed', true)->count();
    }

    /**
     * Get average score
     */
    public function getAverageScoreAttribute()
    {
        return $this->testAttempts()->where('is_completed', true)->avg('percentage') ?? 0;
    }

    /**
     * Get formatted average score
     */
    public function getFormattedAverageScoreAttribute()
    {
        return number_format($this->average_score, 1) . '%';
    }

    /**
     * Get total time spent
     */
    public function getTotalTimeSpentAttribute()
    {
        return $this->testAttempts()->where('is_completed', true)->sum('time_spent');
    }

    /**
     * Get formatted total time
     */
    public function getFormattedTotalTimeAttribute()
    {
        $hours = floor($this->total_time_spent / 3600);
        $minutes = floor(($this->total_time_spent % 3600) / 60);
        
        if ($hours > 0) {
            return $hours . 'h ' . $minutes . 'm';
        }
        
        return $minutes . 'm';
    }

    /**
     * Check if user is trashed
     */
    public function getIsTrashedAttribute()
    {
        return !is_null($this->deleted_at);
    }

    /**
     * Get status badge HTML
     */
    public function getStatusBadgeAttribute()
    {
        if ($this->is_trashed) {
            return '<span class="badge bg-danger">Trashed</span>';
        }
        
        return $this->is_active 
            ? '<span class="badge bg-success">Active</span>'
            : '<span class="badge bg-danger">Inactive</span>';
    }

    /**
     * Get gender label
     */
    public function getGenderLabelAttribute()
    {
        return match($this->gender) {
            'male' => 'Male',
            'female' => 'Female',
            'other' => 'Other',
            default => 'Not specified',
        };
    }

    /**
     * Get age from date of birth
     */
    public function getAgeAttribute()
    {
        if (!$this->date_of_birth) {
            return null;
        }
        
        return now()->diffInYears($this->date_of_birth);
    }

    /**
     * Get recent test attempts (last 5)
     */
    public function recentTestAttempts($limit = 5)
    {
        return $this->testAttempts()
            ->where('is_completed', true)
            ->with('testSeries')
            ->latest()
            ->take($limit)
            ->get();
    }

    /**
     * Get best test score
     */
    public function getBestScoreAttribute()
    {
        return $this->testAttempts()->where('is_completed', true)->max('percentage') ?? 0;
    }

    /**
     * Get worst test score
     */
    public function getWorstScoreAttribute()
    {
        return $this->testAttempts()->where('is_completed', true)->min('percentage') ?? 0;
    }

    /**
     * Get accuracy percentage
     */
    public function getAccuracyAttribute()
    {
        $attempts = $this->testAttempts()->where('is_completed', true)->get();
        
        if ($attempts->isEmpty()) {
            return 0;
        }
        
        $totalQuestionsAttempted = $attempts->sum('total_questions_attempted');
        $totalCorrectAnswers = $attempts->sum('total_correct_answers');
        
        if ($totalQuestionsAttempted == 0) {
            return 0;
        }
        
        return ($totalCorrectAnswers / $totalQuestionsAttempted) * 100;
    }
    
    /**
     * Filter scope for teachers
     */
    public function scopeFilterTeachers($query, array $filters)
    {
        $query->when($filters['approval_status'] ?? false, function($query, $status) {
            $query->where('is_approved', $status === 'approved');
        });
    
        $query->when($filters['qualification'] ?? false, function($query, $qualification) {
            $query->where('qualification', $qualification);
        });
    
        $query->when($filters['specialization'] ?? false, function($query, $specialization) {
            $query->where('specialization', $specialization);
        });
    
        $query->when($filters['experience_from'] ?? false, function($query, $experience) {
            $query->where('experience', '>=', $experience);
        });
    
        $query->when($filters['experience_to'] ?? false, function($query, $experience) {
            $query->where('experience', '<=', $experience);
        });
    
        $query->when($filters['experience_level'] ?? false, function($query, $level) {
            switch ($level) {
                case '0-2 years':
                    $query->whereBetween('experience', [0, 2]);
                    break;
                case '2-5 years':
                    $query->whereBetween('experience', [2, 5]);
                    break;
                case '5-10 years':
                    $query->whereBetween('experience', [5, 10]);
                    break;
                case '10+ years':
                    $query->where('experience', '>=', 10);
                    break;
            }
        });
    
        $query->when($filters['hourly_rate_from'] ?? false, function($query, $rate) {
            $query->where('hourly_rate', '>=', $rate);
        });
    
        $query->when($filters['hourly_rate_to'] ?? false, function($query, $rate) {
            $query->where('hourly_rate', '<=', $rate);
        });
    
        $query->when($filters['has_test_series'] ?? false, function($query, $hasSeries) {
            if ($hasSeries === 'yes') {
                $query->has('testSeries');
            } elseif ($hasSeries === 'no') {
                $query->doesntHave('testSeries');
            }
        });

        $query->when($filters['subcategory_id'] ?? false, function ($query, $subcategoryId) {
            $query->where(function ($q) use ($subcategoryId) {
                $q->whereHas('testSeries', fn ($ts) => $ts->where('subcategory_id', $subcategoryId));
            });
        });

        $query->when($filters['locality'] ?? false, function ($query, $locality) {
            $term = '%' . trim($locality) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('address', 'like', $term)
                    ->orWhere('city', 'like', $term);
            });
        });

        $query->when($filters['pincode'] ?? false, function ($query, $pincode) {
            $query->where('zip_code', 'like', '%' . trim($pincode) . '%');
        });
    
        return $query;
    }
    
    /**
     * Relationship with test series created by teacher
     */
    public function testSeries()
    {
        return $this->hasMany(\App\Models\Admin\Test_Series\TestSeries::class, 'role_id');
    }
    
    /**
     * Get teacher's total test series count
     */
    public function getTotalTestSeriesAttribute()
    {
        return $this->testSeries()->count();
    }
    
    /**
     * Get active test series count
     */
    public function getActiveTestSeriesAttribute()
    {
        return $this->testSeries()->where('is_active', true)->count();
    }
    
    /**
     * Get pending test series count
     */
    public function getPendingTestSeriesAttribute()
    {
        return $this->testSeries()->where('is_active', false)->count();
    }
    
    /**
     * Get total questions in teacher's test series
     */
    public function getTotalQuestionsAttribute()
    {
        return $this->testSeries()->sum('total_questions') ?? 0;
    }
    
    /**
     * Get experience level
     */
    public function getExperienceLevelAttribute()
    {
        $experience = $this->experience ?? 0;
        
        if ($experience < 2) {
            return 'Beginner (0-2 years)';
        } elseif ($experience < 5) {
            return 'Intermediate (2-5 years)';
        } elseif ($experience < 10) {
            return 'Experienced (5-10 years)';
        } else {
            return 'Expert (10+ years)';
        }
    }
    
    /**
     * Get approval badge HTML
     */
    public function getApprovalBadgeAttribute()
    {
        if (!$this->is_approved) {
            return '<span class="badge bg-warning">Pending</span>';
        }
        
        return $this->approved_at 
            ? '<span class="badge bg-success">Approved</span>'
            : '<span class="badge bg-secondary">Not Approved</span>';
    }
    
    /**
     * Get hourly rate formatted
     */
    public function getFormattedHourlyRateAttribute()
    {
        if (!$this->hourly_rate) {
            return 'N/A';
        }
        
        return '$' . number_format($this->hourly_rate, 2);
    }
    
    /**
     * Get approved date formatted
     */
    public function getApprovedDateAttribute()
    {
        if (!$this->approved_at) {
            return 'Not Approved';
        }
        
        return $this->approved_at->format('d M, Y');
    }
    
    /**
     * Get approval status with date
     */
    public function getApprovalStatusAttribute()
    {
        if (!$this->is_approved) {
            return [
                'status' => 'pending',
                'label' => 'Pending Approval',
                'badge' => 'bg-warning'
            ];
        }
        
        return [
            'status' => 'approved',
            'label' => 'Approved on ' . $this->approved_at->format('d M, Y'),
            'badge' => 'bg-success'
        ];
    }
    
    /**
     * Get social links array
     */
    public function getSocialLinksAttribute()
    {
        $links = [];
        
        if ($this->website) $links['website'] = $this->website;
        if ($this->linkedin) $links['linkedin'] = $this->linkedin;
        if ($this->twitter) $links['twitter'] = $this->twitter;
        if ($this->facebook) $links['facebook'] = $this->facebook;
        if ($this->youtube) $links['youtube'] = $this->youtube;
        
        return $links;
    }
    
    /**
     * Get languages array
     */
    public function getLanguagesArrayAttribute()
    {
        if (!$this->languages) {
            return [];
        }
        
        return array_map('trim', explode(',', $this->languages));
    }
    
    /**
     * Get expertise array
     */
    public function getExpertiseArrayAttribute()
    {
        if (!$this->expertise) {
            return [];
        }
        
        return array_map('trim', explode(',', $this->expertise));
    }
    
    /**
     * Get recent test series
     */
    public function recentTestSeries($limit = 5)
    {
        return $this->testSeries()
            ->with(['category', 'subcategory'])
            ->latest()
            ->take($limit)
            ->get();
    }
    
    public function teacherHiddenDetails()
    {
        return $this->hasOne(TeacherHiddenDetail::class, 'teacher_id');
    }
    
    public function requirementPayments()
    {
        return $this->hasMany(RequirementPayment::class, 'user_id');
    }
    
    public function teacherPayments()
    {
        return $this->hasMany(RequirementPayment::class, 'teacher_id');
    }

    /**
     * Check if user is school/institute
     */
    public function isSchool(): bool
    {
        return $this->type === 'school';
    }
    
    /**
     * Get institute logo URL
     */
    public function getInstituteLogoAttribute(): string
    {
        if ($this->profile_image) {
            return $this->getAvatarUrl();
        }
        
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->institute_name ?? $this->name) . 
               '&background=4e54c8&color=fff&size=200';
    }
}