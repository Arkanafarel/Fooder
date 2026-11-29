@extends('customer.layouts.app')

@section('title', 'Feedback')

@section('content')
    <section class="market-page-heading">
        <div>
            <span class="market-section-kicker">Kami siap mendengarkan</span>
            <h1>Kirim Feedback</h1>
            <p>Sampaikan pengaduan atau kendala yang kamu temui. Feedback ini akan tersimpan untuk ditindaklanjuti admin.</p>
        </div>
    </section>

    <div class="market-feedback-card">
        <form class="market-feedback-form" action="{{ route('customer.feedback.store') }}" method="POST">
            @csrf

            <div>
                <label class="cust-label" for="subjek">Subjek pengaduan</label>
                <input
                    class="cust-input"
                    id="subjek"
                    name="subjek"
                    type="text"
                    value="{{ old('subjek') }}"
                    maxlength="150"
                    placeholder="Contoh: Kendala saat melakukan pemesanan"
                    required
                >
                @error('subjek')
                    <p class="market-feedback-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="cust-label" for="pesan">Ceritakan pengaduanmu</label>
                <textarea
                    class="cust-input"
                    id="pesan"
                    name="pesan"
                    rows="7"
                    maxlength="5000"
                    placeholder="Jelaskan masalah atau masukanmu dengan detail..."
                    required
                >{{ old('pesan') }}</textarea>
                @error('pesan')
                    <p class="market-feedback-error">{{ $message }}</p>
                @enderror
            </div>

            <p class="market-feedback-note">Jangan sertakan kata sandi atau informasi pembayaran di dalam pesan.</p>

            <div class="market-feedback-actions">
                <a class="market-button market-button-outline" href="{{ route('customer.home') }}">Kembali</a>
                <button class="market-button" type="submit">
                    <i class="fa-regular fa-paper-plane" aria-hidden="true"></i>
                    Kirim feedback
                </button>
            </div>
        </form>
    </div>
@endsection
