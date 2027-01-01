<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('work_order_id')->nullable();
            $table->unsignedBigInteger('work_order_part_id')->nullable();
            $table->enum('type', ['masuk', 'keluar', 'batal_pakai']);
            $table->integer('qty');
            $table->string('notes')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->index(['product_id', 'type']);
            $table->index('work_order_id');
            $table->foreign('product_id')->references('id')->on('products')->cascadeOnUpdate();
            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
