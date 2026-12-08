<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('shipments')) {
            Schema::table('shipments', function (Blueprint $table): void {
                if (! Schema::hasIndex('shipments', 'shipments_tracking_number_index')
                    && ! Schema::hasIndex('shipments', 'shipments_tracking_number_unique')) {
                    $table->index('tracking_number', 'shipments_tracking_number_index');
                }
                if (! Schema::hasIndex('shipments', 'shipments_current_status_index')) {
                    $table->index('current_status', 'shipments_current_status_index');
                }
                if (! Schema::hasIndex('shipments', 'shipments_created_at_index')) {
                    $table->index('created_at', 'shipments_created_at_index');
                }
            });
        }

        if (Schema::hasTable('shipment_histories')) {
            Schema::table('shipment_histories', function (Blueprint $table): void {
                if (! Schema::hasIndex('shipment_histories', 'shipment_histories_shipment_id_index')) {
                    $table->index('shipment_id', 'shipment_histories_shipment_id_index');
                }
                if (! Schema::hasIndex('shipment_histories', 'shipment_histories_tracked_at_index')) {
                    $table->index('tracked_at', 'shipment_histories_tracked_at_index');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('shipments')) {
            Schema::table('shipments', function (Blueprint $table): void {
                if (Schema::hasIndex('shipments', 'shipments_tracking_number_index')) {
                    $table->dropIndex('shipments_tracking_number_index');
                }
                if (Schema::hasIndex('shipments', 'shipments_current_status_index')) {
                    $table->dropIndex('shipments_current_status_index');
                }
                if (Schema::hasIndex('shipments', 'shipments_created_at_index')) {
                    $table->dropIndex('shipments_created_at_index');
                }
            });
        }

        if (Schema::hasTable('shipment_histories')) {
            Schema::table('shipment_histories', function (Blueprint $table): void {
                if (Schema::hasIndex('shipment_histories', 'shipment_histories_shipment_id_index')) {
                    $table->dropIndex('shipment_histories_shipment_id_index');
                }
                if (Schema::hasIndex('shipment_histories', 'shipment_histories_tracked_at_index')) {
                    $table->dropIndex('shipment_histories_tracked_at_index');
                }
            });
        }
    }
};
