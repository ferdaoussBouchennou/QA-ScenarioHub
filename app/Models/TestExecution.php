<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestExecution extends Model
{
    use HasFactory;
    protected $fillable = [
        'test_case_id',
        'campaign_id',
        'executed_by',
        'executed_at',
        'status',
        'notes',
    ];

    protected $casts = [
        'executed_at' => 'datetime',
    ];

    // Constantes pour les statuts d'exécution
    const STATUS_PASSED = 'passed';
    const STATUS_FAILED = 'failed';
    const STATUS_BLOCKED = 'blocked';
    const STATUS_SKIPPED = 'skipped';

    public static function getStatuses(): array
    {
        return [
            self::STATUS_PASSED => 'Réussi',
            self::STATUS_FAILED => 'Échec',
            self::STATUS_BLOCKED => 'Bloqué',
            self::STATUS_SKIPPED => 'Ignoré',
        ];
    }

    public function getStatusName(): string
    {
        return self::getStatuses()[$this->status] ?? 'Inconnu';
    }

    public function getStatusClass(): string
    {
        return match($this->status) {
            self::STATUS_PASSED => 'success',
            self::STATUS_FAILED => 'danger',
            self::STATUS_BLOCKED => 'warning',
            self::STATUS_SKIPPED => 'secondary',
            default => 'secondary'
        };
    }

    public function isPassed(): bool
    {
        return $this->status === self::STATUS_PASSED;
    }

    public function isFailed(): bool
    {
        return $this->status === self::STATUS_FAILED;
    }

    public function isBlocked(): bool
    {
        return $this->status === self::STATUS_BLOCKED;
    }

    public function isSkipped(): bool
    {
        return $this->status === self::STATUS_SKIPPED;
    }

    // Relations
    public function testCase()
    {
        return $this->belongsTo(TestCase::class);
    }

    public function campaign()
    {
        return $this->belongsTo(TestCampaign::class);
    }

    public function executor()
    {
        return $this->belongsTo(User::class, 'executed_by');
    }

    public function stepExecutions()
    {
        return $this->hasMany(TestStepExecution::class)->orderBy('step_number');
    }

    // Scopes
    public function scopePassed($query)
    {
        return $query->where('status', self::STATUS_PASSED);
    }

    public function scopeFailed($query)
    {
        return $query->where('status', self::STATUS_FAILED);
    }

    public function scopeBlocked($query)
    {
        return $query->where('status', self::STATUS_BLOCKED);
    }

    public function scopeSkipped($query)
    {
        return $query->where('status', self::STATUS_SKIPPED);
    }
}
