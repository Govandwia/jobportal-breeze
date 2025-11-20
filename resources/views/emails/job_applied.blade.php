<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Konfirmasi Lamaran - {{ $job->title }}</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.7; color:#333;">

    <h2 style="margin-bottom: 0;">Halo {{ $user->name }},</h2>
    <p style="margin-top: 5px;">
        Terima kasih telah mengirimkan lamaran untuk posisi 
        <strong>{{ $job->title }}</strong> di 
        <strong>{{ $job->company }}</strong>.
    </p>

    <p>
        Kami ingin mengonfirmasi bahwa berkas dan informasi yang Anda kirimkan 
        <strong>telah berhasil diterima oleh sistem kami</strong>.
    </p>

    <!-- Detail Lamaran -->
    <div style="background-color: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0;">
        <h3 style="margin-top: 0; color: #495057;">Detail Lamaran Anda:</h3>
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #dee2e6; font-weight: bold; width: 30%;">Posisi:</td>
                <td style="padding: 8px 0; border-bottom: 1px solid #dee2e6;">{{ $job->title }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #dee2e6; font-weight: bold;">Perusahaan:</td>
                <td style="padding: 8px 0; border-bottom: 1px solid #dee2e6;">{{ $job->company }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #dee2e6; font-weight: bold;">Lokasi:</td>
                <td style="padding: 8px 0; border-bottom: 1px solid #dee2e6;">{{ $job->location }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #dee2e6; font-weight: bold;">Tanggal Lamar:</td>
                <td style="padding: 8px 0; border-bottom: 1px solid #dee2e6;">{{ now()->format('d M Y, H:i') }}</td>
            </tr>
            @if(isset($application))
            <tr>
                <td style="padding: 8px 0; font-weight: bold;">CV Anda:</td>
                <td style="padding: 8px 0;">
                    <a href="{{ route('applications.download-cv', $application->id) }}" 
                       style="background-color: #007bff; color: white; padding: 8px 16px; text-decoration: none; border-radius: 4px; display: inline-block;">
                        📄 Download CV Anda
                    </a>
                </td>
            </tr>
            @endif
        </table>
    </div>

    <p>
        Saat ini lamaran Anda sedang kami review.  
        Proses penilaian dilakukan oleh tim HR dan mungkin memerlukan waktu beberapa hari.
    </p>

    <p>
        Jika Anda melanjutkan ke tahap berikutnya, kami akan menghubungi Anda melalui email 
        <strong>{{ $user->email }}</strong> atau nomor telepon yang Anda gunakan saat mendaftar.
    </p>

    <hr style="margin: 25px 0; border: none; border-top: 1px solid #ccc;">

    <p style="font-size: 14px;">
        ID Email: <strong>{{ uniqid('APP-') }}</strong><br>
        Tanggal: {{ now()->format('d M Y, H:i') }}
    </p>

    <p style="font-size: 14px; color: #555;">
        Email ini dikirim oleh sistem Job Portal.  
        Jika Anda merasa tidak mengajukan lamaran, abaikan email ini.
    </p>

    <p style="margin-top: 40px;">
        Salam hangat,<br>
        <strong>Tim {{ config('app.name') }}</strong><br>
        <span style="font-size: 14px;">(Email otomatis – mohon tidak dibalas langsung)</span>
    </p>

</body>
</html>
