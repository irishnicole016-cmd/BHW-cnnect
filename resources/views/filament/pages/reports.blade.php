
<x-filament::page>

    <div class="bhw-report-page">

        {{-- PAGE DESCRIPTION --}}
        <div class="bhw-page-intro">
            <p>
                Generate, review, and export barangay health records.
            </p>
        </div>

        {{-- REPORT FILTER CARD --}}
        <div class="bhw-card bhw-filter-card">

            <h3 class="bhw-section-title">
                Select Report
            </h3>

            {{-- FILTER INPUTS --}}
            <div class="bhw-filter-grid">

                {{-- REPORT TYPE --}}
                <div class="bhw-field">
                    <label for="reportType">Report Type</label>

                    <select
                        id="reportType"
                        wire:model.live="reportType"
                    >
                        <option value="residents">Resident Report</option>
                        <option value="households">Household Report</option>
                        <option value="health_visits">Health Visit Report</option>
                        <option value="vaccinations">Vaccination Report</option>
                        <option value="follow_ups">Follow-up Report</option>
                        <option value="home_visits">Home Visit Report</option>
                    </select>
                </div>

                {{-- DATE FROM --}}
                <div class="bhw-field">
                    <label for="dateFrom">Date From</label>

                    <input
                        type="date"
                        id="dateFrom"
                        wire:model.live="dateFrom"
                    >
                </div>

                {{-- DATE TO --}}
                <div class="bhw-field">
                    <label for="dateTo">Date To</label>

                    <input
                        type="date"
                        id="dateTo"
                        wire:model.live="dateTo"
                    >
                </div>

            </div>

            {{-- ACTION BUTTONS --}}
            <div class="bhw-actions">

                <x-filament::button
                    color="gray"
                    icon="heroicon-o-arrow-path"
                    wire:click="clearFilters"
                >
                    Clear Filters
                </x-filament::button>

                <x-filament::button
                    color="warning"
                    icon="heroicon-o-arrow-down-tray"
                    wire:click="exportCsv"
                >
                    Export CSV
                </x-filament::button>

                <a
                    href="{{ route('reports.export-pdf', [
                        'reportType' => $this->reportType,
                        'dateFrom' => $this->dateFrom,
                        'dateTo' => $this->dateTo,
                    ]) }}"
                    class="bhw-export-pdf"
                >
                    <x-heroicon-o-document-arrow-down class="w-5 h-5" />
                    Export PDF
                </a>

            </div>

        </div>

        {{-- REPORT RESULTS CARD --}}
        <div class="bhw-card bhw-results-card">

            {{-- REPORT HEADER --}}
            <div class="bhw-results-header">

                <div>
                    <h3>
                        {{ $this->getReportTitle() }}
                    </h3>

                    <p>
                        Records found:
                        <strong>
                            {{ number_format(count($this->getReportData())) }}
                        </strong>
                    </p>
                </div>

                <span class="bhw-brand">
                    BHW Connect
                </span>

            </div>

            {{-- REPORT TABLE --}}
            <div class="bhw-table-wrapper">

                <table class="bhw-table">

                    {{-- TABLE HEAD --}}
                    <thead>
                        <tr>
                            @foreach ($this->getReportColumns() as $heading)
                                <th>
                                    {{ $heading }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>

                    {{-- TABLE BODY --}}
                    <tbody>

                        @forelse ($this->getReportData() as $row)

                            <tr>
                                @foreach ($this->getReportColumns() as $key => $heading)
                                    <td>
                                        {{ $row[$key] ?? '—' }}
                                    </td>
                                @endforeach
                            </tr>

                        @empty

                            <tr>
                                <td
                                    colspan="{{ max(1, count($this->getReportColumns())) }}"
                                    class="bhw-empty-state"
                                >
                                    <div class="bhw-empty-content">

                                        <x-heroicon-o-document-magnifying-glass />

                                        <h4>No Records Found</h4>

                                        <p>
                                            There are no records available
                                            for the selected report and date range.
                                        </p>

                                    </div>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        {{-- CONFIDENTIALITY NOTICE --}}
        <div class="bhw-notice">

            <div class="bhw-notice-icon">
                <x-heroicon-o-shield-check />
            </div>

            <div>
                <h4>
                    Confidentiality Notice
                </h4>

                <p>
                    These reports may contain personal and health-related
                    information. Only authorized personnel should access,
                    print, or export them. Please ensure that all records
                    are handled securely and responsibly.
                </p>
            </div>

        </div>

    </div>

    {{-- CUSTOM PAGE STYLING --}}
    <style>

        /* =====================================
           MAIN PAGE
        ===================================== */

        .bhw-report-page {
            width: 100%;
            max-width: 100%;
            display: flex;
            flex-direction: column;
            gap: 22px;
            padding-top: 8px;
        }

        .bhw-page-intro {
            margin-bottom: 4px;
        }

        .bhw-page-intro p {
            font-size: 15px;
            color: #829087;
            margin: 0;
        }

        /* =====================================
           CARDS
        ===================================== */

        .bhw-card {
            width: 100%;
            border: 1px solid #D5E5D9;
            border-radius: 14px;
            overflow: hidden;
            background: #FFFFFF;
            color: #263B30;
            box-shadow: 0 4px 12px rgba(30, 70, 45, 0.06);
        }

        .bhw-filter-card {
            padding: 24px !important;
        }

        .bhw-section-title {
            font-size: 19px;
            font-weight: 700;
            margin: 0 0 20px 0 !important;
            color: #205D47;
        }

        /* =====================================
           FILTER INPUTS
        ===================================== */

        .bhw-filter-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
            width: 100%;
        }

        .bhw-field {
            display: flex;
            flex-direction: column;
            gap: 9px;
            min-width: 0;
        }

        .bhw-field label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #315B46;
        }

        .bhw-field input,
        .bhw-field select {
            display: block;
            width: 100%;
            min-width: 0;
            height: 48px;
            padding: 0 14px;
            border: 1px solid #D5E2D9;
            border-radius: 9px;
            background-color: #FFFFFF;
            color: #263B30;
            font-size: 14px;
            outline: none;
            box-shadow: none;
        }

        .bhw-field input:focus,
        .bhw-field select:focus {
            border-color: #27845F;
            outline: 2px solid rgba(39, 132, 95, 0.12);
        }

        /* =====================================
           ACTION BUTTONS
        ===================================== */

        .bhw-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-top: 22px;
            padding-top: 0;
        }

        .bhw-export-pdf {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 8px;
            background: linear-gradient(135deg, #27845F, #176344);
            color: #FFFFFF;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .bhw-export-pdf:hover {
            background: linear-gradient(135deg, #176344, #104D35);
            color: #FFFFFF;
        }

        /* =====================================
           REPORT RESULTS
        ===================================== */

        .bhw-results-card {
            padding: 0;
        }

        .bhw-results-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding: 20px 24px;
            border-bottom: 1px solid #E3EBE4;
            min-height: 88px;
            background: #FFFFFF;
        }

        .bhw-results-header h3 {
            margin: 0;
            color: #205D47;
            font-size: 19px;
            font-weight: 700;
        }

        .bhw-results-header p {
            margin: 7px 0 0;
            color: #829087;
            font-size: 14px;
        }

        .bhw-results-header p strong {
            color: #263B30;
        }

        .bhw-brand {
            color: #27845F;
            font-size: 13px;
            font-weight: 600;
        }

        /* =====================================
           TABLE
        ===================================== */

        .bhw-table-wrapper {
            width: 100%;
            overflow-x: auto;
            background: #FFFFFF;
        }

        .bhw-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 14px;
        }

        .bhw-table thead {
            background: #EFF6F0;
        }

        .bhw-table thead th {
            padding: 16px 20px;
            color: #315B46;
            font-weight: 700;
            white-space: nowrap;
            border-bottom: 1px solid #DCE8DF;
        }

        .bhw-table tbody tr {
            background: #FFFFFF;
            color: #263B30;
            border-bottom: 1px solid #E5ECE6;
            transition: background-color 0.2s ease;
        }

        .bhw-table tbody tr:nth-child(even) {
            background: #F9FBF9;
        }

        .bhw-table tbody tr:hover {
            background: #EFF6F0;
        }

        .bhw-table tbody td {
            padding: 18px 20px;
            color: #42574A;
            white-space: nowrap;
        }

        /* =====================================
           EMPTY STATE
        ===================================== */

        .bhw-empty-state {
            padding: 45px 20px !important;
            text-align: center;
        }

        .bhw-empty-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            white-space: normal;
        }

        .bhw-empty-content svg {
            width: 40px;
            height: 40px;
            color: #829087;
        }

        .bhw-empty-content h4 {
            font-size: 16px;
            font-weight: 700;
            color: #315B46;
        }

        .bhw-empty-content p {
            font-size: 13px;
            color: #829087;
        }

        /* =====================================
           CONFIDENTIALITY NOTICE
        ===================================== */

        .bhw-notice {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 20px;
            border: 1px solid #D5E5D9;
            border-radius: 12px;
            background: #EFF6F0;
        }

        .bhw-notice-icon svg {
            width: 25px;
            height: 25px;
            color: #27845F;
        }

        .bhw-notice h4 {
            margin: 0 0 6px;
            color: #205D47;
            font-size: 15px;
            font-weight: 700;
        }

        .bhw-notice p {
            margin: 0;
            color: #52665A;
            font-size: 13px;
            line-height: 1.7;
        }

        /* =====================================
           RESPONSIVE DESIGN
        ===================================== */

        @media (max-width: 768px) {

            .bhw-report-page {
                gap: 16px;
            }

            .bhw-filter-card {
                padding: 18px !important;
            }

            .bhw-filter-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .bhw-actions {
                margin-top: 20px;
                flex-direction: column;
                align-items: stretch;
            }

            .bhw-actions button,
            .bhw-export-pdf {
                width: 100%;
            }

            .bhw-results-header {
                padding: 18px;
            }

            .bhw-table th,
            .bhw-table td {
                padding: 14px;
            }

        }

        /* =====================================
           PRINT STYLING
        ===================================== */

        @media print {

            body {
                background: white !important;
                color: black !important;
            }

            .fi-sidebar,
            .fi-topbar,
            .fi-header,
            .bhw-filter-card,
            .bhw-notice,
            button,
            .bhw-export-pdf {
                display: none !important;
            }

            .fi-main {
                margin: 0 !important;
                padding: 0 !important;
            }

            .bhw-report-page {
                padding: 0 !important;
            }

            .bhw-card {
                border: none !important;
                background: white !important;
                color: black !important;
                box-shadow: none !important;
            }

            .bhw-results-header {
                border-bottom: 1px solid #ccc !important;
            }

            .bhw-results-header h3,
            .bhw-results-header p,
            .bhw-results-header p strong {
                color: black !important;
            }

            .bhw-table thead,
            .bhw-table tbody tr,
            .bhw-table tbody tr:nth-child(even) {
                background: white !important;
                color: black !important;
            }

            .bhw-table th,
            .bhw-table td {
                color: black !important;
                border: 1px solid #ccc !important;
            }

        }

    </style>

</x-filament::page>
