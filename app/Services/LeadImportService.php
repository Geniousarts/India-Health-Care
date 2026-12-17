<?php

namespace App\Services;

use App\Imports\LeadImport;
use Illuminate\Http\UploadedFile;
use Maatwebsite\Excel\Facades\Excel;

class LeadImportService
{
    /**
     * @return array{total:int,success:int,failed:int,failures:array<int, array<string, mixed>>}
     */
    public function import(UploadedFile $file): array
    {
        $import = new LeadImport;

        Excel::import($import, $file);

        $failures = collect($import->failures())->map(function ($failure): array {
            return [
                'row' => $failure->row(),
                'attribute' => $failure->attribute(),
                'errors' => $failure->errors(),
                'values' => $failure->values(),
            ];
        })->values()->all();

        $total = $import->successCount + count($failures);

        return [
            'total' => $total,
            'success' => $import->successCount,
            'failed' => count($failures),
            'failures' => $failures,
        ];
    }
}
