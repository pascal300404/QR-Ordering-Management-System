<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Menu;
use App\Models\MenuIngredient;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PricingTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test the HPP and Recommended Selling Price formulas.
     */
    public function test_hpp_and_recommended_pricing_formulas(): void
    {
        // 1. Create a category
        $category = Category::create([
            'name' => 'Coffee',
            'slug' => 'coffee',
        ]);

        // 2. Create ingredients with cost values
        $kopi = Ingredient::create(['name' => 'Kopi', 'unit' => 'gram', 'cost_per_unit' => 111.1111]); // 18g = Rp2000
        $susu = Ingredient::create(['name' => 'Susu', 'unit' => 'ml', 'cost_per_unit' => 20.0000]);    // 150ml = Rp3000
        $gula = Ingredient::create(['name' => 'Gula', 'unit' => 'gram', 'cost_per_unit' => 50.0000]);   // 20g = Rp1000
        $es = Ingredient::create(['name' => 'Es', 'unit' => 'gram', 'cost_per_unit' => 5.0000]);        // 100g = Rp500
        $cup = Ingredient::create(['name' => 'Cup', 'unit' => 'pcs', 'cost_per_unit' => 1000.0000]);    // 1pcs = Rp1000

        // 3. Create menu item
        $menu = Menu::create([
            'category_id' => $category->id,
            'name' => 'Kopi Susu Test',
            'description' => 'Test Kopi Susu HPP',
            'price' => 15000.00,
            'status' => 'available',
            'stock' => 10,
        ]);

        // 4. Create recipe compositions (MenuIngredients)
        MenuIngredient::create(['menu_id' => $menu->id, 'ingredient_id' => $kopi->id, 'quantity' => 18.00]);
        MenuIngredient::create(['menu_id' => $menu->id, 'ingredient_id' => $susu->id, 'quantity' => 150.00]);
        MenuIngredient::create(['menu_id' => $menu->id, 'ingredient_id' => $gula->id, 'quantity' => 20.00]);
        MenuIngredient::create(['menu_id' => $menu->id, 'ingredient_id' => $es->id, 'quantity' => 100.00]);
        MenuIngredient::create(['menu_id' => $menu->id, 'ingredient_id' => $cup->id, 'quantity' => 1.00]);

        // 5. Verify dynamic HPP calculation
        // Total HPP should be 18*111.1111 + 150*20 + 20*50 + 100*5 + 1*1000 = ~Rp7,500.00
        $menu->refresh();
        $this->assertEquals(7500.00, round($menu->hpp));

        // 6. Verify recommended selling price at 50% target margin
        // Formula: HPP / (1 - Margin) = 7500 / 0.5 = Rp15,000.00
        $recommended = $menu->getRecommendedPrice(0.50);
        $this->assertEquals(15000.00, round($recommended));

        // 7. Verify price change warning margin logic
        // Current price is 15,000, HPP is 7500 => Margin is (15000-7500)/15000 = 50%
        $this->assertEquals(0.50, round($menu->current_margin, 2));

        // 8. Simulate ingredient cost increase (Susu goes up to Rp33.3333 per ml, making 150ml = Rp5000)
        $susu->update(['cost_per_unit' => 33.3333]);
        
        // HPP should now be 2000 + 5000 + 1000 + 500 + 1000 = Rp9,500
        $menu->refresh();
        $this->assertEquals(9500.00, round($menu->hpp));

        // New recommended price: 9500 / 0.5 = Rp19,000
        $newRecommended = $menu->getRecommendedPrice(0.50);
        $this->assertEquals(19000.00, round($newRecommended));
    }
}
