<?php

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Document extends Model
{
    use HasFactory, BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'documentable_id',
        'documentable_type',
        'compliance_item_id',
        'name',
        'file_path',
        'category',
        'tags',
        'ai_processing_status',
        'ai_metadata',
        'expiry_date',
        'status',
    ];

    protected static function booted(): void
    {
        static::created(function (Document $document) {
            \App\Jobs\ProcessDocumentAI::dispatch($document);
        });
    }

    protected $casts = [
        'expiry_date' => 'date',
        'tags' => 'array',
        'ai_metadata' => 'array',
    ];

    public function documentable(): MorphTo
    {
        return $this->morphTo();
    }

    public function complianceItem(): BelongsTo
    {
        return $this->belongsTo(ComplianceItem::class);
    }
}
