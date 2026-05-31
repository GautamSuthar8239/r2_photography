<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::rename('admin_login_logs', 'login_logs');
    }

    public function down(): void
    {
        Schema::rename('login_logs', 'admin_login_logs');
    }
};
