<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'is_veg')) {
                $table->boolean('is_veg')->default(true)->after('is_active');
            }
            if (!Schema::hasColumn('products', 'is_special')) {
                $table->boolean('is_special')->default(false)->after('deal_of_week');
            }
            if (!Schema::hasColumn('products', 'calories')) {
                $table->integer('calories')->nullable()->after('is_veg');
            }
            if (!Schema::hasColumn('products', 'protein')) {
                $table->string('protein', 20)->nullable()->after('calories');
            }
            if (!Schema::hasColumn('products', 'carbs')) {
                $table->string('carbs', 20)->nullable()->after('protein');
            }
            if (!Schema::hasColumn('products', 'fat')) {
                $table->string('fat', 20)->nullable()->after('carbs');
            }
            if (!Schema::hasColumn('products', 'fiber')) {
                $table->string('fiber', 20)->nullable()->after('fat');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $columns = ['is_veg', 'is_special', 'calories', 'protein', 'carbs', 'fat', 'fiber'];
            foreach ($columns as $col) {
                if (Schema::hasColumn('products', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
