<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Menu extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'photo',
        'status',
        'stock',
    ];

    /**
     * Get the category that owns the menu.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the menu ingredients (pivot details).
     */
    public function menuIngredients(): HasMany
    {
        return $this->hasMany(MenuIngredient::class);
    }

    /**
     * Get the raw ingredients used in this menu.
     */
    public function ingredients(): BelongsToMany
    {
        return $this->belongsToMany(Ingredient::class, 'menu_ingredients')
                    ->withPivot('quantity')
                    ->withTimestamps();
    }

    /**
     * Get the price history log for this menu.
     */
    public function priceHistories(): HasMany
    {
        return $this->hasMany(PriceHistory::class);
    }

    /**
     * Calculate HPP (Harga Pokok Produksi / Cost of Goods Sold) dynamically.
     * Sum of (ingredient price * quantity used).
     */
    public function getHppAttribute()
    {
        return $this->menuIngredients->reduce(function ($carry, $menuIngredient) {
            $cost = $menuIngredient->ingredient ? $menuIngredient->ingredient->cost_per_unit : 0;
            return $carry + ($menuIngredient->quantity * $cost);
        }, 0);
    }

    /**
     * Get the recommended selling price for a target profit margin (e.g. 0.50 for 50%).
     * Formula: Recommended Price = HPP / (1 - Margin)
     */
    public function getRecommendedPrice($margin = 0.50): float
    {
        $hpp = $this->hpp;
        if ($margin >= 1.0 || $margin < 0) {
            return $hpp;
        }
        return $hpp / (1.0 - $margin);
    }

    /**
     * Calculate current profit margin.
     * Formula: Margin = (Price - HPP) / Price
     */
    public function getCurrentMarginAttribute(): float
    {
        if ($this->price <= 0) {
            return 0;
        }
        return ($this->price - $this->hpp) / $this->price;
    }
}
