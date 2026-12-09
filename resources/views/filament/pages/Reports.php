<?php

namespace App\Filament\Pages;

use App\Models\Resident;
use App\Models\Household;
use App\Models\HealthVisit;
use App\Models\Vaccination;
use App\Models\FollowUp;
use App\Models\HomeVisit;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Pages\Page;

class Reports extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-chart-bar';

    protected static ?string $navigationGroup = 'Reports';

    protected static ?string $navigationLabel = 'Report Center';

    protected static ?string $title = 'Report Center';

    protected static string $view = 'filament.pages.reports';

    public string $reportType = 'residents';

    public ?string $dateFrom = null;

    public ?string $dateTo = null;


    // REPORT TITLE

    public function getReportTitle(): string
    {
        return match ($this->reportType) {
            'households' => 'Household Report',
            'health_visits' => 'Health Visit Report',
            'vaccinations' => 'Vaccination Report',
            'follow_ups' => 'Follow-up Report',
            'home_visits' => 'Home Visit Report',
            default => 'Resident Report',
        };
    }


    // REPORT TABLE COLUMNS

    public function getReportColumns(): array
    {
        return match ($this->reportType) {
            'households' => [
                'household_number' => 'Household No.',
                'household_head' => 'Household Head',
                'address' => 'Address',
                'purok' => 'Purok',
                'barangay' => 'Barangay',
                'residents_count' => 'Total Residents',
            ],

            'health_visits' => [
                'resident' => 'Resident',
                'visit_date' => 'Visit Date',
                'visit_type' => 'Visit Type',
                'reason' => 'Reason',
                'referred' => 'Referred',
            ],

            'vaccinations' => [
                'resident' => 'Resident',
                'vaccine_name' => 'Vaccine',
                'dose' => 'Dose',
                'vaccination_date' => 'Vaccination Date',
                'next_dose_date' => 'Next Dose',
                'status' => 'Status',
            ],

            'follow_ups' => [
                'resident' => 'Resident',
                'follow_up_date' => 'Follow-up Date',
                'purpose' => 'Purpose',
                'status' => 'Status',
                'completed_date' => 'Completed Date',
            ],

            'home_visits' => [
                'resident' => 'Resident',
                'visit_date' => 'Visit Date',
                'visit_time' => 'Visit Time',
                'visit_purpose' => 'Purpose',
                'status' => 'Status',
            ],

            default => [
                'resident' => 'Resident',
                'sex' => 'Sex',
                'birth_date' => 'Birth Date',
                'household' => 'Household No.',
                'contact_number' => 'Contact Number',
            ],
        };
    }


    // GET REPORT DATA

    public function getReportData(): array
    {
        return match ($this->reportType) {
            'households' => $this->getHouseholdReport(),
            'health_visits' => $this->getHealthVisitReport(),
            'vaccinations' => $this->getVaccinationReport(),
            'follow_ups' => $this->getFollowUpReport(),
            'home_visits' => $this->getHomeVisitReport(),
            default => $this->getResidentReport(),
        };
    }


    // RESIDENT REPORT

    private function getResidentReport(): array
    {
        return Resident::with('household')
            ->when($this->dateFrom, fn ($query) =>
                $query->whereDate('created_at', '>=', $this->dateFrom)
            )
            ->when($this->dateTo, fn ($query) =>
                $query->whereDate('created_at', '<=', $this->dateTo)
            )
            ->orderBy('last_name')
            ->get()
            ->map(fn ($record) => [
                'resident' => trim(
                    $record->first_name . ' ' . $record->last_name
                ),
                'sex' => $record->sex,
                'birth_date' => $record->birth_date,
                'household' => $record->household?->household_number ?? 'N/A',
                'contact_number' => $record->contact_number ?? 'N/A',
            ])
            ->toArray();
    }


    // HOUSEHOLD REPORT

    private function getHouseholdReport(): array
    {
        return Household::withCount('residents')
            ->when($this->dateFrom, fn ($query) =>
                $query->whereDate('created_at', '>=', $this->dateFrom)
            )
            ->when($this->dateTo, fn ($query) =>
                $query->whereDate('created_at', '<=', $this->dateTo)
            )
            ->orderBy('household_number')
            ->get()
            ->map(fn ($record) => [
                'household_number' => $record->household_number,
                'household_head' => $record->household_head,
                'address' => $record->address,
                'purok' => $record->purok,
                'barangay' => $record->barangay,
                'residents_count' => $record->residents_count,
            ])
            ->toArray();
    }


    // HEALTH VISIT REPORT

    private function getHealthVisitReport(): array
    {
        return HealthVisit::with('resident')
            ->when($this->dateFrom, fn ($query) =>
                $query->whereDate('visit_date', '>=', $this->dateFrom)
            )
            ->when($this->dateTo, fn ($query) =>
                $query->whereDate('visit_date', '<=', $this->dateTo)
            )
            ->orderByDesc('visit_date')
            ->get()
            ->map(fn ($record) => [
                'resident' => trim(
                    ($record->resident?->first_name ?? '') . ' ' .
                    ($record->resident?->last_name ?? '')
                ),
                'visit_date' => $record->visit_date,
                'visit_type' => $record->visit_type,
                'reason' => $record->reason_for_visit,
                'referred' => $record->referred ? 'Yes' : 'No',
            ])
            ->toArray();
    }


    // VACCINATION REPORT

    private function getVaccinationReport(): array
    {
        return Vaccination::with('resident')
            ->when($this->dateFrom, fn ($query) =>
                $query->whereDate('vaccination_date', '>=', $this->dateFrom)
            )
            ->when($this->dateTo, fn ($query) =>
                $query->whereDate('vaccination_date', '<=', $this->dateTo)
            )
            ->orderByDesc('vaccination_date')
            ->get()
            ->map(fn ($record) => [
                'resident' => trim(
                    ($record->resident?->first_name ?? '') . ' ' .
                    ($record->resident?->last_name ?? '')
                ),
                'vaccine_name' => $record->vaccine_name,
                'dose' => $record->dose,
                'vaccination_date' => $record->vaccination_date,
                'next_dose_date' => $record->next_dose_date,
                'status' => $record->status,
            ])
            ->toArray();
    }


    // FOLLOW-UP REPORT

    private function getFollowUpReport(): array
    {
        return FollowUp::with('resident')
            ->when($this->dateFrom, fn ($query) =>
                $query->whereDate('follow_up_date', '>=', $this->dateFrom)
            )
            ->when($this->dateTo, fn ($query) =>
                $query->whereDate('follow_up_date', '<=', $this->dateTo)
            )
            ->orderByDesc('follow_up_date')
            ->get()
            ->map(fn ($record) => [
                'resident' => trim(
                    ($record->resident?->first_name ?? '') . ' ' .
                    ($record->resident?->last_name ?? '')
                ),
                'follow_up_date' => $record->follow_up_date,
                'purpose' => $record->purpose,
                'status' => $record->status,
                'completed_date' => $record->completed_date,
            ])
            ->toArray();
    }


    // HOME VISIT REPORT

    private function getHomeVisitReport(): array
    {
        return HomeVisit::with('resident')
            ->when($this->dateFrom, fn ($query) =>
                $query->whereDate('visit_date', '>=', $this->dateFrom)
            )
            ->when($this->dateTo, fn ($query) =>
                $query->whereDate('visit_date', '<=', $this->dateTo)
            )
            ->orderByDesc('visit_date')
            ->get()
            ->map(fn ($record) => [
                'resident' => trim(
                    ($record->resident?->first_name ?? '') . ' ' .
                    ($record->resident?->last_name ?? '')
                ),
                'visit_date' => $record->visit_date,
                'visit_time' => $record->visit_time,
                'visit_purpose' => $record->visit_purpose,
                'status' => $record->status,
            ])
            ->toArray();
    }


    // CLEAR DATE FILTERS

    public function clearFilters(): void
    {
        $this->dateFrom = null;
        $this->dateTo = null;
    }


    // EXPORT CSV

    public function exportCsv()
    {
        $columns = $this->getReportColumns();
        $rows = $this->getReportData();

        $filename = 'bhw-connect-' . $this->reportType . '-report.csv';

        return response()->streamDownload(function () use ($columns, $rows) {
            $file = fopen('php://output', 'w');

            fputcsv($file, array_values($columns));

            foreach ($rows as $row) {
                $line = [];

                foreach (array_keys($columns) as $key) {
                    $line[] = $row[$key] ?? '';
                }

                fputcsv($file, $line);
            }

            fclose($file);
        }, $filename);
    }


    // EXPORT PDF

    public function exportPdf()
    {
        $data = $this->getReportData();
        $columns = $this->getReportColumns();

        // Clean report data to prevent invalid UTF-8 errors.
        $cleanText = function ($value) {
            if ($value === null) {
                return '';
            }

            if (is_string($value)) {
                return mb_scrub($value, 'UTF-8');
            }

            return $value;
        };

        foreach ($data as $rowIndex => $row) {
            foreach ($row as $key => $value) {
                $data[$rowIndex][$key] = $cleanText($value);
            }
        }

        foreach ($columns as $key => $heading) {
            $columns[$key] = $cleanText($heading);
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
            'filament.pages.reports-pdf',
            [
                'title' => $cleanText($this->getReportTitle()),
                'reportType' => $this->reportType,
                'dateFrom' => $this->dateFrom,
                'dateTo' => $this->dateTo,
                'columns' => $columns,
                'data' => $data,
            ]
        );

        return $pdf
            ->setPaper('a4', 'landscape')
            ->download('bhw-connect-' . $this->reportType . '-report.pdf');
    }
}
