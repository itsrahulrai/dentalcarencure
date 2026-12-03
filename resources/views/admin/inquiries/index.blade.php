@extends('layouts.admin')

@section('title', 'Inquiries & Appointments')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <h2 class="h4 fw-bold mb-1" style="letter-spacing:-0.02em;">Inquiries &amp; Appointments</h2>
        <p class="text-muted small mb-0">Review patient appointment requests and quick contact submissions.</p>
    </div>
    <span class="badge bg-light text-dark border px-3 py-2 tabular-nums">
        Total: {{ $inquiries->total() }}
    </span>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr class="small text-uppercase text-muted" style="font-size:11px;letter-spacing:0.04em;">
                    <th class="ps-4">Patient / Sender</th>
                    <th>Type</th>
                    <th>Contact Details</th>
                    <th>Appointment</th>
                    <th>Message</th>
                    <th>Received</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($inquiries as $inq)
                    @php
                        $inqInitials = collect(explode(' ', trim($inq->name)))->map(fn($p) => strtoupper(substr($p, 0, 1)))->take(2)->implode('') ?: '?';
                    @endphp
                    <tr class="{{ $inq->is_read ? '' : 'bg-primary-subtle bg-opacity-25' }}">
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-3 d-flex align-items-center justify-content-center fw-bold small flex-shrink-0" style="width:34px;height:34px;background:#f1f5f9;color:#334155;">
                                    {{ $inqInitials }}
                                </div>
                                <div>
                                    <div class="fw-semibold text-dark d-flex align-items-center gap-2">
                                        @if (!$inq->is_read)
                                            <span class="rounded-circle bg-danger d-inline-block" style="width:7px;height:7px;" title="Unread"></span>
                                        @endif
                                        <span>{{ $inq->name }}</span>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge {{ $inq->type === 'appointment' ? 'bg-primary-subtle text-primary' : 'bg-info-subtle text-info-emphasis' }}">
                                {{ ucfirst($inq->type) }}
                            </span>
                        </td>
                        <td class="small">
                            <div class="text-dark">{{ $inq->email }}</div>
                            <div class="text-muted tabular-nums">{{ $inq->phone ?: '—' }}</div>
                        </td>
                        <td class="small tabular-nums">{{ $inq->appointment_date ?: '—' }}</td>
                        <td class="small text-muted" style="max-width:280px;white-space:normal;">{{ $inq->message ?: '—' }}</td>
                        <td class="small text-muted text-nowrap tabular-nums">{{ $inq->created_at->format('M d, Y h:i A') }}</td>
                        <td class="text-end pe-4 text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                <form action="{{ route('admin.inquiries.toggle', $inq) }}" method="POST" class="d-inline m-0">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-light border text-secondary" title="{{ $inq->is_read ? 'Mark as Unread' : 'Mark as Read' }}">
                                        <i class="fa-solid {{ $inq->is_read ? 'fa-envelope-open' : 'fa-envelope text-primary' }}"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.inquiries.destroy', $inq) }}" method="POST" class="d-inline m-0" onsubmit="return confirm('Delete this inquiry?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light border text-danger" title="Delete"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="fa-regular fa-envelope fs-4 d-block mb-2 opacity-50"></i>
                            No inquiries or appointments yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($inquiries->hasPages())
        <div class="card-footer bg-white px-4 py-3">
            {{ $inquiries->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
