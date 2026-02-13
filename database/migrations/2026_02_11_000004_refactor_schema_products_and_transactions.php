<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Alter tabel 'products'
        Schema::table('products', function (Blueprint $table) {
            $table->renameColumn('code', 'barcode');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->string('barcode')->nullable()->change();
        });

        // Add category_id and unit_id foreign keys
        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable()->after('name')->constrained('categories')->nullOnDelete();
            $table->foreignId('unit_id')->nullable()->after('stock')->constrained('units')->nullOnDelete();
        });

        // Drop old string columns
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['category', 'unit']);
        });

        // Alter tabel 'transaction_details'
        Schema::table('transaction_details', function (Blueprint $table) {
            $table->decimal('profit', 15, 2)->after('subtotal')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('transaction_details', function (Blueprint $table) {
            $table->dropColumn('profit');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->string('category')->default('');
            $table->string('unit')->default('');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropForeign(['unit_id']);
            $table->dropColumn(['category_id', 'unit_id']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->string('barcode')->nullable(false)->change();
            $table->renameColumn('barcode', 'code');
        });
    }
};
