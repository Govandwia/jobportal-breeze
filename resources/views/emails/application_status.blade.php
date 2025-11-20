<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Status Lamaran - {{ $job->title ?? '' }}</title>
</head>
<body style="font-family: Arial, sans-serif; color:#333; line-height:1.6;">
    <h2>Halo {{ $user->name ?? ($application->user->name ?? 'Pelamar') }},</h2>

    <p>Terima kasih telah melamar untuk posisi <strong>{{ $job->title ?? ($application->job->title ?? '-') }}</strong>.</p>

    @if(strtolower($status) === 'accepted' || strtolower($status) === 'accept' )
        <p>Selamat! Lamaran Anda <strong>DITERIMA</strong>.</p>
        <p>Kami ingin mengundang Anda ke tahap selanjutnya. Tim HR akan menghubungi Anda untuk menjadwalkan wawancara atau proses onboarding.</p>
        <p>Jika ada dokumen tambahan yang perlu Anda siapkan, kami akan beritahukan melalui email ini.</p>
    @elseif(strtolower($status) === 'rejected' || strtolower($status) === 'declined')
        <p>Terima kasih telah meluangkan waktu untuk melamar. Setelah dipertimbangkan, kami informasikan bahwa lamaran Anda <strong>TIDAK LULUS</strong> untuk posisi ini.</p>
        <p>Jangan berkecil hati — Anda masih bisa mencari dan mendaftar di posisi lain yang sesuai.</p>
    @else
        <p>Update status lamaran Anda: <strong>{{ ucfirst($status) }}</strong></p>
    @endif

    <p>Jika Anda memiliki pertanyaan, silakan balas email ini atau hubungi tim HR kami.</p>

    <p>Salam,<br>
    <strong>Tim {{ config('app.name') ?? 'Rekrutmen' }}</strong></p>
</body>
</html>
