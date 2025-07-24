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
}
