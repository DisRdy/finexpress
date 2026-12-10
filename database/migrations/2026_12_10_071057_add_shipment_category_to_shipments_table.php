<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('shipments') && ! Schema::hasColumn('shipments', 'shipment_category')) {
            Schema::table('shipments', function (Blueprint $table): void {
                $table->string('shipment_category', 80)->nullable()->after('service_type');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('shipments') && Schema::hasColumn('shipments', 'shipment_category')) {
            Schema::table('shipments', function (Blueprint $table): void {
                $table->dropColumn('shipment_category');
            });
        }
    }
};
