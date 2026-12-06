<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            if (! Schema::hasColumn('pages', 'type')) {
                $table->enum('type', ['page', 'event', 'model'])
                ->default('page')
                ->after('slug');
            }

            if (! Schema::hasColumn('pages', 'json_source')) {
                $table->json('json_source')
                ->after('type');
            }

            if (! Schema::hasColumn('pages', 'deleted_at')) {
                $table->softDeletes();
            }

        });
    }
    
    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $columns = array_filter(
                ['type', 'deleted_at'],
                fn (string $col) => Schema::hasColumn('pages', $col)
            );

            if (! empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};