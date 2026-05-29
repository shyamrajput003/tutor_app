<?php

namespace App\Models\Admin\Test_Series;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class ExportImportActivity extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'test_series_id',
        'activity_type',
        'activity_subtype',
        'file_name',
        'file_path',
        'status',
        'records_processed',
        'error_count',
        'error_message',
        'log_file',
        'has_file',
        'metadata'
    ];

    protected $casts = [
        'metadata' => 'array',
        'has_file' => 'boolean',
        'records_processed' => 'integer',
        'error_count' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    const ACTIVITY_TYPE_EXPORT = 'export';
    const ACTIVITY_TYPE_IMPORT = 'import';

    const ACTIVITY_SUBTYPE_TEMPLATE = 'template';
    const ACTIVITY_SUBTYPE_DATA = 'data';

    const STATUS_PROCESSING = 'processing';
    const STATUS_COMPLETED = 'completed';
    const STATUS_FAILED = 'failed';

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function testSeries(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Admin\Test_Series\TestSeries::class, 'test_series_id');
    }

    // Scopes
    public function scopeExports($query)
    {
        return $query->where('activity_type', self::ACTIVITY_TYPE_EXPORT);
    }

    public function scopeImports($query)
    {
        return $query->where('activity_type', self::ACTIVITY_TYPE_IMPORT);
    }

    public function scopeTemplates($query)
    {
        return $query->where('activity_subtype', self::ACTIVITY_SUBTYPE_TEMPLATE);
    }

    public function scopeData($query)
    {
        return $query->where('activity_subtype', self::ACTIVITY_SUBTYPE_DATA);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', self::STATUS_COMPLETED);
    }

    public function scopeFailed($query)
    {
        return $query->where('status', self::STATUS_FAILED);
    }

    public function scopeRecent($query, $days = 7)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    // Accessors
    public function getActivityTypeTextAttribute()
    {
        return match($this->activity_type) {
            self::ACTIVITY_TYPE_EXPORT => 'Export',
            self::ACTIVITY_TYPE_IMPORT => 'Import',
            default => 'Unknown'
        };
    }

    public function getActivitySubtypeTextAttribute()
    {
        return match($this->activity_subtype) {
            self::ACTIVITY_SUBTYPE_TEMPLATE => 'Template',
            self::ACTIVITY_SUBTYPE_DATA => 'Data',
            default => 'Regular'
        };
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            self::STATUS_COMPLETED => '<span class="badge badge-success">Completed</span>',
            self::STATUS_FAILED => '<span class="badge badge-danger">Failed</span>',
            self::STATUS_PROCESSING => '<span class="badge badge-info">Processing</span>',
            default => '<span class="badge badge-secondary">Unknown</span>'
        };
    }

    public function getFileSizeAttribute()
    {
        if ($this->file_path && \Storage::exists($this->file_path)) {
            $size = \Storage::size($this->file_path);
            
            if ($size < 1024) {
                return $size . ' B';
            } elseif ($size < 1048576) {
                return round($size / 1024, 2) . ' KB';
            } else {
                return round($size / 1048576, 2) . ' MB';
            }
        }
        
        return 'N/A';
    }

    public function getDownloadUrlAttribute()
    {
        if ($this->has_file && $this->file_path) {
            return route('admin.export-import.download', $this->id);
        }
        
        return null;
    }
}