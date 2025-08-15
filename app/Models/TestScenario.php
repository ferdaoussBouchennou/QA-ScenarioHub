<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestScenario extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'description',
        'project_id',
        'module_id',
        'created_by',
        'validation_status',
        'validated_by',
        'validated_at',
        'rejection_reason'
    ];

    protected $casts = [
        'validated_at' => 'datetime',
    ];

    // Constantes pour les statuts de validation
    const VALIDATION_PENDING = 'pending';
    const VALIDATION_VALIDATED = 'validated';
    const VALIDATION_REJECTED = 'rejected';

    public static function getValidationStatuses(): array
    {
        return [
            self::VALIDATION_PENDING => 'En attente',
            self::VALIDATION_VALIDATED => 'Validé',
            self::VALIDATION_REJECTED => 'Rejeté',
        ];
    }

    public function getValidationStatusName(): string
    {
        return self::getValidationStatuses()[$this->validation_status] ?? 'Inconnu';
    }

    public function getValidationStatusClass(): string
    {
        return match ($this->validation_status) {
            self::VALIDATION_PENDING => 'warning',
            self::VALIDATION_VALIDATED => 'success',
            self::VALIDATION_REJECTED => 'danger',
            default => 'secondary'
        };
    }

    public function isPending(): bool
    {
        return $this->validation_status === self::VALIDATION_PENDING;
    }

    public function isValidated(): bool
    {
        return $this->validation_status === self::VALIDATION_VALIDATED;
    }

    public function isRejected(): bool
    {
        return $this->validation_status === self::VALIDATION_REJECTED;
    }

    // Relations
    public function module()
    {
        return $this->belongsTo(Module::class);
    }
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function testCases()
    {
        return $this->hasMany(TestCase::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function validator()
    {
        return $this->belongsTo(User::class, 'validated_by');
    }
    
    
    // Scopes utiles pour l'admin
    public function scopePending($query)
    {
        return $query->where('validation_status', self::VALIDATION_PENDING);
    }

    public function scopeValidated($query)
    {
        return $query->where('validation_status', self::VALIDATION_VALIDATED);
    }

    public function scopeRejected($query)
    {
        return $query->where('validation_status', self::VALIDATION_REJECTED);
    }

    public function scopeNeedsAttention($query)
    {
        return $query->whereIn('validation_status', [self::VALIDATION_PENDING, self::VALIDATION_REJECTED]);
    }
}
