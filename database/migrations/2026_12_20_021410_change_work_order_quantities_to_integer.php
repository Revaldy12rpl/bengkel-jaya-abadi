<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        DB::statement('ALTER TABLE work_order_services MODIFY jumlah INT UNSIGNED NOT NULL DEFAULT 1');
        DB::statement('ALTER TABLE work_order_parts MODIFY jumlah INT UNSIGNED NOT NULL DEFAULT 1');
    }

    public function down()
    {
        DB::statement('ALTER TABLE work_order_services MODIFY jumlah DECIMAL(12, 2) NOT NULL DEFAULT 1');
        DB::statement('ALTER TABLE work_order_parts MODIFY jumlah DECIMAL(12, 2) NOT NULL DEFAULT 1');
    }
};
