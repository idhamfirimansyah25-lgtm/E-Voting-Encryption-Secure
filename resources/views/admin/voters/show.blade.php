@extends('layouts.app')

@section('content')
<div class="container py-4" style="font-family: 'Plus Jakarta Sans', sans-serif;">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            
            <div class="mb-4">
                <a href="{{ route('voters.index') }}" class="text-decoration-none small text-muted d-inline-flex align-items-center gap-1 mb-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                    Kembali ke daftar DPT
                </a>
                <h4 class="fw-bold text-dark m-0">Detail Akun Pemilih</h4>
            </div>

            <div class="card border-0 shadow-sm p-4" style="border-radius: 16px;">
                <div class="d-flex align-items-center gap-3 border-bottom pb-4 mb-4">
                    <div class="d-flex align-items-center justify-content-center rounded-circle bg-light border text-dark" style="width: 48px; height: 48px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </div>
                    <div>
                        <span class="badge bg-secondary mb-1">Role: {{ $voter->role ?? 'Voter' }}</span>
                        <h4 class="fw-bold text-dark m-0">{{ $voter->name }}</h4>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 border-0">
                            <span class="d-block small text-muted fw-bold uppercase style mb-1" style="font-size: 0.7rem; letter-spacing: 0.05em;">Nama Lengkap</span>
                            <span class="fw-semibold text-dark">{{ $voter->name }}</span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 border-0">
                            <span class="d-block small text-muted fw-bold uppercase style mb-1" style="font-size: 0.7rem; letter-spacing: 0.05em;">Email Aktif</span>
                            <span class="fw-semibold text-dark text-break">{{ $voter->email }}</span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 border-0">
                            <span class="d-block small text-muted fw-bold uppercase style mb-1" style="font-size: 0.7rem; letter-spacing: 0.05em;">Hak Akses Sistem</span>
                            <span class="badge bg-primary-subtle text-primary fw-semibold mt-1">{{ $voter->role ?? 'Voter' }}</span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 border-0">
                            <span class="d-block small text-muted fw-bold uppercase style mb-1" style="font-size: 0.7rem; letter-spacing: 0.05em;">Terdaftar Pada</span>
                            <span class="fw-semibold text-dark font-monospace" style="font-size: 0.9rem;">
                                {{ $voter->created_at ? $voter->created_at->format('Y-m-d H:i:s') : now()->format('Y-m-d H:i:s') }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('voters.index') }}" class="btn btn-light px-4 fw-semibold text-secondary">Kembali</a>
                    <a href="{{ route('voters.edit', $voter->id) }}" class="btn btn-outline-primary px-4 fw-semibold">
                        Ubah Data Akun
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection