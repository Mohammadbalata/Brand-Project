<?php

namespace App\Models;

use App\Enums\AdminRoles;
use App\Enums\ComplaintStatus;
use App\Enums\ComplaintType;
use App\Enums\ResolutionType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Complaint extends Model
{
    use SoftDeletes, LogsActivity;

    protected $table = 'complaints';

    protected $fillable = [
        'code',
        'citizen_id',
        'damage_report_id',
        'neighborhood_id',
        'description',
        'type',
        'status',
        'current_level',
        'assigned_to_user_id',
        'sla_deadline',
        'response',
        'responded_by',
        'responded_at',
        'internal_notes',
        'resolution_type',
        'resolved_at',
        'closed_at',
    ];

    protected $casts = [
        'status' => ComplaintStatus::class,
        'type' => ComplaintType::class,
        'resolution_type' => ResolutionType::class,
        'sla_deadline' => 'datetime',
        'responded_at' => 'datetime',
        'resolved_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    protected $appends = [
        'status_label_en',
        'status_label_ar',
        'current_handler_role',
    ];


    /** The citizen who filed this complaint */
    public function citizen()
    {
        return $this->belongsTo(Citizen::class);
    }

    /** The damage report this complaint is about */
    public function damageReport()
    {
        return $this->belongsTo(DamageReport::class);
    }

    /** The neighborhood (denormalized for routing) */
    public function neighborhood()
    {
        return $this->belongsTo(Neighborhood::class);
    }

    /** The user (supervisor/admin) currently assigned */
    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to_user_id');
    }

    /** The user who responded to the complaint */
    public function respondedBy()
    {
        return $this->belongsTo(User::class, 'responded_by');
    }

    /** All escalation events for this complaint */
    public function escalations()
    {
        return $this->hasMany(ComplaintEscalation::class)->orderBy('escalated_at');
    }

    // ── Scopes ──

    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->is_super_admin) {
            return $query;
        }

        $neighborhoodIds = $user->getAssignedNeighborhoodIds();

        if ($neighborhoodIds->isEmpty()) {
            return $query->whereRaw('1 = 0');
        }

        return $query->whereIn('neighborhood_id', $neighborhoodIds);
    }

    public function scopePending($query)
    {
        return $query->where('status', ComplaintStatus::PENDING);
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', ComplaintStatus::IN_PROGRESS);
    }

    public function scopeEscalated($query)
    {
        return $query->where('status', ComplaintStatus::ESCALATED);
    }

    public function scopeResolved($query)
    {
        return $query->where('status', ComplaintStatus::RESOLVED);
    }

    public function scopeOpen($query)
    {
        return $query->whereIn('status', [
            ComplaintStatus::PENDING,
            ComplaintStatus::IN_PROGRESS,
            ComplaintStatus::ESCALATED,
        ]);
    }

    // ── Status Helpers ──

    public function isPending(): bool
    {
        return $this->status === ComplaintStatus::PENDING;
    }

    public function isInProgress(): bool
    {
        return $this->status === ComplaintStatus::IN_PROGRESS;
    }

    public function isEscalated(): bool
    {
        return $this->status === ComplaintStatus::ESCALATED;
    }

    public function isResolved(): bool
    {
        return $this->status === ComplaintStatus::RESOLVED;
    }

    public function isRejected(): bool
    {
        return $this->status === ComplaintStatus::REJECTED;
    }

    public function isClosed(): bool
    {
        return $this->status === ComplaintStatus::CLOSED;
    }

    public function isOpen(): bool
    {
        return in_array($this->status, [
            ComplaintStatus::PENDING,
            ComplaintStatus::IN_PROGRESS,
            ComplaintStatus::ESCALATED,
        ]);
    }

    // ── Boot & Code Generation ──

    protected static function booted(): void
    {
        static::creating(function ($model) {
            if (empty($model->code)) {
                $model->code = self::generateCode();
            }
        });
    }

    public static function generateCode(): string
    {
        $year = now()->year;
        $timePart = base_convert((int) (microtime(true) * 10000), 10, 36);
        $randomPart = substr(base_convert(rand(0, 1679615), 10, 36), 0, 2);
        $uniqueCode = strtoupper(substr($timePart . $randomPart, 0, 6));
        return "COMP-{$year}-{$uniqueCode}";
    }

    /* =====================
     | Status Label Accessors
     ===================== */

    public function getStatusLabelEnAttribute(): string
    {
        return match ($this->status) {
            ComplaintStatus::PENDING => 'Your complaint has been received and is under review.',
            ComplaintStatus::IN_PROGRESS => 'Your complaint is being handled by the responsible supervisor.',
            ComplaintStatus::ESCALATED => 'Your complaint has been escalated to a higher authority due to no response.',
            ComplaintStatus::RESOLVED => 'Your complaint has been resolved. Please review the response.',
            ComplaintStatus::REJECTED => 'Your complaint has been reviewed and rejected. See the response for details.',
            ComplaintStatus::CLOSED => 'This complaint has been closed.',
            default => 'Unknown status.',
        };
    }

    public function getStatusLabelArAttribute(): string
    {
        return match ($this->status) {
            ComplaintStatus::PENDING => 'تم استلام شكواك وهي قيد المراجعة.',
            ComplaintStatus::IN_PROGRESS => 'شكواك تتم معالجتها من قبل المشرف المختص.',
            ComplaintStatus::ESCALATED => 'تم تصعيد شكواك إلى جهة أعلى بسبب عدم الرد.',
            ComplaintStatus::RESOLVED => 'تم حل شكواك. يرجى مراجعة الرد.',
            ComplaintStatus::REJECTED => 'تمت مراجعة شكواك ورفضها. يرجى الاطلاع على الرد.',
            ComplaintStatus::CLOSED => 'تم إغلاق هذه الشكوى.',
            default => 'حالة غير معروفة.',
        };
    }

    public function getCurrentHandlerRoleAttribute(): string
    {
        return match ($this->current_level) {
            1 => AdminRoles::DISTRICT_SUPERVISOR->value,
            2 => AdminRoles::GENERAL_SUPERVISOR->value,
            3 => AdminRoles::SUPER_ADMIN->value,
            default => 'unknown',
        };
    }

    // ── Activity Log ──

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->useLogName('complaint');
    }
}
