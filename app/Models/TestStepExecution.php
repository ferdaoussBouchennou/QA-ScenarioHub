<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestStepExecution extends Model
{
    use HasFactory;
    protected $fillable = [
        'test_execution_id',
        'step_number',
        'status',
        'actual_result',
        'notes',
    ];

    public function execution()
    {
        return $this->belongsTo(TestExecution::class, 'test_execution_id');
    }

    public function getStatusName(): string
    {
        return TestExecution::getStatuses()[$this->status] ?? 'Inconnu';
    }

    public function getStatusClass(): string
    {
        return match($this->status) {
            TestExecution::STATUS_PASSED => 'success',
            TestExecution::STATUS_FAILED => 'danger',
            TestExecution::STATUS_BLOCKED => 'warning',
            TestExecution::STATUS_SKIPPED => 'secondary',
            default => 'secondary'
        };
    }
}
