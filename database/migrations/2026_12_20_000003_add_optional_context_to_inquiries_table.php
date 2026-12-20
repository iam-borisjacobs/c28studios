<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inquiries', function (Blueprint $table) {
            $table->string('repo_url', 255)->nullable()->after('timeline');
            $table->string('current_infrastructure', 255)->nullable()->after('repo_url');
        });
    }

    public function down(): void
    {
        Schema::table('inquiries', function (Blueprint $table) {
            $table->dropColumn(['repo_url', 'current_infrastructure']);
        });
    }
};
