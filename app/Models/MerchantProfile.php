<?php

namespace App\Models;

use App\Enums\SalesModel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MerchantProfile extends Model
{
    protected $fillable = [
        'user_id',
        'merchant_application_id',
        'business_name',
        'business_category',
        'phone',
        'address',
        'district',
        'operational_hours',
        'description',
        'is_verified',
        'is_open',
        'active_sales_model',
        'pending_sales_model',
        'pending_model_effective_date',
    ];

    protected function casts(): array
    {
        return [
            'is_verified' => 'boolean',
            'is_open' => 'boolean',
            'active_sales_model' => SalesModel::class,
            'pending_sales_model' => SalesModel::class,
            'pending_model_effective_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(MerchantApplication::class, 'merchant_application_id');
    }

    public function listings(): HasMany
    {
        return $this->hasMany(Listing::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
