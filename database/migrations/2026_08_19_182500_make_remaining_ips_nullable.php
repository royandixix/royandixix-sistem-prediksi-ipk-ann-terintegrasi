<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('data_ips', function (Blueprint $table): void {
            $table->decimal('ips_3', 4, 2)->nullable()->change();
            $table->decimal('ips_4', 4, 2)->nullable()->change();
            $table->decimal('ips_5', 4, 2)->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('data_ips')->whereNull('ips_3')->update(['ips_3' => 0]);
        DB::table('data_ips')->whereNull('ips_4')->update(['ips_4' => 0]);
        DB::table('data_ips')->whereNull('ips_5')->update(['ips_5' => 0]);

        Schema::table('data_ips', function (Blueprint $table): void {
            $table->decimal('ips_3', 4, 2)->nullable(false)->change();
            $table->decimal('ips_4', 4, 2)->nullable(false)->change();
            $table->decimal('ips_5', 4, 2)->nullable(false)->change();
        });
    }
};
