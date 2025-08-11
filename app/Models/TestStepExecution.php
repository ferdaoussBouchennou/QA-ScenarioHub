<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TestStepExecution extends Model
{
    use HasFactory;

    // Status constants (mêmes que TestExecution)
    const STATUS_PASSED = 'passed';
    const STATUS_FAILED = 'failed';
    const STATUS_BLOCKED = 'blocked';
    const STATUS_SKIPPED = 'skipped';

    protected $fillable = [
        'test_execution_id',
        'step_number',
        'status',
        'actual_result',
        'notes',
        'execution_time',
    ];

    protected $casts = [
        'execution_time' => 'integer', // en secondes
    ];

    /**
     * Relations
     */
    public function testExecution(): BelongsTo
    {
        return $this->belongsTo(TestExecution::class);
    }

    /**
     * Relation vers l'étape de test correspondante
     */
    public function testStep(): BelongsTo
    {
        return $this->belongsTo(TestStep::class, 'step_number', 'step_number')
                    ->where('test_case_id', function($query) {
                        $query->select('test_case_id')
                              ->from('test_executions')
                              ->where('id', $this->test_execution_id);
                    });
    }

    /**
     * Accessors
     */
    public function getStatusNameAttribute(): string
    {
        return match($this->status) {
            self::STATUS_PASSED => 'Réussi',
            self::STATUS_FAILED => 'Échoué',
            self::STATUS_BLOCKED => 'Bloqué',
            self::STATUS_SKIPPED => 'Ignoré',
            default => 'Inconnu'
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            self::STATUS_PASSED => 'success',
            self::STATUS_FAILED => 'danger',
            self::STATUS_BLOCKED => 'warning',
            self::STATUS_SKIPPED => 'secondary',
            default => 'dark'
        };
    }

    public function getExecutionTimeFormattedAttribute(): string
    {
        if (!$this->execution_time) {
            return 'N/A';
        }

        if ($this->execution_time < 60) {
            return $this->execution_time . 's';
        }

        $minutes = floor($this->execution_time / 60);
        $seconds = $this->execution_time % 60;

        return $minutes . 'm ' . $seconds . 's';
    }

    /**
     * Scopes
     */
    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByExecution($query, int $executionId)
    {
        return $query->where('test_execution_id', $executionId);
    }

    /**
     * Méthodes utilitaires
     */
    public function isSuccessful(): bool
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

    /**
     * Obtenir l'étape de test correspondante depuis le cas de test
     */
    public function getTestStep()
    {
        return $this->testExecution->testCase->steps()
                    ->where('step_number', $this->step_number)
                    ->first();
    }
}