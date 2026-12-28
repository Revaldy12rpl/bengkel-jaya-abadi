<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('work_orders', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_wo')->unique();
            $table->foreignId('vehicle_id')->constrained('vehicles');
            $table->foreignId('mechanic_id')->nullable()->constrained('mechanics')->nullOnDelete();
            $table->date('tanggal_masuk')->index();
            $table->date('tanggal_selesai')->nullable();
            $table->unsignedInteger('kilometer')->nullable();
            $table->text('keluhan')->nullable();
            $table->string('status')->default('menunggu')->index();
            $table->decimal('total_jasa', 12, 2)->default(0);
            $table->decimal('total_sparepart', 12, 2)->default(0);
            $table->decimal('total_biaya', 12, 2)->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('work_orders');
    }
};
