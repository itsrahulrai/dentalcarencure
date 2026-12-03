<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = Blog::query();

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        $blogs = $query->orderByDesc('published_at')
            ->orderBy('sort_order')
            ->paginate(15)
            ->withQueryString();

        return view('admin.blogs.index', compact('blogs', 'search'));
    }

    public function create()
    {
        $blog = new Blog([
            'is_published' => true,
            'published_at' => now()->toDateString(),
            'current_page' => 'blog',
            'sort_order' => 0,
        ]);
        return view('admin.blogs.form', compact('blog'));
    }

    public function store(Request $request)
    {
        $data = $this->validateBlog($request);
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }
        if ($request->hasFile('image_file')) {
            $data['image'] = 'storage/' . $request->file('image_file')->store('blogs', 'public');
        }
        if ($request->hasFile('og_image_file')) {
            $data['og_image'] = 'storage/' . $request->file('og_image_file')->store('blogs', 'public');
        }
        if (empty($data['canonical_url'])) {
            $data['canonical_url'] = 'https://dentalcarencure.com/' . $data['slug'];
        }
        $data['og_title'] = $data['title'];
        $data['og_image'] = $data['image'] ?? null;

        $blog = Blog::create($data);

        return redirect()->route('admin.blogs.edit', $blog)
            ->with('success', 'Blog post created successfully!');
    }

    public function edit(Blog $blog)
    {
        return view('admin.blogs.form', compact('blog'));
    }

    public function update(Request $request, Blog $blog)
    {
        $data = $this->validateBlog($request, $blog->id);
        if ($request->hasFile('image_file')) {
            $data['image'] = 'storage/' . $request->file('image_file')->store('blogs', 'public');
        }
        if ($request->hasFile('og_image_file')) {
            $data['og_image'] = 'storage/' . $request->file('og_image_file')->store('blogs', 'public');
        }
        if (empty($data['canonical_url'])) {
            $data['canonical_url'] = 'https://dentalcarencure.com/' . $data['slug'];
        }
        $data['og_title'] = $data['title'];
        $data['og_image'] = $data['image'] ?? $blog->image;

        $blog->update($data);

        return redirect()->route('admin.blogs.edit', $blog)
            ->with('success', 'Blog post updated successfully!');
    }

    public function destroy(Blog $blog)
    {
        $blog->delete();
        return redirect()->route('admin.blogs.index')->with('success', 'Blog post deleted.');
    }

    public function toggleStatus(Blog $blog)
    {
        $blog->update(['is_published' => !$blog->is_published]);

        return back()->with('success', $blog->is_published ? 'Blog post published.' : 'Blog post moved to draft.');
    }

    protected function validateBlog(Request $request, ?int $ignoreId = null): array
    {
        $uniqueRule = 'unique:blogs,slug' . ($ignoreId ? ',' . $ignoreId : '');

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:500'],
            'slug' => ['required', 'string', 'max:255', $uniqueRule],
            'image' => ['nullable', 'string', 'max:500'],
            'excerpt' => ['nullable', 'string'],
            'published_at' => ['nullable', 'date'],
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
            'sort_order' => ['nullable', 'integer'],
        ]);

        $validated['slug'] = trim($validated['slug'], '/');
        $validated['is_published'] = $request->boolean('is_published');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        return $validated;
    }
}
