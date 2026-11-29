<?php

namespace App\Models;

use App\Enums\SalesModel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Listing extends Model
{
    protected $fillable = [
        'merchant_profile_id',
        'food_category_id',
        'sales_model',
        'title',
        'description',
        'price',
        'stock',
        'pickup_start',
        'pickup_end',
        'allergy_info',
        'consume_before',
        'image_path',
        'is_active',
        'is_demo',
    ];

    protected function casts(): array
    {
        return [
            'sales_model' => SalesModel::class,
            'price' => 'integer',
            'stock' => 'integer',
            'is_active' => 'boolean',
            'is_demo' => 'boolean',
        ];
    }

    public function merchantProfile(): BelongsTo
    {
        return $this->belongsTo(MerchantProfile::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(FoodCategory::class, 'food_category_id');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function imageUrl(): string
    {
        if ($this->image_path) {
            if (str_starts_with($this->image_path, '/images/')) {
                return $this->image_path;
            }

            return '/storage/'.ltrim($this->image_path, '/');
        }

        return $this->sales_model === SalesModel::SurpriseBag
            ? '/images/food/pastry-surprise-bag.webp'
            : '/images/food/sandwich-salad-meal.webp';
    }

    public function pickupWindow(): string
    {
        return "{$this->pickup_start} - {$this->pickup_end} WIB";
    }
}
