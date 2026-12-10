<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();

        try {
            Schema::table('clientes', function (Blueprint $table): void {
                $table->string('telefono')->nullable()->change();
            });
        } finally {
            Schema::enableForeignKeyConstraints();
        }
    }

    public function down(): void
    {
        DB::table('clientes')->whereNull('telefono')->update(['telefono' => '']);

        Schema::disableForeignKeyConstraints();

        try {
            Schema::table('clientes', function (Blueprint $table): void {
                $table->string('telefono')->nullable(false)->change();
            });
        } finally {
            Schema::enableForeignKeyConstraints();
        }
    }
};
