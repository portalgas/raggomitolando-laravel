<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            if (! Schema::hasColumn('pages', 'body')) {
                $table->longText('body')->nullable()->after('slug');
            }

            if (! Schema::hasColumn('pages', 'gjs_css')) {
                $table->longText('gjs_css')->nullable()->after('body');
            }

            if (! Schema::hasColumn('pages', 'gjs_data')) {
                $table->json('gjs_data')->nullable()->after('gjs_css');
            }
        });
    }
    
    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $columns = array_filter(
                ['gjs_data', 'gjs_css'],
                fn (string $col) => Schema::hasColumn('pages', $col)
            );

            if (! empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};