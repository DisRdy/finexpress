<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('receivers')) {
            Schema::create('receivers', function (Blueprint $table): void {
                $table->id();
                $table->string('name');
                $table->string('phone', 40)->unique();
                $table->string('email', 150)->nullable();
                $table->text('address');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('receivers');
    }
};
