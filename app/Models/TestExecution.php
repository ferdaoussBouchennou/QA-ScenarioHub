<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TestExecution extends Model
{
    use HasFactory;

    // Status constants
    const STATUS_PASSED = 'passed';
    const STATUS_FAILED = 'failed';
    const STATUS_BLOCKED = 'blocked';
    const STATUS_SKIPPED = 'skipped';

    protected $fillable = [
        'test_case_id',
        'campaign_id',
        'executed_by',
        'executed_at',
        'status',
        'notes',
        'execution_time',
        'environment_info',
    ];

    protected $casts = [
        'executed_at' => 'datetime',
        'execution_time' => 'integer', // en secondes
    ];

    /**
     * Relations
     */
    public function testCase()
    {
        return $this->belongsTo(TestCase::class)->withDefault([
            'title' => 'Cas de test supprimé',
            'scenario' => new TestScenario(['title' => 'Scénario supprimé'])
        ]);
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(TestCampaign::class, 'campaign_id');
    }

    public function executor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'executed_by');
    }

    public function stepExecutions(): HasMany
    {
        return $this->hasMany(TestStepExecution::class)->orderBy('step_number');
    }

    public function bugs(): HasMany
    {
        return $this->hasMany(Bug::class, 'test_execution_id');
    }

    /**
     * Accessors
     */
    public function getStatusNameAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PASSED => 'Réussi',
            self::STATUS_FAILED => 'Échoué',
            self::STATUS_BLOCKED => 'Bloqué',
            self::STATUS_SKIPPED => 'Ignoré',
            default => 'Inconnu'
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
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

    public function scopeByExecutor($query, int $executorId)
    {
        return $query->where('executed_by', $executorId);
    }

    public function scopeByCampaign($query, int $campaignId)
    {
        return $query->where('campaign_id', $campaignId);
    }

    public function scopeRecent($query, int $days = 30)
    {
        return $query->where('executed_at', '>=', now()->subDays($days));
    }

    public function scopeForProject($query, int $projectId)
    {
        return $query->whereHas('testCase.scenario', function ($q) use ($projectId) {
            $q->where('project_id', $projectId);
        });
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

    public function hasStepExecutions(): bool
    {
        return $this->stepExecutions()->exists();
    }

    public function getStepPassedCount(): int
    {
        return $this->stepExecutions()->where('status', self::STATUS_PASSED)->count();
    }

    public function getStepFailedCount(): int
    {
        return $this->stepExecutions()->where('status', self::STATUS_FAILED)->count();
    }

    public function getStepExecutionRate(): float
    {
        $totalSteps = $this->testCase->steps()->count();
        if ($totalSteps === 0) {
            return 100;
        }

        $executedSteps = $this->stepExecutions()->count();
        return round(($executedSteps / $totalSteps) * 100, 2);
    }

    /**
     * Vérifier si l'exécution est complète (toutes les étapes exécutées)
     */
    public function isComplete(): bool
    {
        $totalSteps = $this->testCase->steps()->count();
        $executedSteps = $this->stepExecutions()->count();

        return $totalSteps === $executedSteps;
    }

    /**
     * Calculer le statut global basé sur les étapes
     */
    public function calculateOverallStatus(): string
    {
        $stepExecutions = $this->stepExecutions;

        if ($stepExecutions->isEmpty()) {
            return self::STATUS_SKIPPED;
        }

        // Si au moins une étape a échoué -> échec global
        if ($stepExecutions->contains('status', self::STATUS_FAILED)) {
            return self::STATUS_FAILED;
        }

        // Si au moins une étape est bloquée -> bloqué global
        if ($stepExecutions->contains('status', self::STATUS_BLOCKED)) {
            return self::STATUS_BLOCKED;
        }

        // Si toutes les étapes sont passées -> succès
        if ($stepExecutions->every(fn($step) => $step->status === self::STATUS_PASSED)) {
            return self::STATUS_PASSED;
        }

        // Cas mixte avec des étapes ignorées
        return self::STATUS_PASSED;
    }

    /**
     * Mettre à jour le statut global basé sur les étapes
     */
    public function updateOverallStatus(): void
    {
        $this->update(['status' => $this->calculateOverallStatus()]);
    }

    /**
     * Créer une exécution avec ses étapes
     */
    public static function createWithSteps(array $executionData, array $stepExecutionsData = []): self
    {
        $execution = self::create($executionData);

        foreach ($stepExecutionsData as $stepData) {
            $execution->stepExecutions()->create($stepData);
        }

        // Mettre à jour le statut global si des étapes ont été créées
        if (!empty($stepExecutionsData)) {
            $execution->updateOverallStatus();
        }

        return $execution->fresh(['stepExecutions']);
    }

    /**
     * Obtenir les statistiques d'exécution pour un testeur
     */
    public static function getExecutorStats(int $executorId, ?string $dateFrom = null, ?string $dateTo = null): array
    {
        $query = self::where('executed_by', $executorId);

        if ($dateFrom && $dateTo) {
            $query->whereBetween('executed_at', [$dateFrom, $dateTo]);
        }

        $executions = $query->get();

        return [
            'total' => $executions->count(),
            'passed' => $executions->where('status', self::STATUS_PASSED)->count(),
            'failed' => $executions->where('status', self::STATUS_FAILED)->count(),
            'blocked' => $executions->where('status', self::STATUS_BLOCKED)->count(),
            'skipped' => $executions->where('status', self::STATUS_SKIPPED)->count(),
            'success_rate' => $executions->count() > 0
                ? round(($executions->where('status', self::STATUS_PASSED)->count() / $executions->count()) * 100, 2)
                : 0,
            'avg_execution_time' => $executions->where('execution_time', '>', 0)->avg('execution_time') ?? 0,
        ];
    }

    /**
     * Obtenir les statistiques d'exécution pour une campagne
     */
    public static function getCampaignStats(int $campaignId): array
    {
        $executions = self::where('campaign_id', $campaignId)->get();

        $stats = [
            'total' => $executions->count(),
            'passed' => $executions->where('status', self::STATUS_PASSED)->count(),
            'failed' => $executions->where('status', self::STATUS_FAILED)->count(),
            'blocked' => $executions->where('status', self::STATUS_BLOCKED)->count(),
            'skipped' => $executions->where('status', self::STATUS_SKIPPED)->count(),
        ];

        $stats['success_rate'] = $stats['total'] > 0
            ? round(($stats['passed'] / $stats['total']) * 100, 2)
            : 0;

        return $stats;
    }

    /**
     * Obtenir la progression temporelle des exécutions
     */
    public static function getExecutionTrend(int $campaignId, int $days = 30): array
    {
        return self::where('campaign_id', $campaignId)
            ->where('executed_at', '>=', now()->subDays($days))
            ->selectRaw('DATE(executed_at) as date, status, COUNT(*) as count')
            ->groupBy('date', 'status')
            ->orderBy('date')
            ->get()
            ->groupBy('date')
            ->map(function ($executions, $date) {
                return [
                    'date' => $date,
                    'passed' => $executions->where('status', self::STATUS_PASSED)->sum('count'),
                    'failed' => $executions->where('status', self::STATUS_FAILED)->sum('count'),
                    'blocked' => $executions->where('status', self::STATUS_BLOCKED)->sum('count'),
                    'skipped' => $executions->where('status', self::STATUS_SKIPPED)->sum('count'),
                ];
            })
            ->values()
            ->toArray();
    }
}
