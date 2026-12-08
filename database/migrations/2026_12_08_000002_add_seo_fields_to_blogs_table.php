<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('blogs')) {
            Schema::table('blogs', function (Blueprint $table) {
                if (!Schema::hasColumn('blogs', 'seo_title')) {
                    $table->string('seo_title', 255)->nullable()->after('title');
                }
                if (!Schema::hasColumn('blogs', 'meta_description')) {
                    $table->text('meta_description')->nullable()->after('seo_title');
                }
                if (!Schema::hasColumn('blogs', 'focus_keyword')) {
                    $table->string('focus_keyword', 255)->nullable()->after('meta_description');
                }
                if (!Schema::hasColumn('blogs', 'secondary_keywords')) {
                    $table->text('secondary_keywords')->nullable()->after('focus_keyword');
                }
                if (!Schema::hasColumn('blogs', 'featured_image_alt')) {
                    $table->string('featured_image_alt', 255)->nullable()->after('image');
                }
                if (!Schema::hasColumn('blogs', 'author_name')) {
                    $table->string('author_name', 150)->nullable()->after('featured_image_alt');
                }
                if (!Schema::hasColumn('blogs', 'canonical_url')) {
                    $table->string('canonical_url', 500)->nullable()->after('author_name');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('blogs')) {
            Schema::table('blogs', function (Blueprint $table) {
                $cols = ['seo_title', 'meta_description', 'focus_keyword', 'secondary_keywords', 'featured_image_alt', 'author_name', 'canonical_url'];
                foreach ($cols as $col) {
                    if (Schema::hasColumn('blogs', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
