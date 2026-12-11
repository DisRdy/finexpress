<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('shipments')) {
            return;
        }

        Schema::table('shipments', function (Blueprint $table): void {
            if (! Schema::hasColumn('shipments', 'dimensions')) {
                $table->json('dimensions')->nullable()->after('height_cm');
            }
        });

        DB::table('shipments')
            ->select(['id', 'length_cm', 'width_cm', 'height_cm', 'dimensions'])
            ->whereNull('dimensions')
            ->whereNotNull('length_cm')
            ->whereNotNull('width_cm')
            ->whereNotNull('height_cm')
            ->orderBy('id')
            ->chunkById(200, function ($rows): void {
                foreach ($rows as $row) {
                    if ((float) $row->length_cm > 0 && (float) $row->width_cm > 0 && (float) $row->height_cm > 0) {
                        DB::table('shipments')
                            ->where('id', $row->id)
                            ->update([
                                'dimensions' => json_encode([[
                                    'length_cm' => (float) $row->length_cm,
                                    'width_cm' => (float) $row->width_cm,
                                    'height_cm' => (float) $row->height_cm,
                                ]]),
                            ]);
                    }
                }
            });
    }

    public function down(): void
    {
        if (! Schema::hasTable('shipments')) {
            return;
        }

        Schema::table('shipments', function (Blueprint $table): void {
            if (Schema::hasColumn('shipments', 'dimensions')) {
                $table->dropColumn('dimensions');
            }
        });
    }
};
