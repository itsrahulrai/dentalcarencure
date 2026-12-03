@extends('layouts.admin')

@section('title', 'Pages')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <h2 class="h4 fw-bold mb-1" style="letter-spacing:-0.02em;">Website Pages</h2>
        <p class="text-muted small mb-0">Manage page content, meta titles, descriptions, and XML sitemap visibility.</p>
    </div>
    <a href="{{ route('admin.pages.create') }}" class="btn btn-primary btn-sm px-3 py-2">
        <i class="fa-solid fa-plus me-1"></i> Create New Page
    </a>
</div>

<div class="card">
    <div class="card-header px-4 py-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <form action="{{ route('admin.pages.index') }}" method="GET" class="d-flex align-items-center gap-2">
            <div class="input-group input-group-sm" style="width: 280px;">
                <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                <input type="text" name="search" value="{{ $search }}" class="form-control border-start-0" placeholder="Search title or slug...">
            </div>
            <button type="submit" class="btn btn-sm btn-light border">Search</button>
            @if ($search)
                <a href="{{ route('admin.pages.index') }}" class="btn btn-sm btn-link text-decoration-none">Reset</a>
            @endif
        </form>
        <span class="text-muted small tabular-nums">Showing {{ $pages->count() }} of {{ $pages->total() }} pages</span>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr class="small text-uppercase text-muted" style="font-size:11px;letter-spacing:0.04em;">
                    <th class="ps-4">Page Title</th>
                    <th>URL Slug</th>
                    <th>Displayed From</th>
                    <th>Sitemap</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pages as $page)
                    @php
                        $source = $displayedFrom[$page->id] ?? ['menus' => [], 'pages' => []];
                        $menus = $source['menus'];
                        $parentPages = $source['pages'];
                    @endphp
                    <tr>
                        <td class="ps-4 fw-semibold text-dark">{{ Str::limit($page->title, 40) }}</td>
                        <td>
                            <a href="{{ $page->slug === 'home' ? url('/') : url('/' . $page->slug) }}" target="_blank" class="badge bg-light text-secondary border text-decoration-none fw-medium">
                                /{{ $page->slug === 'home' ? '' : $page->slug }}
                                <i class="fa-solid fa-arrow-up-right-from-square ms-1" style="font-size:10px;"></i>
                            </a>
                        </td>
                        <td>
                            <div class="d-flex flex-wrap gap-1" style="max-width: 240px;">
                                @foreach ($menus as $menu)
                                    <span class="badge bg-primary-subtle text-primary-emphasis fw-medium">{{ $menu }}</span>
                                @endforeach
                                @foreach (array_slice($parentPages, 0, 2) as $parent)
                                    <a href="{{ route('admin.pages.edit', $parent['id']) }}" class="badge bg-warning-subtle text-warning-emphasis text-decoration-none fw-medium" title="Linked inside: {{ $parent['title'] }}">
                                        {{ $parent['slug'] }}
                                    </a>
                                @endforeach
                                @if (count($parentPages) > 2)
                                    <span class="badge bg-light text-secondary border fw-medium" title="{{ collect($parentPages)->pluck('slug')->implode(', ') }}">
                                        +{{ count($parentPages) - 2 }} more
                                    </span>
                                @endif
                                @if (empty($menus) && empty($parentPages))
                                    <span class="badge bg-light text-muted border fw-normal">Direct URL / Sitemap</span>
                                @endif
                            </div>
                        </td>
                        <td>
                            @if ($page->in_sitemap)
                                <span class="badge bg-info-subtle text-info-emphasis tabular-nums">{{ $page->sitemap_priority }}</span>
                            @else
                                <span class="badge bg-light text-muted border">Excluded</span>
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('admin.pages.toggle', $page) }}" method="POST" class="d-inline-flex align-items-center gap-2 m-0">
                                @csrf
                                @method('PATCH')
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" role="switch" onchange="this.form.submit()" {{ $page->is_published ? 'checked' : '' }} title="Toggle Publish Status" style="cursor:pointer;">
                                </div>
                                @if ($page->is_published)
                                    <span class="badge bg-success-subtle text-success">Published</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary">Draft</span>
                                @endif
                            </form>
                        </td>
                        <td class="text-end pe-4 text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-sm btn-light border text-primary">
                                    <i class="fa-solid fa-pen-to-square me-1"></i>Edit
                                </a>
                                @if ($page->slug !== 'home')
                                    <form action="{{ route('admin.pages.destroy', $page) }}" method="POST" class="d-inline m-0" onsubmit="return confirm('Delete this page?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light border text-danger" title="Delete"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-5 text-muted">No pages found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($pages->hasPages())
        <div class="card-footer bg-white px-4 py-3">
            {{ $pages->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
