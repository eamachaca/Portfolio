<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->json('resume_settings')->nullable()->after('resume');
        });

        Schema::table('experiences', function (Blueprint $table): void {
            $table->string('url', 2048)->nullable()->after('logo');
        });

        Schema::table('studies', function (Blueprint $table): void {
            $table->string('location')->nullable()->after('institution');
        });
    }

    public function down(): void
    {
        Schema::table('studies', fn (Blueprint $table) => $table->dropColumn('location'));
        Schema::table('experiences', fn (Blueprint $table) => $table->dropColumn('url'));
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('resume_settings'));
    }
};
