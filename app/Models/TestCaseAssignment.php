<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestCaseAssignment extends Model
{
    use HasFactory;
    protected $table = 'campaign_test_case_assignments';

    protected $fillable = [
        'campaign_id',
        'test_case_id', 
        'user_id',
        'assigned_at',
        'assigned_by'
    ];

    protected $casts = [
        'assigned_at' => 'datetime',
    ];

    // Relations
    public function campaign()
    {
        return $this->belongsTo(TestCampaign::class, 'campaign_id');
    }

    public function testCase()
    {
        return $this->belongsTo(TestCase::class, 'test_case_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    // Scopes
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
}
