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
            $table->decimal('ips_1', 4, 2)->nullable()->change();
            $table->decimal('ips_2', 4, 2)->nullable()->change();
        });

        DB::table('data_ips')->update([
            'ips_1' => null,
            'ips_2' => null,
            'is_complete' => false,
            'validated_at' => null,
        ]);
    }

    public function down(): void
    {
        DB::table('data_ips')->whereNull('ips_1')->update(['ips_1' => 0]);
        DB::table('data_ips')->whereNull('ips_2')->update(['ips_2' => 0]);

        Schema::table('data_ips', function (Blueprint $table): void {
            $table->decimal('ips_1', 4, 2)->nullable(false)->change();
            $table->decimal('ips_2', 4, 2)->nullable(false)->change();
        });
    }
};
