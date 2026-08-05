<?php

namespace App\Http\Controllers;

use App\Models\Setting;

/**
 * Shared export helpers for CSV, Excel (.xls), and PDF generation.
 * Used by BookingController, PaymentController, InvoiceController.
 */
trait HandlesExports
{
    protected function exportCsv(string $filename, array $headers, array $rows)
    {
        $callback = function () use ($headers, $rows) {
            $fh = fopen('php://output', 'w');
            fprintf($fh, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM for Excel
            fputcsv($fh, $headers);
            foreach ($rows as $row) {
                fputcsv($fh, $row);
            }
            fclose($fh);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}.csv\"",
        ]);
    }

    protected function exportExcel(string $filename, string $title, array $headers, array $rows)
    {
        $html = view('exports.excel', [
            'title'   => $title,
            'headers' => $headers,
            'rows'    => $rows,
            'company' => $this->getCompanyInfo(),
        ])->render();

        return response($html, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}.xls\"",
        ]);
    }

    protected function exportPdf(string $filename, string $title, array $headers, array $rows)
    {
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('exports.pdf-table', [
            'title'   => $title,
            'headers' => $headers,
            'rows'    => $rows,
            'company' => $this->getCompanyInfo(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download("{$filename}.pdf");
    }

    protected function getCompanyInfo(): array
    {
        return [
            'nama_perusahaan' => Setting::get('company.nama_perusahaan') ?? 'Remobi',
            'nama_legal'      => Setting::get('company.nama_legal') ?? 'PT Remobi Indonesia',
            'alamat'          => Setting::get('company.alamat'),
            'telp'            => Setting::get('company.telp'),
            'email'           => Setting::get('company.email'),
            'npwp'            => Setting::get('company.npwp'),
        ];
    }
}
