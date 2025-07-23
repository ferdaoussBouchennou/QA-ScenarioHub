<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function testers()
    {
        return $this->belongsToMany(User::class, 'project_user')
            ->withPivot('role', 'joined_at', 'invited_by')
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

    // Si tu as une table `modules`
    public function modules()
    {
        return $this->hasMany(Module::class); // ou belongsToMany selon ta DB
    }
}
