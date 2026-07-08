<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vote;
use App\Models\Candidate;
use App\Models\User;
use App\Services\CryptoService; // 1. Import CryptoService lu di sini
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;

class ResultController extends Controller
{
    protected CryptoService $crypto;

    // 2. Inject CryptoService via Constructor agar sama seperti VoteService
    public function __construct(CryptoService $crypto)
    {
        $this->crypto = $crypto;
    }

    public function index()
    {
        // Hitung data statistik DPT
        $totalVoters = User::where('role', 'voter')->count();

        // Ambil seluruh data suara masuk
        $allVotes = Vote::all();
        $totalVotesCount = $allVotes->count();

        // Hitung Tingkat Partisipasi
        $turnoutRate = $totalVoters > 0 ? round(($totalVotesCount / $totalVoters) * 100, 2) : 0;

        $invalidVotesCount = 0;
        $tamperedUsersEmails = [];
        $candidateVotes = [];

        foreach ($allVotes as $vote) {
            
            // ==========================================
            // PERBAIKAN 1: GUNAKAN HMACS SHA-256 YANG SAMA
            // ==========================================
            // Samakan dengan VoteService yang hanya meng-hash encrypted_vote via CryptoService
            $calculatedHash = $this->crypto->sha256($vote->encrypted_vote);

            // Cocokkan dengan hash asli di database
            if ($calculatedHash !== $vote->vote_hash) {
                $invalidVotesCount++;
                if ($vote->user && $vote->user->email && !in_array($vote->user->email, $tamperedUsersEmails)) {
                    $tamperedUsersEmails[] = $vote->user->email;
                }
                continue; // Isolasi data jika terindikasi manipulasi
            }

            // ==========================================
            // PERBAIKAN 2: GUNAKAN AES DECRYPT YANG SAMA
            // ==========================================
            // Gunakan crypto service lu, jangan pakai decrypt() bawaan Laravel
            $candidateId = $this->crypto->aesDecrypt($vote->encrypted_vote);

            if (!$candidateId) {
                $invalidVotesCount++; // Jika gagal didekripsi, anggap tidak sah
                continue;
            }

            if (!isset($candidateVotes[$candidateId])) {
                $candidateVotes[$candidateId] = 0;
            }
            $candidateVotes[$candidateId]++;
        }

        // ==========================================
        // TRIGGER EMAIL TRANSPARANSI PENGGUNA
        // ==========================================
        if ($invalidVotesCount > 0) {
            if (!empty($tamperedUsersEmails) && !Cache::has('realcount_tamper_mail_sent')) {
                try {
                    Mail::send('emails.realcount_tampered', [], function ($message) use ($tamperedUsersEmails) {
                        $message->to(env('MAIL_FROM_ADDRESS', 'noreply@evoting.com')) // Gunakan email sistem sebagai To utama
                                ->bcc($tamperedUsersEmails) // Semua korban disembunyikan di BCC
                                ->subject('⚠️ DARURAT: Pilihan Suara Anda Terdeteksi Dimanipulasi!');
                    });

                    Cache::put('realcount_tamper_mail_sent', true, 1440);
                } catch (\Exception $e) {
                    // Fail-safe jika mailer bermasalah
                }
            }
        } else {
            Cache::forget('realcount_tamper_mail_sent');
        }

        // Petakan jumlah suara sah ke masing-masing objek kandidat
        $candidates = Candidate::all()->map(function($candidate) use ($candidateVotes) {
            $candidate->votes_count = $candidateVotes[$candidate->id] ?? 0;
            return $candidate;
        });

        return view('admin.results.index', compact(
            'candidates', 
            'totalVoters', 
            'totalVotesCount', 
            'turnoutRate', 
            'invalidVotesCount'
        ));
    }
}