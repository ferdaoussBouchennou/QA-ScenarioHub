<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TestCampaign extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'project_id',
        'created_by',
        'status',
        'start_date',
        'end_date',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Constantes pour les statuts
    const STATUS_PLANNED = 'planned';
    const STATUS_IN_PROGRESS = 'in_progress';
    const STATUS_COMPLETED = 'completed';
    const STATUS_CANCELLED = 'cancelled';

    public static function getStatuses(): array
    {
        return [
            self::STATUS_PLANNED => 'Planifiée',
            self::STATUS_IN_PROGRESS => 'En cours',
            self::STATUS_COMPLETED => 'Terminée',
            self::STATUS_CANCELLED => 'Annulée',
        ];
    }

    public function getStatusName(): string
    {
        return self::getStatuses()[$this->status] ?? 'Inconnu';
    }

    public function getStatusClass(): string
    {
        return match ($this->status) {
            self::STATUS_PLANNED => 'info',
            self::STATUS_IN_PROGRESS => 'warning',
            self::STATUS_COMPLETED => 'success',
            self::STATUS_CANCELLED => 'danger',
            default => 'secondary'
        };
    }

    // Méthodes d'état
    public function isPlanned(): bool
    {
        return $this->status === self::STATUS_PLANNED;
    }

    public function isInProgress(): bool
    {
        return $this->status === self::STATUS_IN_PROGRESS;
    }

    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    public function isCancelled(): bool
    {
        return $this->status === self::STATUS_CANCELLED;
    }

    public function canBeStarted(): bool
    {
        return $this->isPlanned();
    }

    public function canBeCompleted(): bool
    {
        return $this->isInProgress();
    }

    public function canBeEdited(): bool
    {
        return !$this->isCompleted() && !$this->isCancelled();
    }

    // Relations
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function testCases()
    {
        return $this->belongsToMany(TestCase::class, 'campaign_test_cases')
            ->withPivot([
                'execution_status',
                'executed_by',
                'executed_at',
                'notes'
            ])
            ->withTimestamps();
    }

    public function testers()
    {
        return $this->belongsToMany(User::class, 'campaign_testers')
            ->withPivot([
                'assigned_at',
                'assigned_by'
            ])
            ->withTimestamps();
    }

    public function executions()
    {
        return $this->hasMany(TestExecution::class, 'campaign_id');
    }

    public function bugs()
    {
        return $this->hasMany(Bug::class, 'campaign_id');
    }


    // Scopes utiles
    public function scopePlanned($query)
    {
        return $query->where('status', self::STATUS_PLANNED);
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', self::STATUS_IN_PROGRESS);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', self::STATUS_COMPLETED);
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', [self::STATUS_PLANNED, self::STATUS_IN_PROGRESS]);
    }

    public function scopeForProject($query, $projectId)
    {
        return $query->where('project_id', $projectId);
    }

    public function scopeForUser($query, User $user)
    {
        if ($user->isAdmin()) {
            return $query;
        }

        if ($user->isManager()) {
            return $query->whereHas('project', function ($q) use ($user) {
                $q->where('created_by', $user->id);
            });
        }

        if ($user->isTesteurJunior()) {
            return $query->whereHas('testers', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        }

        return $query->whereRaw('1 = 0'); // Aucun résultat
    }

    // Méthodes utilitaires
    public function getTotalTestCasesAttribute(): int
    {
        return $this->testCases()->count();
    }

    public function getExecutedTestCasesAttribute(): int
    {
        return $this->executions()->count();
    }

    public function getPassedTestCasesAttribute(): int
    {
        return $this->executions()->where('status', 'passed')->count();
    }

    public function getFailedTestCasesAttribute(): int
    {
        return $this->executions()->where('status', 'failed')->count();
    }

    public function getBlockedTestCasesAttribute(): int
    {
        return $this->executions()->where('status', 'blocked')->count();
    }

    public function getSkippedTestCasesAttribute(): int
    {
        return $this->executions()->where('status', 'skipped')->count();
    }

    public function getCompletionRateAttribute(): float
    {
        $total = $this->total_test_cases;
        if ($total === 0) {
            return 0;
        }

        return round(($this->executed_test_cases / $total) * 100, 2);
    }

    public function getSuccessRateAttribute(): float
    {
        $executed = $this->executed_test_cases;
        if ($executed === 0) {
            return 0;
        }

        return round(($this->passed_test_cases / $executed) * 100, 2);
    }

    public function getDurationAttribute(): ?int
    {
        if (!$this->started_at) {
            return null;
        }

        $endDate = $this->completed_at ?? now();
        return $this->started_at->diffInDays($endDate);
    }

    public function getProgressAttribute(): array
    {
        return [
            'total' => $this->total_test_cases,
            'executed' => $this->executed_test_cases,
            'passed' => $this->passed_test_cases,
            'failed' => $this->failed_test_cases,
            'blocked' => $this->blocked_test_cases,
            'skipped' => $this->skipped_test_cases,
            'completion_rate' => $this->completion_rate,
            'success_rate' => $this->success_rate,
        ];
    }

    // Méthodes d'action
    public function start(): bool
    {
        if (!$this->canBeStarted()) {
            return false;
        }

        return $this->update([
            'status' => self::STATUS_IN_PROGRESS,
            'started_at' => now(),
        ]);
    }

    public function complete(): bool
    {
        if (!$this->canBeCompleted()) {
            return false;
        }

        return $this->update([
            'status' => self::STATUS_COMPLETED,
            'completed_at' => now(),
        ]);
    }

    public function cancel(): bool
    {
        if ($this->isCompleted()) {
            return false;
        }

        return $this->update([
            'status' => self::STATUS_CANCELLED,
        ]);
    }
    /**
     * Assignations spécifiques testeur -> cas de test pour cette campagne
     */
    public function testCaseAssignments()
    {
        return $this->hasMany(TestCaseAssignment::class, 'campaign_id');
    }

    /**
     * Récupérer les testeurs assignés à un cas de test spécifique
     */
    public function getAssignedTestersForTestCase($testCaseId)
    {
        return $this->testCaseAssignments()
            ->where('test_case_id', $testCaseId)
            ->with('user')
            ->get()
            ->pluck('user');
    }

    /**
     * Récupérer les cas de test assignés à un testeur spécifique
     */
    public function getAssignedTestCasesForTester($userId)
    {
        return $this->testCaseAssignments()
            ->where('user_id', $userId)
            ->with('testCase')
            ->get()
            ->pluck('testCase');
    }

    /**
     * Vérifier si un testeur est assigné à un cas de test
     */
    public function isTesterAssignedToTestCase($userId, $testCaseId): bool
    {
        return $this->testCaseAssignments()
            ->where('user_id', $userId)
            ->where('test_case_id', $testCaseId)
            ->exists();
    }
}
