<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('page_views', function (Blueprint $table) {
            $table->string('browser')->nullable()->after('user_agent');
            $table->string('browser_version')->nullable()->after('browser');
            $table->string('os')->nullable()->after('browser_version');
            $table->string('os_version')->nullable()->after('os');
            $table->string('device_type')->nullable()->after('os_version');
            $table->text('full_url')->nullable()->after('url');
            $table->string('user_name')->nullable()->after('full_url');
        });
    }

    public function down(): void
    {
        Schema::table('page_views', function (Blueprint $table) {
            $table->dropColumn([
                'browser', 'browser_version', 'os', 'os_version',
                'device_type', 'full_url', 'user_name',
            ]);
        });
    }
};
