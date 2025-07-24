<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestStep extends Model
{
    use HasFactory;

    protected $fillable = [
        'step_number',
        'action',
        'expected_result',
        'test_case_id'
    ];

    public function testCase()
    {
        return $this->belongsTo(TestCase::class);
    }
}
