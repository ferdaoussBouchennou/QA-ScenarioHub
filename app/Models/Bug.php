<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Bug extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'severity',
        'priority',
        'status',
        'steps_to_reproduce',
        'expected_behavior',
        'actual_behavior',
        'environment_info',
        'attachments',
        'test_case_id',
        'test_execution_id',
        'campaign_id',
        'scenario_id',
        'reported_by',
        'assigned_to',
        'resolved_by',
        'resolved_at',
    ];

    protected $casts = [
        'attachments' => 'array',
        'resolved_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Constantes pour la sévérité
    const SEVERITY_LOW = 'low';
    const SEVERITY_MEDIUM = 'medium';
    const SEVERITY_HIGH = 'high';
    const SEVERITY_CRITICAL = 'critical';

    public static function getSeverities(): array
    {
        return [
            self::SEVERITY_LOW => 'Faible',
            self::SEVERITY_MEDIUM => 'Moyenne',
            self::SEVERITY_HIGH => 'Élevée',
            self::SEVERITY_CRITICAL => 'Critique',
        ];
    }

    // Constantes pour la priorité
    const PRIORITY_LOW = 'low';
    const PRIORITY_MEDIUM = 'medium';
    const PRIORITY_HIGH = 'high';
    const PRIORITY_URGENT = 'urgent';

    public static function getPriorities(): array
    {
        return [
            self::PRIORITY_LOW => 'Basse',
            self::PRIORITY_MEDIUM => 'Moyenne',
            self::PRIORITY_HIGH => 'Haute',
            self::PRIORITY_URGENT => 'Urgente',
        ];
    }

    // Constantes pour le statut
    const STATUS_OPEN = 'open';
    const STATUS_IN_PROGRESS = 'in_progress';
    const STATUS_RESOLVED = 'resolved';
    const STATUS_CLOSED = 'closed';
    const STATUS_REJECTED = 'rejected';

    public static function getStatuses(): array
    {
        return [
            self::STATUS_OPEN => 'Ouvert',
            self::STATUS_IN_PROGRESS => 'En cours',
            self::STATUS_RESOLVED => 'Résolu',
            self::STATUS_CLOSED => 'Fermé',
            self::STATUS_REJECTED => 'Rejeté',
        ];
    }

    // Accesseurs pour les noms lisibles
    public function getSeverityName(): string
    {
        return self::getSeverities()[$this->severity] ?? 'Inconnu';
    }

    public function getPriorityName(): string
    {
        return self::getPriorities()[$this->priority] ?? 'Inconnu';
    }

    public function getStatusName(): string
    {
        return self::getStatuses()[$this->status] ?? 'Inconnu';
    }

    // Classes CSS pour l'affichage
    public function getSeverityClass(): string
    {
        return match($this->severity) {
            self::SEVERITY_LOW => 'success',
            self::SEVERITY_MEDIUM => 'warning',
            self::SEVERITY_HIGH => 'danger',
            self::SEVERITY_CRITICAL => 'dark',
            default => 'secondary'
        };
    }

    public function getPriorityClass(): string
    {
        return match($this->priority) {
            self::PRIORITY_LOW => 'success',
            self::PRIORITY_MEDIUM => 'info',
            self::PRIORITY_HIGH => 'warning',
            self::PRIORITY_URGENT => 'danger',
            default => 'secondary'
        };
    }

    public function getStatusClass(): string
    {
        return match($this->status) {
            self::STATUS_OPEN => 'danger',
            self::STATUS_IN_PROGRESS => 'warning',
            self::STATUS_RESOLVED => 'success',
            self::STATUS_CLOSED => 'secondary',
            self::STATUS_REJECTED => 'dark',
            default => 'secondary'
        };
    }

    // Méthodes de vérification du statut
    public function isOpen(): bool
    {
        return $this->status === self::STATUS_OPEN;
    }

    public function isInProgress(): bool
    {
        return $this->status === self::STATUS_IN_PROGRESS;
    }

    public function isResolved(): bool
    {
        return $this->status === self::STATUS_RESOLVED;
    }

    public function isClosed(): bool
    {
        return $this->status === self::STATUS_CLOSED;
    }

    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }

    public function isCritical(): bool
    {
        return $this->severity === self::SEVERITY_CRITICAL;
    }

    public function isUrgent(): bool
    {
        return $this->priority === self::PRIORITY_URGENT;
    }

    // Relations
    public function testCase()
    {
        return $this->belongsTo(TestCase::class);
    }

    public function testExecution()
    {
        return $this->belongsTo(TestExecution::class);
    }

    public function campaign()
    {
        return $this->belongsTo(TestCampaign::class);
    }

    public function scenario()
    {
        return $this->belongsTo(TestScenario::class);
    }

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reported_by');
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function resolver()
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    // Scopes
    public function scopeOpen($query)
    {
        return $query->where('status', self::STATUS_OPEN);
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', self::STATUS_IN_PROGRESS);
    }

    public function scopeResolved($query)
    {
        return $query->where('status', self::STATUS_RESOLVED);
    }

    public function scopeClosed($query)
    {
        return $query->where('status', self::STATUS_CLOSED);
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', [self::STATUS_OPEN, self::STATUS_IN_PROGRESS]);
    }

    public function scopeCritical($query)
    {
        return $query->where('severity', self::SEVERITY_CRITICAL);
    }

    public function scopeUrgent($query)
    {
        return $query->where('priority', self::PRIORITY_URGENT);
    }

    public function scopeHighPriority($query)
    {
        return $query->whereIn('priority', [self::PRIORITY_HIGH, self::PRIORITY_URGENT]);
    }

    // Accesseurs
    public function getFormattedAttachmentsAttribute(): array
    {
        if (!$this->attachments) {
            return [];
        }

        return collect($this->attachments)->map(function ($attachment) {
            return [
                'name' => basename($attachment),
                'path' => $attachment,
                'url' => Storage::url($attachment),
                'size' => Storage::exists($attachment) ? Storage::size($attachment) : 0,
                'type' => pathinfo($attachment, PATHINFO_EXTENSION),
            ];
        })->toArray();
    }

    public function getResolutionTimeAttribute(): ?int
    {
        if ($this->resolved_at) {
            return $this->created_at->diffInHours($this->resolved_at);
        }

        return null;
    }

    // Méthodes utilitaires
    public function markAsResolved(User $resolver = null): bool
    {
        return $this->update([
            'status' => self::STATUS_RESOLVED,
            'resolved_by' => $resolver ? $resolver->id : auth()->id(),
            'resolved_at' => now(),
        ]);
    }

    public function reopen(): bool
    {
        return $this->update([
            'status' => self::STATUS_OPEN,
            'resolved_by' => null,
            'resolved_at' => null,
        ]);
    }

    public function assignTo(User $user): bool
    {
        return $this->update([
            'assigned_to' => $user->id,
            'status' => $this->status === self::STATUS_OPEN ? self::STATUS_IN_PROGRESS : $this->status,
        ]);
    }

    public function addAttachment(string $filePath): void
    {
        $attachments = $this->attachments ?? [];
        $attachments[] = $filePath;
        $this->update(['attachments' => $attachments]);
    }

    public function removeAttachment(string $filePath): void
    {
        $attachments = $this->attachments ?? [];
        $attachments = array_filter($attachments, fn($attachment) => $attachment !== $filePath);
        $this->update(['attachments' => array_values($attachments)]);
    }
}