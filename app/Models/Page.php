<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'slug',
        'title',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'og_title',
        'og_image',
        'canonical_url',
        'current_page',
        'extra_head',
        'extra_scripts',
        'body_html',
        'is_published',
        'in_sitemap',
        'sitemap_priority',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'in_sitemap' => 'boolean',
    ];
}
