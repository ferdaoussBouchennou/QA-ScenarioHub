<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestCampaign extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'description',
        'status',
        'project_id',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function testCases()
    {
        return $this->belongsToMany(TestCase::class, 'campaign_test_cases')
            ->withPivot('execution_status', 'executed_by', 'executed_at', 'notes');
    }
    public function executions()
{
    return $this->hasMany(TestExecution::class);
}

public function getExecutionStats()
{
    $total = $this->testCases()->count();
    $executed = $this->testCases()->whereNotNull('campaign_test_cases.execution_status')->count();
    $passed = $this->testCases()->where('campaign_test_cases.execution_status', 'passed')->count();
    $failed = $this->testCases()->where('campaign_test_cases.execution_status', 'failed')->count();
    $blocked = $this->testCases()->where('campaign_test_cases.execution_status', 'blocked')->count();
    $skipped = $this->testCases()->where('campaign_test_cases.execution_status', 'skipped')->count();

    return [
        'total' => $total,
        'executed' => $executed,
        'pending' => $total - $executed,
        'passed' => $passed,
        'failed' => $failed,
        'blocked' => $blocked,
        'skipped' => $skipped,
        'success_rate' => $executed > 0 ? round(($passed / $executed) * 100, 2) : 0,
        'progress' => $total > 0 ? round(($executed / $total) * 100, 2) : 0,
    ];
}
}
