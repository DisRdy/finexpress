<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('shipment_categories')) {
            Schema::create('shipment_categories', function (Blueprint $table): void {
                $table->id();
                $table->string('name', 50)->unique();
                $table->string('slug', 50)->unique();
                $table->timestamps();
            });

            $now = now();
            DB::table('shipment_categories')->insert([
                ['name' => 'ANTRE', 'slug' => 'antre', 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'BEST', 'slug' => 'best', 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'LAGAS', 'slug' => 'lagas', 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'WORLDWIDE', 'slug' => 'worldwide', 'created_at' => $now, 'updated_at' => $now],
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('shipment_categories');
    }
};
