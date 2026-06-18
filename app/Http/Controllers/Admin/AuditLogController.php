<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;

class AuditLogController extends Controller
{
    public function index()
    {
        $allLogs = AuditLog::orderBy('id', 'asc')->get();

        $isSystemTampered = false;
        $previousHash = ""; // Sesuaikan nilai awal rantai lu

        foreach ($allLogs as $log) {
            $expectedString = $log->activity . $log->payload . $previousHash;
            $calculatedHash = hash('sha256', $expectedString);

            if ($calculatedHash !== $log->log_hash) {
                $isSystemTampered = true;
                $log->is_valid = false;
            } else {
                $log->is_valid = true;
            }

            $previousHash = $log->log_hash;
        }

        // Trigger Email Berdasarkan View Baru (Jika Terjadi Manipulasi)
        if ($isSystemTampered) {
            if (!Cache::has('audit_tamper_mail_sent')) {
                try {
                    // Mengirim email menggunakan view HTML yang baru dibuat
                    Mail::send('emails.audit_tampered', [], function ($message) {
                        $message->to('e.voting.uas@gmail.com') // 👈 Ganti email lu di sini
                            ->subject('🚨 DARURAT: Terdeteksi Manipulasi Audit Log!');
                    });

                    // Lock 24 jam agar tidak spamming re-send pas di-refresh
                    Cache::put('audit_tamper_mail_sent', true, 1440);
                } catch (\Exception $e) {
                    // Fail-safe silent jika koneksi API mail bermasalah
                }
            }
        } else {
            Cache::forget('audit_tamper_mail_sent');
        }

        $logs = $allLogs->reverse();

        return view('admin.audit.index', compact('logs', 'isSystemTampered'));
    }
}
