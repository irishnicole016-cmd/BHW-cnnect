<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Resident;
use App\Models\Household;
use App\Models\HealthVisit;
use App\Models\Vaccination;
use App\Models\FollowUp;
use App\Models\HomeVisit;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportsExportController extends Controller
{
    public function download(Request $request)
    {
        $validated = $request->validate([
            'reportType' => 'required|in:residents,households,health_visits,vaccinations,follow_ups,home_visits',
            'dateFrom' => 'nullable|date',
            'dateTo' => 'nullable|date|after_or_equal:dateFrom',
        ]);

        $reportType = $validated['reportType'];
        $dateFrom = $validated['dateFrom'] ?? null;
        $dateTo = $validated['dateTo'] ?? null;

        $reports = [
            'residents' => [
                'title' => 'Resident Report',
                'model' => Resident::query(),
                'date' => 'created_at',
            ],
            'households' => [
                'title' => 'Household Report',
                'model' => Household::query(),
                'date' => 'created_at',
            ],
            'health_visits' => [
                'title' => 'Health Visit Report',
                'model' => HealthVisit::query(),
                'date' => 'visit_date',
            ],
            'vaccinations' => [
                'title' => 'Vaccination Report',
                'model' => Vaccination::query()->with('resident'),
                'date' => 'vaccination_date',
            ],
            'follow_ups' => [
                'title' => 'Follow-up Report',
                'model' => FollowUp::query(),
                'date' => 'follow_up_date',
            ],
            'home_visits' => [
                'title' => 'Home Visit Report',
                'model' => HomeVisit::query(),
                'date' => 'visit_date',
            ],
        ];

        $report = $reports[$reportType];
        $query = $report['model'];

        if ($dateFrom) {
            $query->whereDate($report['date'], '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate($report['date'], '<=', $dateTo);
        }

        $records = $query->get();

        // Prepare readable report data.
        $data = $records->map(function ($record) use ($reportType) {

            $attributes = $record->getAttributes();

            // Remove unnecessary database columns.
            unset(
                $attributes['id'],
                $attributes['created_at'],
                $attributes['updated_at']
            );

            // Display resident name instead of resident ID.
            if ($reportType === 'vaccinations') {

                $resident = $record->resident;

                $residentName = $resident
                    ? trim(
                        $resident->first_name . ' ' .
                        ($resident->middle_name ?? '') . ' ' .
                        $resident->last_name . ' ' .
                        ($resident->suffix ?? '')
                    )
                    : 'Unknown Resident';

                unset($attributes['resident_id']);

                $attributes = [
                    'resident' => $residentName,
                ] + $attributes;
            }

            // Clean text values.
            return collect($attributes)
                ->map(function ($value) {

                    if (is_string($value)) {
                        return mb_scrub($value, 'UTF-8');
                    }

                    return $value ?? '—';
                })
                ->toArray();

        })->toArray();

        // Create associative columns.
        // The keys must match the keys inside each data row.
        $columns = [];

        if (!empty($data)) {
            foreach (array_keys($data[0]) as $field) {
                $columns[$field] = Str::headline($field);
            }
        }

        $pdf = Pdf::loadView('filament.pages.reports-pdf', [
            'title' => $report['title'],
            'columns' => $columns,
            'data' => $data,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
        ])->setPaper('a4', 'landscape');

        return $pdf->download(
            'bhw-connect-' . $reportType . '-report.pdf'
        );
    }
}
