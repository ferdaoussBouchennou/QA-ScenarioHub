<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'created_by',
        'status',
        'version',
        'start_date',
        'end_date',
    ];
    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by'); //ce modèle appartient à un utilisateur
    }

    public function testers()
    {
        return $this->belongsToMany(User::class, 'project_user')->withPivot('role', 'joined_at', 'invited_by')
            ->withTimestamps();
    }

    public function testScenarios()
    {
        return $this->hasMany(TestScenario::class);
    }

    public function campaigns()
    {
        return $this->hasMany(TestCampaign::class);
    }

    public function modules()
    {
        return $this->hasMany(Module::class);
    }

    public function testCases()
    {
        return $this->hasManyThrough(
            TestCase::class,
            TestScenario::class,
            'project_id', // Clé étrangère sur test_scenarios
            'test_scenario_id', // Clé étrangère sur test_cases
            'id', // Clé locale sur projects
            'id' // Clé locale sur test_scenarios
        );
    }
    
}
