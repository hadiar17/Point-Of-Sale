<?php
// app/Models/Table.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Table extends Model
{
    protected $fillable = [
        'name', 'capacity', 'status', 'location', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function activeOrder()
    {
        return $this->hasOne(Order::class)
            ->whereNotIn('status', ['paid', 'cancelled'])
            ->latest();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}