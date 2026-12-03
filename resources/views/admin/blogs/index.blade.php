@extends('layouts.admin')

@section('title', 'Blog Posts')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <h2 class="h4 fw-bold mb-1" style="letter-spacing:-0.02em;">Blog Posts</h2>
        <p class="text-muted small mb-0">Publish dental care articles, patient guides, and clinic updates.</p>
    </div>
    <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary btn-sm px-3 py-2">
        <i class="fa-solid fa-pen-nib me-1"></i> Add New Blog
    </a>
</div>

<div class="card">
    <div class="card-header px-4 py-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <form action="{{ route('admin.blogs.index') }}" method="GET" class="d-flex align-items-center gap-2">
            <div class="input-group input-group-sm" style="width: 280px;">
                <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                <input type="text" name="search" value="{{ $search }}" class="form-control border-start-0" placeholder="Search blogs...">
            </div>
            <button type="submit" class="btn btn-sm btn-light border">Search</button>
            @if ($search)
                <a href="{{ route('admin.blogs.index') }}" class="btn btn-sm btn-link text-decoration-none">Reset</a>
            @endif
        </form>
        <span class="text-muted small tabular-nums">Showing {{ $blogs->count() }} of {{ $blogs->total() }} posts</span>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr class="small text-uppercase text-muted" style="font-size:11px;letter-spacing:0.04em;">
                    <th class="ps-4" style="width:85px;">Cover</th>
                    <th>Title &amp; Slug</th>
                    <th>Published Date</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($blogs as $blog)
                    <tr>
                        <td class="ps-4">
                            <img src="{{ asset($blog->image ?: 'images/logo-banner.png') }}" alt="" class="border" style="width:60px;height:42px;object-fit:cover;border-radius:8px;">
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ Str::limit($blog->title, 65) }}</div>
                            <a href="{{ url('/' . $blog->slug) }}" target="_blank" class="small text-muted text-decoration-none">
                                /{{ $blog->slug }} <i class="fa-solid fa-arrow-up-right-from-square" style="font-size:10px;"></i>
                            </a>
                        </td>
                        <td class="small text-muted tabular-nums">{{ optional($blog->published_at)->format('M d, Y') ?? '—' }}</td>
                        <td>
                            <form action="{{ route('admin.blogs.toggle', $blog) }}" method="POST" class="d-inline-flex align-items-center gap-2 m-0">
                                @csrf
                                @method('PATCH')
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" role="switch" onchange="this.form.submit()" {{ $blog->is_published ? 'checked' : '' }} title="Toggle Publish Status" style="cursor:pointer;">
                                </div>
                                @if ($blog->is_published)
                                    <span class="badge bg-success-subtle text-success">Published</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary">Draft</span>
                                @endif
                            </form>
                        </td>
                        <td class="text-end pe-4 text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                <a href="{{ route('admin.blogs.edit', $blog) }}" class="btn btn-sm btn-light border text-primary">
                                    <i class="fa-solid fa-pen-to-square me-1"></i>Edit
                                </a>
                                <form action="{{ route('admin.blogs.destroy', $blog) }}" method="POST" class="d-inline m-0" onsubmit="return confirm('Delete this blog post?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light border text-danger" title="Delete"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center py-5 text-muted">No blog posts found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($blogs->hasPages())
        <div class="card-footer bg-white px-4 py-3">
            {{ $blogs->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
