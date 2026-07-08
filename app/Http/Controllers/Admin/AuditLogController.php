<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;
use App\Services\CryptoService;

class AuditLogController extends Controller
{
    protected CryptoService $crypto;

    public function __construct(CryptoService $crypto)
    {
        $this->crypto = $crypto;
    }
    public function index()
    {
        $allLogs = AuditLog::orderBy('id', 'asc')->get();

        $isSystemTampered = false;

        foreach ($allLogs as $log) {
            $expectedString = $log->activity . $log->payload;
            $calculatedHash = $this->crypto->sha256($expectedString);

            if ($calculatedHash !== $log->log_hash) {
                $isSystemTampered = true;
                $log->is_valid = false;
            } else {
                $log->is_valid = true;
            }
        }

        // Trigger Email Berdasarkan View Baru (Jika Terjadi Manipulasi)
        if ($isSystemTampered) {
            if (!Cache::has('audit_tamper_mail_sent')) {
                try {
                    $allUserEmails = User::pluck('email')->toArray();
                    if (!empty($allUserEmails)) {
                        // Mengirim email ke semua pengguna menggunakan BCC
                        Mail::send('emails.audit_tampered', [], function ($message) use ($allUserEmails) {
                            $message->to(env('MAIL_FROM_ADDRESS', 'noreply@evoting.com')) 
                                ->bcc($allUserEmails)
                                ->subject('DARURAT TRANSPARANSI: Terdeteksi Manipulasi Audit Log!');
                        });
                    }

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
