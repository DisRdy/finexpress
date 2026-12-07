<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('shipments')) {
            return;
        }

        Schema::table('shipments', function (Blueprint $table): void {
            if (! Schema::hasColumn('shipments', 'sender_email')) {
                $table->string('sender_email', 150)->nullable()->after('sender_phone');
            }
            if (! Schema::hasColumn('shipments', 'receiver_email')) {
                $table->string('receiver_email', 150)->nullable()->after('receiver_phone');
            }
            if (! Schema::hasColumn('shipments', 'quantity')) {
                $table->unsignedInteger('quantity')->nullable()->after('pieces');
            }
            if (! Schema::hasColumn('shipments', 'total_freight')) {
                $table->string('total_freight', 60)->nullable()->after('payment_mode');
            }
            if (! Schema::hasColumn('shipments', 'departure_time')) {
                $table->string('departure_time', 20)->nullable()->after('carrier_reference_number');
            }
            if (! Schema::hasColumn('shipments', 'pickup_date')) {
                $table->date('pickup_date')->nullable()->after('departure_time');
            }
            if (! Schema::hasColumn('shipments', 'pickup_time')) {
                $table->string('pickup_time', 20)->nullable()->after('pickup_date');
            }
            if (! Schema::hasColumn('shipments', 'type_of_shipment')) {
                $table->string('type_of_shipment', 80)->nullable()->after('agent_name');
            }
            if (! Schema::hasColumn('shipments', 'show_shipper_info')) {
                $table->boolean('show_shipper_info')->default(true)->after('notes');
            }
            if (! Schema::hasColumn('shipments', 'show_receiver_info')) {
                $table->boolean('show_receiver_info')->default(true)->after('show_shipper_info');
            }
            if (! Schema::hasColumn('shipments', 'show_shipment_info')) {
                $table->boolean('show_shipment_info')->default(true)->after('show_receiver_info');
            }
        });
    }

    public function down(): void
    {
        Schema::table('shipments', function (Blueprint $table): void {
            $columns = [
                'sender_email',
                'receiver_email',
                'quantity',
                'total_freight',
                'departure_time',
                'pickup_date',
                'pickup_time',
                'type_of_shipment',
                'show_shipper_info',
                'show_receiver_info',
                'show_shipment_info',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('shipments', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
