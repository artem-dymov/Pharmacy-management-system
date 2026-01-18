<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Supplier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;

class SupplierModelTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Тест створення постачальника з валідними даними
     * 
     * Алгоритм:
     * 1. Створюємо постачальника з усіма обов'язковими полями
     * 2. Перевіряємо, що постачальник збережений в базі даних
     * 3. Перевіряємо правильність заповнення всіх полів
     * 4. Перевіряємо валідацію email формату
     * 5. Перевіряємо обмеження довжини полів (phone max:13, company max:200, тощо)
     */
    public function test_can_create_supplier_with_valid_data()
    {
        // Створюємо постачальника з валідними даними
        $supplier = Supplier::create([
            'name' => 'John Doe',
            'email' => 'john.doe@example.com',
            'phone' => '+380501234567',
            'company' => 'Pharmaceutical Company Ltd',
            'address' => '123 Main Street, Kyiv, Ukraine',
            'description' => 'Reliable supplier of medical products'
        ]);

        // Перевіряємо, що постачальник збережений
        $this->assertDatabaseHas('suppliers', [
            'id' => $supplier->id,
            'name' => 'John Doe',
            'email' => 'john.doe@example.com',
            'phone' => '+380501234567',
            'company' => 'Pharmaceutical Company Ltd',
            'address' => '123 Main Street, Kyiv, Ukraine',
            'description' => 'Reliable supplier of medical products'
        ]);

        // Перевіряємо валідацію email
        $validator = Validator::make(['email' => $supplier->email], [
            'email' => 'email|string'
        ]);
        $this->assertTrue($validator->passes());

        // Перевіряємо обмеження довжини телефону
        $this->assertLessThanOrEqual(13, strlen($supplier->phone));

        // Перевіряємо обмеження довжини назви компанії
        $this->assertLessThanOrEqual(200, strlen($supplier->company));
    }

    /**
     * Тест створення постачальника з мінімальними обов'язковими полями
     * Примітка: email є обов'язковим полем в базі даних (NOT NULL, UNIQUE)
     */
    public function test_can_create_supplier_with_minimal_required_fields()
    {
        $supplier = Supplier::create([
            'name' => 'Minimal Supplier',
            'email' => 'minimal@example.com',
            'company' => 'Minimal Company',
            'address' => 'Minimal Address'
        ]);

        $this->assertDatabaseHas('suppliers', [
            'id' => $supplier->id,
            'name' => 'Minimal Supplier',
            'email' => 'minimal@example.com',
            'company' => 'Minimal Company',
            'address' => 'Minimal Address'
        ]);
    }
}
