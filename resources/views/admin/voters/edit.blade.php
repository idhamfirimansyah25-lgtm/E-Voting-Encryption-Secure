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
                <h4 class="fw-bold text-dark m-0">Ubah Data Akun Pemilih</h4>
                <p class="text-muted small m-0">Perbarui kredensial atau parameter identitas pemilih yang bersangkutan.</p>
            </div>

            <div class="card border-0 shadow-sm p-4" style="border-radius: 16px;">
                <form action="{{ route('voters.update', $voter->id) }}" method="POST" autocomplete="off">
                    @csrf
                    @method('PUT')
                    
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-bold text-secondary">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name', $voter->name) }}" class="form-control @error('name') is-invalid @enderror" required autofocus>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label small fw-bold text-secondary">Alamat Email</label>
                            <input type="email" name="email" value="{{ old('email', $voter->email) }}" class="form-control @error('email') is-invalid @enderror" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label small fw-bold text-secondary">Ganti Password</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="••••••••">
                            <div class="form-text small">Kosongkan jika tidak ingin mengubah password akun.</div>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="{{ route('voters.index') }}" class="btn btn-light px-4 fw-semibold text-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary px-4 fw-semibold">Simpan Perubahan</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection