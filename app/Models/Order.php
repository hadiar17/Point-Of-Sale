<?php
// app/Models/Order.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'table_id', 'user_id', 'customer_id',
        'type', 'status', 'notes',
        'subtotal', 'tax_amount', 'discount_amount', 'service_charge',
        'total_amount', 'payment_method', 'paid_amount', 'change_amount', 'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'subtotal'         => 'decimal:2',
            'tax_amount'       => 'decimal:2',
            'discount_amount'  => 'decimal:2',
            'service_charge'   => 'decimal:2',
            'total_amount'     => 'decimal:2',
            'paid_amount'      => 'decimal:2',
            'change_amount'    => 'decimal:2',
            'paid_at'          => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function ($order) {
            $order->order_number = static::generateOrderNumber();
        });
    }

    public static function generateOrderNumber(): string
    {
        $prefix = 'ORD-' . date('Ymd') . '-';
        $last = static::where('order_number', 'like', $prefix . '%')
            ->orderByDesc('order_number')->first();
        $number = $last ? (int) substr($last->order_number, -4) + 1 : 1;
        return $prefix . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    public function table(): BelongsTo    { return $this->belongsTo(Table::class); }
    public function user(): BelongsTo     { return $this->belongsTo(User::class); }
    public function items(): HasMany      { return $this->hasMany(OrderItem::class); }
    public function payment(): HasOne     { return $this->hasOne(Payment::class); }

    public function recalculate(): void
    {
        $tax  = (float) Setting::getValue('tax_percentage', 11) / 100;
        $svc  = (float) Setting::getValue('service_charge', 5) / 100;
        $sub  = $this->items->sum('subtotal');

        $this->subtotal       = $sub;
        $this->tax_amount     = $sub * $tax;
        $this->service_charge = $sub * $svc;
        $this->total_amount   = $sub + $this->tax_amount + $this->service_charge - $this->discount_amount;
        $this->save();
    }
}