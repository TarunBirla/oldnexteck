<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('seo_metadata')) {
            Schema::create('seo_metadata', function (Blueprint $table) {
                $table->id();
                $table->string('route_key')->unique();
                $table->string('page_name');
                $table->string('seo_title', 255)->nullable();
                $table->text('meta_description')->nullable();
                $table->string('focus_keyword', 255)->nullable();
                $table->text('secondary_keywords')->nullable();
                $table->string('canonical_url', 500)->nullable();
                $table->string('meta_robots', 120)->default('index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1');
                $table->string('og_title', 255)->nullable();
                $table->text('og_description')->nullable();
                $table->string('og_image', 500)->nullable();
                $table->string('twitter_title', 255)->nullable();
                $table->text('twitter_description')->nullable();
                $table->string('twitter_image', 500)->nullable();
                $table->string('schema_type', 100)->default('WebPage');
                $table->longText('custom_json_ld')->nullable();
                $table->boolean('is_indexable')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('seo_metadata');
    }
};
