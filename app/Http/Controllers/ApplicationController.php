<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\User;
use App\Exports\ApplicationsExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Mail;
use App\Mail\JobAppliedMail;
use App\Mail\ApplicationStatusMail;
use App\Notifications\NewApplicationNotification;
use App\Jobs\SendApplicationEmailJob;

class ApplicationController extends Controller
{
    // User melamar
    public function store(Request $request, $jobId)
    {
        $request->validate([
            'cv' => 'required|mimes:pdf|max:2048',
        ]);

        // Simpan file CV
        $cvPath = $request->file('cv')->store('cvs', 'public');

        // Simpan data lamaran
        $application = Application::create([
            'user_id' => auth()->id(),
            'job_id'  => $jobId,
            'cv'      => $cvPath,
            'status'  => 'pending',
        ]);

        // Dispatch job untuk kirim email konfirmasi ke pelamar (queued)
        dispatch(new SendApplicationEmailJob($application->id));

        // Kirim notifikasi ke semua admin (simpan ke database & kirim email)
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new NewApplicationNotification($application));
        }

        return back()->with('success', 'Lamaran berhasil dikirim! Cek email Anda.');
    }

    // Admin melihat daftar pelamar (opsional filter by job)
    public function index(Request $request, $jobId = null)
    {
        $query = Application::with('user', 'job')->orderBy('created_at', 'desc');

        if ($jobId) {
            $query->where('job_id', $jobId);
        }

        $applications = $query->get();

        return view('applications.index', compact('applications'));
    }

    // Admin ubah status pelamar
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|in:pending,accepted,rejected',
        ]);

        $app = Application::findOrFail($id);
        $oldStatus = $app->status;
        $newStatus = $request->status;

        if ($oldStatus === $newStatus) {
            return back()->with('info', 'Status belum berubah.');
        }

        $app->update(['status' => $newStatus]);

        // Kirim email status ke pelamar via queue (menggunakan mailable yang queueable)
        try {
            Mail::to($app->user->email)
                ->queue(new ApplicationStatusMail($newStatus, $app));
        } catch (\Throwable $e) {
            \Log::error('Gagal queue ApplicationStatusMail: ' . $e->getMessage(), [
                'application_id' => $app->id,
                'status' => $newStatus,
            ]);
        }

        // (Opsional) Notify admin(s) tentang perubahan status — contoh:
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            // kamu bisa buat Notification baru khusus status change, tapi untuk sekarang
            // kita kirim NewApplicationNotification juga (atau buat StatusChangedNotification)
            // di sini aku pilih untuk tidak spam notifikasi admin; hapus blok ini jika tidak mau.
        }

        return back()->with('success', 'Status lamaran diperbarui!');
    }

    // Export Excel (semua)
    public function export()
    {
        return Excel::download(new ApplicationsExport, 'applications.xlsx');
    }

    // Export Excel per job
    public function exportJob($jobId)
    {
        return Excel::download(
            new ApplicationsExport($jobId),
            'applications-job-' . $jobId . '.xlsx'
        );
    }
}
