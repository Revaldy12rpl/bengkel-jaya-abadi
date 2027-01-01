<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stock_movements', function (Blueprint $table) {
            if (!Schema::hasColumn('stock_movements', 'product_id')) {
                $table->unsignedBigInteger('product_id')->nullable()->after('id');
                $table->index('product_id');
            }
            if (!Schema::hasColumn('stock_movements', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('product_id');
                $table->index('user_id');
            }
            if (!Schema::hasColumn('stock_movements', 'type')) {
                $table->string('type', 30)->default('adjustment')->after('user_id');
            }
            if (!Schema::hasColumn('stock_movements', 'qty')) {
                $table->integer('qty')->default(0)->after('type');
            }
            if (!Schema::hasColumn('stock_movements', 'stock_before')) {
                $table->integer('stock_before')->nullable()->after('qty');
            }
            if (!Schema::hasColumn('stock_movements', 'stock_after')) {
                $table->integer('stock_after')->nullable()->after('stock_before');
            }
            if (!Schema::hasColumn('stock_movements', 'reference')) {
                $table->string('reference', 100)->nullable()->after('stock_after');
            }
            if (!Schema::hasColumn('stock_movements', 'notes')) {
                $table->text('notes')->nullable()->after('reference');
            }
        });
    }

    public function down(): void
    {
        Schema::table('stock_movements', function (Blueprint $table) {
            $columns = [
                'product_id',
                'user_id',
                'type',
                'qty',
                'stock_before',
                'stock_after',
                'reference',
                'notes',
            ];

            foreach ($columns as $col) {
                if (Schema::hasColumn('stock_movements', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
