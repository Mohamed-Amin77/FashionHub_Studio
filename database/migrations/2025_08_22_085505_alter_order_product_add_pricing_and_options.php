<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('order_product', function (Blueprint $table) {
            if (!Schema::hasColumn('order_product', 'size')) {
                $table->string('size')->nullable()->after('product_id');
            }
            if (!Schema::hasColumn('order_product', 'color')) {
                $table->string('color')->nullable()->after('size');
            }
            if (!Schema::hasColumn('order_product', 'quantity')) {
                $table->unsignedInteger('quantity')->default(1)->after('color');
            }
            if (!Schema::hasColumn('order_product', 'unit_price')) {
                $table->decimal('unit_price', 8, 2)->default(0)->after('quantity');
            }
            if (!Schema::hasColumn('order_product', 'line_total')) {
                $table->decimal('line_total', 10, 2)->default(0)->after('unit_price');
            }
        });
    }

    public function down(): void
    {
        Schema::table('order_product', function (Blueprint $table) {
            if (Schema::hasColumn('order_product', 'line_total')) {
                $table->dropColumn('line_total');
            }
            if (Schema::hasColumn('order_product', 'unit_price')) {
                $table->dropColumn('unit_price');
            }
            if (Schema::hasColumn('order_product', 'quantity')) {
                $table->dropColumn('quantity');
            }
            if (Schema::hasColumn('order_product', 'color')) {
                $table->dropColumn('color');
            }
            if (Schema::hasColumn('order_product', 'size')) {
                $table->dropColumn('size');
            }
        });
    }
};
