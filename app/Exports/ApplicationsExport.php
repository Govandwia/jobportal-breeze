<?php

namespace App\Exports;

use App\Models\Application;
use Maatwebsite\Excel\Concerns\FromCollection;

class ApplicationsExport implements FromCollection
{
    protected $jobId;

    public function __construct($jobId = null)
    {
        $this->jobId = $jobId;
    }

    public function collection()
    {
        if ($this->jobId) {
            return Application::where('job_id', $this->jobId)->get();
        }
        return Application::all();
    }
}
