<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Constantes pour les rôles
    const ROLE_ADMIN = 'admin';
    const ROLE_MANAGER = 'manager';
    const ROLE_TESTEUR_JUNIOR = 'testeur_junior';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    // Méthodes pour vérifier les rôles
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isManager(): bool
    {
        return $this->role === self::ROLE_MANAGER;
    }

    public function isTesteurJunior(): bool
    {
        return $this->role === self::ROLE_TESTEUR_JUNIOR;
    }

    // Méthode pour obtenir tous les rôles disponibles
    public static function getAllRoles(): array
    {
        return [
            self::ROLE_ADMIN => 'Administrateur',
            self::ROLE_MANAGER => 'Manager',
            self::ROLE_TESTEUR_JUNIOR => 'Testeur Junior',
        ];
    }

    // Méthode pour obtenir le nom du rôle
    public function getRoleName(): string
    {
        return self::getAllRoles()[$this->role] ?? 'Inconnu';
    }

    // Relations existantes
    public function projects()
    {
        return $this->belongsToMany(Project::class, 'project_user');
    }

    public function assignedProjects()
    {
        return $this->belongsToMany(Project::class, 'project_user')->withPivot('role', 'joined_at', 'invited_by');
    }

    public function ownedProjects()
    {
        return $this->hasMany(Project::class, 'created_by');
    }

    public function executedTests()
    {
        return $this->hasMany(TestExecution::class, 'executed_by');
    }

    // Nouvelles relations pour les campagnes et bugs
    public function createdCampaigns()
    {
        return $this->hasMany(TestCampaign::class, 'created_by');
    }

    public function assignedCampaigns()
    {
        return $this->belongsToMany(TestCampaign::class, 'campaign_testers')
            ->withPivot('assigned_at', 'assigned_by')
            ->withTimestamps();
    }

    public function reportedBugs()
    {
        return $this->hasMany(Bug::class, 'reported_by');
    }

    public function assignedBugs()
    {
        return $this->hasMany(Bug::class, 'assigned_to');
    }

    public function resolvedBugs()
    {
        return $this->hasMany(Bug::class, 'resolved_by');
    }

    public function createdScenarios()
    {
        return $this->hasMany(TestScenario::class, 'created_by');
    }

    public function validatedScenarios()
    {
        return $this->hasMany(TestScenario::class, 'validated_by');
    }

    public function createdTestCases()
    {
        return $this->hasMany(TestCase::class, 'created_by');
    }

    // Accesseurs pour les statistiques
    public function getExecutionStatsAttribute()
    {
        return [
            'total' => $this->executedTests()->count(),
            'passed' => $this->executedTests()->where('status', 'passed')->count(),
            'failed' => $this->executedTests()->where('status', 'failed')->count(),
            'blocked' => $this->executedTests()->where('status', 'blocked')->count(),
            'skipped' => $this->executedTests()->where('status', 'skipped')->count(),
        ];
    }

    public function getBugStatsAttribute()
    {
        return [
            'reported' => $this->reportedBugs()->count(),
            'assigned' => $this->assignedBugs()->count(),
            'resolved' => $this->resolvedBugs()->count(),
            'open_assigned' => $this->assignedBugs()->where('status', Bug::STATUS_OPEN)->count(),
            'critical_assigned' => $this->assignedBugs()->where('severity', Bug::SEVERITY_CRITICAL)->count(),
        ];
    }

    public function getCampaignStatsAttribute()
    {
        $stats = [
            'created' => $this->createdCampaigns()->count(),
            'assigned' => $this->assignedCampaigns()->count(),
        ];

        if ($this->isManager()) {
            $stats['active'] = $this->createdCampaigns()->active()->count();
            $stats['completed'] = $this->createdCampaigns()->completed()->count();
        }

        return $stats;
    }

    public function getScenarioStatsAttribute()
    {
        return [
            'created' => $this->createdScenarios()->count(),
            'validated' => $this->validatedScenarios()->count(),
            'pending_validation' => $this->createdScenarios()->pending()->count(),
        ];
    }

    // Méthodes utilitaires
    public function getSuccessRateAttribute(): float
    {
        $stats = $this->execution_stats;
        return $stats['total'] > 0 ? round(($stats['passed'] / $stats['total']) * 100, 2) : 0;
    }

    public function getActiveBugsCount(): int
    {
        return $this->assignedBugs()->active()->count();
    }

    public function getCriticalBugsCount(): int
    {
        return $this->assignedBugs()->critical()->count();
    }

    public function hasPermissionOn(Project $project): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        if ($this->isManager()) {
            return $project->created_by === $this->id;
        }

        if ($this->isTesteurJunior()) {
            return $project->testers()->where('user_id', $this->id)->exists();
        }

        return false;
    }

    public function canManageProject(Project $project): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        if ($this->isManager()) {
            return $project->created_by === $this->id;
        }

        return false;
    }

    public function canExecuteTestsIn(Project $project): bool
    {
        if ($this->isAdmin() || $this->isManager()) {
            return $this->hasPermissionOn($project);
        }

        if ($this->isTesteurJunior()) {
            return $project->testers()->where('user_id', $this->id)->exists();
        }

        return false;
    }

    // Scopes utiles
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeManagers($query)
    {
        return $query->where('role', self::ROLE_MANAGER);
    }

    public function scopeTesters($query)
    {
        return $query->where('role', self::ROLE_TESTEUR_JUNIOR);
    }

    public function scopeAdmins($query)
    {
        return $query->where('role', self::ROLE_ADMIN);
    }
    /**
     * Assignations de cas de test pour ce testeur
     */
    public function testCaseAssignments()
    {
        return $this->hasMany(TestCaseAssignment::class, 'user_id');
    }

    /**
     * Cas de test assignés à ce testeur dans une campagne donnée
     */
    public function assignedTestCasesInCampaign($campaignId)
    {
        return $this->testCaseAssignments()
            ->where('campaign_id', $campaignId)
            ->with('testCase')
            ->get()
            ->pluck('testCase');
    }

    /**
     * Campagnes où ce testeur a des assignations
     */
    public function campaignsWithAssignments()
    {
        return $this->belongsToMany(TestCampaign::class, 'campaign_test_case_assignments', 'user_id', 'campaign_id')
            ->distinct();
    }
}
