<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Sales;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;

class ClearPharmacyData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pharmacy:clear 
                            {--confirm : Skip confirmation prompt}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Очистити всі продажі, товари, закупки та постачальників з бази даних';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        if (!$this->option('confirm')) {
            if (!$this->confirm('Ви впевнені, що хочете видалити всі продажі, товари, закупки та постачальників? Цю дію неможливо скасувати!')) {
                $this->info('Операцію скасовано.');
                return 0;
            }
        }

        $this->info('Початок очищення даних...');

        try {
            DB::beginTransaction();

            // Очищаємо продажі
            $salesCount = Sales::withTrashed()->count();
            Sales::withTrashed()->forceDelete();
            $this->info("✓ Видалено {$salesCount} продажів");

            // Очищаємо товари
            $productsCount = Product::withTrashed()->count();
            Product::withTrashed()->forceDelete();
            $this->info("✓ Видалено {$productsCount} товарів");

            // Очищаємо закупки
            $purchasesCount = Purchase::count();
            Purchase::query()->delete();
            $this->info("✓ Видалено {$purchasesCount} закупівель");

            // Очищаємо постачальників
            $suppliersCount = Supplier::withTrashed()->count();
            Supplier::withTrashed()->forceDelete();
            $this->info("✓ Видалено {$suppliersCount} постачальників");

            DB::commit();

            $this->info('');
            $this->info('✅ Всі дані успішно очищено!');
            
            return 0;
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('❌ Помилка при очищенні даних: ' . $e->getMessage());
            return 1;
        }
    }
}
