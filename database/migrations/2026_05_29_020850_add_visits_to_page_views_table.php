<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('page_views', function (Blueprint $table) {
            $table->integer('visits')->default(1)->after('referrer');
        });

        $driver = DB::connection()->getDriverName();

        if ($driver === 'sqlite') {
            DB::statement("
                UPDATE page_views SET visits = (
                    SELECT COUNT(*) FROM page_views AS pv2
                    WHERE pv2.ip = page_views.ip
                    AND pv2.url = page_views.url
                    AND DATE(pv2.visited_at) = DATE(page_views.visited_at)
                ) WHERE id IN (
                    SELECT MIN(id) FROM page_views GROUP BY ip, url, DATE(visited_at)
                )
            ");
            DB::statement("
                DELETE FROM page_views WHERE id NOT IN (
                    SELECT MIN(id) FROM page_views GROUP BY ip, url, DATE(visited_at)
                )
            ");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('page_views', function (Blueprint $table) {
            $table->dropColumn('visits');
        });
    }
};
