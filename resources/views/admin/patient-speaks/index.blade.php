@extends('layouts.admin')

@section('title', 'Patient Speaks')

@push('styles')
<style>
    .card-accent-blue,
    .card-accent-orange {
        position: relative;
        overflow: hidden;
    }
    .card-accent-blue::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        background: #0284c7;
    }
    .card-accent-orange::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        background: #f97316;
    }
    .video-thumb {
        width: 150px;
        height: 90px;
        border-radius: 8px;
        background: #0a1628;
        object-fit: cover;
        border: 1px solid #cbd5e1;
        display: block;
    }
</style>
@endpush

@section('content')
<div class="card mb-4">
    <div class="card-body px-4 py-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h2 class="h4 fw-bold mb-1" style="letter-spacing:-0.02em;">Patient Speaks Videos</h2>
            <p class="text-muted small mb-0">Upload and manage patient testimonial videos displayed on the homepage carousel.</p>
        </div>
        <a href="{{ url('/') }}" target="_blank" class="btn btn-sm btn-light border text-secondary px-3 py-2">
            <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View on Homepage
        </a>
    </div>
</div>

<div class="row g-4">
    {{-- Add New Video Card --}}
    <div class="col-lg-4">
        <div class="card card-accent-orange">
            <div class="card-header py-3 px-4">
                <h6 class="mb-0 fw-bold"><i class="fa-solid fa-video me-2 text-warning"></i>Add New Video</h6>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.patient-speaks.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Title / Label</label>
                        <input type="text" name="title" value="{{ old('title') }}" class="form-control form-control-sm" placeholder="e.g. Patient Testimonial 5">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Select Video File <span class="text-danger">*</span></label>
                        <input type="file" name="video_file" class="form-control form-control-sm" accept="video/mp4,video/webm,video/quicktime" required>
                        <small class="text-muted d-block mt-1">MP4, WebM, MOV (Max 4 MB)</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Display Order</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', $videos->count() + 1) }}" class="form-control form-control-sm" min="0">
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-orange py-2">
                            <i class="fa-solid fa-upload me-1"></i> Upload &amp; Add Video
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Video List Card --}}
    <div class="col-lg-8">
        <div class="card card-accent-blue">
            <div class="card-header px-4 py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">All Testimonial Videos</h6>
                <span class="badge bg-light text-dark border tabular-nums">{{ $videos->count() }} Videos</span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="small text-uppercase text-muted" style="font-size:11px;letter-spacing:0.04em;">
                            <th class="ps-4">Preview</th>
                            <th>Title &amp; File</th>
                            <th>Order</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($videos as $video)
                            @php
                                $videoUrl = str_starts_with($video->video_path, 'http') ? $video->video_path : asset($video->video_path);
                            @endphp
                            <tr>
                                <td class="ps-4">
                                    <video class="video-thumb" controls preload="metadata">
                                        <source src="{{ $videoUrl }}" type="video/mp4">
                                    </video>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $video->title ?: 'Patient Testimonial' }}</div>
                                    <small class="text-muted d-block text-break">{{ $video->video_path }}</small>
                                </td>
                                <td class="tabular-nums small fw-semibold">{{ $video->sort_order }}</td>
                                <td>
                                    <form action="{{ route('admin.patient-speaks.toggle', $video) }}" method="POST" class="d-inline-flex align-items-center gap-2 m-0">
                                        @csrf
                                        @method('PATCH')
                                        <div class="form-check form-switch mb-0">
                                            <input class="form-check-input" type="checkbox" role="switch" onchange="this.form.submit()" {{ $video->is_active ? 'checked' : '' }} style="cursor:pointer;">
                                        </div>
                                        @if ($video->is_active)
                                            <span class="badge bg-success-subtle text-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary">Hidden</span>
                                        @endif
                                    </form>
                                </td>
                                <td class="text-end pe-4 text-nowrap">
                                    <div class="d-inline-flex align-items-center gap-1">
                                        <button type="button"
                                            class="btn btn-sm btn-light border text-primary btn-edit-video"
                                            data-action="{{ route('admin.patient-speaks.update', $video) }}"
                                            data-title="{{ $video->title }}"
                                            data-order="{{ $video->sort_order }}">
                                            <i class="fa-solid fa-pen-to-square me-1"></i>Edit
                                        </button>
                                        <form action="{{ route('admin.patient-speaks.destroy', $video) }}" method="POST" class="d-inline m-0" onsubmit="return confirm('Delete this video?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-light border text-danger" title="Delete">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">No patient testimonial videos added yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Edit Video Modal --}}
<div class="modal fade" id="editVideoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 14px;">
            <form id="editVideoForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header border-bottom px-4 py-3">
                    <h6 class="modal-title fw-bold"><i class="fa-solid fa-pen-to-square me-2 text-primary"></i>Edit Patient Speaks Video</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Title / Label</label>
                        <input type="text" name="title" id="editVideoTitle" class="form-control form-control-sm">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Replace Video File <span class="text-muted fw-normal">(optional)</span></label>
                        <input type="file" name="video_file" class="form-control form-control-sm" accept="video/mp4,video/webm,video/quicktime">
                        <small class="text-muted d-block mt-1">MP4, WebM, MOV (Max 4 MB). Leave blank to keep current video.</small>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold small">Display Order</label>
                        <input type="number" name="sort_order" id="editVideoOrder" class="form-control form-control-sm" min="0">
                    </div>
                </div>
                <div class="modal-footer border-top px-4 py-3 d-flex justify-content-end gap-2 bg-light bg-opacity-50">
                    <button type="button" class="btn btn-sm bg-white border text-secondary px-4 py-2" data-bs-dismiss="modal">
                        <i class="fa-solid fa-xmark me-1"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-sm btn-orange px-4 py-2 shadow-sm">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function() {
    $('.btn-edit-video').on('click', function() {
        $('#editVideoForm').attr('action', $(this).data('action'));
        $('#editVideoTitle').val($(this).data('title'));
        $('#editVideoOrder').val($(this).data('order'));
        new bootstrap.Modal(document.getElementById('editVideoModal')).show();
    });
});
</script>
@endpush
