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
   /**
    * Assignations de ce cas de test dans les campagnes
    */
   public function assignments()
   {
      return $this->hasMany(TestCaseAssignment::class, 'test_case_id');
   }

   /**
    * Testeurs assignés à ce cas de test dans une campagne donnée
    */
   public function assignedTestersInCampaign($campaignId)
   {
      return $this->assignments()
         ->where('campaign_id', $campaignId)
         ->with('user')
         ->get()
         ->pluck('user');
   }

   /**
    * Vérifier si ce cas de test est assigné à un testeur dans une campagne
    */
   public function isAssignedToTesterInCampaign($userId, $campaignId): bool
   {
      return $this->assignments()
         ->where('user_id', $userId)
         ->where('campaign_id', $campaignId)
         ->exists();
   }
}
