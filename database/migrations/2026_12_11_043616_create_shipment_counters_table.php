<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('shipment_counters')) {
            Schema::create('shipment_counters', function (Blueprint $table): void {
                $table->id();
                $table->smallInteger('year')->unique();
                $table->integer('last_number')->default(0);
                $table->timestamps();
            });
        }

        if (Schema::hasTable('shipments')) {
            Schema::table('shipments', function (Blueprint $table): void {
                if (! Schema::hasIndex('shipments', 'shipments_tracking_number_unique')) {
                    if (Schema::hasIndex('shipments', 'shipments_tracking_number_index')) {
                        $table->dropIndex('shipments_tracking_number_index');
                    }
                    $table->unique('tracking_number', 'shipments_tracking_number_unique');
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('shipment_counters');
    }
};
