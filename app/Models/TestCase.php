<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestCase extends Model
{
   use HasFactory;

   protected $fillable = [
      'title',
      'description',
      'preconditions',
      'expected_result',
      'test_scenario_id',
      'module_id',
      'created_by'
   ];

   public function scenario()
   {
      return $this->belongsTo(TestScenario::class, 'test_scenario_id');
   }

   public function module()
   {
      return $this->belongsTo(Module::class);
   }

   public function creator()
   {
      return $this->belongsTo(User::class, 'created_by');
   }

   public function steps()
   {
      return $this->hasMany(TestStep::class)->orderBy('step_number');
   }

   public function campaigns()
   {
      return $this->belongsToMany(TestCampaign::class, 'campaign_test_cases')
         ->withPivot('status', 'executed_by', 'executed_at', 'notes');
   }
   public function executions()
{
    return $this->hasMany(TestExecution::class)->orderBy('executed_at', 'desc');
}

public function latestExecution()
{
    return $this->hasOne(TestExecution::class)->latestOfMany('executed_at');
}
}
