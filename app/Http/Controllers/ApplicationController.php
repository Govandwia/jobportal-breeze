<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\User;
use App\Exports\ApplicationsExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Mail;
use App\Mail\JobAppliedMail;
use App\Notifications\NewApplicationNotification;
use App\Jobs\SendApplicationEmailJob;
use App\Jobs\SendStatusEmailJob;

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
        ]);
        
        // Load relasi untuk email
        $application->load('job', 'user');

        // Kirim email ke user via queue (job) dengan application ID
        dispatch(new SendApplicationEmailJob(
            $application->job,
            auth()->user(),
            $application->id
        ));

        // Kirim notifikasi ke admin
        $admin = User::where('role', 'admin')->first();
        if ($admin) {
            $admin->notify(new NewApplicationNotification($application));
        }

        return back()->with('success', 'Lamaran berhasil dikirim! Cek email Anda.');
    }

    // Admin melihat daftar pelamar
    public function index(Request $request, $jobId)
    {
        $applications = Application::with('user', 'job')->get();
        return view('applications.index', compact('applications'));
    }

    // Admin ubah status pelamar
    public function update(Request $request, $id)
    {
        $app = Application::findOrFail($id);
        $oldStatus = $app->status;
        $app->update(['status' => $request->status]);

        // Kirim email notifikasi status jika status berubah
        if ($oldStatus !== $request->status && in_array($request->status, ['Accepted', 'Rejected'])) {
            dispatch(new \App\Jobs\SendStatusEmailJob($app, $request->status));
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

    // Download CV method
    public function downloadCV($applicationId)
    {
        $application = Application::findOrFail($applicationId);
        
        // Check if user is admin or owner of application
        if (!auth()->user()->isAdmin() && $application->user_id !== auth()->id()) {
            abort(403, 'Unauthorized to download this CV');
        }
        
        $filePath = storage_path('app/public/' . $application->cv);
        
        if (!file_exists($filePath)) {
            abort(404, 'File CV tidak ditemukan');
        }
        
        $originalName = 'CV_' . $application->user->name . '_' . $application->job->title . '.pdf';
        
        return response()->download($filePath, $originalName);
    }
}
