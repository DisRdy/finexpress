<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('shippers') && ! Schema::hasColumn('shippers', 'code')) {
            Schema::table('shippers', function (Blueprint $table): void {
                $table->string('code', 10)->nullable()->after('id');
            });
        }

        if (Schema::hasTable('shipments') && ! Schema::hasColumn('shipments', 'sender_code')) {
            Schema::table('shipments', function (Blueprint $table): void {
                $table->string('sender_code', 10)->nullable()->after('shipment_category');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('shippers') && Schema::hasColumn('shippers', 'code')) {
            Schema::table('shippers', function (Blueprint $table): void {
                $table->dropColumn('code');
            });
        }

        if (Schema::hasTable('shipments') && Schema::hasColumn('shipments', 'sender_code')) {
            Schema::table('shipments', function (Blueprint $table): void {
                $table->dropColumn('sender_code');
            });
        }
    }
};
