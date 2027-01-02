<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('detail_jenis_kegiatan', function (Blueprint $table) {
            if (!Schema::hasColumn('detail_jenis_kegiatan', 'monitoring_evaluasi')) {
                $table->string('monitoring_evaluasi')->nullable()->default('-')->after('hasil_temuan');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('detail_jenis_kegiatan', function (Blueprint $table) {
            if (Schema::hasColumn('detail_jenis_kegiatan', 'monitoring_evaluasi')) {
                $table->dropColumn('monitoring_evaluasi');
            }
        });
    }
};
