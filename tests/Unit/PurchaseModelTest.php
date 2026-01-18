<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Purchase;
use App\Models\Category;
use App\Models\Supplier;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PurchaseModelTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Тест створення закупівлі з правильними даними
     * 
     * Алгоритм:
     * 1. Створюємо тестові дані: категорію та постачальника
     * 2. Створюємо закупівлю з усіма необхідними полями
     * 3. Перевіряємо, що закупівля збережена в базі даних
     * 4. Перевіряємо правильність заповнення всіх полів
     * 5. Перевіряємо зв'язки з категорією та постачальником
     */
    public function test_can_create_purchase_with_valid_data()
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
            'address' => 'Test Address',
            'description' => 'Test Description'
        ]);

        // Створюємо закупівлю
        $purchase = Purchase::create([
            'name' => 'Test Product',
            'category_id' => $category->id,
            'supplier_id' => $supplier->id,
            'price' => 100.50,
            'quantity' => 50,
            'original_quantity' => 50,
            'expiry_date' => '2025-12-31',
            'image' => null
        ]);

        // Перевіряємо, що закупівля збережена
        $this->assertDatabaseHas('purchases', [
            'id' => $purchase->id,
            'name' => 'Test Product',
            'category_id' => $category->id,
            'supplier_id' => $supplier->id,
            'price' => 100.50,
            'quantity' => 50,
            'original_quantity' => 50,
            'expiry_date' => '2025-12-31'
        ]);

        // Перевіряємо зв'язок з категорією
        $this->assertEquals($category->id, $purchase->category->id);
        $this->assertEquals('Test Category', $purchase->category->name);

        // Перевіряємо зв'язок з постачальником
        $this->assertEquals($supplier->id, $purchase->supplier->id);
        $this->assertEquals('Test Supplier', $purchase->supplier->name);
    }
}
