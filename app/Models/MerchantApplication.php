<?php

namespace App\Models;

use App\Enums\MerchantApplicationStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class MerchantApplication extends Model
{
    protected $fillable = [
        'user_id',
        'business_name',
        'business_category',
        'owner_name',
        'phone',
        'address',
        'district',
        'operational_hours',
        'supporting_notes',
        'supporting_document_path',
        'status',
        'survey_scheduled_at',
        'survey_notes',
        'review_notes',
        'reviewed_by',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => MerchantApplicationStatus::class,
            'survey_scheduled_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function merchantProfile(): HasOne
    {
        return $this->hasOne(MerchantProfile::class);
    }
}
