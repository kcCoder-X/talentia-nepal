<?php
declare(strict_types=1);

namespace Talentia\Controllers;

use Talentia\Auth;
use Talentia\Csrf;
use Talentia\Models\Report;
use Talentia\Models\User;
use Talentia\Models\Video;

final class ReportController
{
    /** Section/field definitions used by the form and the rendered report. */
    public static function spec(): array
    {
        return [
            'info' => [
                'label' => 'Player Information',
                'fields' => ['name'=>'Name','age'=>'Age','position'=>'Position','height'=>'Height (cm)','weight'=>'Weight (kg)','foot'=>'Dominant Foot','club'=>'Current Club'],
            ],
            'physical' => [
                'label' => 'Physical (out of 10)',
                'fields' => ['speed'=>'Speed','acceleration'=>'Acceleration','stamina'=>'Stamina','strength'=>'Strength','agility'=>'Agility'],
                'rating' => true,
            ],
            'technical' => [
                'label' => 'Technical (out of 10)',
                'fields' => ['passing'=>'Passing','ball_control'=>'Ball Control','dribbling'=>'Dribbling','shooting'=>'Shooting','crossing'=>'Crossing','first_touch'=>'First Touch'],
                'rating' => true,
            ],
            'tactical' => [
                'label' => 'Tactical (out of 10)',
                'fields' => ['positioning'=>'Positioning','decision_making'=>'Decision Making','vision'=>'Vision','game_intel'=>'Game Intelligence','defensive_awareness'=>'Defensive Awareness'],
                'rating' => true,
            ],
            'mental' => [
                'label' => 'Mental (out of 10)',
                'fields' => ['leadership'=>'Leadership','discipline'=>'Discipline','confidence'=>'Confidence','work_rate'=>'Work Rate','composure'=>'Composure'],
                'rating' => true,
            ],
            'stats' => [
                'label' => 'Statistical Analysis',
                'fields' => ['matches'=>'Matches Played','goals'=>'Goals','assists'=>'Assists','pass_accuracy'=>'Pass Accuracy (%)','tackles_won'=>'Tackles Won','interceptions'=>'Interceptions','other_metrics'=>'Other Metrics'],
            ],
            'narrative' => [
                'label' => 'Narrative',
                'fields' => ['strengths'=>'Strengths','improvements'=>'Areas for Improvement','playing_style'=>'Playing Style','potential_reason'=>'Reasoning for Potential','executive_summary'=>'Executive Summary'],
                'textarea' => true,
            ],
        ];
    }

    public function newForm(string $id): void
    {
        Auth::requireLogin();
        if (!Auth::isScout()) { http_response_code(403); exit('Only scouts can write reports.'); }
        $videoId = (int)$id;
        $video = Video::find($videoId);
        if (!$video) { http_response_code(404); view('errors/404', ['title'=>'Not found']); return; }
        $player = User::findById((int)$video['user_id']);
        view('reports/new', [
            'title' => 'New scouting report',
            'video' => $video,
            'player' => $player,
            'spec' => self::spec(),
        ]);
    }

    public function create(string $id): void
    {
        Auth::requireLogin();
        if (!Auth::isScout()) { http_response_code(403); exit; }
        Csrf::verify();
        $videoId = (int)$id;
        $video = Video::find($videoId);
        if (!$video) { http_response_code(404); exit; }

        $payload = [];
        foreach (self::spec() as $section => $def) {
            $payload[$section] = [];
            foreach (array_keys($def['fields']) as $field) {
                $val = $_POST[$section][$field] ?? '';
                if (!empty($def['rating'])) {
                    $val = max(0, min(10, (int)$val));
                } else {
                    $val = mb_substr(trim((string)$val), 0, 4000);
                }
                $payload[$section][$field] = $val;
            }
        }

        $rec = (string)($_POST['recommendation'] ?? 'monitor');
        $pot = (string)($_POST['potential'] ?? 'medium');
        $allowedRec = ['not_suitable','monitor','under_review','trial_recommended','immediate_recruitment'];
        $allowedPot = ['low','medium','high','elite'];
        if (!in_array($rec, $allowedRec, true)) $rec = 'monitor';
        if (!in_array($pot, $allowedPot, true)) $pot = 'medium';

        $rid = Report::create((int)Auth::id(), (int)$video['user_id'], $videoId, $payload, $rec, $pot);

        // Render and persist the PDF version of the report.
        try {
            $full = Report::find($rid);
            if ($full) {
                $pdfPath = \Talentia\ReportPdf::generate($full, self::spec());
                Report::setPdfPath($rid, $pdfPath);
            }
        } catch (\Throwable $e) {
            error_log('Report PDF generation failed: ' . $e->getMessage());
        }

        flash('success', 'Scouting report generated and saved as PDF.');
        redirect('/reports/' . $rid);
    }

    public function index(): void
    {
        Auth::requireLogin();
        if (!Auth::isScout()) { http_response_code(403); exit; }
        view('reports/index', [
            'title' => 'My reports',
            'reports' => Report::listForScout((int)Auth::id()),
        ]);
    }

    public function show(string $id): void
    {
        Auth::requireLogin();
        $report = Report::find((int)$id);
        if (!$report) { http_response_code(404); view('errors/404', ['title'=>'Not found']); return; }
        $isOwner = (int)$report['scout_id'] === (int)Auth::id();
        $isPlayer = (int)$report['player_id'] === (int)Auth::id();
        if (!$isOwner && !$isPlayer && !Auth::isAdmin()) { http_response_code(403); exit('Forbidden'); }
        if ($isOwner && empty($report['reviewed_at'])) Report::markReviewed((int)$report['id'], (int)Auth::id());

        // Auto-heal: regenerate the PDF if missing on disk (e.g. older reports saved outside public/).
        $rel = ltrim((string)($report['pdf_path'] ?? ''), '/');
        $abs = $rel ? dirname(__DIR__, 2) . '/public/' . $rel : '';
        if (!$rel || !is_file($abs)) {
            try {
                $pdfPath = \Talentia\ReportPdf::generate($report, self::spec());
                Report::setPdfPath((int)$report['id'], $pdfPath);
                $report['pdf_path'] = $pdfPath;
            } catch (\Throwable $e) {
                error_log('Report PDF auto-heal failed: ' . $e->getMessage());
            }
        }

        view('reports/show', [
            'title' => 'Scouting report — ' . $report['player_name'],
            'report' => $report,
            'spec' => self::spec(),
        ]);
    }

    public function delete(string $id): void
    {
        Auth::requireLogin();
        Csrf::verify();
        $report = Report::find((int)$id);
        if (!$report) { http_response_code(404); exit; }
        $isOwner = (int)$report['scout_id'] === (int)Auth::id();
        if (!$isOwner && !Auth::isAdmin()) { http_response_code(403); exit('Forbidden'); }

        if (!empty($report['pdf_path'])) {
            $rel = ltrim((string)$report['pdf_path'], '/');
            $abs = dirname(__DIR__, 2) . '/public/' . $rel;
            if (is_file($abs)) @unlink($abs);
            $abs2 = dirname(__DIR__, 2) . '/' . $rel;
            if (is_file($abs2)) @unlink($abs2);
        }
        Report::delete((int)$report['id']);
        flash('success', 'Report deleted.');
        redirect(Auth::isAdmin() && !$isOwner ? '/admin' : '/reports');
    }
}
