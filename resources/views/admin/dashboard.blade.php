@extends('layouts.admin')

@section('title', 'Dashboard')

@push('styles')
<style>
    .hero-banner {
        background:
            radial-gradient(circle at 88% 15%, rgba(14, 165, 233, 0.20), transparent 42%),
            radial-gradient(circle at 12% 85%, rgba(249, 115, 22, 0.12), transparent 40%),
            linear-gradient(125deg, #0a1628 0%, #0f2544 55%, #0c355b 100%);
        border-radius: 16px;
        padding: 24px 30px;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.08);
        box-shadow: 0 14px 30px -12px rgba(10, 22, 40, 0.42);
    }

    .hero-banner::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #f97316 0%, #fb923c 45%, #0ea5e9 100%);
    }

    .hero-meta-chip {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(255, 255, 255, 0.07);
        border: 1px solid rgba(255, 255, 255, 0.12);
        color: #cbd5e1;
        font-size: 12px;
        font-weight: 500;
        padding: 5px 12px;
        border-radius: 999px;
        backdrop-filter: blur(6px);
    }

    .hero-clock-sep {
        width: 1px;
        height: 12px;
        background: rgba(255, 255, 255, 0.2);
    }

    .hero-btn-ghost {
        background: rgba(255, 255, 255, 0.09);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: #f8fafc;
        font-weight: 600;
        backdrop-filter: blur(6px);
        transition: all 0.16s ease;
    }

    .hero-btn-ghost:hover {
        background: rgba(255, 255, 255, 0.17);
        border-color: rgba(255, 255, 255, 0.35);
        color: #ffffff;
        transform: translateY(-1px);
    }

    /* Colored Top-Border KPI Cards */
    .kpi-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        height: 100%;
        text-decoration: none;
        color: inherit;
        transition: transform 0.16s ease, box-shadow 0.16s ease;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
    }

    .kpi-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 24px -8px rgba(15, 23, 42, 0.1);
        color: inherit;
    }

    .kpi-card.border-top-red { border-top: 3px solid #ef4444; }
    .kpi-card.border-top-blue { border-top: 3px solid #0284c7; }
    .kpi-card.border-top-green { border-top: 3px solid #10b981; }
    .kpi-card.border-top-orange { border-top: 3px solid #f97316; }

    .kpi-icon-box {
        width: 42px;
        height: 42px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.05rem;
    }

    .kpi-badge {
        font-size: 11px;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 999px;
    }

    .kpi-num {
        font-size: 2rem;
        font-weight: 800;
        letter-spacing: -0.03em;
        color: #0f172a;
        line-height: 1.1;
    }

    .kpi-footer {
        margin-top: auto;
        padding: 10px 18px;
        background: #f8fafc;
        border-top: 1px solid #f1f5f9;
        font-size: 12.5px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .cmd-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 14px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        text-decoration: none;
        color: #0f172a;
        background: #ffffff;
        transition: all 0.15s ease;
    }

    .cmd-item:hover {
        border-color: #cbd5e1;
        background: #f8fafc;
        transform: translateX(2px);
        color: #0284c7;
    }

    .cmd-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .avatar-sq {
        width: 36px;
        height: 36px;
        border-radius: 9px;
        background: #e0f2fe;
        color: #0369a1;
        font-size: 12px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
</style>
@endpush

@section('content')
{{-- Hero Welcome Banner --}}
<div class="hero-banner mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 position-relative" style="z-index:2;">
        <div>
            <div class="hero-meta-chip mb-2">
                <span><i class="fa-regular fa-calendar me-1 text-info"></i>{{ now()->format('l, F j, Y') }}</span>
                <span class="hero-clock-sep"></span>
                <span class="text-white fw-semibold tabular-nums" id="liveClock">{{ now()->format('h:i:s A') }}</span>
            </div>
            @php
                $hour = now()->hour;
                $greeting = $hour < 12 ? 'Good Morning' : ($hour < 17 ? 'Good Afternoon' : 'Good Evening');
            @endphp
            <h2 class="fw-bold mb-0" style="font-size:1.75rem;letter-spacing:-0.025em;">
                <span id="liveGreeting" class="fw-semibold" style="color:#e2e8f0;">{{ $greeting }},</span>
                <span style="background:linear-gradient(90deg,#ffffff 0%,#fed7aa 100%);-webkit-background-clip:text;-webkit-text-fill-color:transparent;">{{ $adminSiteName ?? "Dental Care 'N' Cure" }}</span>
            </h2>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.blogs.create') }}" class="btn btn-orange px-3 py-2 shadow-sm">
                <i class="fa-solid fa-plus me-1"></i> New Blog Post
            </a>
            <a href="{{ route('admin.pages.create') }}" class="btn hero-btn-ghost px-3 py-2">
                <i class="fa-regular fa-file-lines me-1"></i> New Page
            </a>
        </div>
    </div>
</div>

{{-- 4 KPI Stat Cards --}}
<div class="row g-3 g-lg-4 mb-4">
    <div class="col-xl-3 col-sm-6">
        <a href="{{ route('admin.inquiries.index') }}" class="kpi-card border-top-red">
            <div class="p-3 p-xl-4 pb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="kpi-icon-box" style="background:#fef2f2;color:#dc2626;">
                        <i class="fa-solid fa-envelope-open-text"></i>
                    </div>
                    @if ($stats['inquiries_unread'] > 0)
                        <span class="kpi-badge" style="background:#fef2f2;color:#dc2626;">
                            <i class="fa-solid fa-circle me-1" style="font-size:6px;"></i>Action Needed
                        </span>
                    @else
                        <span class="kpi-badge" style="background:#ecfdf5;color:#059669;">All Read</span>
                    @endif
                </div>
                <div class="kpi-num tabular-nums">{{ $stats['inquiries_unread'] }}</div>
                <div class="fw-bold text-dark mt-1" style="font-size:14px;">New Inquiries</div>
                <div class="small text-muted">Total Received: <strong class="text-dark tabular-nums">{{ $stats['inquiries_total'] }}</strong></div>
            </div>
            <div class="kpi-footer text-danger">
                <span>Respond to patient leads</span>
                <i class="fa-solid fa-arrow-right"></i>
            </div>
        </a>
    </div>

    <div class="col-xl-3 col-sm-6">
        <a href="{{ route('admin.pages.index') }}" class="kpi-card border-top-blue">
            <div class="p-3 p-xl-4 pb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="kpi-icon-box" style="background:#e0f2fe;color:#0284c7;">
                        <i class="fa-solid fa-file-lines"></i>
                    </div>
                    <span class="kpi-badge" style="background:#eff6ff;color:#1d4ed8;">
                        <i class="fa-regular fa-circle-check me-1"></i>Live Pages
                    </span>
                </div>
                <div class="kpi-num tabular-nums">{{ $stats['pages_published'] }}</div>
                <div class="fw-bold text-dark mt-1" style="font-size:14px;">Active Pages</div>
                <div class="small text-muted">Published SEO pages ({{ $stats['pages_total'] }} total)</div>
            </div>
            <div class="kpi-footer" style="color:#0284c7;">
                <span>Manage pages directory</span>
                <i class="fa-solid fa-arrow-right"></i>
            </div>
        </a>
    </div>

    <div class="col-xl-3 col-sm-6">
        <a href="{{ route('admin.blogs.index') }}" class="kpi-card border-top-green">
            <div class="p-3 p-xl-4 pb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="kpi-icon-box" style="background:#dcfce7;color:#15803d;">
                        <i class="fa-solid fa-newspaper"></i>
                    </div>
                    <span class="kpi-badge" style="background:#ecfdf5;color:#047857;">
                        <i class="fa-solid fa-star me-1" style="font-size:9px;"></i>Articles
                    </span>
                </div>
                <div class="kpi-num tabular-nums">{{ $stats['blogs_published'] }}</div>
                <div class="fw-bold text-dark mt-1" style="font-size:14px;">Blogs &amp; Insights</div>
                <div class="small text-muted">{{ $stats['blogs_draft'] }} Drafts · {{ $stats['blogs_total'] }} Total</div>
            </div>
            <div class="kpi-footer text-success">
                <span>Manage blog library</span>
                <i class="fa-solid fa-arrow-right"></i>
            </div>
        </a>
    </div>

    <div class="col-xl-3 col-sm-6">
        <a href="{{ route('admin.settings.index') }}" class="kpi-card border-top-orange">
            <div class="p-3 p-xl-4 pb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="kpi-icon-box" style="background:#fff7ed;color:#ea580c;">
                        <i class="fa-solid fa-sliders"></i>
                    </div>
                    <span class="kpi-badge" style="background:#fff7ed;color:#c2410c;">
                        <i class="fa-solid fa-bolt me-1" style="font-size:9px;"></i>Clinic CMS
                    </span>
                </div>
                <div class="kpi-num tabular-nums">{{ $stats['settings_count'] }}</div>
                <div class="fw-bold text-dark mt-1" style="font-size:14px;">Site Settings</div>
                <div class="small text-muted">Logo, Phone, Email &amp; SEO</div>
            </div>
            <div class="kpi-footer" style="color:#ea580c;">
                <span>Configure clinic settings</span>
                <i class="fa-solid fa-arrow-right"></i>
            </div>
        </a>
    </div>
</div>

{{-- Main Content Grid: Inquiries Table (8) + Quick Command Hub (4) --}}
<div class="row g-3 g-lg-4 mb-4">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header px-4 py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex align-items-center gap-3">
                    <div class="kpi-icon-box" style="background:#fef2f2;color:#dc2626;width:38px;height:38px;">
                        <i class="fa-solid fa-inbox"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold">Recent Patient Inquiries</h6>
                        <small class="text-muted">Direct appointment requests and contact messages received online</small>
                    </div>
                </div>
                <a href="{{ route('admin.inquiries.index') }}" class="btn btn-sm px-3 py-2 text-white" style="background:#0a1628;">
                    View All <span class="badge bg-white bg-opacity-25 ms-1 tabular-nums">{{ $stats['inquiries_total'] }}</span>
                    <i class="fa-solid fa-arrow-right ms-1" style="font-size:11px;"></i>
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="small text-uppercase text-muted" style="font-size:11px;letter-spacing:0.05em;">
                            <th class="ps-4">Patient / Sender</th>
                            <th>Direct Contact</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentInquiries as $inq)
                            @php
                                $inqInitials = collect(explode(' ', trim($inq->name)))->map(fn($p) => strtoupper(substr($p, 0, 1)))->take(2)->implode('') ?: '?';
                            @endphp
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar-sq">{{ $inqInitials }}</div>
                                        <div>
                                            <div class="fw-bold text-dark">{{ $inq->name }}</div>
                                            <div class="small text-muted">{{ $inq->created_at->diffForHumans() }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="small">
                                    @if ($inq->phone)
                                        <div class="fw-semibold text-dark tabular-nums">
                                            <i class="fa-solid fa-phone me-1 text-primary" style="font-size:11px;"></i>{{ $inq->phone }}
                                        </div>
                                    @endif
                                    <div class="text-muted">
                                        <i class="fa-regular fa-envelope me-1" style="font-size:11px;"></i>{{ $inq->email }}
                                    </div>
                                </td>
                                <td>
                                    <span class="badge rounded-pill {{ $inq->type === 'appointment' ? 'bg-info-subtle text-info-emphasis' : 'bg-secondary-subtle text-secondary' }} px-3 py-2">
                                        {{ ucfirst($inq->type) }}
                                    </span>
                                </td>
                                <td>
                                    @if (!$inq->is_read)
                                        <span class="badge rounded-pill px-3 py-2" style="background:#fef3c7;color:#b45309;">
                                            <i class="fa-solid fa-circle me-1" style="font-size:6px;"></i>New
                                        </span>
                                    @else
                                        <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2">Reviewed</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <form action="{{ route('admin.inquiries.toggle', $inq) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-light border text-secondary" title="Toggle Read Status">
                                            <i class="fa-solid {{ $inq->is_read ? 'fa-envelope-open' : 'fa-envelope text-primary' }}"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted small">
                                    <i class="fa-regular fa-envelope fs-4 d-block mb-2 opacity-50"></i>
                                    No patient inquiries submitted yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header px-4 py-3 d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <div class="kpi-icon-box" style="background:#fff7ed;color:#f97316;width:36px;height:36px;">
                        <i class="fa-solid fa-bolt"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold">Quick Command Hub</h6>
                        <small class="text-muted">Admin management shortcuts</small>
                    </div>
                </div>
                <span class="badge bg-light text-muted border">Shortcuts</span>
            </div>

            <div class="card-body p-3 d-flex flex-column gap-2">
                <a href="{{ route('admin.settings.index') }}" class="cmd-item">
                    <div class="d-flex align-items-center gap-3">
                        <div class="cmd-icon" style="background:#f1f5f9;color:#0f172a;">
                            <i class="fa-solid fa-gear"></i>
                        </div>
                        <div>
                            <div class="fw-bold small">Website Settings</div>
                            <div class="text-muted" style="font-size:11.5px;">Logo, Phone, Contact &amp; SEO</div>
                        </div>
                    </div>
                    <i class="fa-solid fa-chevron-right text-muted small"></i>
                </a>

                <a href="{{ route('admin.blogs.create') }}" class="cmd-item">
                    <div class="d-flex align-items-center gap-3">
                        <div class="cmd-icon" style="background:#fff7ed;color:#ea580c;">
                            <i class="fa-solid fa-pen-nib"></i>
                        </div>
                        <div>
                            <div class="fw-bold small">Write New Blog Post</div>
                            <div class="text-muted" style="font-size:11.5px;">Publish dental tips &amp; news</div>
                        </div>
                    </div>
                    <i class="fa-solid fa-chevron-right text-muted small"></i>
                </a>

                <a href="{{ route('admin.pages.index') }}" class="cmd-item">
                    <div class="d-flex align-items-center gap-3">
                        <div class="cmd-icon" style="background:#e0f2fe;color:#0284c7;">
                            <i class="fa-solid fa-file-code"></i>
                        </div>
                        <div>
                            <div class="fw-bold small">Pages &amp; SEO Manager</div>
                            <div class="text-muted" style="font-size:11.5px;">Edit page content &amp; meta tags</div>
                        </div>
                    </div>
                    <i class="fa-solid fa-chevron-right text-muted small"></i>
                </a>

                <a href="{{ url('/sitemap.xml') }}" target="_blank" class="cmd-item">
                    <div class="d-flex align-items-center gap-3">
                        <div class="cmd-icon" style="background:#dcfce7;color:#15803d;">
                            <i class="fa-solid fa-sitemap"></i>
                        </div>
                        <div>
                            <div class="fw-bold small">Inspect XML Sitemap</div>
                            <div class="text-muted" style="font-size:11.5px;">Verify search engine indexing</div>
                        </div>
                    </div>
                    <i class="fa-solid fa-arrow-up-right-from-square text-muted small"></i>
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Bottom Analytics Row --}}
<div class="row g-3 g-lg-4">
    <div class="col-12">
        <div class="card h-100">
            <div class="card-header px-4 py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h6 class="mb-0 fw-bold">7-Day Appointments &amp; Inquiries Trend</h6>
                    <small class="text-muted">Weekly total: <strong class="text-dark tabular-nums">{{ $inquiryChart['week_total'] }}</strong> submissions</small>
                </div>
                <div class="d-flex align-items-center gap-3 small">
                    <span class="d-inline-flex align-items-center gap-1">
                        <span style="width:10px;height:10px;border-radius:3px;background:#0284c7;display:inline-block;"></span>
                        Appointments
                    </span>
                    <span class="d-inline-flex align-items-center gap-1">
                        <span style="width:10px;height:10px;border-radius:3px;background:#f97316;display:inline-block;"></span>
                        Contacts
                    </span>
                </div>
            </div>
            <div class="card-body px-4 py-3">
                <div style="height: 220px;">
                    <canvas id="inquiriesChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Live ticking clock & greeting
        const clockEl = document.getElementById('liveClock');
        const greetEl = document.getElementById('liveGreeting');
        const updateClockAndGreeting = () => {
            const now = new Date();
            if (clockEl) {
                clockEl.textContent = now.toLocaleTimeString('en-US', {
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: true
                });
            }
            if (greetEl) {
                const h = now.getHours();
                greetEl.textContent = (h < 12 ? 'Good Morning' : (h < 17 ? 'Good Afternoon' : 'Good Evening')) + ',';
            }
        };
        updateClockAndGreeting();
        setInterval(updateClockAndGreeting, 1000);

        // Chart.js
        const ctx = document.getElementById('inquiriesChart');
        if (!ctx) return;

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($inquiryChart['labels']),
                datasets: [
                    {
                        label: 'Appointments',
                        data: @json($inquiryChart['appointments']),
                        backgroundColor: '#0284c7',
                        borderRadius: 6,
                        barPercentage: 0.55,
                    },
                    {
                        label: 'Contacts',
                        data: @json($inquiryChart['contacts']),
                        backgroundColor: '#f97316',
                        borderRadius: 6,
                        barPercentage: 0.55,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0a1628',
                        padding: 10,
                        cornerRadius: 8,
                    }
                },
                scales: {
                    x: {
                        stacked: true,
                        grid: { display: false },
                        ticks: { color: '#64748b', font: { size: 11 } }
                    },
                    y: {
                        stacked: true,
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            precision: 0,
                            color: '#64748b',
                            font: { size: 11 }
                        },
                        grid: { color: '#f1f5f9' }
                    }
                }
            }
        });
    });
</script>
@endpush
