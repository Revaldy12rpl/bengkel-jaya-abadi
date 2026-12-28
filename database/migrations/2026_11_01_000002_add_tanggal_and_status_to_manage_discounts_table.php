<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (! Schema::hasColumn('manage_discounts', 'tanggal')) {
            Schema::table('manage_discounts', function (Blueprint $table) {
                $table->date('tanggal')->nullable();
            });
        }

        if (! Schema::hasColumn('manage_discounts', 'status')) {
            Schema::table('manage_discounts', function (Blueprint $table) {
                $table->string('status')->default('aktif');
            });

            if (Schema::hasColumn('manage_discounts', 'is_active')) {
                DB::table('manage_discounts')->update([
                    'status' => DB::raw("CASE WHEN is_active = 1 THEN 'aktif' ELSE 'nonaktif' END"),
                ]);
            }
        }
    }

    public function down()
    {
        $columns = array_values(array_filter(['tanggal', 'status'], function ($column) {
            return Schema::hasColumn('manage_discounts', $column);
        }));

        if ($columns !== []) {
            Schema::table('manage_discounts', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }
};