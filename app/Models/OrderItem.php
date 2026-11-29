<?php

namespace App\Models;

use App\Enums\SalesModel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'listing_id',
        'title_snapshot',
        'description_snapshot',
        'sales_model_snapshot',
        'allergy_info_snapshot',
        'consume_before_snapshot',
        'unit_price_snapshot',
        'quantity',
        'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'sales_model_snapshot' => SalesModel::class,
            'unit_price_snapshot' => 'integer',
            'quantity' => 'integer',
            'subtotal' => 'integer',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class);
    }
}
