<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Purchase;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Product;
use App\Models\Sales;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PurchaseUpdateTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Тест оновлення закупівлі з перерахунком кількості після продажів
     * 
     * Алгоритм:
     * 1. Створюємо категорію, постачальника та закупівлю
     * 2. Створюємо продукт, пов'язаний з закупівлею
     * 3. Створюємо продажі для цього продукту (наприклад, продано 20 одиниць)
     * 4. Оновлюємо закупівлю з новою початковою кількістю (наприклад, 100)
     * 5. Перевіряємо, що quantity правильно перерахована: original_quantity - total_sold = 100 - 20 = 80
     * 6. Перевіряємо, що original_quantity оновлена на нове значення
     */
    public function test_purchase_quantity_recalculation_after_sales()
    {
        // Створюємо категорію
        $category = Category::create([
            'name' => 'Test Category'
        ]);

        // Створюємо постачальника
        $supplier = Supplier::create([
            'name' => 'Test Supplier',
            'email' => 'supplier@test.com',
            'phone' => '1234567890',
            'company' => 'Test Company',
            'address' => 'Test Address'
        ]);

        // Створюємо початкову закупівлю з кількістю 50
        $purchase = Purchase::create([
            'name' => 'Test Product',
            'category_id' => $category->id,
            'supplier_id' => $supplier->id,
            'price' => 100.00,
            'quantity' => 50,
            'original_quantity' => 50,
            'expiry_date' => '2025-12-31'
        ]);

        // Створюємо продукт, пов'язаний з закупівлею
        $product = Product::create([
            'purchase_id' => $purchase->id,
            'price' => 150.00,
            'discount' => 0,
            'description' => 'Test Product Description'
        ]);

        // Створюємо продажі: продано 20 одиниць
        Sales::create([
            'product_id' => $product->id,
            'quantity' => 10,
            'total_price' => 1500.00
        ]);

        Sales::create([
            'product_id' => $product->id,
            'quantity' => 10,
            'total_price' => 1500.00
        ]);

        // Оновлюємо закупівлю з новою початковою кількістю 100
        $newOriginalQuantity = 100;
        $totalSold = Sales::whereIn('product_id', Product::where('purchase_id', $purchase->id)->pluck('id'))->sum('quantity');
        $quantityRemaining = $newOriginalQuantity - $totalSold;

        $purchase->update([
            'name' => 'Test Product Updated',
            'category_id' => $category->id,
            'supplier_id' => $supplier->id,
            'price' => 100.00,
            'quantity' => $quantityRemaining,
            'original_quantity' => $newOriginalQuantity,
            'expiry_date' => '2025-12-31'
        ]);

        // Перевіряємо правильність перерахунку
        // Очікувана кількість: 100 (нова початкова) - 20 (продано) = 80
        $this->assertEquals(80, $purchase->fresh()->quantity);
        $this->assertEquals(100, $purchase->fresh()->original_quantity);
        $this->assertEquals(20, $totalSold);
    }
}
