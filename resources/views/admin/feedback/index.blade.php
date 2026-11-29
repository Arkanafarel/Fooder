@extends('layouts.admin')

@section('title', 'Laporan Feedback')

@section('content')
    {{-- Filter Bar --}}
    <div class="card" style="padding:16px 20px;">
        <form method="GET" action="{{ route('admin.feedback') }}" style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
            <input
                class="input"
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama, email, atau subjek…"
                style="flex:1;min-width:200px;"
            >
            <select class="input" name="status" style="min-width:150px;">
                <option value="">Semua Status</option>
                <option value="baru"   {{ request('status') === 'baru'   ? 'selected' : '' }}>Belum Dibaca</option>
                <option value="dibaca" {{ request('status') === 'dibaca' ? 'selected' : '' }}>Sudah Dibaca</option>
            </select>
            <button class="btn" type="submit">
                <i class="fa-solid fa-magnifying-glass"></i>
                Cari
            </button>
            @if(request('search') || request('status'))
                <a class="btn btn-secondary" href="{{ route('admin.feedback') }}">Reset</a>
            @endif
        </form>
    </div>

    {{-- Table Card --}}
    <div class="card" style="padding:0;overflow:hidden;">
        @if($totalBaru > 0)
            <div style="display:flex;align-items:center;gap:10px;padding:14px 20px;border-bottom:1px solid #eef2f6;background:#fffaf8;">
                <i class="fa-solid fa-bell" style="color:#ff642f;font-size:14px;"></i>
                <span style="font-size:13px;font-weight:600;color:#334155;">
                    Ada <span style="color:#ff642f;">{{ $totalBaru }}</span> feedback baru yang belum dibaca.
                </span>
            </div>
        @endif

        <div class="table-wrap" style="border:none;border-radius:0;">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width:40px;">NO</th>
                        <th>PENGIRIM</th>
                        <th>EMAIL</th>
                        <th>SUBJEK</th>
                        <th>TANGGAL</th>
                        <th>STATUS</th>
                        <th style="text-align:center;">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($feedbacks as $i => $fb)
                        <tr>
                            <td>{{ $feedbacks->firstItem() + $i }}</td>
                            <td style="font-weight:600;">{{ $fb->user?->nama ?? '-' }}</td>
                            <td style="color:#64748b;">{{ $fb->user?->email ?? '-' }}</td>
                            <td style="max-width:260px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                {{ $fb->subjek }}
                            </td>
                            <td style="white-space:nowrap;color:#64748b;font-size:13px;">
                                {{ $fb->created_at->format('d M Y, H:i') }}
                            </td>
                            <td>
                                @if($fb->status === 'baru')
                                    <span class="badge" style="background:#fef3c7;color:#b45309;">Belum Dibaca</span>
                                @else
                                    <span class="badge" style="background:#dcfce7;color:#15803d;">Sudah Dibaca</span>
                                @endif
                            </td>
                            <td style="text-align:center;">
                                <div class="table-actions">
                                    <a class="btn-action" href="{{ route('admin.feedback.show', $fb) }}"
                                       style="background:#f1f5f9;color:#334155;border:1px solid #e2e8f0;">
                                        <i class="fa-solid fa-eye" style="margin-right:4px;font-size:11px;"></i>Lihat
                                    </a>
                                    <form method="POST" action="{{ route('admin.feedback.destroy', $fb) }}"
                                          onsubmit="return confirm('Hapus feedback ini?')" style="display:inline;">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-action"
                                                style="background:#fee2e2;color:#dc2626;border:0;cursor:pointer;">
                                            <i class="fa-solid fa-trash" style="margin-right:4px;font-size:11px;"></i>Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center;padding:40px 16px;color:#94a3b8;">
                                <i class="fa-regular fa-comments" style="font-size:28px;display:block;margin-bottom:10px;"></i>
                                Belum ada feedback masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($feedbacks->hasPages())
            <div style="padding:14px 20px;border-top:1px solid #eef2f6;display:flex;justify-content:flex-end;">
                {{ $feedbacks->links() }}
            </div>
        @endif
    </div>
@endsection
