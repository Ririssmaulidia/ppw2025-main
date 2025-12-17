<?php

namespace App\Exports;

use App\Models\Application;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ApplicationsExport implements FromCollection, WithMapping, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $query = Application::with(['user', 'job']);
        
        if ($this->jobId) {
            $query->where('job_id', $this->jobId);
        }

        return $query->get()->map(function($app) {
            return [
                'Pelamar' => $app->user->name,
                'Lowongan' => $app->job->title,
                'Perusahaan' => $app->job->company,
                'Tanggal' => $app->created_at->format('Y-m-d'),
                'Status' => $app->status,
            ];
        });
    }    

    /**
     * Define header columns for the exported file.
     */
    public function headings(): array
    {
        return [
            'ID',
            'Nama Pelamar',
            'Email Pelamar',
            'Judul Lowongan',
            'Perusahaan',
            'Status',
            'Tanggal Dibuat',
        ];
    }
}
