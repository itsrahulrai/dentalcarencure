@extends('layouts.admin')

@section('title', 'Doctors / Team')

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
    .doctor-thumb {
        width: 56px;
        height: 56px;
        border-radius: 10px;
        object-fit: cover;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
    }
    .note-editor.note-frame {
        border: 1px solid #cbd5e1 !important;
        border-radius: 8px !important;
        overflow: hidden;
    }
    .note-editor.note-frame.fullscreen {
        position: fixed !important;
        inset: 0 !important;
        z-index: 1095 !important;
        background: #ffffff !important;
        border-radius: 0 !important;
    }
    .note-editor.note-frame.fullscreen .note-editing-area,
    .note-editor.note-frame.fullscreen .note-editable {
        background: #ffffff !important;
    }
</style>
@endpush

@section('content')
<div class="card mb-4">
    <div class="card-body px-4 py-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h2 class="h4 fw-bold mb-1" style="letter-spacing:-0.02em;">Doctors &amp; Team Members</h2>
            <p class="text-muted small mb-0">Manage doctors shown in the "Meet Our Doctors" carousel and the Our Team page.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ url('/aboutus') }}" target="_blank" class="btn btn-sm btn-light border text-secondary px-3 py-2">
                <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> About Us
            </a>
            <a href="{{ url('/team') }}" target="_blank" class="btn btn-sm btn-light border text-secondary px-3 py-2">
                <i class="fa-solid fa-users me-1"></i> Team Page
            </a>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Doctors List Card (Top) --}}
    <div class="col-12">
        <div class="card card-accent-blue">
            <div class="card-header px-4 py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">All Doctors</h6>
                <span class="badge bg-light text-dark border tabular-nums">{{ $doctors->count() }} Doctors</span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="small text-uppercase text-muted" style="font-size:11px;letter-spacing:0.04em;">
                            <th class="ps-4">Photo</th>
                            <th>Doctor &amp; Qualification</th>
                            <th>Order</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($doctors as $doc)
                            <tr>
                                <td class="ps-4">
                                    <img src="{{ asset($doc->image ?: 'images/doctor-1.jpg') }}" alt="{{ $doc->name }}" class="doctor-thumb">
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $doc->name }}</div>
                                    <small class="text-muted d-block">{{ $doc->qualification ?: '—' }}</small>
                                </td>
                                <td class="tabular-nums small fw-semibold">{{ $doc->sort_order }}</td>
                                <td>
                                    <form action="{{ route('admin.doctors.toggle', $doc) }}" method="POST" class="d-inline-flex align-items-center gap-2 m-0">
                                        @csrf
                                        @method('PATCH')
                                        <div class="form-check form-switch mb-0">
                                            <input class="form-check-input" type="checkbox" role="switch" onchange="this.form.submit()" {{ $doc->is_active ? 'checked' : '' }} style="cursor:pointer;">
                                        </div>
                                        @if ($doc->is_active)
                                            <span class="badge bg-success-subtle text-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary">Hidden</span>
                                        @endif
                                    </form>
                                </td>
                                <td class="text-end pe-4 text-nowrap">
                                    <div class="d-inline-flex align-items-center gap-1">
                                        <button type="button"
                                            class="btn btn-sm btn-light border text-primary btn-edit-doctor"
                                            data-action="{{ route('admin.doctors.update', $doc) }}"
                                            data-name="{{ $doc->name }}"
                                            data-qualification="{{ $doc->qualification }}"
                                            data-bio="{{ $doc->bio }}"
                                            data-phone="{{ $doc->phone }}"
                                            data-email="{{ $doc->email }}"
                                            data-facebook="{{ $doc->facebook_url }}"
                                            data-instagram="{{ $doc->instagram_url }}"
                                            data-linkedin="{{ $doc->linkedin_url }}"
                                            data-image="{{ asset($doc->image ?: 'images/doctor-1.jpg') }}"
                                            data-order="{{ $doc->sort_order }}">
                                            <i class="fa-solid fa-pen-to-square me-1"></i>Edit
                                        </button>
                                        <form action="{{ route('admin.doctors.destroy', $doc) }}" method="POST" class="d-inline m-0" onsubmit="return confirm('Delete this doctor?');">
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
                                <td colspan="5" class="text-center py-5 text-muted">No doctors added yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Add New Doctor Card (Bottom) --}}
    <div class="col-12">
        <div class="card card-accent-orange">
            <div class="card-header py-3 px-4">
                <h6 class="mb-0 fw-bold"><i class="fa-solid fa-user-plus me-2 text-warning"></i>Add New Doctor</h6>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.doctors.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-4">
                        <div class="col-lg-6">
                            <div class="row g-3">
                                <div class="col-md-8">
                                    <label class="form-label fw-semibold small">Doctor Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" value="{{ old('name') }}" class="form-control form-control-sm" placeholder="e.g. DR. MANSI ARORA PUNIA" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small">Order</label>
                                    <input type="number" name="sort_order" value="{{ old('sort_order', $doctors->count() + 1) }}" class="form-control form-control-sm" min="0">
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold small">Qualification / Role</label>
                                    <input type="text" name="qualification" value="{{ old('qualification') }}" class="form-control form-control-sm" placeholder="e.g. MDS Prosthodontics & Implantology">
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold small">Doctor Photo</label>
                                    <input type="file" name="image_file" class="form-control form-control-sm" accept="image/*">
                                </div>

                                <div class="col-12 pt-1">
                                    <div class="fw-bold small text-uppercase text-muted mb-2" style="letter-spacing:0.04em;font-size:11px;">Contact &amp; Social Links</div>
                                    <div class="row g-2">
                                        <div class="col-md-6">
                                            <div class="input-group input-group-sm">
                                                <span class="input-group-text bg-light"><i class="fa-solid fa-phone text-primary"></i></span>
                                                <input type="text" name="phone" value="{{ old('phone') }}" class="form-control" placeholder="Phone number">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="input-group input-group-sm">
                                                <span class="input-group-text bg-light"><i class="fa-regular fa-envelope text-primary"></i></span>
                                                <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="Email address">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="input-group input-group-sm">
                                                <span class="input-group-text bg-light"><i class="fa-brands fa-facebook-f text-primary"></i></span>
                                                <input type="text" name="facebook_url" value="{{ old('facebook_url') }}" class="form-control" placeholder="Facebook URL">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="input-group input-group-sm">
                                                <span class="input-group-text bg-light"><i class="fa-brands fa-instagram text-danger"></i></span>
                                                <input type="text" name="instagram_url" value="{{ old('instagram_url') }}" class="form-control" placeholder="Instagram URL">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="input-group input-group-sm">
                                                <span class="input-group-text bg-light"><i class="fa-brands fa-linkedin-in text-info"></i></span>
                                                <input type="text" name="linkedin_url" value="{{ old('linkedin_url') }}" class="form-control" placeholder="LinkedIn URL">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6 d-flex flex-column">
                            <label class="form-label fw-semibold small">Biography <span class="text-muted fw-normal">(shown on /team)</span></label>
                            <textarea name="bio" id="addDocBio" class="d-none">{{ old('bio') }}</textarea>
                            <div id="addDocBioEditor"></div>
                            <div class="mt-3 d-flex justify-content-end">
                                <button type="submit" class="btn btn-orange px-4 py-2 shadow-sm">
                                    <i class="fa-solid fa-plus me-1"></i> Add Doctor
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Edit Doctor Modal --}}
<div class="modal fade" id="editDoctorModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content border-0 shadow" style="border-radius: 14px;">
            <form id="editDoctorForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header border-bottom px-4 py-3">
                    <h6 class="modal-title fw-bold"><i class="fa-solid fa-user-doctor me-2 text-primary"></i>Edit Doctor</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-4">
                        <div class="col-lg-6">
                            <div class="row g-3">
                                <div class="col-md-8">
                                    <label class="form-label fw-semibold small">Doctor Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" id="editDocName" class="form-control form-control-sm" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small">Display Order</label>
                                    <input type="number" name="sort_order" id="editDocOrder" class="form-control form-control-sm" min="0">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold small">Qualification / Role</label>
                                    <input type="text" name="qualification" id="editDocQual" class="form-control form-control-sm">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold small">Replace Photo <span class="text-muted fw-normal">(optional)</span></label>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="" id="editDocImgPreview" class="doctor-thumb" alt="">
                                        <input type="file" name="image_file" class="form-control form-control-sm" accept="image/*">
                                    </div>
                                </div>
                                <div class="col-12 pt-1">
                                    <div class="fw-bold small text-uppercase text-muted mb-2" style="letter-spacing:0.04em;font-size:11px;">Contact &amp; Social Links</div>
                                    <div class="row g-2">
                                        <div class="col-md-6">
                                            <div class="input-group input-group-sm">
                                                <span class="input-group-text bg-light"><i class="fa-solid fa-phone text-primary"></i></span>
                                                <input type="text" name="phone" id="editDocPhone" class="form-control" placeholder="Phone number">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="input-group input-group-sm">
                                                <span class="input-group-text bg-light"><i class="fa-regular fa-envelope text-primary"></i></span>
                                                <input type="email" name="email" id="editDocEmail" class="form-control" placeholder="Email address">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="input-group input-group-sm">
                                                <span class="input-group-text bg-light"><i class="fa-brands fa-facebook-f text-primary"></i></span>
                                                <input type="text" name="facebook_url" id="editDocFb" class="form-control" placeholder="Facebook URL">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="input-group input-group-sm">
                                                <span class="input-group-text bg-light"><i class="fa-brands fa-instagram text-danger"></i></span>
                                                <input type="text" name="instagram_url" id="editDocIg" class="form-control" placeholder="Instagram URL">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="input-group input-group-sm">
                                                <span class="input-group-text bg-light"><i class="fa-brands fa-linkedin-in text-info"></i></span>
                                                <input type="text" name="linkedin_url" id="editDocLi" class="form-control" placeholder="LinkedIn URL">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <label class="form-label fw-semibold small">Biography <span class="text-muted fw-normal">(shown on /team)</span></label>
                            <textarea name="bio" id="editDocBio" class="d-none"></textarea>
                            <div id="editDocBioEditor"></div>
                        </div>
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
    $('#addDocBioEditor').summernote({
        height: 235,
        toolbar: [
            ['style', ['bold', 'italic', 'underline']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['insert', ['link']],
            ['view', ['codeview']]
        ],
        callbacks: {
            onChange: function(contents) {
                $('#addDocBio').val(contents);
            }
        }
    });
    $('#addDocBioEditor').summernote('code', $('#addDocBio').val());

    let editSummernoteInit = false;
    $('.btn-edit-doctor').on('click', function() {
        const btn = $(this);
        $('#editDoctorForm').attr('action', btn.data('action'));
        $('#editDocName').val(btn.data('name'));
        $('#editDocQual').val(btn.data('qualification'));
        $('#editDocOrder').val(btn.data('order'));
        $('#editDocPhone').val(btn.data('phone'));
        $('#editDocEmail').val(btn.data('email'));
        $('#editDocFb').val(btn.data('facebook'));
        $('#editDocIg').val(btn.data('instagram'));
        $('#editDocLi').val(btn.data('linkedin'));
        $('#editDocImgPreview').attr('src', btn.data('image'));
        $('#editDocBio').val(btn.data('bio') || '');

        if (!editSummernoteInit) {
            $('#editDocBioEditor').summernote({
                height: 265,
                dialogsInBody: true,
                toolbar: [
                    ['style', ['bold', 'italic', 'underline']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link']],
                    ['view', ['fullscreen', 'codeview']]
                ],
                callbacks: {
                    onChange: function(contents) {
                        $('#editDocBio').val(contents);
                    }
                }
            });
            editSummernoteInit = true;
        }
        $('#editDocBioEditor').summernote('code', btn.data('bio') || '');
        new bootstrap.Modal(document.getElementById('editDoctorModal')).show();
    });

    $('#editDoctorForm').on('submit', function() {
        if (editSummernoteInit) {
            $('#editDocBio').val($('#editDocBioEditor').summernote('code'));
        }
    });
});
</script>
@endpush
