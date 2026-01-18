<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Purchase;
use App\Models\Product;
use App\Models\Sales;
use Carbon\Carbon;

class PharmacyTestDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Створюємо або отримуємо категорії (firstOrCreate для уникнення дублікатів)
        $category1 = Category::firstOrCreate(['name' => 'Вітаміни та добавки']);
        $category2 = Category::firstOrCreate(['name' => 'Знеболюючі засоби']);
        $category3 = Category::firstOrCreate(['name' => 'Засоби від застуди']);

        // Створюємо або отримуємо постачальників (firstOrCreate для уникнення дублікатів)
        $supplier1 = Supplier::firstOrCreate(
            ['email' => 'petrenko@pharmasupply.ua'],
            [
                'name' => 'Олександр Петренко',
                'phone' => '+380501234567',
                'company' => 'ФармаСуплай Україна',
                'address' => 'вул. Хрещатик, 1, Київ, 01001',
                'description' => 'Постачальник вітамінів та БАДів'
            ]
        );

        $supplier2 = Supplier::firstOrCreate(
            ['email' => 'kovalenko@medsupply.ua'],
            [
                'name' => 'Марія Коваленко',
                'phone' => '+380502345678',
                'company' => 'МедСуплай Груп',
                'address' => 'просп. Перемоги, 45, Київ, 03057',
                'description' => 'Постачальник знеболюючих та протизапальних препаратів'
            ]
        );

        $supplier3 = Supplier::firstOrCreate(
            ['email' => 'sydorenko@healthsupply.ua'],
            [
                'name' => 'Володимир Сидоренко',
                'phone' => '+380503456789',
                'company' => 'ХелсСуплай Лтд',
                'address' => 'вул. Богдана Хмельницького, 15, Київ, 01030',
                'description' => 'Постачальник засобів від застуди та кашлю'
            ]
        );

        // Створюємо закупівлі для категорії 1 (Вітаміни) - використовуємо firstOrCreate для уникнення дублікатів
        $purchase1 = Purchase::firstOrCreate(
            ['name' => 'Вітамін D3 2000 МО'],
            [
                'category_id' => $category1->id,
                'supplier_id' => $supplier1->id,
                'price' => '150.00',
                'quantity' => '50',
                'original_quantity' => '50',
                'expiry_date' => Carbon::now()->addMonths(18)->format('Y-m-d'),
                'image' => null
            ]
        );

        $purchase2 = Purchase::firstOrCreate(
            ['name' => 'Вітамін C 1000 мг'],
            [
                'category_id' => $category1->id,
                'supplier_id' => $supplier1->id,
                'price' => '120.00',
                'quantity' => '40',
                'original_quantity' => '40',
                'expiry_date' => Carbon::now()->addMonths(24)->format('Y-m-d'),
                'image' => null
            ]
        );

        $purchase3 = Purchase::firstOrCreate(
            ['name' => 'Омега-3 капсули'],
            [
                'category_id' => $category1->id,
                'supplier_id' => $supplier1->id,
                'price' => '280.00',
                'quantity' => '30',
                'original_quantity' => '30',
                'expiry_date' => Carbon::now()->addMonths(12)->format('Y-m-d'),
                'image' => null
            ]
        );

        $purchase4 = Purchase::firstOrCreate(
            ['name' => 'Магній B6 таблетки'],
            [
                'category_id' => $category1->id,
                'supplier_id' => $supplier1->id,
                'price' => '95.00',
                'quantity' => '60',
                'original_quantity' => '60',
                'expiry_date' => Carbon::now()->addMonths(20)->format('Y-m-d'),
                'image' => null
            ]
        );

        $purchase5 = Purchase::firstOrCreate(
            ['name' => 'Комплекс вітамінів групи B'],
            [
                'category_id' => $category1->id,
                'supplier_id' => $supplier1->id,
                'price' => '180.00',
                'quantity' => '35',
                'original_quantity' => '35',
                'expiry_date' => Carbon::now()->addMonths(15)->format('Y-m-d'),
                'image' => null
            ]
        );

        // Створюємо закупівлі для категорії 2 (Знеболюючі)
        $purchase6 = Purchase::firstOrCreate(
            ['name' => 'Ібупрофен 400 мг'],
            [
                'category_id' => $category2->id,
                'supplier_id' => $supplier2->id,
                'price' => '45.00',
                'quantity' => '80',
                'original_quantity' => '80',
                'expiry_date' => Carbon::now()->addMonths(30)->format('Y-m-d'),
                'image' => null
            ]
        );

        $purchase7 = Purchase::firstOrCreate(
            ['name' => 'Парацетамол 500 мг'],
            [
                'category_id' => $category2->id,
                'supplier_id' => $supplier2->id,
                'price' => '35.00',
                'quantity' => '100',
                'original_quantity' => '100',
                'expiry_date' => Carbon::now()->addMonths(28)->format('Y-m-d'),
                'image' => null
            ]
        );

        $purchase8 = Purchase::firstOrCreate(
            ['name' => 'Нурофен форте'],
            [
                'category_id' => $category2->id,
                'supplier_id' => $supplier2->id,
                'price' => '85.00',
                'quantity' => '45',
                'original_quantity' => '45',
                'expiry_date' => Carbon::now()->addMonths(22)->format('Y-m-d'),
                'image' => null
            ]
        );

        $purchase9 = Purchase::firstOrCreate(
            ['name' => 'Аспірин кардіо'],
            [
                'category_id' => $category2->id,
                'supplier_id' => $supplier2->id,
                'price' => '55.00',
                'quantity' => '70',
                'original_quantity' => '70',
                'expiry_date' => Carbon::now()->addMonths(25)->format('Y-m-d'),
                'image' => null
            ]
        );

        // Створюємо закупівлі для категорії 3 (Засоби від застуди)
        $purchase10 = Purchase::firstOrCreate(
            ['name' => 'Терафлю порошок'],
            [
                'category_id' => $category3->id,
                'supplier_id' => $supplier3->id,
                'price' => '125.00',
                'quantity' => '25',
                'original_quantity' => '25',
                'expiry_date' => Carbon::now()->addMonths(14)->format('Y-m-d'),
                'image' => null
            ]
        );

        $purchase11 = Purchase::firstOrCreate(
            ['name' => 'Сироп від кашлю'],
            [
                'category_id' => $category3->id,
                'supplier_id' => $supplier3->id,
                'price' => '75.00',
                'quantity' => '50',
                'original_quantity' => '50',
                'expiry_date' => Carbon::now()->addMonths(16)->format('Y-m-d'),
                'image' => null
            ]
        );

        $purchase12 = Purchase::firstOrCreate(
            ['name' => 'Пастилки від болю в горлі'],
            [
                'category_id' => $category3->id,
                'supplier_id' => $supplier3->id,
                'price' => '65.00',
                'quantity' => '55',
                'original_quantity' => '55',
                'expiry_date' => Carbon::now()->addMonths(18)->format('Y-m-d'),
                'image' => null
            ]
        );

        $purchase13 = Purchase::firstOrCreate(
            ['name' => 'Назальний спрей'],
            [
                'category_id' => $category3->id,
                'supplier_id' => $supplier3->id,
                'price' => '90.00',
                'quantity' => '40',
                'original_quantity' => '40',
                'expiry_date' => Carbon::now()->addMonths(20)->format('Y-m-d'),
                'image' => null
            ]
        );

        $purchase14 = Purchase::firstOrCreate(
            ['name' => 'Іммуномодулятор капсули'],
            [
                'category_id' => $category3->id,
                'supplier_id' => $supplier3->id,
                'price' => '200.00',
                'quantity' => '30',
                'original_quantity' => '30',
                'expiry_date' => Carbon::now()->addMonths(12)->format('Y-m-d'),
                'image' => null
            ]
        );

        // Створюємо продукти (товари для продажу) на основі закупівель - використовуємо firstOrCreate
        $product1 = Product::firstOrCreate(
            ['purchase_id' => $purchase1->id],
            [
                'price' => 180, // ціна продажу з націнкою
                'discount' => 0,
                'description' => 'Вітамін D3 для підтримки імунітету та здоров\'я кісток'
            ]
        );

        $product2 = Product::firstOrCreate(
            ['purchase_id' => $purchase2->id],
            [
                'price' => 150,
                'discount' => 5,
                'description' => 'Вітамін C для посилення імунітету'
            ]
        );

        $product3 = Product::firstOrCreate(
            ['purchase_id' => $purchase3->id],
            [
                'price' => 350,
                'discount' => 0,
                'description' => 'Омега-3 для здоров\'я серця та судин'
            ]
        );

        $product4 = Product::firstOrCreate(
            ['purchase_id' => $purchase4->id],
            [
                'price' => 120,
                'discount' => 10,
                'description' => 'Магній B6 для нервової системи'
            ]
        );

        $product5 = Product::firstOrCreate(
            ['purchase_id' => $purchase5->id],
            [
                'price' => 220,
                'discount' => 0,
                'description' => 'Комплекс вітамінів групи B для енергії'
            ]
        );

        $product6 = Product::firstOrCreate(
            ['purchase_id' => $purchase6->id],
            [
                'price' => 55,
                'discount' => 0,
                'description' => 'Ібупрофен від болю та запалення'
            ]
        );

        $product7 = Product::firstOrCreate(
            ['purchase_id' => $purchase7->id],
            [
                'price' => 45,
                'discount' => 0,
                'description' => 'Парацетамол від температури та болю'
            ]
        );

        $product8 = Product::firstOrCreate(
            ['purchase_id' => $purchase8->id],
            [
                'price' => 110,
                'discount' => 0,
                'description' => 'Нурофен форте для сильного болю'
            ]
        );

        $product9 = Product::firstOrCreate(
            ['purchase_id' => $purchase9->id],
            [
                'price' => 70,
                'discount' => 0,
                'description' => 'Аспірин кардіо для профілактики'
            ]
        );

        $product10 = Product::firstOrCreate(
            ['purchase_id' => $purchase10->id],
            [
                'price' => 160,
                'discount' => 0,
                'description' => 'Терафлю від симптомів застуди'
            ]
        );

        $product11 = Product::firstOrCreate(
            ['purchase_id' => $purchase11->id],
            [
                'price' => 95,
                'discount' => 0,
                'description' => 'Сироп від кашлю для дорослих'
            ]
        );

        $product12 = Product::firstOrCreate(
            ['purchase_id' => $purchase12->id],
            [
                'price' => 80,
                'discount' => 0,
                'description' => 'Пастилки від болю в горлі з ментолом'
            ]
        );

        $product13 = Product::firstOrCreate(
            ['purchase_id' => $purchase13->id],
            [
                'price' => 115,
                'discount' => 0,
                'description' => 'Назальний спрей від закладеності носа'
            ]
        );

        $product14 = Product::firstOrCreate(
            ['purchase_id' => $purchase14->id],
            [
                'price' => 250,
                'discount' => 0,
                'description' => 'Іммуномодулятор для посилення імунітету'
            ]
        );

        // Створюємо продажі (мінімум 3) - тільки якщо їх ще немає
        // Перевіряємо, чи вже є продажі для цих продуктів
        if (Sales::where('product_id', $product1->id)->count() == 0) {
            $sale1 = Sales::create([
                'product_id' => $product1->id,
                'quantity' => 2,
                'total_price' => 360.00 // 2 * 180
            ]);
            // Оновлюємо кількість на складі
            $purchase1->update(['quantity' => max(0, $purchase1->quantity - 2)]);
        }

        if (Sales::where('product_id', $product6->id)->count() == 0) {
            $sale2 = Sales::create([
                'product_id' => $product6->id,
                'quantity' => 5,
                'total_price' => 275.00 // 5 * 55
            ]);
            $purchase6->update(['quantity' => max(0, $purchase6->quantity - 5)]);
        }

        if (Sales::where('product_id', $product10->id)->count() == 0) {
            $sale3 = Sales::create([
                'product_id' => $product10->id,
                'quantity' => 3,
                'total_price' => 480.00 // 3 * 160
            ]);
            $purchase10->update(['quantity' => max(0, $purchase10->quantity - 3)]);
        }

        if (Sales::where('product_id', $product2->id)->count() == 0) {
            $sale4 = Sales::create([
                'product_id' => $product2->id,
                'quantity' => 4,
                'total_price' => 600.00 // 4 * 150
            ]);
            $purchase2->update(['quantity' => max(0, $purchase2->quantity - 4)]);
        }

        if (Sales::where('product_id', $product7->id)->count() == 0) {
            $sale5 = Sales::create([
                'product_id' => $product7->id,
                'quantity' => 10,
                'total_price' => 450.00 // 10 * 45
            ]);
            $purchase7->update(['quantity' => max(0, $purchase7->quantity - 10)]);
        }

        if (Sales::where('product_id', $product11->id)->count() == 0) {
            $sale6 = Sales::create([
                'product_id' => $product11->id,
                'quantity' => 2,
                'total_price' => 190.00 // 2 * 95
            ]);
            $purchase11->update(['quantity' => max(0, $purchase11->quantity - 2)]);
        }

        $this->command->info('Тестові дані успішно створено!');
        $this->command->info('Категорій: 3');
        $this->command->info('Постачальників: 3');
        $this->command->info('Закупівель: 14');
        $this->command->info('Товарів: 14');
        $this->command->info('Продажів: 6');
    }
}
