<?php

namespace App\Services;

use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportExportService
{
    public function __construct(protected ReportService $reportService) {}

    public function exportPdf(User $user, array $filters = [])
    {
        $reportData = $this->reportService->generateReportData($user, $filters);

        $pdf = Pdf::loadView('reports.pdf', compact('reportData'));
        $filename = 'reporte_academico_'.date('Ymd_His').'.pdf';

        return $pdf->download($filename);
    }

    public function exportXlsx(User $user, array $filters = []): StreamedResponse
    {
        $reportData = $this->reportService->generateReportData($user, $filters);

        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Reporte Académico');

        // Header metadata
        $sheet->setCellValue('A1', 'PLATAFORMA AULALETRAS 9 — REPORTE ACADÉMICO OFICIAL');
        $sheet->setCellValue('A2', 'Fecha de generación: '.date('d/m/Y H:i:s'));
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);

        $row = 4;

        if ($reportData['role'] === 'student') {
            $sheet->setCellValue("A{$row}", 'Actividad');
            $sheet->setCellValue("B{$row}", 'Tipo');
            $sheet->setCellValue("C{$row}", 'Nota Obtenida');
            $sheet->setCellValue("D{$row}", 'Nota Máxima');
            $sheet->setCellValue("E{$row}", 'Porcentaje (%)');
            $sheet->setCellValue("F{$row}", 'Estado');

            $sheet->getStyle("A{$row}:F{$row}")->getFont()->setBold(true);
            $row++;

            foreach ($reportData['grades'] as $g) {
                $sheet->setCellValue("A{$row}", $g['activity']);
                $sheet->setCellValue("B{$row}", $g['type']);
                if ($g['score'] !== null) {
                    $sheet->setCellValueExplicit("C{$row}", (float) $g['score'], DataType::TYPE_NUMERIC);
                } else {
                    $sheet->setCellValue("C{$row}", '—');
                }
                $sheet->setCellValueExplicit("D{$row}", (float) $g['max_score'], DataType::TYPE_NUMERIC);
                if ($g['percentage'] !== null) {
                    $sheet->setCellValueExplicit("E{$row}", (float) $g['percentage'], DataType::TYPE_NUMERIC);
                } else {
                    $sheet->setCellValue("E{$row}", '—');
                }
                $sheet->setCellValue("F{$row}", $g['status']);
                $row++;
            }
        } else {
            foreach ($reportData['studentsReport'] as $sr) {
                $sheet->setCellValue("A{$row}", 'Estudiante: '.$sr['student']->name.' ('.$sr['student']->institutional_code.')');
                $sheet->setCellValue("E{$row}", 'Promedio:');
                $sheet->setCellValueExplicit("F{$row}", (float) $sr['average'], DataType::TYPE_NUMERIC);
                $sheet->getStyle("A{$row}:F{$row}")->getFont()->setBold(true);
                $row++;

                $sheet->setCellValue("A{$row}", 'Actividad');
                $sheet->setCellValue("B{$row}", 'Tipo');
                $sheet->setCellValue("C{$row}", 'Nota Obtenida');
                $sheet->setCellValue("D{$row}", 'Nota Máxima');
                $sheet->setCellValue("E{$row}", 'Porcentaje (%)');
                $sheet->setCellValue("F{$row}", 'Estado');
                $row++;

                foreach ($sr['grades'] as $g) {
                    $sheet->setCellValue("A{$row}", $g['activity']);
                    $sheet->setCellValue("B{$row}", $g['type']);
                    if ($g['score'] !== null) {
                        $sheet->setCellValueExplicit("C{$row}", (float) $g['score'], DataType::TYPE_NUMERIC);
                    } else {
                        $sheet->setCellValue("C{$row}", '—');
                    }
                    $sheet->setCellValueExplicit("D{$row}", (float) $g['max_score'], DataType::TYPE_NUMERIC);
                    if ($g['percentage'] !== null) {
                        $sheet->setCellValueExplicit("E{$row}", (float) $g['percentage'], DataType::TYPE_NUMERIC);
                    } else {
                        $sheet->setCellValue("E{$row}", '—');
                    }
                    $sheet->setCellValue("F{$row}", $g['status']);
                    $row++;
                }
                $row++; // Blank line between students
            }
        }

        $filename = 'reporte_academico_'.date('Ymd_His').'.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
