<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('data_ips', function (Blueprint $table): void {
            $table->decimal('ips_1', 10, 8)->nullable()->change();
            $table->decimal('ips_2', 10, 8)->nullable()->change();
            $table->decimal('ips_3', 10, 8)->nullable()->change();
            $table->decimal('ips_4', 10, 8)->nullable()->change();
            $table->decimal('ips_5', 10, 8)->nullable()->change();
            $table->decimal('ipk_akhir_aktual', 10, 8)->nullable()->change();
        });

        Schema::table('prediksi_ipks', function (Blueprint $table): void {
            $table->decimal('ips_1', 10, 8)->change();
            $table->decimal('ips_2', 10, 8)->change();
            $table->decimal('ips_3', 10, 8)->change();
            $table->decimal('ips_4', 10, 8)->change();
            $table->decimal('ips_5', 10, 8)->change();
        });
    }

    public function down(): void
    {
        Schema::table('data_ips', function (Blueprint $table): void {
            $table->decimal('ips_1', 4, 2)->nullable()->change();
            $table->decimal('ips_2', 4, 2)->nullable()->change();
            $table->decimal('ips_3', 4, 2)->nullable()->change();
            $table->decimal('ips_4', 4, 2)->nullable()->change();
            $table->decimal('ips_5', 4, 2)->nullable()->change();
            $table->decimal('ipk_akhir_aktual', 5, 3)->nullable()->change();
        });

        Schema::table('prediksi_ipks', function (Blueprint $table): void {
            $table->decimal('ips_1', 4, 2)->change();
            $table->decimal('ips_2', 4, 2)->change();
            $table->decimal('ips_3', 4, 2)->change();
            $table->decimal('ips_4', 4, 2)->change();
            $table->decimal('ips_5', 4, 2)->change();
        });
    }
};
