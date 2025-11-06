<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('branches', function (Blueprint $table) {
            $table->text('address')->nullable()->after('name');
            $table->string('phone')->nullable()->after('address');
            $table->string('email')->nullable()->after('phone');
            $table->string('manager_name')->nullable()->after('email');
            $table->boolean('is_active')->default(true)->after('retention_rate');
            $table->time('opening_time')->nullable()->after('is_active');
            $table->time('closing_time')->nullable()->after('opening_time');

            // Add indexes for better performance
            $table->index('is_active');
            $table->index('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('branches', function (Blueprint $table) {
            $table->dropIndex(['is_active']);
            $table->dropIndex(['email']);
            $table->dropColumn([
                'address',
                'phone',
                'email',
                'manager_name',
                'is_active',
                'opening_time',
                'closing_time'
            ]);
        });
    }
};
