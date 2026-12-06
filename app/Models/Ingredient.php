<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ingredient extends Model
{
    protected $fillable = [
        'name',
        'unit',
        'cost_per_unit',
        'stock',
    ];

    /**
     * Get the menu mappings that use this ingredient.
     */
    public function menuIngredients(): HasMany
    {
        return $this->hasMany(MenuIngredient::class);
    }

    /**
     * Get the historical price logs of this ingredient.
     */
    public function priceHistories(): HasMany
    {
        return $this->hasMany(IngredientPriceHistory::class);
    }
}
