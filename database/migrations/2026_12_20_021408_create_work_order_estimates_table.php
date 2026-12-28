<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('work_order_estimates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_order_id')->constrained('work_orders');
            $table->unsignedInteger('versi')->default(1);
            $table->json('rincian');
            $table->decimal('total_estimasi', 12, 2)->default(0);
            $table->string('status')->default('diajukan')->index();
            $table->timestamp('disetujui_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['work_order_id', 'versi']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('work_order_estimates');
    }
};
