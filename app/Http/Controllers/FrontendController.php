<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Inquiry;
use App\Models\Page;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function home()
    {
        $page = Page::where('slug', 'home')->where('is_published', true)->firstOrFail();
        return view('frontend.page', compact('page'));
    }

    public function blogIndex()
    {
        $page = Page::where('slug', 'blog')->first();
        if (!$page) {
            $page = new Page([
                'slug' => 'blog',
                'title' => 'Blog',
                'meta_title' => '',
                'meta_description' => '',
                'canonical_url' => 'https://dentalcarencure.com/blog',
                'current_page' => 'blog',
            ]);
        }

        $blogs = Blog::where('is_published', true)
            ->orderByDesc('published_at')
            ->orderBy('sort_order')
            ->paginate(9);

        return view('frontend.blog-index', compact('page', 'blogs'));
    }

    public function thanks()
    {
        return view('frontend.thanks');
    }

    public function show(string $slug)
    {
        // Strip legacy .php or .html extension with 301 redirect for SEO parity
        if (preg_match('/^(.+)\.(php|html)$/i', $slug, $m)) {
            $clean = $m[1] === 'index' ? '/' : '/' . $m[1];
            return redirect($clean, 301);
        }

        if ($slug === 'index') {
            return redirect('/', 301);
        }

        if ($slug === 'blog') {
            return $this->blogIndex();
        }

        $blog = Blog::where('slug', $slug)->where('is_published', true)->first();
        if ($blog) {
            return view('frontend.blog-show', compact('blog'));
        }

        $page = Page::where('slug', $slug)->where('is_published', true)->first();
        if ($page) {
            return view('frontend.page', compact('page'));
        }

        abort(404);
    }

    public function sitemap()
    {
        $pages = Page::where('is_published', true)
            ->where('in_sitemap', true)
            ->orderBy('id')
            ->get();

        $blogs = Blog::where('is_published', true)
            ->orderByDesc('published_at')
            ->get();

        return response()
            ->view('frontend.sitemap', compact('pages', 'blogs'))
            ->header('Content-Type', 'application/xml');
    }

    public function bookAppointment(Request $request)
    {
        $data = $this->extractPayload($request);

        Inquiry::create([
            'type' => 'appointment',
            'name' => !empty($data['name']) ? $data['name'] : 'Guest',
            'email' => $data['email'] ?? '',
            'phone' => $data['phone'] ?? null,
            'appointment_date' => $data['bdate'] ?? null,
            'message' => $data['msg'] ?? null,
        ]);

        return response()->json(['status' => 'success']);
    }

    public function quickContact(Request $request)
    {
        $data = $this->extractPayload($request);

        Inquiry::create([
            'type' => 'contact',
            'name' => !empty($data['name']) ? $data['name'] : 'Guest',
            'email' => $data['email'] ?? '',
            'phone' => $data['phone'] ?? null,
            'message' => $data['query'] ?? ($data['msg'] ?? null),
        ]);

        return response()->json(['status' => 'success']);
    }

    protected function extractPayload(Request $request): array
    {
        $data = $request->json()->all();
        if (!empty($data)) {
            return $data;
        }

        $raw = trim((string) $request->getContent());
        if ($raw !== '') {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                return $decoded;
            }
            // Fallback for single-quoted legacy JS payloads: {'name':'...'}
            if (preg_match_all("/'([^']+)'\s*:\s*'([^']*)'/", $raw, $matches, PREG_SET_ORDER)) {
                $parsed = [];
                foreach ($matches as $m) {
                    $parsed[$m[1]] = $m[2];
                }
                if (!empty($parsed)) {
                    return $parsed;
                }
            }
        }

        return $request->all();
    }
}
