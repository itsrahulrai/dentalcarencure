<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageController extends Controller
{
    public function index(Request $request)
    {
        $query = Page::query();

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%")
                  ->orWhere('meta_title', 'like', "%{$search}%");
            });
        }

        $pages = $query->orderByRaw("CASE WHEN slug = 'home' THEN 0 ELSE 1 END")
            ->orderBy('title')
            ->paginate(20)
            ->withQueryString();

        $displayedFrom = $this->buildDisplayedFromMap($pages->getCollection());

        return view('admin.pages.index', compact('pages', 'search', 'displayedFrom'));
    }

    private function buildDisplayedFromMap($targetPages): array
    {
        $allPages = Page::select(['id', 'slug', 'title', 'body_html'])->get();
        $layoutPath = resource_path('views/layouts/frontend.blade.php');
        $layoutHtml = is_file($layoutPath) ? file_get_contents($layoutPath) : '';

        $headerHtml = '';
        $footerHtml = '';
        if ($layoutHtml !== '') {
            if (preg_match('/<header\b[^>]*>.*?<\/header>/is', $layoutHtml, $hm)) {
                $headerHtml = $hm[0];
            }
            if (preg_match('/<footer\b[^>]*>.*?<\/footer>/is', $layoutHtml, $fm)) {
                $footerHtml = $fm[0];
            }
        }

        $map = [];
        foreach ($targetPages as $target) {
            $slug = $target->slug;
            $menus = [];
            $parentPages = [];

            if ($slug === 'home') {
                $menus[] = 'Header Menu (Home)';
            } else {
                $quoted = preg_quote($slug, '/');
                $bladePattern = '/url\(\s*[\'"]\/' . $quoted . '\/?[\'"]\s*\)/i';
                $hrefPattern = '/href=["\'](?:https?:\/\/[^"\']*)?\/?' . $quoted . '(?:\.html|\/)?(?:["\'#?])/i';

                if ($headerHtml !== '' && (preg_match($bladePattern, $headerHtml) || preg_match($hrefPattern, $headerHtml))) {
                    $menus[] = 'Header Menu';
                }
                if ($footerHtml !== '' && (preg_match($bladePattern, $footerHtml) || preg_match($hrefPattern, $footerHtml))) {
                    $menus[] = 'Footer';
                }

                $bodyHrefPattern = '/href=["\'](?:https?:\/\/[^"\']*)?\/' . $quoted . '(?:\.html|\/)?(?:["\'#?])|href=["\']' . $quoted . '(?:\.html|\/)?(?:["\'#?])/i';
                foreach ($allPages as $other) {
                    if ($other->id === $target->id || empty($other->body_html)) {
                        continue;
                    }
                    if (preg_match($bodyHrefPattern, $other->body_html)) {
                        $parentPages[] = [
                            'id' => $other->id,
                            'slug' => $other->slug === 'home' ? '/' : '/' . $other->slug,
                            'title' => $other->title,
                        ];
                    }
                }
            }

            $map[$target->id] = [
                'menus' => $menus,
                'pages' => $parentPages,
            ];
        }

        return $map;
    }

    public function create()
    {
        $page = new Page([
            'is_published' => true,
            'in_sitemap' => true,
            'sitemap_priority' => '0.80',
            'current_page' => 'services',
        ]);
        return view('admin.pages.form', compact('page'));
    }

    public function store(Request $request)
    {
        $data = $this->validatePage($request);
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }
        $data['og_title'] = $data['meta_title'] ?: $data['title'];
        $data['og_image'] = $this->handleOgImage($request, $data['og_image'] ?? null);
        if (empty($data['canonical_url'])) {
            $data['canonical_url'] = 'https://dentalcarencure.com' . ($data['slug'] === 'home' ? '' : '/' . $data['slug']);
        }

        $page = Page::create($data);

        return redirect()->route('admin.pages.edit', $page)
            ->with('success', 'Page created successfully!');
    }

    public function edit(Page $page)
    {
        $editorBody = $page->body_html;
        $aboutPattern = '/(<div\s+class="who-we-are-block"[^>]*>)(.*?)(<\/div>\s*<\/div>\s*<!--\s*Appointment Form\s*-->)/is';
        if ($page->slug === 'aboutus' && preg_match($aboutPattern, $page->body_html ?? '', $m)) {
            $editorBody = trim($m[2]);
        }

        return view('admin.pages.form', compact('page', 'editorBody'));
    }

    public function update(Request $request, Page $page)
    {
        $data = $this->validatePage($request, $page->id);
        $data['og_title'] = $data['meta_title'] ?: $data['title'];
        $data['og_image'] = $this->handleOgImage($request, $data['og_image'] ?? $page->og_image);
        if (empty($data['canonical_url'])) {
            $data['canonical_url'] = 'https://dentalcarencure.com' . ($data['slug'] === 'home' ? '' : '/' . $data['slug']);
        }

        $aboutPattern = '/(<div\s+class="who-we-are-block"[^>]*>)(.*?)(<\/div>\s*<\/div>\s*<!--\s*Appointment Form\s*-->)/is';
        if ($page->slug === 'aboutus' && isset($data['body_html'])) {
            $fullHtml = $page->body_html ?? '';
            if (preg_match($aboutPattern, $fullHtml)) {
                $newContent = $data['body_html'];
                $data['body_html'] = preg_replace_callback(
                    $aboutPattern,
                    fn ($m) => $m[1] . "\n" . $newContent . "\n" . $m[3],
                    $fullHtml,
                    1
                ) ?? $fullHtml;
            }
        }

        $page->update($data);

        return redirect()->route('admin.pages.edit', $page)
            ->with('success', 'Page updated successfully!');
    }

    public function destroy(Page $page)
    {
        if ($page->slug === 'home') {
            return back()->with('error', 'The Home page cannot be deleted.');
        }

        $page->delete();
        return redirect()->route('admin.pages.index')->with('success', 'Page deleted.');
    }

    public function toggleStatus(Page $page)
    {
        $page->update(['is_published' => !$page->is_published]);

        return back()->with('success', $page->is_published ? 'Page published.' : 'Page moved to draft.');
    }

    protected function validatePage(Request $request, ?int $ignoreId = null): array
    {
        $uniqueRule = 'unique:pages,slug' . ($ignoreId ? ',' . $ignoreId : '');

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', $uniqueRule],
            'meta_title' => ['nullable', 'string', 'max:500'],
            'meta_description' => ['nullable', 'string'],
            'meta_keywords' => ['nullable', 'string'],
            'og_title' => ['nullable', 'string', 'max:500'],
            'og_image' => ['nullable', 'string', 'max:500'],
            'canonical_url' => ['nullable', 'string', 'max:500'],
            'current_page' => ['nullable', 'string', 'max:100'],
            'extra_head' => ['nullable', 'string'],
            'extra_scripts' => ['nullable', 'string'],
            'body_html' => ['nullable', 'string'],
            'sitemap_priority' => ['nullable', 'string', 'max:10'],
        ]);

        $validated['slug'] = trim($validated['slug'], '/');
        $validated['is_published'] = $request->boolean('is_published');
        $validated['in_sitemap'] = $request->boolean('in_sitemap');

        return $validated;
    }

    protected function handleOgImage(Request $request, ?string $current): ?string
    {
        if ($request->hasFile('og_image_file')) {
            $path = $request->file('og_image_file')->store('pages', 'public');
            return 'storage/' . $path;
        }
        return $current;
    }
}
