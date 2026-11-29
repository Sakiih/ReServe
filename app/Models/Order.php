<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Enums\SalesModel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_code',
        'customer_id',
        'merchant_profile_id',
        'sales_model_snapshot',
        'merchant_name_snapshot',
        'merchant_address_snapshot',
        'pickup_window_snapshot',
        'total_amount',
        'status',
        'payment_method',
        'payment_reference',
        'paid_at',
        'pickup_code',
        'picked_up_at',
        'completed_at',
        'cancelled_at',
        'cancellation_reason',
        'notes',
        'is_demo',
    ];

    protected function casts(): array
    {
        return [
            'sales_model_snapshot' => SalesModel::class,
            'status' => OrderStatus::class,
            'total_amount' => 'integer',
            'paid_at' => 'datetime',
            'picked_up_at' => 'datetime',
            'completed_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'is_demo' => 'boolean',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function merchantProfile(): BelongsTo
    {
        return $this->belongsTo(MerchantProfile::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
