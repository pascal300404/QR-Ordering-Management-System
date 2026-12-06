<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Table extends Model
{
    protected $fillable = [
        'table_number',
        'status',
        'qr_token',
    ];

    /**
     * Get the orders placed at this table.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Get the customer URL for self-ordering at this table.
     */
    public function getQrUrlAttribute(): string
    {
        return url('/menu/meja/' . $this->id . '?token=' . $this->qr_token);
    }

    /**
     * Check if the table has active (uncompleted and uncancelled) orders.
     */
    public function getIsOccupiedAttribute(): bool
    {
        return $this->orders()
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->exists();
    }

    /**
     * Get the current active order for this table.
     */
    public function getActiveOrderAttribute()
    {
        return $this->orders
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->first();
    }
}
