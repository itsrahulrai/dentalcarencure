<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\Page;
use Illuminate\Database\Seeder;

class PagesAndBlogsSeeder extends Seeder
{
    public function run(): void
    {
        $pagesJsonPath = database_path('seeders/data/extracted_pages.json');
        $blogsJsonPath = database_path('seeders/data/extracted_blogs.json');

        $pagesData = json_decode(file_get_contents($pagesJsonPath), true) ?? [];
        $blogsList = json_decode(file_get_contents($blogsJsonPath), true) ?? [];

        // Sitemap priorities from original sitemap.xml
        $sitemapPriorities = [];
        $sitemapFile = base_path('unused_files/legacy_php/sitemap.xml');
        if (file_exists($sitemapFile)) {
            $xml = simplexml_load_file($sitemapFile);
            if ($xml) {
                foreach ($xml->url as $u) {
                    $loc = (string) $u->loc;
                    $prio = (string) ($u->priority ?? '0.80');
                    $path = trim(parse_url($loc, PHP_URL_PATH) ?? '', '/');
                    $slug = $path === '' ? 'home' : $path;
                    $sitemapPriorities[$slug] = $prio;
                }
            }
        }

        // Index blogs by slug
        $blogSlugs = [];
        foreach ($blogsList as $idx => $b) {
            $slug = ltrim($b['href'] ?? '', '/');
            if (!$slug) {
                continue;
            }
            $blogSlugs[$slug] = true;

            $pageMeta = $pagesData[$slug] ?? [];
            $title = $b['title'] ?? ($pageMeta['pageTitle'] ?? ucwords(str_replace('-', ' ', $slug)));

            Blog::updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $title,
                    'image' => $b['image'] ?? null,
                    'excerpt' => $b['excerpt'] ?? null,
                    'published_at' => !empty($b['datetime']) ? $b['datetime'] : now()->toDateString(),
                    'meta_title' => $pageMeta['pageTitle'] ?? $title,
                    'meta_description' => $pageMeta['pageDesc'] ?? ($b['excerpt'] ?? ''),
                    'meta_keywords' => $pageMeta['pageKeywords'] ?? null,
                    'og_title' => $pageMeta['pageOgTitle'] ?? ($pageMeta['pageTitle'] ?? $title),
                    'og_image' => $pageMeta['pageImage'] ?? null,
                    'canonical_url' => $pageMeta['pageCanon'] ?? ('https://dentalcarencure.com/' . $slug),
                    'current_page' => $pageMeta['currentPage'] ?? 'blog',
                    'extra_head' => $pageMeta['extraHead'] ?? null,
                    'extra_scripts' => $pageMeta['extraScripts'] ?? null,
                    'body_html' => $pageMeta['body_html'] ?? '',
                    'is_published' => true,
                    'sort_order' => $idx + 1,
                ]
            );
        }

        // Seed all remaining pages into `pages` table
        foreach ($pagesData as $slug => $p) {
            if (isset($blogSlugs[$slug])) {
                continue;
            }

            $friendlyTitle = trim(strip_tags(html_entity_decode($p['pageTitle'] ?? '')));
            if ($friendlyTitle === '') {
                $friendlyTitle = $slug === 'home' ? 'Home' : ucwords(str_replace(['-', '_'], ' ', $slug));
            }

            Page::updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $friendlyTitle,
                    'meta_title' => $p['pageTitle'] ?? '',
                    'meta_description' => $p['pageDesc'] ?? '',
                    'meta_keywords' => $p['pageKeywords'] ?? null,
                    'og_title' => $p['pageOgTitle'] ?? ($p['pageTitle'] ?? ''),
                    'og_image' => $p['pageImage'] ?? null,
                    'canonical_url' => $p['pageCanon'] ?? ($slug === 'home' ? 'https://dentalcarencure.com' : 'https://dentalcarencure.com/' . $slug),
                    'current_page' => $p['currentPage'] ?? 'home',
                    'extra_head' => $p['extraHead'] ?? null,
                    'extra_scripts' => $p['extraScripts'] ?? null,
                    'body_html' => $p['body_html'] ?? '',
                    'is_published' => true,
                    'in_sitemap' => isset($sitemapPriorities[$slug]),
                    'sitemap_priority' => $sitemapPriorities[$slug] ?? '0.80',
                ]
            );
        }
    }
}
