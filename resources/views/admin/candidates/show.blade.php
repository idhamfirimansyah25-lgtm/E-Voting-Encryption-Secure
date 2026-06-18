@extends('layouts.app')

@section('content')
<style>
    .page-wrapper {
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .detail-card {
        background: #ffffff;
        border: 1px solid rgba(226, 232, 240, 0.8);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0,0,0,0.01), 0 10px 40px -10px rgba(15,23,42,0.03);
        padding: 2rem;
    }

    /* Badge nomor urut — terracotta */
    .badge-candidate-number {
        display: inline-block;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #C8432A;
        background: rgba(224, 82, 54, 0.08);
        border: 1px solid rgba(224, 82, 54, 0.2);
        padding: 4px 12px;
        border-radius: 99px;
        margin-bottom: 0.5rem;
    }

    /* Blok visi/misi — lebih rapi dari bg-light polos */
    .content-block {
        background: #fafafa;
        border: 1px solid #f1f5f9;
        border-radius: 12px;
        padding: 1.25rem 1.5rem;
        white-space: pre-line;
        line-height: 1.7;
        font-size: 0.9rem;
        color: #334155;
    }

    .content-block-label {
        font-size: 0.72rem;
        font-weight: 700;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        margin-bottom: 0.6rem;
    }

    /* Tombol */
    .btn-terracotta {
        background-color: #E05236;
        color: #ffffff;
        border: 1px solid #E05236;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.875rem;
        padding: 0.55rem 1.5rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .btn-terracotta:hover {
        background-color: #C8432A;
        border-color: #C8432A;
        color: #ffffff;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(224, 82, 54, 0.25);
    }

    .btn-neutral {
        background: #f8fafc;
        color: #475569;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.875rem;
        padding: 0.55rem 1.5rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        transition: all 0.15s ease;
    }

    .btn-neutral:hover {
        background: #f1f5f9;
        color: #1e293b;
    }
</style>

<div class="container py-4 page-wrapper">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="mb-4">
                <a href="{{ route('candidates.index') }}" class="text-decoration-none small text-muted d-inline-flex align-items-center gap-1 mb-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                    Kembali ke daftar
                </a>
                <h4 class="fw-bold text-dark m-0">Detail Profil Kandidat</h4>
            </div>

            <div class="detail-card">

                <div class="d-flex flex-column flex-sm-row align-items-center gap-4 border-bottom pb-4 mb-4">
                    <img src="{{ $candidate->photo ? asset('uploads/candidates/' . $candidate->photo) : asset('images/default_avatar.png') }}"
                         alt="{{ $candidate->name }}"
                         class="rounded"
                         style="width: 110px; height: 110px; object-fit: cover; border: 1px solid #e2e8f0; flex-shrink: 0;">
                    <div class="text-center text-sm-start">
                        <span class="badge-candidate-number">Kandidat No. Urut {{ $candidate->candidate_number }}</span>
                        <h3 class="fw-bold text-dark m-0" style="letter-spacing: -0.02em;">{{ $candidate->name }}</h3>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="content-block-label">Visi</div>
                    <div class="content-block">{{ $candidate->vision }}</div>
                </div>

                <div class="mb-2">
                    <div class="content-block-label">Misi</div>
                    <div class="content-block">{{ $candidate->mission }}</div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('candidates.index') }}" class="btn-neutral">Kembali</a>
                    <a href="{{ route('candidates.edit', $candidate->id) }}" class="btn-terracotta">
                        Edit Profil
                    </a>
                </div>

            </div>

        </div>
    </div>
</div>
@endsection