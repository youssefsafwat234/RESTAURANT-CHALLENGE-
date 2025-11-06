<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->text('description')->nullable()->after('name');
            $table->decimal('cost_price', 8, 2)->nullable()->after('price');
            $table->string('image_url')->nullable()->after('category');
            $table->boolean('is_active')->default(true)->after('image_url');
            $table->integer('preparation_time')->nullable()->comment('Preparation time in minutes')->after('is_active');

            // Add indexes for better performance
            $table->index(['is_active']);
            $table->index(['is_active', 'available']);
            $table->index('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['is_active']);
            $table->dropIndex(['is_active', 'available']);
            $table->dropIndex(['name']);
            $table->dropColumn([
                'description',
                'cost_price',
                'image_url',
                'is_active',
                'preparation_time'
            ]);
        });
    }
};
