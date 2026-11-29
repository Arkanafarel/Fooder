@extends('layouts.admin')

@section('title', 'Detail Feedback')

@section('content')
    {{-- Back + Action Bar --}}
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
        <a class="btn btn-secondary" href="{{ route('admin.feedback') }}">
            <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>

        <div style="display:flex;gap:10px;align-items:center;">
            @if($feedback->status === 'baru')
                <form method="POST" action="{{ route('admin.feedback.read', $feedback) }}">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn" style="background:#15803d;">
                        <i class="fa-solid fa-check-double"></i> Tandai Sudah Dibaca
                    </button>
                </form>
            @endif
            <form method="POST" action="{{ route('admin.feedback.destroy', $feedback) }}"
                  onsubmit="return confirm('Hapus feedback ini permanen?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn" style="background:#dc2626;">
                    <i class="fa-solid fa-trash"></i> Hapus
                </button>
            </form>
        </div>
    </div>

    {{-- Feedback Detail Card --}}
    <div class="card">
        {{-- Header --}}
        <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:16px;margin-bottom:20px;padding-bottom:18px;border-bottom:1px solid #eef2f6;">
            <div>
                <h2 style="font-size:18px;font-weight:700;color:#0f172a;margin:0 0 6px;">{{ $feedback->subjek }}</h2>
                <div style="display:flex;align-items:center;gap:14px;flex-wrap:wrap;">
                    <span style="font-size:13px;color:#64748b;">
                        <i class="fa-solid fa-user" style="margin-right:5px;color:#ff642f;"></i>
                        <strong style="color:#334155;">{{ $feedback->user?->nama ?? 'Pengguna tidak ditemukan' }}</strong>
                    </span>
                    <span style="font-size:13px;color:#64748b;">
                        <i class="fa-solid fa-envelope" style="margin-right:5px;"></i>
                        {{ $feedback->user?->email ?? '-' }}
                    </span>
                    <span style="font-size:13px;color:#64748b;">
                        <i class="fa-solid fa-clock" style="margin-right:5px;"></i>
                        {{ $feedback->created_at->format('d M Y, H:i') }}
                    </span>
                </div>
            </div>
            <div>
                @if($feedback->status === 'baru')
                    <span class="badge" style="background:#fef3c7;color:#b45309;white-space:nowrap;">
                        <i class="fa-solid fa-circle" style="font-size:7px;margin-right:5px;"></i>Belum Dibaca
                    </span>
                @else
                    <span class="badge" style="background:#dcfce7;color:#15803d;white-space:nowrap;">
                        <i class="fa-solid fa-circle-check" style="font-size:12px;margin-right:5px;"></i>Sudah Dibaca
                    </span>
                @endif
            </div>
        </div>

        {{-- Message Body --}}
        <div style="background:#f8fafc;border-radius:10px;padding:20px 22px;border:1px solid #eef2f6;">
            <p style="font-size:14px;color:#334155;line-height:1.75;white-space:pre-wrap;margin:0;">{{ $feedback->pesan }}</p>
        </div>

        {{-- User Info Row --}}
        @if($feedback->user)
            <div style="display:flex;gap:12px;margin-top:18px;padding-top:16px;border-top:1px solid #eef2f6;flex-wrap:wrap;">
                <div style="background:#fff0eb;border-radius:8px;padding:10px 16px;display:flex;align-items:center;gap:10px;">
                    <i class="fa-solid fa-id-badge" style="color:#ff642f;font-size:15px;"></i>
                    <div>
                        <div style="font-size:11px;text-transform:uppercase;letter-spacing:.5px;color:#94a3b8;font-weight:700;">Role</div>
                        <div style="font-size:13px;font-weight:600;color:#334155;text-transform:capitalize;">{{ $feedback->user->role }}</div>
                    </div>
                </div>
                <div style="background:#f8fafc;border-radius:8px;padding:10px 16px;display:flex;align-items:center;gap:10px;border:1px solid #eef2f6;">
                    <i class="fa-solid fa-calendar-days" style="color:#64748b;font-size:15px;"></i>
                    <div>
                        <div style="font-size:11px;text-transform:uppercase;letter-spacing:.5px;color:#94a3b8;font-weight:700;">Daftar Sejak</div>
                        <div style="font-size:13px;font-weight:600;color:#334155;">{{ $feedback->user->created_at->format('d M Y') }}</div>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
