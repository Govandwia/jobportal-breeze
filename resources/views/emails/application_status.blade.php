<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Update Status Lamaran - {{ $application->job->title }}</title>
    <style>
        .status-accepted { color: #22c55e; background-color: #f0fdf4; }
        .status-rejected { color: #ef4444; background-color: #fef2f2; }
        .status-badge { padding: 8px 16px; border-radius: 20px; font-weight: bold; display: inline-block; }
    </style>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.7; color:#333; max-width: 600px; margin: 0 auto;">

    <div style="background-color: #f8f9fa; padding: 30px; border-radius: 10px; margin: 20px 0;">
        @if($status === 'Accepted')
            <div style="text-align: center; margin-bottom: 20px;">
                <div style="background-color: #22c55e; color: white; padding: 15px; border-radius: 50%; display: inline-block; width: 60px; height: 60px; line-height: 30px; font-size: 24px;">
                    ✓
                </div>
            </div>
            <h2 style="text-align: center; color: #22c55e; margin-bottom: 10px;">Selamat, {{ $application->user->name }}! 🎉</h2>
            <p style="text-align: center; font-size: 18px; color: #16a34a; margin-bottom: 30px;">
                <strong>Lamaran Anda telah DITERIMA!</strong>
            </p>
        @else
            <div style="text-align: center; margin-bottom: 20px;">
                <div style="background-color: #ef4444; color: white; padding: 15px; border-radius: 50%; display: inline-block; width: 60px; height: 60px; line-height: 30px; font-size: 24px;">
                    ✕
                </div>
            </div>
            <h2 style="text-align: center; color: #ef4444; margin-bottom: 10px;">Pemberitahuan Status Lamaran</h2>
            <p style="text-align: center; font-size: 18px; color: #dc2626; margin-bottom: 30px;">
                <strong>Mohon maaf, lamaran Anda belum dapat kami terima saat ini.</strong>
            </p>
        @endif
    </div>

    <!-- Detail Lamaran -->
    <div style="background-color: #ffffff; padding: 25px; border: 1px solid #e5e7eb; border-radius: 8px; margin: 20px 0;">
        <h3 style="margin-top: 0; color: #374151; border-bottom: 2px solid #f3f4f6; padding-bottom: 10px;">Detail Lamaran:</h3>
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="padding: 12px 0; border-bottom: 1px solid #f3f4f6; font-weight: bold; width: 35%; color: #6b7280;">Posisi:</td>
                <td style="padding: 12px 0; border-bottom: 1px solid #f3f4f6; color: #111827;">{{ $application->job->title }}</td>
            </tr>
            <tr>
                <td style="padding: 12px 0; border-bottom: 1px solid #f3f4f6; font-weight: bold; color: #6b7280;">Perusahaan:</td>
                <td style="padding: 12px 0; border-bottom: 1px solid #f3f4f6; color: #111827;">{{ $application->job->company }}</td>
            </tr>
            <tr>
                <td style="padding: 12px 0; border-bottom: 1px solid #f3f4f6; font-weight: bold; color: #6b7280;">Lokasi:</td>
                <td style="padding: 12px 0; border-bottom: 1px solid #f3f4f6; color: #111827;">{{ $application->job->location }}</td>
            </tr>
            <tr>
                <td style="padding: 12px 0; border-bottom: 1px solid #f3f4f6; font-weight: bold; color: #6b7280;">Tanggal Lamar:</td>
                <td style="padding: 12px 0; border-bottom: 1px solid #f3f4f6; color: #111827;">{{ $application->created_at->format('d M Y, H:i') }}</td>
            </tr>
            <tr>
                <td style="padding: 12px 0; font-weight: bold; color: #6b7280;">Status:</td>
                <td style="padding: 12px 0;">
                    <span class="status-badge {{ $status === 'Accepted' ? 'status-accepted' : 'status-rejected' }}">
                        {{ $status === 'Accepted' ? 'DITERIMA' : 'DITOLAK' }}
                    </span>
                </td>
            </tr>
        </table>
    </div>

    @if($status === 'Accepted')
        <!-- Pesan untuk yang diterima -->
        <div style="background-color: #ecfdf5; border-left: 4px solid #22c55e; padding: 20px; margin: 20px 0;">
            <h4 style="color: #16a34a; margin-top: 0;">Langkah Selanjutnya:</h4>
            <ul style="color: #166534; margin: 10px 0; padding-left: 20px;">
                <li>Tim HR akan menghubungi Anda dalam 2-3 hari kerja untuk proses selanjutnya</li>
                <li>Pastikan nomor telepon dan email Anda dapat dihubungi</li>
                <li>Siapkan dokumen-dokumen yang mungkin diperlukan untuk proses onboarding</li>
            </ul>
            <p style="color: #16a34a; margin-bottom: 0;">
                <strong>Selamat bergabung dengan tim {{ $application->job->company }}!</strong>
            </p>
        </div>
    @else
        <!-- Pesan untuk yang ditolak -->
        <div style="background-color: #fef2f2; border-left: 4px solid #ef4444; padding: 20px; margin: 20px 0;">
            <h4 style="color: #dc2626; margin-top: 0;">Catatan:</h4>
            <p style="color: #991b1b; margin: 10px 0;">
                Terima kasih atas minat Anda untuk bergabung dengan {{ $application->job->company }}. 
                Meskipun lamaran Anda kali ini belum dapat kami terima, kami sangat menghargai waktu dan usaha yang Anda berikan.
            </p>
            <p style="color: #991b1b; margin: 10px 0;">
                Kami menyarankan Anda untuk terus mengikuti perkembangan lowongan kerja di perusahaan kami, 
                karena mungkin ada kesempatan lain yang lebih sesuai dengan profil Anda di masa mendatang.
            </p>
            <p style="color: #dc2626; margin-bottom: 0;">
                <strong>Jangan menyerah dan terus berjuang untuk mencapai karir impian Anda!</strong>
            </p>
        </div>
    @endif

    <hr style="margin: 30px 0; border: none; border-top: 1px solid #e5e7eb;">

    <div style="text-align: center; padding: 20px 0;">
        @if($status === 'Accepted')
            <p style="color: #16a34a; font-size: 16px; margin: 0;">
                Selamat datang di {{ $application->job->company }}! 🎊
            </p>
        @else
            <p style="color: #6b7280; font-size: 16px; margin: 0;">
                Semoga sukses dalam pencarian kerja Anda! 💪
            </p>
        @endif
    </div>

    <div style="font-size: 14px; color: #6b7280; text-align: center; padding: 20px 0; border-top: 1px solid #f3f4f6;">
        <p style="margin: 5px 0;">
            ID Email: <strong>{{ 'STATUS-' . $application->id . '-' . time() }}</strong><br>
            Tanggal: {{ now()->format('d M Y, H:i') }}
        </p>
        <p style="margin: 15px 0 5px 0;">
            Email ini dikirim otomatis oleh sistem Job Portal.<br>
            <span style="font-size: 12px;">Mohon tidak membalas email ini secara langsung.</span>
        </p>
        <p style="margin: 15px 0 0 0;">
            Salam hormat,<br>
            <strong>Tim {{ config('app.name') }}</strong><br>
            <span style="font-size: 12px; color: #9ca3af;">Sistem Manajemen Rekrutmen</span>
        </p>
    </div>

</body>
</html>