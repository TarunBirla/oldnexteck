<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class SeoMetadata extends Model
{
    use HasFactory;

    protected $table = 'seo_metadata';

    protected $fillable = [
        'route_key',
        'page_name',
        'seo_title',
        'meta_description',
        'focus_keyword',
        'secondary_keywords',
        'canonical_url',
        'meta_robots',
        'og_title',
        'og_description',
        'og_image',
        'twitter_title',
        'twitter_description',
        'twitter_image',
        'schema_type',
        'custom_json_ld',
        'is_indexable',
    ];

    protected $casts = [
        'is_indexable' => 'boolean',
    ];

    /**
     * Create seo_metadata table safely on demand if migrations haven't been executed.
     */
    public static function ensureTableExists(): void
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
}
