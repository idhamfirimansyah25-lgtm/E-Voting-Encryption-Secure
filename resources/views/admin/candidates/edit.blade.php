@extends('layouts.app')

@section('content')
<style>
    .page-wrapper {
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .form-card {
        background: #ffffff;
        border: 1px solid rgba(226, 232, 240, 0.8);
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.01), 0 10px 40px -10px rgba(15,23,42,0.03);
    }

    .btn-terracotta {
        background-color: #E05236;
        color: #ffffff;
        border: 1px solid #E05236;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.875rem;
        padding: 0.6rem 1.5rem;
        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        box-shadow: 0 4px 10px rgba(224, 82, 54, 0.15);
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
        padding: 0.6rem 1.5rem;
        text-decoration: none;
        transition: all 0.15s ease;
    }

    .btn-neutral:hover {
        background: #f1f5f9;
        color: #1e293b;
    }

    /* Preview foto existing */
    .photo-preview {
        width: 72px;
        height: 72px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
    }

    .photo-preview-label {
        font-size: 0.72rem;
        color: #94a3b8;
        font-weight: 600;
        margin-top: 0.35rem;
        display: block;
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
                <h4 class="fw-bold text-dark m-0">Edit Data Kandidat</h4>
                <p class="text-muted small m-0">Perbarui informasi profil, nomor urut, visi, atau misi kandidat.</p>
            </div>

            <div class="form-card">
                <form action="{{ route('candidates.update', $candidate->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-secondary">Nomor Urut</label>
                            <input type="number" name="candidate_number" class="form-control @error('candidate_number') is-invalid @enderror" value="{{ old('candidate_number', $candidate->candidate_number) }}" required min="1">
                            @error('candidate_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-8">
                            <label class="form-label small fw-bold text-secondary">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $candidate->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-bold text-secondary">Foto Profil</label>
                            @if($candidate->photo)
                                <div class="mb-2">
                                    <img src="{{ asset('uploads/candidates/' . $candidate->photo) }}" class="photo-preview">
                                    <span class="photo-preview-label">Foto saat ini</span>
                                </div>
                            @endif
                            <input type="file" name="photo" class="form-control @error('photo') is-invalid @enderror">
                            <div class="form-text small">Biarkan kosong jika tidak ingin mengubah foto.</div>
                            @error('photo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-bold text-secondary">Visi</label>
                            <textarea name="vision" class="form-control @error('vision') is-invalid @enderror" rows="3" required>{{ old('vision', $candidate->vision) }}</textarea>
                            @error('vision')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-bold text-secondary">Misi</label>
                            <textarea name="mission" class="form-control @error('mission') is-invalid @enderror" rows="5" required>{{ old('mission', $candidate->mission) }}</textarea>
                            @error('mission')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="{{ route('candidates.index') }}" class="btn btn-neutral">Batal</a>
                        <button type="submit" class="btn btn-terracotta">Simpan Perubahan</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection