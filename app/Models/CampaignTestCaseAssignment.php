<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CampaignTestCaseAssignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'campaign_id',
        'test_case_id',
        'user_id',
        'assigned_at',
        'assigned_by',
        'notes'
    ];

    protected $casts = [
        'assigned_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relations
    public function campaign(): BelongsTo
    {
        return $this->belongsTo(TestCampaign::class);
    }

    public function testCase(): BelongsTo
    {
        return $this->belongsTo(TestCase::class);
    }

    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    // Scopes utiles
    public function scopeForCampaign($query, $campaignId)
    {
        return $query->where('campaign_id', $campaignId);
    }

    public function scopeForTestCase($query, $testCaseId)
    {
        return $query->where('test_case_id', $testCaseId);
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeAssignedBy($query, $userId)
    {
        return $query->where('assigned_by', $userId);
    }

    // Méthodes utilitaires
    public function getAssignmentInfo(): array
    {
        return [
            'campaign_name' => $this->campaign->name,
            'test_case_title' => $this->testCase->title,
            'assigned_user_name' => $this->assignedUser->name,
            'assigned_by_name' => $this->assignedBy?->name,
            'assigned_at' => $this->assigned_at,
            'scenario_title' => $this->testCase->scenario->title,
            'project_name' => $this->testCase->scenario->project->name,
        ];
    }

    public function isOverdue(): bool
    {
        if (!$this->campaign->end_date) {
            return false;
        }

        return now() > $this->campaign->end_date && 
               !$this->testCase->hasBeenExecutedInCampaign($this->campaign);
    }

    // Méthode statique pour créer une assignation avec vérifications
    public static function createAssignment(
        TestCampaign $campaign, 
        TestCase $testCase, 
        User $tester, 
        User $assignedBy = null,
        string $notes = null
    ): ?self {
        // Vérifications préalables
        if (!$campaign->testCases()->where('test_cases.id', $testCase->id)->exists()) {
            throw new \InvalidArgumentException('Le cas de test ne fait pas partie de cette campagne');
        }

        if (!$campaign->project->testers()->where('user_id', $tester->id)->exists()) {
            throw new \InvalidArgumentException('Le testeur ne fait pas partie de l\'équipe du projet');
        }

        // Vérifier si l'assignation existe déjà
        $existing = self::where([
            'campaign_id' => $campaign->id,
            'test_case_id' => $testCase->id,
            'user_id' => $tester->id,
        ])->first();

        if ($existing) {
            return $existing; // Retourner l'assignation existante
        }

        // Créer la nouvelle assignation
        return self::create([
            'campaign_id' => $campaign->id,
            'test_case_id' => $testCase->id,
            'user_id' => $tester->id,
            'assigned_at' => now(),
            'assigned_by' => $assignedBy ? $assignedBy->id : auth()->id(),
            'notes' => $notes,
        ]);
    }

    // Méthode statique pour supprimer une assignation
    public static function removeAssignment(
        TestCampaign $campaign, 
        TestCase $testCase, 
        User $tester
    ): bool {
        return self::where([
            'campaign_id' => $campaign->id,
            'test_case_id' => $testCase->id,
            'user_id' => $tester->id,
        ])->delete() > 0;
    }

    // Méthode pour obtenir toutes les assignations d'une campagne groupées
    public static function getCampaignAssignmentsGrouped(TestCampaign $campaign): \Illuminate\Support\Collection
    {
        return self::with(['testCase.scenario', 'assignedUser'])
            ->where('campaign_id', $campaign->id)
            ->get()
            ->groupBy('test_case_id')
            ->map(function ($assignments) {
                $testCase = $assignments->first()->testCase;
                return [
                    'test_case' => $testCase,
                    'scenario' => $testCase->scenario,
                    'assigned_users' => $assignments->map(function ($assignment) {
                        return [
                            'user' => $assignment->assignedUser,
                            'assigned_at' => $assignment->assigned_at,
                            'assigned_by' => $assignment->assignedBy,
                            'notes' => $assignment->notes,
                        ];
                    }),
                ];
            });
    }

    // Méthode pour obtenir les assignations d'un testeur
    public static function getUserAssignmentsForCampaign(User $user, TestCampaign $campaign): \Illuminate\Support\Collection
    {
        return self::with(['testCase.scenario', 'testCase.module'])
            ->where('campaign_id', $campaign->id)
            ->where('user_id', $user->id)
            ->get();
    }
}