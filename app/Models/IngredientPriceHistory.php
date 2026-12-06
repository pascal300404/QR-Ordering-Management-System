<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IngredientPriceHistory extends Model
{
    protected $fillable = [
        'ingredient_id',
        'old_cost_per_unit',
        'new_cost_per_unit',
    ];

    /**
     * Get the ingredient associated with this price history.
     */
    public function ingredient(): BelongsTo
    {
        return $this->belongsTo(Ingredient::class);
    }
}
