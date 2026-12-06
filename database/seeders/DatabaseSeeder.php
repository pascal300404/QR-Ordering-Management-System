<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Table;
use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Menu;
use App\Models\MenuIngredient;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Users
        $admin = User::create([
            'name' => 'Admin Kasir Pascal',
            'username' => 'admin_pascal',
            'email' => 'admin@7celcius.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        $manager = User::create([
            'name' => 'Manager Pascal',
            'username' => 'manager_pascal',
            'email' => 'manager@7celcius.com',
            'password' => Hash::make('manager123'),
            'role' => 'manager',
            'status' => 'active',
        ]);

        // 2. Seed Tables
        for ($i = 1; $i <= 10; $i++) {
            $num = str_pad($i, 2, '0', STR_PAD_LEFT);
            Table::create([
                'table_number' => $num,
                'status' => 'active',
                'qr_token' => 'TABLE-' . $num . '-' . Str::upper(Str::random(6)),
            ]);
        }

        // 3. Seed Categories
        $catCoffee = Category::create(['name' => 'Coffee', 'slug' => 'coffee']);
        $catNonCoffee = Category::create(['name' => 'Non Coffee', 'slug' => 'non-coffee']);
        $catTea = Category::create(['name' => 'Tea', 'slug' => 'tea']);
        $catMakanan = Category::create(['name' => 'Makanan', 'slug' => 'makanan']);
        $catSnack = Category::create(['name' => 'Snack', 'slug' => 'snack']);
        $catDessert = Category::create(['name' => 'Dessert', 'slug' => 'dessert']);

        // 4. Seed Ingredients
        $ingKopi = Ingredient::create(['name' => 'Kopi Espresso Blend', 'unit' => 'pack', 'cost_per_unit' => 150000.00, 'stock' => 15]); 
        $ingSusu = Ingredient::create(['name' => 'Susu UHT Fresh', 'unit' => 'kotak', 'cost_per_unit' => 18000.00, 'stock' => 10]); 
        $ingGula = Ingredient::create(['name' => 'Gula Cair Aren', 'unit' => 'botol', 'cost_per_unit' => 25000.00, 'stock' => 8]); 
        $ingEs = Ingredient::create(['name' => 'Es Batu Kristal', 'unit' => 'karung', 'cost_per_unit' => 15000.00, 'stock' => 5]); 
        $ingCup = Ingredient::create(['name' => 'Cup Plastik + Sedotan', 'unit' => 'pack', 'cost_per_unit' => 50000.00, 'stock' => 20]); 
        $ingMatcha = Ingredient::create(['name' => 'Matcha Powder Premium', 'unit' => 'pack', 'cost_per_unit' => 120000.00, 'stock' => 12]); 
        $ingCoklat = Ingredient::create(['name' => 'Cokelat Powder Premium', 'unit' => 'pack', 'cost_per_unit' => 100000.00, 'stock' => 12]);
        $ingKentang = Ingredient::create(['name' => 'Kentang Beku Crinkle', 'unit' => 'pack', 'cost_per_unit' => 35000.00, 'stock' => 15]); 
        $ingTeh = Ingredient::create(['name' => 'Teh Earl Grey Bag', 'unit' => 'box', 'cost_per_unit' => 45000.00, 'stock' => 10]);
        $ingSirupPeach = Ingredient::create(['name' => 'Sirup Peach', 'unit' => 'botol', 'cost_per_unit' => 75000.00, 'stock' => 6]);
        $ingPasta = Ingredient::create(['name' => 'Spaghetti Pasta', 'unit' => 'pack', 'cost_per_unit' => 22000.00, 'stock' => 20]);
        $ingTruffle = Ingredient::create(['name' => 'Minyak Truffle', 'unit' => 'botol', 'cost_per_unit' => 180000.00, 'stock' => 4]);
        $ingBeras = Ingredient::create(['name' => 'Beras Organik', 'unit' => 'karung', 'cost_per_unit' => 75000.00, 'stock' => 5]);
        $ingAyam = Ingredient::create(['name' => 'Daging Dada Ayam', 'unit' => 'pack', 'cost_per_unit' => 65000.00, 'stock' => 10]);
        $ingKeju = Ingredient::create(['name' => 'Keju Cheddar Slice', 'unit' => 'pack', 'cost_per_unit' => 28000.00, 'stock' => 8]);
        $ingTepung = Ingredient::create(['name' => 'Tepung Terigu & Mentega', 'unit' => 'pack', 'cost_per_unit' => 20000.00, 'stock' => 12]);

        // 5. Seed Menus
        // COFFEE
        $mEspresso = Menu::create([
            'category_id' => $catCoffee->id,
            'name' => 'Classic Espresso',
            'description' => 'Single shot espresso dari biji kopi arabika pilihan dengan crema tebal.',
            'price' => 15000.00,
            'photo' => 'https://images.unsplash.com/photo-1510707577719-5d68b5a0593c?auto=format&fit=crop&q=80&w=600',
            'status' => 'available',
            'stock' => 99,
        ]);
        
        $mAmericano = Menu::create([
            'category_id' => $catCoffee->id,
            'name' => 'Iced Americano',
            'description' => 'Double shot espresso arabika disajikan dingin menyegarkan.',
            'price' => 20000.00,
            'photo' => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&q=80&w=600',
            'status' => 'available',
            'stock' => 80,
        ]);

        $mKopiSusu = Menu::create([
            'category_id' => $catCoffee->id,
            'name' => 'Kopi Susu 7°',
            'description' => 'Kopi espresso racikan khas dengan susu creamy dan sirup gula aren.',
            'price' => 18000.00,
            'photo' => 'https://images.unsplash.com/photo-1541167760496-1628856ab772?auto=format&fit=crop&q=80&w=600',
            'status' => 'available',
            'stock' => 120,
        ]);

        $mLatte = Menu::create([
            'category_id' => $catCoffee->id,
            'name' => 'Iced Cafe Latte',
            'description' => 'Espresso arabika dengan susu segar berbusa lembut.',
            'price' => 25000.00,
            'photo' => 'https://images.unsplash.com/photo-1541167760496-1628856ab772?auto=format&fit=crop&q=80&w=600',
            'status' => 'available',
            'stock' => 50,
        ]);

        $mMacchiato = Menu::create([
            'category_id' => $catCoffee->id,
            'name' => 'Caramel Macchiato',
            'description' => 'Espresso dengan susu steamed, sirup vanila, dan saus karamel di atasnya.',
            'price' => 28000.00,
            'photo' => 'https://images.unsplash.com/photo-1572490122747-3968b75cc699?auto=format&fit=crop&q=80&w=600',
            'status' => 'available',
            'stock' => 45,
        ]);

        // NON-COFFEE
        $mMatcha = Menu::create([
            'category_id' => $catNonCoffee->id,
            'name' => 'Kyoto Matcha Latte',
            'description' => 'Matcha hijau Jepang Uji otentik dipadukan susu segar.',
            'price' => 24000.00,
            'photo' => 'https://images.unsplash.com/photo-1536256263959-770b48d82b0a?auto=format&fit=crop&q=80&w=600',
            'status' => 'available',
            'stock' => 60,
        ]);

        $mChocolate = Menu::create([
            'category_id' => $catNonCoffee->id,
            'name' => 'Premium Chocolate',
            'description' => 'Cokelat Belgia pekat disajikan dingin dengan susu segar.',
            'price' => 24000.00,
            'photo' => 'https://images.unsplash.com/photo-1544787219-7f47ccb76574?auto=format&fit=crop&q=80&w=600',
            'status' => 'available',
            'stock' => 55,
        ]);

        $mTaro = Menu::create([
            'category_id' => $catNonCoffee->id,
            'name' => 'Taro Latte Creamy',
            'description' => 'Minuman taro ubi ungu manis alami yang gurih dan creamy.',
            'price' => 22000.00,
            'photo' => 'https://images.unsplash.com/photo-1536256263959-770b48d82b0a?auto=format&fit=crop&q=80&w=600',
            'status' => 'available',
            'stock' => 40,
        ]);

        // TEA
        $mPeachTea = Menu::create([
            'category_id' => $catTea->id,
            'name' => 'Peach Earl Grey Tea',
            'description' => 'Teh earl grey wangi bergamot dipadukan sirup buah persik manis.',
            'price' => 18000.00,
            'photo' => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?auto=format&fit=crop&q=80&w=600',
            'status' => 'available',
            'stock' => 40,
        ]);

        $mLemonTea = Menu::create([
            'category_id' => $catTea->id,
            'name' => 'Lemon Jasmine Tea',
            'description' => 'Seduhan teh melati wangi dengan air lemon peras segar.',
            'price' => 15000.00,
            'photo' => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?auto=format&fit=crop&q=80&w=600',
            'status' => 'available',
            'stock' => 60,
        ]);

        $mLycheeTea = Menu::create([
            'category_id' => $catTea->id,
            'name' => 'Sweet Lychee Tea',
            'description' => 'Teh manis dingin disajikan dengan buah leci utuh segar.',
            'price' => 18000.00,
            'photo' => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?auto=format&fit=crop&q=80&w=600',
            'status' => 'available',
            'stock' => 45,
        ]);

        // MAKANAN
        $mPasta = Menu::create([
            'category_id' => $catMakanan->id,
            'name' => 'Truffle Mushroom Pasta',
            'description' => 'Spaghetti dimasak saus krim jamur gurih beraroma minyak truffle mewah.',
            'price' => 45000.00,
            'photo' => 'https://images.unsplash.com/photo-1546549032-9571cd6b27df?auto=format&fit=crop&q=80&w=600',
            'status' => 'available',
            'stock' => 30,
        ]);

        $mNasiGoreng = Menu::create([
            'category_id' => $catMakanan->id,
            'name' => 'Nasi Goreng Spesial 7°C',
            'description' => 'Nasi goreng bumbu rempah otentik disajikan dengan telur mata sapi dan sate ayam.',
            'price' => 35000.00,
            'photo' => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?auto=format&fit=crop&q=80&w=600',
            'status' => 'available',
            'stock' => 35,
        ]);

        $mChickenKatsu = Menu::create([
            'category_id' => $catMakanan->id,
            'name' => 'Chicken Katsu Curry',
            'description' => 'Dada ayam fillet goreng tepung krispi dengan saus kari jepang kental di atas nasi.',
            'price' => 38000.00,
            'photo' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&q=80&w=600',
            'status' => 'available',
            'stock' => 25,
        ]);

        // SNACK
        $mFries = Menu::create([
            'category_id' => $catSnack->id,
            'name' => 'French Fries Crinkle',
            'description' => 'Kentang goreng crinkle cut renyah dengan taburan garam gurih.',
            'price' => 18000.00,
            'photo' => 'https://images.unsplash.com/photo-1573080496219-bb080dd4f877?auto=format&fit=crop&q=80&w=600',
            'status' => 'available',
            'stock' => 70,
        ]);

        $mCroissant = Menu::create([
            'category_id' => $catSnack->id,
            'name' => 'Butter Croissant Flaky',
            'description' => 'Roti croissant mentega Prancis berlapis-lapis tipis dan renyah.',
            'price' => 20000.00,
            'photo' => 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&q=80&w=600',
            'status' => 'available',
            'stock' => 30,
        ]);

        $mNachos = Menu::create([
            'category_id' => $catSnack->id,
            'name' => 'Nachos Cheese Sauce',
            'description' => 'Keripik tortilla jagung renyah disiram dengan saus keju cheddar leleh hangat.',
            'price' => 25000.00,
            'photo' => 'https://images.unsplash.com/photo-1513456852971-30c0b8199d4d?auto=format&fit=crop&q=80&w=600',
            'status' => 'available',
            'stock' => 40,
        ]);

        // DESSERT
        $mLavaCake = Menu::create([
            'category_id' => $catDessert->id,
            'name' => 'Molten Lava Cake',
            'description' => 'Kue cokelat panggang dengan lelehan cokelat cair panas di dalamnya.',
            'price' => 28000.00,
            'photo' => 'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?auto=format&fit=crop&q=80&w=600',
            'status' => 'available',
            'stock' => 20,
        ]);

        $mTiramisu = Menu::create([
            'category_id' => $catDessert->id,
            'name' => 'Tiramisu Slice',
            'description' => 'Kue tiramisu klasik Italia berlapis krim mascarpone lembut rasa kopi.',
            'price' => 30000.00,
            'photo' => 'https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?auto=format&fit=crop&q=80&w=600',
            'status' => 'available',
            'stock' => 15,
        ]);

        // 6. Seed Recipe Compositions
        // Espresso Recipe
        MenuIngredient::create(['menu_id' => $mEspresso->id, 'ingredient_id' => $ingKopi->id, 'quantity' => 0.009]);
        MenuIngredient::create(['menu_id' => $mEspresso->id, 'ingredient_id' => $ingCup->id, 'quantity' => 0.02]); // 1/50 pack

        // Americano Recipe
        MenuIngredient::create(['menu_id' => $mAmericano->id, 'ingredient_id' => $ingKopi->id, 'quantity' => 0.018]);
        MenuIngredient::create(['menu_id' => $mAmericano->id, 'ingredient_id' => $ingEs->id, 'quantity' => 0.05]); // 1/20 karung
        MenuIngredient::create(['menu_id' => $mAmericano->id, 'ingredient_id' => $ingCup->id, 'quantity' => 0.02]);

        // Kopi Susu Recipe
        MenuIngredient::create(['menu_id' => $mKopiSusu->id, 'ingredient_id' => $ingKopi->id, 'quantity' => 0.018]);
        MenuIngredient::create(['menu_id' => $mKopiSusu->id, 'ingredient_id' => $ingSusu->id, 'quantity' => 0.15]); // 150ml of 1L
        MenuIngredient::create(['menu_id' => $mKopiSusu->id, 'ingredient_id' => $ingGula->id, 'quantity' => 0.02]);
        MenuIngredient::create(['menu_id' => $mKopiSusu->id, 'ingredient_id' => $ingEs->id, 'quantity' => 0.05]);
        MenuIngredient::create(['menu_id' => $mKopiSusu->id, 'ingredient_id' => $ingCup->id, 'quantity' => 0.02]);

        // Cafe Latte Recipe
        MenuIngredient::create(['menu_id' => $mLatte->id, 'ingredient_id' => $ingKopi->id, 'quantity' => 0.018]);
        MenuIngredient::create(['menu_id' => $mLatte->id, 'ingredient_id' => $ingSusu->id, 'quantity' => 0.18]);
        MenuIngredient::create(['menu_id' => $mLatte->id, 'ingredient_id' => $ingCup->id, 'quantity' => 0.02]);

        // Caramel Macchiato Recipe
        MenuIngredient::create(['menu_id' => $mMacchiato->id, 'ingredient_id' => $ingKopi->id, 'quantity' => 0.018]);
        MenuIngredient::create(['menu_id' => $mMacchiato->id, 'ingredient_id' => $ingSusu->id, 'quantity' => 0.15]);
        MenuIngredient::create(['menu_id' => $mMacchiato->id, 'ingredient_id' => $ingCup->id, 'quantity' => 0.02]);

        // Kyoto Matcha Latte Recipe
        MenuIngredient::create(['menu_id' => $mMatcha->id, 'ingredient_id' => $ingMatcha->id, 'quantity' => 0.015]);
        MenuIngredient::create(['menu_id' => $mMatcha->id, 'ingredient_id' => $ingSusu->id, 'quantity' => 0.15]);
        MenuIngredient::create(['menu_id' => $mMatcha->id, 'ingredient_id' => $ingCup->id, 'quantity' => 0.02]);

        // Premium Chocolate Recipe
        MenuIngredient::create(['menu_id' => $mChocolate->id, 'ingredient_id' => $ingCoklat->id, 'quantity' => 0.02]);
        MenuIngredient::create(['menu_id' => $mChocolate->id, 'ingredient_id' => $ingSusu->id, 'quantity' => 0.15]);
        MenuIngredient::create(['menu_id' => $mChocolate->id, 'ingredient_id' => $ingCup->id, 'quantity' => 0.02]);

        // Taro Latte Recipe
        MenuIngredient::create(['menu_id' => $mTaro->id, 'ingredient_id' => $ingSusu->id, 'quantity' => 0.15]);
        MenuIngredient::create(['menu_id' => $mTaro->id, 'ingredient_id' => $ingCup->id, 'quantity' => 0.02]);

        // Peach Earl Grey Tea Recipe
        MenuIngredient::create(['menu_id' => $mPeachTea->id, 'ingredient_id' => $ingTeh->id, 'quantity' => 0.04]); // 1/25 box
        MenuIngredient::create(['menu_id' => $mPeachTea->id, 'ingredient_id' => $ingSirupPeach->id, 'quantity' => 0.025]);
        MenuIngredient::create(['menu_id' => $mPeachTea->id, 'ingredient_id' => $ingCup->id, 'quantity' => 0.02]);

        // Lemon Jasmine Tea Recipe
        MenuIngredient::create(['menu_id' => $mLemonTea->id, 'ingredient_id' => $ingTeh->id, 'quantity' => 0.04]);
        MenuIngredient::create(['menu_id' => $mLemonTea->id, 'ingredient_id' => $ingCup->id, 'quantity' => 0.02]);

        // Sweet Lychee Tea Recipe
        MenuIngredient::create(['menu_id' => $mLycheeTea->id, 'ingredient_id' => $ingTeh->id, 'quantity' => 0.04]);
        MenuIngredient::create(['menu_id' => $mLycheeTea->id, 'ingredient_id' => $ingCup->id, 'quantity' => 0.02]);

        // Truffle Mushroom Pasta Recipe
        MenuIngredient::create(['menu_id' => $mPasta->id, 'ingredient_id' => $ingPasta->id, 'quantity' => 0.24]); // 120g of 500g
        MenuIngredient::create(['menu_id' => $mPasta->id, 'ingredient_id' => $ingTruffle->id, 'quantity' => 0.02]);

        // Nasi Goreng Spesial Recipe
        MenuIngredient::create(['menu_id' => $mNasiGoreng->id, 'ingredient_id' => $ingBeras->id, 'quantity' => 0.03]); // 150g of 5kg
        MenuIngredient::create(['menu_id' => $mNasiGoreng->id, 'ingredient_id' => $ingAyam->id, 'quantity' => 0.05]); // 50g of 1kg

        // Chicken Katsu Curry Recipe
        MenuIngredient::create(['menu_id' => $mChickenKatsu->id, 'ingredient_id' => $ingBeras->id, 'quantity' => 0.02]);
        MenuIngredient::create(['menu_id' => $mChickenKatsu->id, 'ingredient_id' => $ingAyam->id, 'quantity' => 0.10]);
        MenuIngredient::create(['menu_id' => $mChickenKatsu->id, 'ingredient_id' => $ingTepung->id, 'quantity' => 0.03]);

        // French Fries Crinkle Recipe
        MenuIngredient::create(['menu_id' => $mFries->id, 'ingredient_id' => $ingKentang->id, 'quantity' => 0.15]);
        MenuIngredient::create(['menu_id' => $mFries->id, 'ingredient_id' => $ingCup->id, 'quantity' => 0.02]);

        // Butter Croissant Recipe
        MenuIngredient::create(['menu_id' => $mCroissant->id, 'ingredient_id' => $ingTepung->id, 'quantity' => 0.08]);

        // Nachos Cheese Recipe
        MenuIngredient::create(['menu_id' => $mNachos->id, 'ingredient_id' => $ingKeju->id, 'quantity' => 0.05]); // 1 slice of 20

        // Molten Lava Cake Recipe
        MenuIngredient::create(['menu_id' => $mLavaCake->id, 'ingredient_id' => $ingTepung->id, 'quantity' => 0.05]);
        MenuIngredient::create(['menu_id' => $mLavaCake->id, 'ingredient_id' => $ingCoklat->id, 'quantity' => 0.03]);

        // Tiramisu Slice Recipe
        MenuIngredient::create(['menu_id' => $mTiramisu->id, 'ingredient_id' => $ingTepung->id, 'quantity' => 0.06]);
        MenuIngredient::create(['menu_id' => $mTiramisu->id, 'ingredient_id' => $ingKopi->id, 'quantity' => 0.005]);
    }
}
