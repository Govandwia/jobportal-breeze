<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Konfirmasi Lamaran - {{ $job->title ?? '' }}</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.7; color:#333;">

    <h2 style="margin-bottom: 0;">Halo {{ $user->name ?? 'Pelamar' }},</h2>
    <p style="margin-top: 5px;">
        Terima kasih telah mengirimkan lamaran untuk posisi 
        <strong>{{ $job->title ?? '-' }}</strong> di 
        <strong>{{ $job->company ?? '-' }}</strong>.
    </p>

    <p>
        Kami ingin mengonfirmasi bahwa berkas dan informasi yang Anda kirimkan 
        <strong>telah berhasil diterima oleh sistem kami</strong>.
    </p>

    <p>
        Saat ini lamaran Anda sedang kami review. Proses penilaian dilakukan oleh tim HR dan mungkin memerlukan waktu beberapa hari.
    </p>

    <p style="font-size: 14px; color: #555;">
        Kami akan menghubungi Anda melalui email <strong>{{ $user->email ?? '-' }}</strong> jika ada perkembangan lebih lanjut.
    </p>

    <hr style="margin: 25px 0; border: none; border-top: 1px solid #ccc;">

    <p style="font-size: 14px;">
        ID Email: <strong>{{ uniqid('APP-') }}</strong><br>
        Tanggal: {{ now()->format('d M Y, H:i') }}
    </p>

    <p style="font-size: 14px; color: #555;">
        Email ini dikirim oleh sistem {{ config('app.name') ?? 'Aplikasi' }}.  
        Jika Anda merasa tidak mengajukan lamaran, abaikan email ini.
    </p>

    <p style="margin-top: 40px;">
        Salam hangat,<br>
        <strong>Tim {{ config('app.name') ?? 'Tim Rekrutmen' }}</strong><br>
        <span style="font-size: 14px;">(Email otomatis – mohon tidak dibalas langsung)</span>
    </p>

</body>
</html>
