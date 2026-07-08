@extends('layouts.app')

@section('content')
    <style>
        .realcount-container {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #0f172a;
            max-width: 900px;
            margin: 0 auto;
        }

        /* KPI Section */
        .kpi-section {
            border-bottom: 2px solid #f1f5f9;
            padding-bottom: 2.5rem;
            margin-bottom: 2.5rem;
        }

        .kpi-value {
            font-size: 3rem;
            font-weight: 800;
            line-height: 1;
            letter-spacing: -0.04em;
            color: #0f172a;
        }

        .kpi-value.kpi-accent {
            color: #E05236;
        }

        .kpi-label {
            font-size: 0.75rem;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-top: 0.75rem;
        }

        .kpi-divider {
            border-right: 1px solid #e2e8f0;
        }

        @media (max-width: 768px) {
            .kpi-divider {
                border-right: none;
                border-bottom: 1px solid #e2e8f0;
                padding-bottom: 1.5rem;
                margin-bottom: 1.5rem;
            }
        }

        /* Alert — lebih netral, tanpa drama */
        .alert-warning-soft {
            background: #fff7ed;
            border-left: 4px solid #E05236;
            border-radius: 0 12px 12px 0;
            padding: 1.25rem 1.5rem;
            margin-bottom: 3rem;
        }

        .alert-warning-soft .alert-title {
            font-weight: 700;
            color: #C8432A;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-bottom: 0.4rem;
        }

        .alert-warning-soft .alert-text {
            font-weight: 500;
            color: #7c3b28;
            font-size: 0.9rem;
            line-height: 1.6;
            margin: 0;
        }

        /* Horizontal Bar Chart */
        .candidate-row {
            margin-bottom: 2.25rem;
        }

        .candidate-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 0.875rem;
        }

        .candidate-name {
            font-size: 1.25rem;
            font-weight: 700;
            color: #0f172a;
            letter-spacing: -0.02em;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.625rem;
        }

        /* Badge "Unggul" untuk pemipin suara */
        .badge-winner {
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #C8432A;
            background: rgba(224, 82, 54, 0.08);
            border: 1px solid rgba(224, 82, 54, 0.2);
            padding: 3px 8px;
            border-radius: 99px;
        }

        .candidate-stats {
            text-align: right;
        }

        .stat-percentage {
            font-size: 1.5rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1;
            transition: color 0.3s ease;
        }

        .stat-percentage.is-winner {
            color: #E05236;
        }

        .stat-votes {
            font-size: 0.85rem;
            font-weight: 600;
            color: #64748b;
            margin-top: 0.25rem;
        }

        /* Progress bar — lebih tebal dan bernyawa */
        .progress-track {
            background: #f1f5f9;
            height: 14px;
            width: 100%;
            border-radius: 999px;
            overflow: hidden;
        }

        .progress-fill {
            /* Warna pale terracotta untuk yang belum unggul */
            background: #fce9e5;
            height: 100%;
            border-radius: 999px;
            transition: width 1.5s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .progress-fill.is-winner {
            /* Terracotta penuh untuk pemimpin suara */
            background: #E05236;
        }

        /* Button export */
        .btn-export {
            background-color: #E05236;
            color: #ffffff;
            border: 1px solid #E05236;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.85rem;
            padding: 0.6rem 1.5rem;
            text-decoration: none;
            display: inline-block;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 4px 12px rgba(224, 82, 54, 0.2);
        }

        .btn-export:hover {
            background-color: #C8432A;
            border-color: #C8432A;
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(224, 82, 54, 0.3);
        }
    </style>

    <div class="realcount-container py-5">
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

        <div class="d-flex justify-content-between align-items-end mb-5">
            <div>
                <h2 class="fw-bold m-0" style="letter-spacing: -0.03em;">Real Count</h2>
                <p class="text-muted fw-semibold small m-0 mt-1" style="letter-spacing: 0.02em; text-transform: uppercase;">
                    Perolehan suara sementara
                </p>
            </div>

        </div>

        <div class="row kpi-section text-center text-md-start">
            <div class="col-md-4 kpi-divider">
                <div class="kpi-value">{{ number_format($totalVotesCount, 0, ',', '.') }}</div>
                <div class="kpi-label">Total Suara Masuk</div>
            </div>
            <div class="col-md-4 kpi-divider ps-md-4">
                {{-- Tingkat partisipasi diberi aksen terracotta sebagai KPI utama --}}
                <div class="kpi-value kpi-accent">{{ $turnoutRate }}%</div>
                <div class="kpi-label">Tingkat Partisipasi</div>
            </div>
            <div class="col-md-4 ps-md-4">
                <div class="kpi-value">{{ number_format($totalVoters, 0, ',', '.') }}</div>
                <div class="kpi-label">Daftar Pemilih Tetap</div>
            </div>
        </div>

        @if ($invalidVotesCount > 0)
            <div class="alert-warning-soft">
                <div class="alert-title">Perhatian: Suara Tidak Valid</div>
                <p class="alert-text">
                    Ditemukan <strong>{{ number_format($invalidVotesCount, 0, ',', '.') }} suara</strong> yang tidak lolos
                    validasi tanda tangan digital. Data tersebut tidak dihitung dalam hasil di bawah ini.
                </p>
            </div>
        @endif

        <div class="chart-section mt-5">

            @php
                // Menghitung total suara sah murni
                $validVotesCount = $candidates->sum('votes_count');

                // Mengurutkan kandidat dari suara tertinggi ke terendah (Penting untuk UX)
                $sortedCandidates = $candidates->sortByDesc('votes_count')->values();
            @endphp

            @if ($validVotesCount === 0)
                <div class="text-center py-5 text-muted fw-bold">
                    Belum ada data suara sah yang masuk ke dalam sistem.
                </div>
            @else
                @foreach ($sortedCandidates as $index => $candidate)
                    @php
                        $percentage =
                            $validVotesCount > 0 ? round(($candidate->votes_count / $validVotesCount) * 100, 1) : 0;
                        // Kandidat di urutan pertama (index 0) otomatis dapat warna aksen jika suaranya > 0
                        $isWinner = $index === 0 && $candidate->votes_count > 0;
                    @endphp

                    <div class="candidate-row">
                        <div class="candidate-header">
                            <h4 class="candidate-name">
                                <span class="text-muted fw-normal">#{{ $candidate->candidate_number }}</span>
                                {{ $candidate->name }}
                                @if ($isWinner)
                                    <span class="badge-winner">Unggul</span>
                                @endif
                            </h4>
                            <div class="candidate-stats">
                                <div class="stat-percentage {{ $isWinner ? 'is-winner' : '' }}">
                                    {{ number_format($percentage, 1, ',', '.') }}%</div>
                                <div class="stat-votes">{{ number_format($candidate->votes_count, 0, ',', '.') }} Suara
                                </div>
                            </div>
                        </div>
                        <div class="progress-track">
                            <div class="progress-fill {{ $isWinner ? 'is-winner' : '' }}"
                                style="width: {{ $percentage }}%;"></div>
                        </div>
                    </div>
                @endforeach
            @endif

        </div>

    </div>
@endsection
