<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // NOTE: changing column types requires doctrine/dbal package.
        // Run: composer require doctrine/dbal
        if (Schema::hasTable('tb_user')) {
            Schema::table('tb_user', function (Blueprint $table) {
                $table->string('password', 191)->change();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('tb_user')) {
            Schema::table('tb_user', function (Blueprint $table) {
                $table->string('password', 50)->change();
            });
        }
    }
};
