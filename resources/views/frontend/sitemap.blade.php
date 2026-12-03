{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach ($pages as $page)
  <url>
    <loc>{{ $page->canonical_url ?: ($page->slug === 'home' ? 'https://dentalcarencure.com/' : 'https://dentalcarencure.com/' . $page->slug) }}</loc>
    <priority>{{ $page->sitemap_priority ?: '0.80' }}</priority>
  </url>
@endforeach
@foreach ($blogs as $blog)
  <url>
    <loc>{{ $blog->canonical_url ?: ('https://dentalcarencure.com/' . $blog->slug) }}</loc>
    <priority>0.70</priority>
  </url>
@endforeach
</urlset>
