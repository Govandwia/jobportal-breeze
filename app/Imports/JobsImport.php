<?php

namespace App\Imports;

use App\Models\JobVacancy;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\Importable;

class JobsImport implements ToModel
{
    use Importable;

    /**
     * Format kolom di file Excel:
     * [0] title
     * [1] description
     * [2] location
     * [3] company
     * [4] salary
     */
    public function model(array $row)
    {
        // Abaikan baris kosong atau baris header
        if (!isset($row[0]) || trim($row[0]) === '' || strtolower($row[0]) === 'title') {
            return null;
        }

        // Hindari duplikasi data berdasarkan title + company + location
        return JobVacancy::firstOrCreate(
            [
                'title'    => $row[0],
                'company'  => $row[3] ?? null,
                'location' => $row[2] ?? null,
            ],
            [
                'description' => $row[1] ?? null,
                'salary'      => isset($row[4]) && is_numeric($row[4]) ? $row[4] : null,
            ]
        );
    }
}
