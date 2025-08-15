<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class TestStepExecution extends Model
{
    use HasFactory;

    // Status constants (mêmes que TestExecution)
    const STATUS_PASSED = 'passed';
    const STATUS_FAILED = 'failed';
    const STATUS_BLOCKED = 'blocked';
    const STATUS_SKIPPED = 'skipped';

    protected $fillable = [
        'test_execution_id',
        'step_number',
        'status',
        'actual_result',
        'notes',
        'execution_time',
        'issues',
        'attachments',
    ];

    protected $casts = [
        'execution_time' => 'integer',
        'attachments' => 'array', // CRUCIAL : Cast JSON en array
    ];

    /**
     * Relations
     */
    public function testExecution(): BelongsTo
    {
        return $this->belongsTo(TestExecution::class);
    }

    /**
     * Relation vers l'étape de test correspondante
     */
    public function testStep(): BelongsTo
    {
        return $this->belongsTo(TestStep::class, 'step_number', 'step_number')
                    ->where('test_case_id', function($query) {
                        $query->select('test_case_id')
                              ->from('test_executions')
                              ->where('id', $this->test_execution_id);
                    });
    }

    /**
     * Accessors
     */
    public function getStatusNameAttribute(): string
    {
        return match($this->status) {
            self::STATUS_PASSED => 'Réussi',
            self::STATUS_FAILED => 'Échoué',
            self::STATUS_BLOCKED => 'Bloqué',
            self::STATUS_SKIPPED => 'Ignoré',
            default => 'Inconnu'
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            self::STATUS_PASSED => 'success',
            self::STATUS_FAILED => 'danger',
            self::STATUS_BLOCKED => 'warning',
            self::STATUS_SKIPPED => 'secondary',
            default => 'dark'
        };
    }
    public function setAttachmentsAttribute($value)
{
    $this->attributes['attachments'] = json_encode($value);
}

    public function getExecutionTimeFormattedAttribute(): string
    {
        if (!$this->execution_time) {
            return 'N/A';
        }

        if ($this->execution_time < 60) {
            return $this->execution_time . 's';
        }

        $minutes = floor($this->execution_time / 60);
        $seconds = $this->execution_time % 60;

        return $minutes . 'm ' . $seconds . 's';
    }

    /**
     * Accessors pour les attachments - AJOUTS CRUCIAUX
     */
    public function hasAttachments(): bool
    {
        return !empty($this->attachments) && is_array($this->attachments) && count($this->attachments) > 0;
    }

    public function getAttachmentsCountAttribute(): int
    {
        return $this->hasAttachments() ? count($this->attachments) : 0;
    }

    public function getAttachmentUrlsAttribute(): array
    {
        if (!$this->hasAttachments()) {
            return [];
        }

        return collect($this->attachments)->map(function ($attachment) {
            // Vérifier si c'est déjà une URL complète
            if (filter_var($attachment, FILTER_VALIDATE_URL)) {
                return $attachment;
            }
            
            // Sinon, générer l'URL depuis le storage
            return Storage::url($attachment);
        })->filter()->toArray(); // Filter pour supprimer les null/false
    }

    public function getFormattedAttachmentsAttribute(): array
    {
        if (!$this->hasAttachments()) {
            return [];
        }

        return collect($this->attachments)->map(function ($attachment, $index) {
            $path = is_string($attachment) ? $attachment : null;
            
            if (!$path) {
                return null;
            }

            return [
                'name' => basename($path),
                'path' => $path,
                'url' => filter_var($path, FILTER_VALIDATE_URL) ? $path : Storage::url($path),
                'size' => Storage::exists($path) ? Storage::size($path) : 0,
                'type' => pathinfo($path, PATHINFO_EXTENSION),
                'index' => $index + 1,
            ];
        })->filter()->values()->toArray();
    }

    /**
     * Scopes
     */
    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByExecution($query, int $executionId)
    {
        return $query->where('test_execution_id', $executionId);
    }

    public function scopeWithAttachments($query)
    {
        return $query->whereNotNull('attachments')
                    ->where('attachments', '!=', '[]')
                    ->where('attachments', '!=', 'null');
    }

    /**
     * Méthodes utilitaires
     */
    public function isSuccessful(): bool
    {
        return $this->status === self::STATUS_PASSED;
    }

    public function isFailed(): bool
    {
        return $this->status === self::STATUS_FAILED;
    }

    public function isBlocked(): bool
    {
        return $this->status === self::STATUS_BLOCKED;
    }

    public function isSkipped(): bool
    {
        return $this->status === self::STATUS_SKIPPED;
    }

    /**
     * Obtenir l'étape de test correspondante depuis le cas de test
     */
    public function getTestStep()
    {
        return $this->testExecution->testCase->steps()
                    ->where('step_number', $this->step_number)
                    ->first();
    }

    /**
     * Ajouter un attachment
     */
    public function addAttachment(string $filePath): void
    {
        $attachments = $this->attachments ?? [];
        $attachments[] = $filePath;
        $this->update(['attachments' => $attachments]);
    }

    /**
     * Supprimer un attachment
     */
    public function removeAttachment(string $filePath): void
    {
        $attachments = $this->attachments ?? [];
        $attachments = array_filter($attachments, fn($attachment) => $attachment !== $filePath);
        $this->update(['attachments' => array_values($attachments)]);
    }
}