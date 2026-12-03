@extends('layouts.admin')

@section('title', 'Website Settings')

@push('styles')
<style>
    .card-accent-blue {
        position: relative;
        overflow: hidden;
    }
    .card-accent-blue::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        background: linear-gradient(90deg, #0284c7 0%, #f97316 100%);
    }
    .segmented-tabs {
        background: #f1f5f9;
        padding: 4px;
        border-radius: 10px;
        display: inline-flex;
        flex-wrap: wrap;
        gap: 4px;
    }
    .segmented-tabs .nav-link {
        color: #475569;
        border-radius: 8px;
        padding: 8px 16px;
        font-size: 13px;
        font-weight: 600;
        border: 0;
        transition: all 0.15s ease;
    }
    .segmented-tabs .nav-link:hover {
        color: #0f172a;
    }
    .segmented-tabs .nav-link.active {
        background: #ffffff;
        color: #0284c7;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.08);
    }
    .setting-field-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        height: 100%;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }
    .setting-field-box:focus-within {
        border-color: #93c5fd;
        background: #ffffff;
        box-shadow: 0 4px 12px rgba(2, 132, 199, 0.06);
    }
    .setting-img-preview {
        min-width: 84px;
        height: 60px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        background: #ffffff;
        padding: 6px 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .setting-img-preview img {
        max-height: 46px;
        max-width: 120px;
        object-fit: contain;
    }
</style>
@endpush

@section('content')
<form id="settings-form" action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
</form>

@php
    $passwordTabActive = $errors->hasAny(['current_password', 'password', 'password_confirmation']);
@endphp

    {{-- Top Header Card --}}
    <div class="card mb-4">
        <div class="card-body px-4 py-3">
            <h2 class="h4 fw-bold mb-1" style="letter-spacing:-0.02em;">Site Settings &amp; Configuration</h2>
            <p class="text-muted small mb-0">Manage clinic branding, contact details, social profiles, global SEO tags, and admin password.</p>
        </div>
    </div>

    {{-- Main Settings Card --}}
    <div class="card card-accent-blue">
        <div class="card-header px-4 py-3">
            <ul class="nav segmented-tabs" role="tablist">
                @php
                    $groupLabels = [
                        'branding' => ['label' => 'Branding & Logos', 'icon' => 'fa-image'],
                        'contact' => ['label' => 'Phone, Email & Clinic', 'icon' => 'fa-phone'],
                        'social' => ['label' => 'Social Links', 'icon' => 'fa-share-nodes'],
                        'seo' => ['label' => 'SEO & Analytics', 'icon' => 'fa-magnifying-glass-chart'],
                    ];
                @endphp
                @foreach ($groupLabels as $groupKey => $meta)
                    <li class="nav-item" role="presentation">
                        <button class="nav-link {{ !$passwordTabActive && $loop->first ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#tab-{{ $groupKey }}" type="button">
                            <i class="fa-solid {{ $meta['icon'] }} me-1"></i> {{ $meta['label'] }}
                        </button>
                    </li>
                @endforeach
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $passwordTabActive ? 'active' : '' }}" id="btn-tab-password" data-bs-toggle="tab" data-bs-target="#tab-password" type="button">
                        <i class="fa-solid fa-key me-1"></i> Change Password
                    </button>
                </li>
            </ul>
        </div>

        <div class="card-body p-4">
            <div class="tab-content">
                @foreach ($groupLabels as $groupKey => $meta)
                    <div class="tab-pane fade {{ !$passwordTabActive && $loop->first ? 'show active' : '' }}" id="tab-{{ $groupKey }}">
                        <div class="row g-3 g-lg-4">
                            @foreach ($settings[$groupKey] ?? [] as $setting)
                                <div class="col-md-6">
                                    <div class="setting-field-box">
                                        <label class="form-label fw-semibold small text-dark mb-2">{{ $setting->label }}</label>

                                        @if ($setting->type === 'image')
                                            <div class="d-flex align-items-center gap-3 mb-2">
                                                <div class="setting-img-preview {{ $setting->value ? '' : 'd-none' }}" id="preview-wrap-{{ $setting->key }}">
                                                    <img src="{{ $setting->value ? asset($setting->value) : '' }}" id="preview-img-{{ $setting->key }}" alt="{{ $setting->label }}">
                                                </div>
                                                <input type="file" form="settings-form" name="files[{{ $setting->key }}]" class="form-control form-control-sm bg-white setting-file-input" data-target="{{ $setting->key }}" accept="image/*">
                                            </div>
                                            <input type="text" form="settings-form" name="settings[{{ $setting->key }}]" value="{{ $setting->value }}" class="form-control form-control-sm text-muted bg-white" placeholder="Image path">
                                        @elseif ($setting->type === 'textarea')
                                            <textarea form="settings-form" name="settings[{{ $setting->key }}]" rows="3" class="form-control bg-white">{{ $setting->value }}</textarea>
                                        @else
                                            <input type="{{ $setting->type === 'email' ? 'email' : 'text' }}" form="settings-form" name="settings[{{ $setting->key }}]" value="{{ $setting->value }}" class="form-control bg-white">
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                {{-- Change Password Tab --}}
                <div class="tab-pane fade {{ $passwordTabActive ? 'show active' : '' }}" id="tab-password">
                    @if ($errors->hasAny(['current_password', 'password', 'password_confirmation']))
                        <div class="alert alert-danger py-2 px-3 small mb-4">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.password.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row g-3 g-lg-4">
                            <div class="col-md-4">
                                <div class="setting-field-box">
                                    <label for="current_password" class="form-label fw-semibold small text-dark mb-2">Current Password <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="password" name="current_password" id="current_password" class="form-control bg-white @error('current_password') is-invalid @enderror" required autocomplete="current-password">
                                        <button type="button" class="btn btn-light border toggle-pass" data-target="current_password" title="Show/Hide Password">
                                            <i class="fa-regular fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="setting-field-box">
                                    <label for="password" class="form-label fw-semibold small text-dark mb-2">New Password <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="password" name="password" id="password" class="form-control bg-white @error('password') is-invalid @enderror" required minlength="8" autocomplete="new-password">
                                        <button type="button" class="btn btn-light border toggle-pass" data-target="password" title="Show/Hide Password">
                                            <i class="fa-regular fa-eye"></i>
                                        </button>
                                    </div>
                                    <div class="form-text small">Minimum 8 characters.</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="setting-field-box">
                                    <label for="password_confirmation" class="form-label fw-semibold small text-dark mb-2">Confirm New Password <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control bg-white" required minlength="8" autocomplete="new-password">
                                        <button type="button" class="btn btn-light border toggle-pass" data-target="password_confirmation" title="Show/Hide Password">
                                            <i class="fa-regular fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                            <span class="text-muted small">Account: <strong>{{ auth()->user()->email }}</strong></span>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fa-solid fa-check me-2"></i>Update Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="card-footer bg-white px-4 py-3 d-flex flex-wrap justify-content-between align-items-center gap-2 {{ $passwordTabActive ? 'd-none' : '' }}" id="settings-save-footer">
            <span class="text-muted small"><i class="fa-solid fa-circle-info me-1 text-primary"></i>Changes reflect immediately on the live website.</span>
            <button type="submit" form="settings-form" class="btn btn-primary px-4">
                <i class="fa-solid fa-floppy-disk me-2"></i>Save All Settings
            </button>
        </div>
    </div>
@endsection

@push('scripts')
<script>
$(function() {
    $('.setting-file-input').on('change', function(e) {
        const file = e.target.files[0];
        const key = $(this).data('target');
        if (!file || !key) return;
        const reader = new FileReader();
        reader.onload = function(ev) {
            $('#preview-img-' + key).attr('src', ev.target.result);
            $('#preview-wrap-' + key).removeClass('d-none');
        };
        reader.readAsDataURL(file);
    });

    $('.toggle-pass').on('click', function() {
        const input = document.getElementById($(this).data('target'));
        const icon = this.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    });

    $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {
        const target = $(e.target).data('bs-target');
        $('#settings-save-footer').toggleClass('d-none', target === '#tab-password');
    });

    if (window.location.hash === '#change-password') {
        const passBtn = document.getElementById('btn-tab-password');
        if (passBtn) {
            bootstrap.Tab.getOrCreateInstance(passBtn).show();
        }
    }
});
</script>
@endpush
