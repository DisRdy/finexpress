<?php

use App\Services\ShipmentWeightCalculator;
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
            if (! Schema::hasColumn('shipments', 'length_cm')) {
                $table->decimal('length_cm', 8, 2)->nullable()->after('weight');
            }
            if (! Schema::hasColumn('shipments', 'width_cm')) {
                $table->decimal('width_cm', 8, 2)->nullable()->after('length_cm');
            }
            if (! Schema::hasColumn('shipments', 'height_cm')) {
                $table->decimal('height_cm', 8, 2)->nullable()->after('width_cm');
            }
            if (! Schema::hasColumn('shipments', 'volume_weight')) {
                $table->decimal('volume_weight', 8, 2)->nullable()->after('height_cm');
            }
            if (! Schema::hasColumn('shipments', 'chargeable_weight')) {
                $table->decimal('chargeable_weight', 8, 2)->nullable()->after('volume_weight');
            }
        });

        $hasLegacyDimension = Schema::hasColumn('shipments', 'dimension');
        $calculator = app(ShipmentWeightCalculator::class);

        $selectColumns = ['id', 'weight', 'quantity', 'pieces', 'length_cm', 'width_cm', 'height_cm', 'volume_weight', 'chargeable_weight'];
        if ($hasLegacyDimension) {
            $selectColumns[] = 'dimension';
        }

        DB::table('shipments')
            ->select($selectColumns)
            ->orderBy('id')
            ->chunkById(200, function ($rows) use ($hasLegacyDimension, $calculator): void {
                foreach ($rows as $row) {
                    $length = $row->length_cm;
                    $width = $row->width_cm;
                    $height = $row->height_cm;

                    if (
                        $hasLegacyDimension
                        && ($length === null || $width === null || $height === null)
                        && is_string($row->dimension)
                        && preg_match('/^\s*(\d+(?:[.,]\d+)?)\s*[xX×*]\s*(\d+(?:[.,]\d+)?)\s*[xX×*]\s*(\d+(?:[.,]\d+)?)\s*(?:cm)?\s*$/u', $row->dimension, $matches)
                    ) {
                        $length = (float) str_replace(',', '.', $matches[1]);
                        $width = (float) str_replace(',', '.', $matches[2]);
                        $height = (float) str_replace(',', '.', $matches[3]);
                    }

                    $calc = $calculator->calculate(
                        $row->volume_weight,
                    );

                    $updates = [];
                    if ($length !== $row->length_cm) {
                        $updates['length_cm'] = $length;
                    }
                    if ($width !== $row->width_cm) {
                        $updates['width_cm'] = $width;
                    }
                    if ($height !== $row->height_cm) {
                        $updates['height_cm'] = $height;
                    }
                    if ($row->chargeable_weight === null && $calc['chargeable_weight'] !== null) {
                        $updates['chargeable_weight'] = $calc['chargeable_weight'];
                    }

                    if ($updates !== []) {
                        DB::table('shipments')->where('id', $row->id)->update($updates);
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
            $columns = [
                'length_cm',
                'width_cm',
                'height_cm',
                'volume_weight',
                'chargeable_weight',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('shipments', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
