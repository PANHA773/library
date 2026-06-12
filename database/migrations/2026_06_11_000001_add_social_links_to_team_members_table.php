<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('team_members', function (Blueprint $table) {
            $table->string('image_path')->nullable()->after('image_url');
            $table->string('telegram_url')->nullable()->after('email');
            $table->string('facebook_url')->nullable()->after('telegram_url');
        });
    }

    public function down(): void
    {
        Schema::table('team_members', function (Blueprint $table) {
            $table->dropColumn(['image_path', 'telegram_url', 'facebook_url']);
        });
    }
};
