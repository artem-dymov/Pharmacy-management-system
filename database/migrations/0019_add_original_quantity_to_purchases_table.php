<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddOriginalQuantityToPurchasesTable extends Migration
{
    /**
     * Run the migrations.
     * original_quantity — початкова закуплена кількість (не змінюється при продажах).
     * quantity — залишок на складі (зменшується при продажах).
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchases', function (Blueprint $table) {
            $table->string('original_quantity')->nullable()->after('quantity');
        });
        // Для існуючих записів: вважаємо поточну quantity як original (найкраще, що можемо)
        DB::table('purchases')->update(['original_quantity' => DB::raw('quantity')]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purchases', function (Blueprint $table) {
            $table->dropColumn('original_quantity');
        });
    }
}
