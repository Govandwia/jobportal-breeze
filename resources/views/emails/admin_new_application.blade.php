<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Lamaran Baru Masuk - {{ $application->job->title ?? '' }}</title>
</head>
<body style="font-family: Arial, sans-serif; color:#333;">
    <h2>Halo {{ $adminName ?? 'Admin' }},</h2>

    <p>Ada lamaran baru untuk posisi: <strong>{{ $application->job->title ?? '-' }}</strong></p>
    <p>Pelamar: <strong>{{ $application->user->name ?? '-' }}</strong></p>

    @if(!empty($application->cv) && file_exists(storage_path('app/public/' . $application->cv)))
        <p>Unduh CV: <a href="{{ asset('storage/' . $application->cv) }}" target="_blank">Klik di sini</a></p>
    @else
        <p>CV tidak tersedia.</p>
    @endif

    <p>Silakan tinjau lamaran di panel admin.</p>

    <p>Salam,<br>{{ config('app.name') ?? 'Aplikasi' }}</p>
</body>
</html>
