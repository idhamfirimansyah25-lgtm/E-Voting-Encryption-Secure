<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Token Otorisasi E-Voting Anda</title>
</head>
<body style="font-family: 'Segoe UI', Helvetica, Arial, sans-serif; background-color: #f8fafc; padding: 20px; margin: 0; -webkit-font-smoothing: antialiased;">
    
    <div style="max-width: 576px; margin: 40px auto; background-color: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
        
        <div style="background-color: #0f172a; padding: 24px; text-align: center;">
            <h2 style="color: #ffffff; margin: 0; font-weight: 700; letter-spacing: 0.05em; font-size: 16px;">⚡ E-VOTING PLATFORM</h2>
        </div>
        
        <div style="padding: 32px; color: #334155; line-height: 1.6;">
            <p style="margin-top: 0; font-size: 18px; font-weight: 700; color: #0f172a; letter-spacing: -0.02em;">
                Halo, {{ $user->name }}.
            </p>
            <p style="font-size: 15px; color: #475569;">
                Hak suara Anda telah siap digunakan. Berikut adalah token otentikasi unik yang diterbitkan oleh sistem untuk memberikan hak suara Anda secara sah dalam pemilihan elektronik:
            </p>
            
            <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; padding: 20px; margin: 24px 0; border-radius: 8px; text-align: center;">
                <span style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; font-weight: 700; display: block; margin-bottom: 6px;">
                    Kunci Akses Pemilih (Token)
                </span>
                <h2 style="font-family: 'Courier New', Courier, monospace; font-size: 28px; color: #0f172a; margin: 0; font-weight: 700; letter-spacing: 0.08em;">
                    {{ $token }}
                </h2>
            </div>

            <div style="background-color: #fff7ed; border-left: 4px solid #ea580c; padding: 16px; margin: 24px 0; border-radius: 4px;">
                <strong style="color: #9a3412; display: block; margin-bottom: 4px; font-size: 14px;">
                    ⚠️ Pemberitahuan Keamanan:
                </strong>
                <span style="font-size: 14px; color: #7c2d12;">
                    Jangan bagikan kode token ini kepada siapa pun, termasuk panitia penyelenggara. Token ini bersifat rahasia dan hanya dapat digunakan satu kali.
                </span>
            </div>

            <p style="margin-bottom: 0; font-size: 14px; color: #64748b;">
                Terima kasih atas partisipasi aktif Anda dalam menjaga integritas demokrasi digital ini.
            </p>
        </div>
        
        <div style="background-color: #f8fafc; padding: 20px; text-align: center; border-top: 1px solid #e2e8f0; font-size: 12px; color: #64748b; line-height: 1.5;">
            Email ini dikirimkan secara otomatis oleh Sistem Manajemen Token E-Voting.<br>
            &copy; {{ date('Y') }} Panitia Pemilihan Elektronik. Hak Cipta Dilindungi.
        </div>
        
    </div>

</body>
</html>