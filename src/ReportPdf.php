<?php
declare(strict_types=1);

namespace Talentia;

require_once __DIR__ . '/Lib/fpdf.php';

final class ReportPdf
{
    /**
     * Generate a PDF for a scouting report and save it under uploads/reports/.
     * Returns the public path (e.g. "/uploads/reports/12.pdf").
     */
    public static function generate(array $report, array $spec): string
    {
        $dir = __DIR__ . '/../public/uploads/reports';
        if (!is_dir($dir)) @mkdir($dir, 0775, true);
        $filename = 'report-' . (int)$report['id'] . '.pdf';
        $absPath  = $dir . '/' . $filename;

        $pdf = new \FPDF('P', 'mm', 'A4');
        $pdf->SetAutoPageBreak(true, 15);
        $pdf->SetMargins(15, 15, 15);
        $pdf->AddPage();

        // Title
        $pdf->SetFont('Helvetica', 'B', 18);
        $pdf->Cell(0, 10, self::s('Talentia Scouting Report'), 0, 1);
        $pdf->SetDrawColor(200, 200, 200);
        $pdf->Line(15, $pdf->GetY(), 195, $pdf->GetY());
        $pdf->Ln(4);

        // Meta block
        $pdf->SetFont('Helvetica', '', 11);
        $pdf->Cell(40, 6, 'Player:', 0, 0);
        $pdf->SetFont('Helvetica', 'B', 11);
        $pdf->Cell(0, 6, self::s((string)($report['player_name'] ?? '')), 0, 1);

        $pdf->SetFont('Helvetica', '', 11);
        $pdf->Cell(40, 6, 'Scout:', 0, 0);
        $pdf->SetFont('Helvetica', 'B', 11);
        $pdf->Cell(0, 6, self::s((string)($report['scout_name'] ?? '')), 0, 1);

        $pdf->SetFont('Helvetica', '', 11);
        $pdf->Cell(40, 6, 'Created:', 0, 0);
        $pdf->SetFont('Helvetica', 'B', 11);
        $pdf->Cell(0, 6, self::s(substr((string)($report['created_at'] ?? ''), 0, 16)), 0, 1);

        $pdf->SetFont('Helvetica', '', 11);
        $pdf->Cell(40, 6, 'Recommendation:', 0, 0);
        $pdf->SetFont('Helvetica', 'B', 11);
        $pdf->Cell(0, 6, self::s(ucwords(str_replace('_', ' ', (string)($report['recommendation'] ?? '')))), 0, 1);

        $pdf->SetFont('Helvetica', '', 11);
        $pdf->Cell(40, 6, 'Potential:', 0, 0);
        $pdf->SetFont('Helvetica', 'B', 11);
        $pdf->Cell(0, 6, self::s(ucfirst((string)($report['potential'] ?? ''))), 0, 1);
        $pdf->Ln(4);

        // Sections
        $payload = $report['payload'] ?? [];
        foreach ($spec as $sectionKey => $def) {
            $sectionData = $payload[$sectionKey] ?? [];
            // Skip empty sections
            $hasAny = false;
            foreach ($sectionData as $v) {
                if ($v !== '' && $v !== null) { $hasAny = true; break; }
            }
            if (!$hasAny && empty($def['rating'])) continue;

            // Section header
            $pdf->SetFillColor(30, 41, 59);
            $pdf->SetTextColor(255, 255, 255);
            $pdf->SetFont('Helvetica', 'B', 12);
            $pdf->Cell(0, 8, ' ' . self::s((string)$def['label']), 0, 1, 'L', true);
            $pdf->SetTextColor(0, 0, 0);
            $pdf->Ln(1);

            foreach ($def['fields'] as $fieldKey => $label) {
                $val = $sectionData[$fieldKey] ?? '';
                if ($val === '' || $val === null) {
                    if (empty($def['rating'])) continue;
                    $val = '0';
                }

                $pdf->SetFont('Helvetica', 'B', 10);
                $pdf->Cell(55, 6, self::s((string)$label), 0, 0);

                if (!empty($def['rating'])) {
                    $score = max(0, min(10, (int)$val));
                    $pdf->SetFont('Helvetica', '', 10);
                    $pdf->Cell(15, 6, $score . '/10', 0, 0);
                    // bar
                    $x = $pdf->GetX(); $y = $pdf->GetY() + 1.5;
                    $pdf->SetDrawColor(220, 220, 220);
                    $pdf->SetFillColor(240, 240, 240);
                    $pdf->Rect($x, $y, 80, 3, 'F');
                    $pdf->SetFillColor(59, 130, 246);
                    $pdf->Rect($x, $y, 80 * ($score / 10), 3, 'F');
                    $pdf->Ln(6);
                } elseif (!empty($def['textarea'])) {
                    $pdf->Ln(6);
                    $pdf->SetFont('Helvetica', '', 10);
                    $pdf->MultiCell(0, 5, self::s((string)$val));
                    $pdf->Ln(1);
                } else {
                    $pdf->SetFont('Helvetica', '', 10);
                    $pdf->MultiCell(0, 6, self::s((string)$val));
                }
            }
            $pdf->Ln(3);
        }

        $pdf->Output('F', $absPath);
        return '/uploads/reports/' . $filename;
    }

    /** FPDF uses Latin-1 by default; strip/convert unsupported chars. */
    private static function s(string $text): string
    {
        $text = (string)preg_replace('/\s+/u', ' ', $text);
        $conv = @iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $text);
        return $conv === false ? utf8_decode($text) : $conv;
    }
}
