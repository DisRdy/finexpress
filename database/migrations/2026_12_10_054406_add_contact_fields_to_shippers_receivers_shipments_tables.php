<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('shippers') && ! Schema::hasColumn('shippers', 'contact_name')) {
            Schema::table('shippers', function (Blueprint $table): void {
                $table->string('contact_name')->nullable()->after('name');
            });
        }

        if (Schema::hasTable('receivers') && ! Schema::hasColumn('receivers', 'contact_person')) {
            Schema::table('receivers', function (Blueprint $table): void {
                $table->string('contact_person')->nullable()->after('name');
            });
        }

        if (Schema::hasTable('shipments')) {
            Schema::table('shipments', function (Blueprint $table): void {
                if (! Schema::hasColumn('shipments', 'sender_contact_name')) {
                    $table->string('sender_contact_name')->nullable()->after('sender_name');
                }
                if (! Schema::hasColumn('shipments', 'receiver_contact_person')) {
                    $table->string('receiver_contact_person')->nullable()->after('receiver_name');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('shippers') && Schema::hasColumn('shippers', 'contact_name')) {
            Schema::table('shippers', function (Blueprint $table): void {
                $table->dropColumn('contact_name');
            });
        }

        if (Schema::hasTable('receivers') && Schema::hasColumn('receivers', 'contact_person')) {
            Schema::table('receivers', function (Blueprint $table): void {
                $table->dropColumn('contact_person');
            });
        }

        if (Schema::hasTable('shipments')) {
            Schema::table('shipments', function (Blueprint $table): void {
                $columns = array_values(array_filter([
                    Schema::hasColumn('shipments', 'sender_contact_name') ? 'sender_contact_name' : null,
                    Schema::hasColumn('shipments', 'receiver_contact_person') ? 'receiver_contact_person' : null,
                ]));
                if ($columns !== []) {
                    $table->dropColumn($columns);
                }
            });
        }
    }
};
