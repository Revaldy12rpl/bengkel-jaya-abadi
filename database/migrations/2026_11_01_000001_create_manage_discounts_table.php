<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('manage_discounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('master_discount_id')->constrained('master_discounts')->restrictOnDelete();
            $table->foreignId('product_id')->constrained('products')->restrictOnDelete();
            $table->string('nama');
            $table->string('jenis_diskon');
            $table->integer('jumlah_diskon');
            $table->date('tanggal');
            $table->string('status');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('manage_discounts');
    }
};