<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Extends the existing polymorphic `files` table so it can fully serve as
 * the storefront media engine (spec §12) without spatie-medialibrary:
 * - alt: translatable alt text (required for primary images)
 * - color_id: lets the product gallery swap images when a color is picked
 * - is_primary: marks the main image of the group
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('files', function (Blueprint $table) {
            // The original files table shipped without sort_order even though
            // the model exposes it — added here for gallery ordering.
            $table->unsignedInteger('sort_order')->default(0)->after('group');
            $table->json('alt')->nullable()->after('sort_order');
            $table->foreignId('color_id')->nullable()->after('alt')
                ->constrained()->nullOnDelete();
            $table->boolean('is_primary')->default(false)->after('color_id');
        });
    }

    public function down(): void
    {
        Schema::table('files', function (Blueprint $table) {
            $table->dropForeign(['color_id']);
            $table->dropColumn(['sort_order', 'alt', 'color_id', 'is_primary']);
        });
    }
};
