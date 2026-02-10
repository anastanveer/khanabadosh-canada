<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();
        if (! in_array($driver, ['mysql', 'mariadb'], true)) {
            return;
        }

        foreach (['collections', 'products', 'product_variants', 'product_images'] as $table) {
            if (! Schema::hasTable($table) || ! Schema::hasColumn($table, 'shopify_id')) {
                continue;
            }

            DB::statement("ALTER TABLE `{$table}` MODIFY `shopify_id` BIGINT UNSIGNED NOT NULL");
        }
    }

    public function down(): void
    {
        // No-op: reverting may overflow existing Shopify IDs.
    }
};

