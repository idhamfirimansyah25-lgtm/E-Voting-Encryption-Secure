@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4" style="font-family: 'Plus Jakarta Sans', sans-serif;">

        <div class="mb-3">
            <a href="{{ route('admin.dashboard') }}"
                class="text-decoration-none small text-muted d-inline-flex align-items-center gap-1 mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12" />
                    <polyline points="12 19 5 12 12 5" />
                </svg>
                Kembali ke dashboard
            </a>
        </div>

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold text-dark m-0">Daftar Pemilih (DPT)</h4>
                <p class="text-muted small m-0">Kelola hak akses pemilih, pemantauan token, dan status partisipasi suara.
                </p>
            </div>
            <a href="{{ route('voters.create') }}" class="btn btn-primary btn-sm fw-semibold px-3">
                Tambah Pemilih
            </a>
        </div>

        <!-- Alert Success -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Table Card -->
        <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light text-muted small uppercase"
                        style="font-size: 0.75rem; letter-spacing: 0.05em;">
                        <tr>
                            <th class="ps-4">Pemilih</th>
                            <th>Alamat Email</th>
                            <th>Token</th>
                            <th>Status</th>
                            <th class="text-end pe-4" style="width: 200px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($voters as $v)
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td class="ps-4">
                                    <div class="fw-bold text-dark">{{ $v->name }}</div>
                                </td>
                                <td>
                                    <span class="text-secondary small">{{ $v->email }}</span>
                                </td>
                                <td>
                                    @if ($v->votingToken)
                                        <span
                                            class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1.5 fw-semibold font-monospace"
                                            style="font-size: 0.8rem;">
                                            {{ $v->votingToken->token }}
                                        </span>
                                    @else
                                        <span class="badge bg-light text-muted border px-2.5 py-1.5 fw-normal">
                                            Belum Ada
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if ($v->vote)
                                        <span class="badge bg-primary-subtle text-primary px-2.5 py-1.5 fw-semibold">
                                            Sudah Memilih
                                        </span>
                                    @else
                                        <span class="badge bg-warning-subtle text-warning px-2.5 py-1.5 fw-semibold">
                                            Belum Memilih
                                        </span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end gap-1">
                                        <a href="{{ route('voters.show', $v->id) }}"
                                            class="btn btn-light btn-sm text-secondary">
                                            Detail
                                        </a>
                                        <a href="{{ route('voters.edit', $v->id) }}"
                                            class="btn btn-light btn-sm text-primary">
                                            Ubah
                                        </a>
                                        <form action="{{ route('voters.destroy', $v->id) }}" method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pemilih {{ $v->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-light btn-sm text-danger">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted small">
                                    Belum ada data pemilih yang terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
