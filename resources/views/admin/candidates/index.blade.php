@extends('layouts.app')

@section('content')
    <style>
        .page-wrapper {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* Tombol aksi utama */
        .btn-terracotta {
            background-color: #E05236;
            color: #ffffff;
            border: 1px solid #E05236;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.85rem;
            padding: 0.5rem 1.25rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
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

        /* Table */
        .cand-table-card {
            background: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.01), 0 10px 40px -10px rgba(15, 23, 42, 0.03);
        }

        .cand-table {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
        }

        .cand-table th {
            font-weight: 700;
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #64748b;
            padding: 14px 20px;
            background-color: #fafafa;
            border-bottom: 1px solid #f1f5f9;
            text-align: left;
        }

        .cand-table td {
            padding: 16px 20px;
            border-bottom: 1px solid #f8fafc;
            background-color: #ffffff;
            vertical-align: middle;
            font-size: 0.875rem;
            transition: background-color 0.15s ease;
        }

        .cand-table tr:last-child td {
            border-bottom: none;
        }

        .cand-table tr:hover td {
            background-color: #fafafa;
        }

        /* Nomor urut */
        .candidate-number-badge {
            font-weight: 700;
            font-size: 0.8rem;
            color: #C8432A;
            background: rgba(224, 82, 54, 0.08);
            border: 1px solid rgba(224, 82, 54, 0.15);
            padding: 3px 10px;
            border-radius: 99px;
            white-space: nowrap;
        }

        /* Tombol aksi di table */
        .btn-action {
            font-size: 0.8rem;
            font-weight: 600;
            padding: 0.35rem 0.875rem;
            border-radius: 8px;
            border: 1px solid transparent;
            text-decoration: none;
            display: inline-block;
            transition: all 0.15s ease;
            cursor: pointer;
            line-height: 1.5;
        }

        .btn-action-view {
            background: #f8fafc;
            color: #475569;
            border-color: #e2e8f0;
        }

        .btn-action-view:hover {
            background: #f1f5f9;
            color: #1e293b;
        }

        .btn-action-edit {
            background: rgba(224, 82, 54, 0.06);
            color: #C8432A;
            border-color: rgba(224, 82, 54, 0.2);
        }

        .btn-action-edit:hover {
            background: rgba(224, 82, 54, 0.12);
            color: #C8432A;
        }

        .btn-action-delete {
            background: #fff5f5;
            color: #e53e3e;
            border-color: rgba(229, 62, 62, 0.2);
        }

        .btn-action-delete:hover {
            background: #fee2e2;
            color: #c53030;
        }
    </style>

    <div class="container-fluid py-4 page-wrapper">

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

        <div class="d-flex justify-content-between align-items-center mb-4">
            
            <div>
                <h4 class="fw-bold text-dark m-0">Daftar Kandidat</h4>
                <p class="text-muted small m-0">Kelola data kandidat beserta nomor urut, visi, dan misi.</p>
            </div>
            <a href="{{ route('candidates.create') }}" class="btn-terracotta">
                Tambah Kandidat
            </a>
        </div>

        @if (session('success'))
            <div class="alert saas-alert saas-alert-success mb-4" role="alert">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                    <polyline points="22 4 12 14.01 9 11.01" />
                </svg>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        <div class="cand-table-card">
            <div class="table-responsive">
                <table class="cand-table">
                    <thead>
                        <tr>
                            <th style="width: 110px;">No. Urut</th>
                            <th style="width: 70px;">Foto</th>
                            <th>Nama Lengkap</th>
                            <th>Visi & Misi</th>
                            <th style="width: 170px; text-align: right; padding-right: 24px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($candidates as $candidate)
                            <tr>
                                <td>
                                    <span class="candidate-number-badge">#{{ $candidate->candidate_number }}</span>
                                </td>
                                <td>
                                    <img src="{{ $candidate->photo ? asset('uploads/candidates/' . $candidate->photo) : asset('images/default_avatar.png') }}"
                                        alt="{{ $candidate->name }}" class="rounded"
                                        style="width: 48px; height: 48px; object-fit: cover; border: 1px solid #e2e8f0;">
                                </td>
                                <td>
                                    <div class="fw-bold text-dark" style="font-size: 0.9rem;">{{ $candidate->name }}</div>
                                </td>
                                <td>
                                    <div class="text-muted small text-truncate" style="max-width: 300px;">
                                        <strong>Visi:</strong> {{ $candidate->vision }}
                                    </div>
                                    <div class="text-muted small text-truncate" style="max-width: 300px;">
                                        <strong>Misi:</strong> {{ $candidate->mission }}
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-end gap-1" style="padding-right: 4px;">
                                        <a href="{{ route('candidates.show', $candidate->id) }}"
                                            class="btn-action btn-action-view">Lihat</a>
                                        <a href="{{ route('candidates.edit', $candidate->id) }}"
                                            class="btn-action btn-action-edit">Edit</a>
                                        <form action="{{ route('candidates.destroy', $candidate->id) }}" method="POST"
                                            onsubmit="return confirm('Hapus kandidat ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-action btn-action-delete">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted small">
                                    Belum ada data kandidat yang terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
