@extends('web::layouts.grids.12')

@section('title', 'Capital Tracker')
@section('page_header', 'Capital Tracker')

@section('content')
    @include('seat-market-seeding::partials.fit-review-styles')

    <style>
        .capital-tracker-table-shell .dataTables_wrapper {
            padding: 1rem;
        }

        .capital-tracker-table-shell table.dataTable {
            margin-bottom: .75rem !important;
            margin-top: .75rem !important;
        }

        .capital-tracker-table-shell .dataTables_length,
        .capital-tracker-table-shell .dataTables_filter,
        .capital-tracker-table-shell .dataTables_info,
        .capital-tracker-table-shell .dataTables_paginate {
            padding-left: .25rem;
            padding-right: .25rem;
        }

        .capital-tracker-table-shell .dataTables_filter {
            text-align: right;
        }

        .capital-tracker-table-shell .dataTables_filter label {
            align-items: center;
            display: inline-flex;
            gap: .5rem;
            margin-bottom: 0;
            white-space: nowrap;
        }

        .capital-tracker-table-shell .dataTables_filter input {
            display: inline-block;
            margin-left: 0;
            min-width: 260px;
            width: 320px;
        }

        .capital-tracker-table-shell .dataTables_length select {
            display: inline-block;
            margin-left: .35rem;
            margin-right: .35rem;
            min-width: 72px;
            width: auto;
        }

        .capital-tracker-fit-modal-body .market-seeding-fit-panel {
            text-align: left;
        }

        .capital-tracker-fit-modal-body .market-seeding-fit-slot-name .text-muted {
            color: inherit !important;
        }

        .capital-tracker-compare-fit-grid {
            display: grid;
            gap: 1rem;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            margin-bottom: 1.5rem;
        }

        .capital-tracker-compare-fit-column .market-seeding-fit-panel {
            min-height: 100%;
            text-align: left;
        }

        .capital-tracker-compare-fit-column .market-seeding-fit-slot-name .text-muted {
            color: inherit !important;
        }

        .capital-tracker-compare-fit-title {
            font-weight: 600;
            margin-bottom: .5rem;
        }

        .capital-tracker-fit-status-ok {
            color: #22d3ee;
        }

        .capital-tracker-fit-status-bad {
            color: #dc3545;
        }

        .capital-tracker-compare-body .table {
            margin-bottom: 1.25rem;
        }

        .capital-tracker-compare-section {
            margin-top: 1.25rem;
            overflow: hidden;
            padding: 1rem 1rem .75rem;
            border-top: 1px solid rgba(255, 255, 255, .12);
        }

        .capital-tracker-compare-section-header {
            align-items: center;
            display: flex;
            flex-wrap: wrap;
            gap: .5rem;
            justify-content: space-between;
            margin-bottom: .5rem;
        }

        .capital-tracker-compare-section-title {
            font-weight: 600;
        }

        .capital-tracker-compare-section .dataTables_wrapper {
            padding: .25rem 0 0;
        }

        .capital-tracker-compare-section .dataTables_wrapper .row {
            margin-left: 0;
            margin-right: 0;
        }

        .capital-tracker-compare-section .dataTables_length,
        .capital-tracker-compare-section .dataTables_filter {
            margin-bottom: .75rem;
        }

        .capital-tracker-compare-section table.dataTable {
            margin-bottom: .75rem !important;
            margin-top: 0 !important;
            width: 100% !important;
        }

        .capital-tracker-compare-section .dataTables_length select {
            display: inline-block;
            margin-left: .35rem;
            margin-right: .35rem;
            min-width: 72px;
            width: auto;
        }

        .capital-tracker-compare-item-icon {
            height: 28px;
            width: 28px;
        }

        .capital-tracker-rollup-table td,
        .capital-tracker-rollup-table th {
            vertical-align: middle;
        }

        .capital-tracker-rollup-empty {
            padding: 1.5rem;
        }

        .capital-tracker-rollup-shell .dataTables_wrapper {
            padding: .75rem;
        }

        .capital-tracker-rollup-shell .dataTables_filter,
        .capital-tracker-rollup-shell .dataTables_length,
        .capital-tracker-rollup-shell .dataTables_info,
        .capital-tracker-rollup-shell .dataTables_paginate {
            padding-left: .25rem;
            padding-right: .25rem;
        }

        .capital-tracker-rollup-shell .dataTables_length select {
            display: inline-block;
            margin-left: .35rem;
            margin-right: .35rem;
            min-width: 72px;
            width: auto;
        }

        .capital-tracker-parking-pill {
            margin-bottom: .2rem;
        }

        .badge-purple {
            background-color: #7c3aed;
            color: #fff;
        }

        .capital-tracker-toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: .5rem;
        }

        .capital-tracker-fleet-helper-results {
            display: none;
        }

        .capital-tracker-fleet-helper-dialog {
            max-width: min(1600px, calc(100% - 2rem));
        }

        .capital-tracker-fleet-helper-textarea {
            min-height: 150px;
        }

        .capital-tracker-fleet-summary-grid,
        .capital-tracker-fleet-selected-grid {
            display: grid;
            gap: .75rem;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            margin-bottom: 1.25rem;
        }

        .capital-tracker-fleet-summary-card {
            border: 1px solid rgba(255, 255, 255, .12);
            padding: .75rem;
        }

        .capital-tracker-fleet-summary-card strong {
            display: block;
            font-size: 1.35rem;
            line-height: 1.1;
        }

        .capital-tracker-fleet-summary-breakdown {
            display: flex;
            flex-wrap: wrap;
            gap: .35rem;
            margin-bottom: 1.25rem;
        }

        .capital-tracker-fleet-filter-bar {
            display: grid;
            gap: .75rem;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            margin-bottom: 1rem;
        }

        .capital-tracker-fleet-category-filter {
            border: 1px solid rgba(255, 255, 255, .12);
            margin-bottom: 1rem;
            padding: .75rem;
        }

        .capital-tracker-fleet-category-grid {
            display: grid;
            gap: .35rem .85rem;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        }

        .capital-tracker-fleet-category-grid .form-check {
            margin-bottom: 0;
        }

        .capital-tracker-fleet-main-card {
            background: rgba(0, 0, 0, .16);
            border: 1px solid rgba(255, 255, 255, .28);
            border-left: 5px solid rgba(34, 211, 238, .78);
            box-shadow: 0 8px 22px rgba(0, 0, 0, .18), inset 0 0 0 1px rgba(0, 0, 0, .22);
            margin-bottom: 1.15rem;
            overflow: hidden;
        }

        .capital-tracker-fleet-main-header {
            align-items: center;
            background: rgba(34, 211, 238, .08);
            border: 0;
            border-bottom: 1px solid rgba(255, 255, 255, .24);
            color: inherit;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            padding: .9rem 1rem;
            width: 100%;
            text-align: left;
        }

        .capital-tracker-fleet-main-header:hover,
        .capital-tracker-fleet-main-header:focus {
            background: rgba(34, 211, 238, .12);
            outline: none;
        }

        .capital-tracker-fleet-character-row {
            background: rgba(255, 255, 255, .035);
            border-top: 1px solid rgba(255, 255, 255, .18);
            display: grid;
            gap: .75rem;
            grid-template-columns: minmax(210px, 280px) 1fr;
            padding: .85rem 1rem;
        }

        .capital-tracker-fleet-character-row:first-child {
            border-top: 0;
        }

        .capital-tracker-fleet-character-row + .capital-tracker-fleet-character-row {
            box-shadow: inset 0 1px 0 rgba(0, 0, 0, .25);
        }

        .capital-tracker-fleet-character-row.is-ignored {
            opacity: .72;
        }

        .capital-tracker-fleet-character-meta {
            align-items: flex-start;
            display: flex;
            gap: .5rem;
            justify-content: space-between;
        }

        .capital-tracker-fleet-option-grid {
            display: grid;
            gap: .5rem;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        }

        .capital-tracker-fleet-option-pill {
            background: rgba(255, 255, 255, .045);
            border: 1px solid rgba(255, 255, 255, .22);
            color: inherit;
            cursor: pointer;
            min-height: 92px;
            padding: .65rem .75rem;
            text-align: left;
            width: 100%;
        }

        .capital-tracker-fleet-option-pill:hover,
        .capital-tracker-fleet-option-pill:focus {
            background: rgba(255, 255, 255, .085);
            border-color: rgba(34, 211, 238, .65);
            outline: none;
        }

        .capital-tracker-fleet-option-pill.is-selected {
            background: rgba(245, 158, 11, .24);
            border-color: #f59e0b;
            box-shadow: 0 0 0 1px rgba(245, 158, 11, .5), inset 0 0 0 1px rgba(255, 255, 255, .08);
        }

        .capital-tracker-fleet-selected-breakdown {
            display: flex;
            flex-wrap: wrap;
            gap: .35rem;
            margin-bottom: 1.25rem;
        }

        .capital-tracker-fleet-exchange-summary {
            margin-bottom: 1.25rem;
        }

        .capital-tracker-fleet-exchange-header {
            align-items: center;
            background: rgba(255, 255, 255, .045);
            border: 1px solid rgba(255, 255, 255, .16);
            color: inherit;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            padding: .55rem .75rem;
            text-align: left;
            width: 100%;
        }

        .capital-tracker-fleet-exchange-header:hover,
        .capital-tracker-fleet-exchange-header:focus {
            background: rgba(255, 255, 255, .075);
            outline: none;
        }

        .capital-tracker-fleet-exchange-body {
            border: 1px solid rgba(255, 255, 255, .16);
            border-top: 0;
            padding: .75rem;
        }

        .capital-tracker-fleet-exchange-summary table {
            margin-bottom: 0;
        }

        .capital-tracker-fleet-pagination {
            align-items: center;
            display: flex;
            flex-wrap: wrap;
            gap: .5rem;
            justify-content: space-between;
            margin-bottom: .85rem;
        }

        .capital-tracker-fleet-page-size {
            display: inline-block;
            margin-left: .35rem;
            width: auto;
        }

        .capital-tracker-fleet-options-shell {
            border: 1px solid rgba(255, 255, 255, .2);
            margin-bottom: 1.5rem;
        }

        .capital-tracker-fleet-options-header {
            align-items: center;
            background: rgba(255, 255, 255, .07);
            border: 0;
            color: inherit;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            padding: .85rem 1rem;
            text-align: left;
            width: 100%;
        }

        .capital-tracker-fleet-options-header:hover,
        .capital-tracker-fleet-options-header:focus {
            background: rgba(255, 255, 255, .11);
            outline: none;
        }

        .capital-tracker-fleet-options-body {
            border-top: 1px solid rgba(255, 255, 255, .18);
            padding: 1rem;
        }

        .capital-tracker-fleet-ignored-note {
            align-items: center;
            display: flex;
            flex-wrap: wrap;
            gap: .5rem;
            justify-content: space-between;
            min-height: 64px;
        }

        @media (max-width: 767.98px) {
            .capital-tracker-fleet-character-row {
                grid-template-columns: 1fr;
            }
        }

        .capital-tracker-stacked-modal {
            z-index: 1070;
        }

        .capital-tracker-freshness {
            display: flex;
            flex-wrap: wrap;
            gap: .5rem;
        }

        .capital-tracker-freshness-item {
            align-items: center;
            border: 1px solid rgba(255, 255, 255, .12);
            display: flex;
            gap: .35rem;
            padding: .35rem .6rem;
        }

        @media (max-width: 991.98px) {
            .capital-tracker-compare-fit-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            .capital-tracker-table-shell .dataTables_filter {
                margin-top: .75rem;
                text-align: left;
            }

            .capital-tracker-table-shell .dataTables_filter label {
                align-items: stretch;
                display: flex;
                flex-direction: column;
            }

            .capital-tracker-table-shell .dataTables_filter input {
                min-width: 0;
                width: 100%;
            }
        }
    </style>

    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start flex-wrap">
                <div>
                    <h4 class="mb-1">Pilot Readiness</h4>
                    <p class="text-muted mb-0">Tracked members with skills for capital and supercapital hulls.</p>
                </div>
                <div class="capital-tracker-toolbar">
                    @can('seat-capital-tracker.settings')
                        <form action="{{ route('capital-tracker.refresh') }}" method="POST" class="mb-0">
                            @csrf
                            <button type="submit" class="btn btn-default btn-sm">
                                <i class="fas fa-sync"></i> Refresh Now
                            </button>
                        </form>
                    @endcan
                    <button type="button" class="btn btn-default btn-sm" id="capital-tracker-dashboard-access-list">
                        <i class="fas fa-id-card mr-1"></i> Access List Helper
                    </button>
                    <button type="button" class="btn btn-default btn-sm" data-toggle="modal" data-target="#capital-tracker-fleet-helper-modal">
                        <i class="fas fa-users mr-1"></i> Fleet Helper
                    </button>
                </div>
            </div>

            <div class="capital-tracker-freshness mt-3">
                <span
                    class="capital-tracker-freshness-item rounded {{ $snapshotStatus['stale'] ? 'text-warning' : 'text-success' }}"
                    data-toggle="tooltip"
                    title="{{ $snapshotStatus['completed_title'] }}">
                    <i class="fas {{ $snapshotStatus['stale'] ? 'fa-exclamation-triangle' : 'fa-check-circle' }}"></i>
                    <span>Dashboard Snapshot:</span>
                    <strong>{{ $snapshotStatus['completed_display'] }}</strong>
                </span>
                @if($snapshotStatus['refreshing'])
                    <span class="capital-tracker-freshness-item rounded text-info">
                        <i class="fas fa-spinner fa-spin"></i>
                        <span>Refresh:</span>
                        <strong>Running</strong>
                    </span>
                @endif
                @if($snapshotStatus['failed_at'])
                    <span
                        class="capital-tracker-freshness-item rounded text-danger"
                        data-toggle="tooltip"
                        title="{{ $snapshotStatus['error'] ?: 'The last dashboard refresh failed.' }}">
                        <i class="fas fa-times-circle"></i>
                        <span>Last Failure:</span>
                        <strong>{{ $snapshotStatus['failed_display'] }}</strong>
                    </span>
                @endif
            </div>

            @if(!$canSeeSupercaps)
                <div class="alert alert-info mt-3 mb-0">
                    Supercarrier and titan data is hidden because your account does not have the Capital Tracker supercap permission.
                </div>
            @endif

            @if(!$snapshotStatus['exists'])
                <div class="alert alert-warning mt-3 mb-0">
                    No dashboard snapshot has completed yet. A refresh has been queued; use Refresh Now if you want to queue another attempt.
                </div>
            @endif

            <?php
                $initialSkillAccounts = collect($pilots)
                    ->map(fn ($pilot) => $pilot['main_character_id'] ?: $pilot['main_character_name'] ?: $pilot['character_id'])
                    ->filter()
                    ->unique()
                    ->count();
                $initialHullAccounts = collect($hulls)
                    ->map(fn ($hull) => $hull['main_character_id'] ?: $hull['main_character_name'] ?: $hull['character_id'])
                    ->filter()
                    ->unique()
                    ->count();
                $initialHullCharacters = collect($hulls)
                    ->pluck('character_id')
                    ->filter()
                    ->unique()
                    ->count();
            ?>
            <div class="row mt-4">
                <div class="col-md-2 col-6 mb-3">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted d-block">Tracked Groups</small>
                        <strong class="h4 mb-0" id="capital-tracker-metric-groups">{{ $summary['tracked_entities'] }}</strong>
                    </div>
                </div>
                <div class="col-md-2 col-6 mb-3">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted d-block">Accounts / Characters with Skills</small>
                        <strong class="h4 mb-0" id="capital-tracker-metric-pilots">{{ $initialSkillAccounts }} / {{ $summary['pilots'] }}</strong>
                    </div>
                </div>
                <div class="col-md-2 col-6 mb-3">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted d-block">Capital Hulls</small>
                        <strong class="h4 mb-0 text-info" id="capital-tracker-metric-capital-hulls">{{ $summary['capital_assets'] }}</strong>
                    </div>
                </div>
                @if($canSeeSupercaps)
                    <div class="col-md-2 col-6 mb-3">
                        <div class="border rounded p-3 h-100">
                            <small class="text-muted d-block">Supercarriers / Titans</small>
                            <strong class="h4 mb-0 text-warning" id="capital-tracker-metric-super-hulls">{{ $summary['supercarrier_assets'] }} / {{ $summary['titan_assets'] }}</strong>
                        </div>
                    </div>
                @endif
                <div class="col-md-2 col-6 mb-3">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted d-block">Accounts / Characters with Hulls</small>
                        <strong class="h4 mb-0 text-success" id="capital-tracker-metric-pilots-with-hulls">{{ $initialHullAccounts }} / {{ $initialHullCharacters }}</strong>
                    </div>
                </div>
                <div class="col-md-2 col-6 mb-3">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted d-block">Total Hulls</small>
                        <strong class="h4 mb-0" id="capital-tracker-metric-total-hulls">{{ $summary['total_hulls'] }}</strong>
                    </div>
                </div>
            </div>

            <?php
                $hullShipGroups = collect($hulls)
                    ->pluck('group_name')
                    ->filter()
                    ->unique()
                    ->sort()
                    ->values();
                $hullSystems = collect($hulls)
                    ->pluck('location_system')
                    ->filter()
                    ->unique()
                    ->sort()
                    ->values();
            ?>
            <form id="capital-tracker-filters" method="GET" action="{{ route('capital-tracker.index') }}" class="form-row align-items-end">
                <div class="form-group col-lg-3 col-md-6">
                    <label for="class">Readiness</label>
                    <select name="class" id="class" class="form-control">
                        <option value="">Any</option>
                        <option value="capital" {{ $class === 'capital' ? 'selected' : '' }}>Capital</option>
                        @if($canSeeSupercaps)
                            <option value="supercapital" {{ $class === 'supercapital' ? 'selected' : '' }}>Supercapital</option>
                        @endif
                    </select>
                </div>
                <div class="form-group col-lg-3 col-md-6">
                    <label for="ship_group">Ship Class</label>
                    <select name="ship_group" id="ship_group" class="form-control">
                        <option value="">Any</option>
                        @foreach($hullShipGroups as $hullShipGroup)
                            <option value="{{ $hullShipGroup }}" {{ request('ship_group') === $hullShipGroup ? 'selected' : '' }}>{{ $hullShipGroup }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-lg-3 col-md-6">
                    <label for="location_system">System</label>
                    <select name="location_system" id="location_system" class="form-control">
                        <option value="">Any</option>
                        @foreach($hullSystems as $hullSystem)
                            <option value="{{ $hullSystem }}" {{ request('location_system') === $hullSystem ? 'selected' : '' }}>{{ $hullSystem }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-lg-3 col-md-6">
                    <label for="ownership">Hull</label>
                    <select name="ownership" id="ownership" class="form-control">
                        <option value="">Any</option>
                        <option value="owned" {{ $ownership === 'owned' ? 'selected' : '' }}>Has capital asset</option>
                        <option value="missing" {{ $ownership === 'missing' ? 'selected' : '' }}>No capital asset</option>
                    </select>
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                    <h5 class="mb-0">Doctrine Readiness</h5>
                    <small class="text-muted">Matches current filters</small>
                </div>
                <div class="card-body table-responsive p-0 capital-tracker-rollup-shell">
                    <table class="table table-sm table-hover mb-0 capital-tracker-rollup-table" id="capital-tracker-pilot-rollup">
                        <thead>
                            <tr>
                                <th>Main Character</th>
                                <th class="text-right">Hulls</th>
                                <th class="text-right">Ready</th>
                                <th class="text-right">Avg Match</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="4" class="text-center text-muted capital-tracker-rollup-empty">Loading readiness...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer capital-tracker-toolbar">
                    <button type="button" class="btn btn-default btn-sm capital-tracker-export-aggregate" data-aggregate-key="missing">
                        <i class="fas fa-download"></i> Export Missing Multi-Buy
                    </button>
                    <button type="button" class="btn btn-default btn-sm capital-tracker-export-aggregate" data-aggregate-key="mismatched">
                        <i class="fas fa-download"></i> Export Mismatched Multi-Buy
                    </button>
                </div>
            </div>
        </div>
        <div class="col-lg-6 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                    <h5 class="mb-0">Capital Parking</h5>
                    <small class="text-muted">Systems matching current filters</small>
                </div>
                <div class="card-body table-responsive p-0 capital-tracker-rollup-shell">
                    <table class="table table-sm table-hover mb-0 capital-tracker-rollup-table" id="capital-tracker-parking-rollup">
                        <thead>
                            <tr>
                                <th>System</th>
                                <th>Classes</th>
                                <th class="text-right">Hulls</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="3" class="text-center text-muted capital-tracker-rollup-empty">Loading parking...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Capital Hulls</h5>
        </div>
        <div class="card-body table-responsive p-0 capital-tracker-table-shell">
            <table id="capital-tracker-hulls-table" class="table table-sm table-hover mb-0 capital-tracker-data-table">
                <thead>
                    <tr>
                        <th>Main Character</th>
                        <th>Character</th>
                        <th>Ship Class</th>
                        <th>Ship Type</th>
                        <th>Ship Name</th>
                        <th>Location</th>
                        <th>Source</th>
                        <th>Fitting</th>
                        <th class="text-right">View Fit</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($hulls as $hull)
                        <?php
                            $match = $hull['doctrine_match'] ?? ['has_doctrine' => false, 'matched' => false, 'name' => 'No Doctrine', 'percent' => 0];
                            $fittingLabel = $match['matched']
                                ? (($match['name'] ?? 'Doctrine') . ' - ' . ($match['percent'] ?? 0) . '%')
                                : (!($match['has_doctrine'] ?? false)
                                    ? 'No Doctrine'
                                    : ('Not Doctrine - ' . ($match['percent'] ?? 0) . '%'));
                            $parkingGroup = $hull['category_label'] ?? ($hull['group_name'] ?: 'Unknown');
                        ?>
                        <tr
                            data-table-kind="hulls"
                            data-ship-class="{{ $hull['ship_class'] }}"
                            data-ship-group="{{ $hull['group_name'] }}"
                            data-parking-group="{{ $parkingGroup }}"
                            data-location-system="{{ $hull['location_system'] ?? '' }}"
                            data-character-id="{{ $hull['character_id'] }}"
                            data-character-name="{{ $hull['character_name'] ?: $hull['character_id'] }}"
                            data-corporation-id="{{ $hull['corporation_id'] ?? '' }}"
                            data-corporation-name="{{ $hull['corporation_name'] ?? '' }}"
                            data-alliance-id="{{ $hull['alliance_id'] ?? '' }}"
                            data-alliance-name="{{ $hull['alliance_name'] ?? '' }}"
                            data-main-character-key="{{ $hull['main_character_id'] ?: $hull['main_character_name'] ?: $hull['character_id'] }}"
                            data-main-character="{{ $hull['main_character_name'] ?: $hull['main_character_id'] ?: '-' }}"
                            data-ship-type="{{ $hull['type_name'] }}"
                            data-ship-name="{{ $hull['name'] ?: '-' }}"
                            data-location="{{ $hull['location'] ?: 'Unknown' }}"
                            data-source-label="{{ ($hull['source'] ?? null) === 'current_ship' ? 'Current Ship' : 'Asset' }}"
                            data-fitting-label="{{ $fittingLabel }}"
                            data-doctrine-percent="{{ $match['percent'] ?? 0 }}"
                            data-doctrine-matched="{{ !empty($match['matched']) ? '1' : '0' }}"
                            data-owned="1">
                            <td class="text-nowrap">
                                @if($hull['main_character_id'])
                                    <a href="{{ route('seatcore::character.view.sheet', ['character' => $hull['main_character_id']]) }}">
                                        {{ $hull['main_character_name'] ?: $hull['main_character_id'] }}
                                    </a>
                                @else
                                    {{ $hull['main_character_name'] ?: '-' }}
                                @endif
                            </td>
                            <td class="text-nowrap">
                                <a href="{{ route('seatcore::character.view.sheet', ['character' => $hull['character_id']]) }}">
                                    <strong>{{ $hull['character_name'] ?: $hull['character_id'] }}</strong>
                                </a>
                            </td>
                            <td class="text-nowrap">
                                {{ $hull['group_name'] ?: '-' }}
                                @if(!empty($hull['dread_weapon_profile']))
                                    <?php
                                        $dreadProfile = $hull['dread_weapon_profile'];
                                        $dreadTooltip = collect($dreadProfile['weapons'] ?? [])
                                            ->map(fn ($weapon) => e($weapon))
                                            ->implode('<br>');
                                    ?>
                                    <span
                                        class="badge {{ $dreadProfile['badge'] }} ml-1"
                                        data-toggle="tooltip"
                                        data-html="true"
                                        title="{!! $dreadTooltip ?: 'No dread weapons identified.' !!}">
                                        {{ $dreadProfile['label'] }}
                                    </span>
                                @endif
                            </td>
                            <td class="text-nowrap">
                                <strong>{{ $hull['type_name'] }}</strong>
                                @if(($hull['source'] ?? null) === 'current_ship')
                                    <span class="badge badge-primary ml-1">Current</span>
                                @endif
                            </td>
                            <td>{{ $hull['name'] ?: '-' }}</td>
                            <td>
                                {{ $hull['location'] ?: 'Unknown' }}
                                @if(!empty($hull['location_system']))
                                    <div class="small text-muted">{{ $hull['location_system'] }}</div>
                                @elseif($hull['location_flag'])
                                    <div class="small text-muted">{{ $hull['location_flag'] }}</div>
                                @endif
                            </td>
                            <td class="text-nowrap">
                                @if(($hull['source'] ?? null) === 'current_ship')
                                    Current Ship
                                @else
                                    Asset
                                @endif
                            </td>
                            <td class="text-nowrap">
                                @if($match['matched'])
                                    <span class="badge badge-success">{{ $match['name'] }} - {{ $match['percent'] }}%</span>
                                @elseif(!($match['has_doctrine'] ?? false))
                                    <span class="badge badge-dark">No Doctrine</span>
                                @else
                                    <span class="badge badge-secondary">Not Doctrine - {{ $match['percent'] }}%</span>
                                @endif
                            </td>
                            <td class="text-right text-nowrap">
                                <?php
                                    $hullLookupPayload = [
                                        'character_id' => $hull['character_id'],
                                        'item_id' => $hull['item_id'] ?? null,
                                        'source' => $hull['source'] ?? null,
                                        'type_id' => $hull['type_id'],
                                    ];
                                    $fitPayload = [
                                        'ship_type_id' => $hull['type_id'],
                                        'ship_type_name' => $hull['type_name'],
                                        'fitting_name' => $hull['name'] ?: $hull['type_name'],
                                        'items' => [],
                                        'lookup' => $hullLookupPayload,
                                    ];
                                    $comparePayload = [
                                        'ship_type_name' => $hull['type_name'],
                                        'ship_name' => $hull['name'] ?: $hull['type_name'],
                                        'doctrine_name' => $match['doctrine_name'] ?? $match['name'] ?? 'Doctrine',
                                        'percent' => $match['percent'] ?? 0,
                                        'doctrine_fit' => null,
                                        'doctrine_options' => [],
                                        'current_fit' => $fitPayload,
                                        'diff' => [],
                                        'lookup' => $hullLookupPayload,
                                    ];
                                ?>
                                @if($match['has_doctrine'] ?? false)
                                    <button
                                        type="button"
                                        class="btn btn-default btn-xs capital-tracker-compare-fit"
                                        data-compare='{!! e(json_encode($comparePayload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)) !!}'
                                        title="Compare doctrines">
                                        <i class="fas fa-list-ul"></i>
                                    </button>
                                @endif
                                <button
                                    type="button"
                                    class="btn btn-default btn-xs capital-tracker-view-fit"
                                    data-fit='{!! e(json_encode($fitPayload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)) !!}'
                                    title="View current fit">
                                    <i class="fas fa-crosshairs"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-5">
                                No capital hulls found for the current filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Readiness Matrix</h5>
        </div>
        <div class="card-body table-responsive p-0 capital-tracker-table-shell">
            <table id="capital-tracker-readiness-table" class="table table-sm table-hover mb-0 capital-tracker-data-table">
                <thead>
                    <tr>
                        <th>Main Character</th>
                        <th>Character</th>
                        <th>JDC V</th>
                        @foreach($shipGroups as $shipGroup)
                            <th class="text-center">{{ $shipGroup }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @forelse($pilots as $pilot)
                        <tr data-table-kind="readiness" data-character-id="{{ $pilot['character_id'] }}" data-main-character-key="{{ $pilot['main_character_id'] ?: $pilot['main_character_name'] ?: $pilot['character_id'] }}" data-capital-ready="{{ $pilot['capital_ready'] ? '1' : '0' }}" data-supercapital-ready="{{ $pilot['supercapital_ready'] ? '1' : '0' }}" data-owned="{{ count($pilot['assets']) > 0 ? '1' : '0' }}">
                            <td class="text-nowrap">
                                @if($pilot['main_character_id'])
                                    <a href="{{ route('seatcore::character.view.sheet', ['character' => $pilot['main_character_id']]) }}">
                                        {{ $pilot['main_character_name'] ?: $pilot['main_character_id'] }}
                                    </a>
                                @else
                                    {{ $pilot['main_character_name'] ?: '-' }}
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('seatcore::character.view.sheet', ['character' => $pilot['character_id']]) }}">
                                    <strong>{{ $pilot['character_name'] ?: $pilot['character_id'] }}</strong>
                                </a>
                                <div class="small text-muted text-nowrap">
                                    {{ $pilot['corporation_name'] ?: $pilot['corporation_id'] }}
                                </div>
                            </td>
                            <td>
                                @if($pilot['jump_calibration_v'])
                                    <span class="badge badge-success">Yes</span>
                                @else
                                    <span class="badge badge-secondary">No</span>
                                @endif
                            </td>
                            @foreach($shipGroups as $groupId => $shipGroup)
                                <?php
                                    $readiness = $pilot['readiness_by_group'][$groupId] ?? ['eligible' => false, 'ships' => [], 'assets' => []];
                                    $assetCount = count($readiness['assets']);
                                    $eligibleTooltip = collect($readiness['ships'])
                                        ->map(fn ($ship) => e($ship))
                                        ->implode('<br>');
                                    $assetTooltip = collect($readiness['assets'])
                                        ->map(function ($asset) {
                                            $name = $asset['type_name'];

                                            if (!empty($asset['name'])) {
                                                $name .= ' (' . $asset['name'] . ')';
                                            }

                                            if (($asset['source'] ?? null) === 'current_ship') {
                                                $name .= ' - Current Ship';
                                            }

                                            return e($name);
                                        })
                                        ->implode('<br>');
                                ?>
                                <td class="text-center text-nowrap">
                                    @if($readiness['eligible'] && $assetCount > 0)
                                        <span class="badge badge-primary" data-toggle="tooltip" data-html="true" title="{!! $assetTooltip !!}">Has {{ $assetCount }}</span>
                                    @elseif($readiness['eligible'])
                                        <span class="badge badge-success" data-toggle="tooltip" data-html="true" title="{!! $eligibleTooltip !!}">Can Fly</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($shipGroups) + 3 }}" class="text-center text-muted py-5">
                                No tracked members found. Add corporations or alliances in settings, and make sure SeAT has refreshed member skills and assets.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="capital-tracker-fit-modal" tabindex="-1" role="dialog" aria-labelledby="capital-tracker-fit-modal-title" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="capital-tracker-fit-modal-title">Ship Fit</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="capital-tracker-fit-modal-body">
                        <div class="text-center text-muted">Loading fit...</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="capital-tracker-compare-modal" tabindex="-1" role="dialog" aria-labelledby="capital-tracker-compare-modal-title" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="capital-tracker-compare-modal-title">Doctrine Comparison</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="capital-tracker-compare-body">
                        <div class="text-center text-muted">Loading comparison...</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="capital-tracker-access-list-modal" tabindex="-1" role="dialog" aria-labelledby="capital-tracker-access-list-modal-title" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="capital-tracker-access-list-modal-title">Access List Helper</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="capital-tracker-access-list-summary text-muted mb-3"></div>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover mb-3" id="capital-tracker-access-list-table">
                            <thead>
                                <tr>
                                    <th>Type</th>
                                    <th>Name</th>
                                    <th class="text-right">Pilots</th>
                                    <th>Covered</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                    <label for="capital-tracker-access-list-copy">Copy List</label>
                    <textarea id="capital-tracker-access-list-copy" class="form-control" rows="8" readonly></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" id="capital-tracker-copy-access-list">
                        <i class="fas fa-copy"></i> Copy List
                    </button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="capital-tracker-fleet-helper-modal" tabindex="-1" role="dialog" aria-labelledby="capital-tracker-fleet-helper-modal-title" aria-hidden="true">
        <div class="modal-dialog modal-xl capital-tracker-fleet-helper-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="capital-tracker-fleet-helper-modal-title">Fleet Helper</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="capital-tracker-fleet-members">Fleet Members</label>
                        <textarea
                            id="capital-tracker-fleet-members"
                            class="form-control capital-tracker-fleet-helper-textarea"
                            placeholder="Paste one character name per line"></textarea>
                    </div>
                    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                        <button type="button" class="btn btn-primary" id="capital-tracker-run-fleet-helper">
                            <i class="fas fa-search"></i> Find Available Capitals
                        </button>
                        <div class="small text-muted capital-tracker-fleet-helper-summary"></div>
                    </div>
                    <div class="capital-tracker-fleet-helper-results">
                        <div class="alert alert-warning capital-tracker-fleet-helper-unmatched" style="display: none;"></div>

                        <div class="capital-tracker-fleet-filter-bar">
                            <div class="form-group mb-0">
                                <label for="capital-tracker-fleet-region-filter">Region</label>
                                <select id="capital-tracker-fleet-region-filter" class="form-control">
                                    <option value="">All regions</option>
                                </select>
                            </div>
                            <div class="form-group mb-0">
                                <label for="capital-tracker-fleet-system-filter">System</label>
                                <select id="capital-tracker-fleet-system-filter" class="form-control">
                                    <option value="">All systems</option>
                                </select>
                            </div>
                            <div class="form-group mb-0">
                                <label for="capital-tracker-fleet-text-filter">Search</label>
                                <input type="search" id="capital-tracker-fleet-text-filter" class="form-control" placeholder="Pilot, hull, doctrine, location">
                            </div>
                        </div>
                        <div class="capital-tracker-fleet-category-filter rounded">
                            <div class="d-flex justify-content-between align-items-center flex-wrap mb-2">
                                <label class="mb-0">Ship Categories</label>
                                <div class="btn-group btn-group-xs">
                                    <button type="button" class="btn btn-default btn-xs" id="capital-tracker-fleet-categories-all">All</button>
                                    <button type="button" class="btn btn-default btn-xs" id="capital-tracker-fleet-categories-default">Default</button>
                                </div>
                            </div>
                            <div class="capital-tracker-fleet-category-grid">
                                @foreach($fleetCategories as $fleetCategory)
                                    <label class="form-check">
                                        <input
                                            class="form-check-input capital-tracker-fleet-category"
                                            type="checkbox"
                                            value="{{ $fleetCategory['key'] }}"
                                            data-default="{{ !empty($fleetCategory['default']) ? '1' : '0' }}"
                                            {{ !empty($fleetCategory['default']) ? 'checked' : '' }}>
                                        <span class="form-check-label">{{ $fleetCategory['label'] }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <h5>Fleet Doctrine Summary</h5>
                        <div class="capital-tracker-fleet-summary-grid"></div>
                        <div class="capital-tracker-fleet-summary-breakdown"></div>

                        <div class="capital-tracker-fleet-options-shell rounded">
                            <button
                                type="button"
                                class="capital-tracker-fleet-options-header"
                                data-toggle="collapse"
                                data-target="#capital-tracker-fleet-options-collapse"
                                aria-expanded="false"
                                aria-controls="capital-tracker-fleet-options-collapse">
                                <span>
                                    <strong>Pilot Options</strong>
                                    <span class="text-muted ml-2 capital-tracker-fleet-options-count">No pilots loaded</span>
                                </span>
                                <span class="text-muted"><i class="fas fa-chevron-down"></i></span>
                            </button>
                            <div id="capital-tracker-fleet-options-collapse" class="collapse">
                                <div class="capital-tracker-fleet-options-body">
                                    <div class="d-flex justify-content-between align-items-center flex-wrap mb-2">
                                        <div class="text-muted">Click one option per pilot to plan selected capitals. Ignore characters that are not available for this fleet.</div>
                                        <div class="capital-tracker-toolbar">
                                            <button type="button" class="btn btn-default btn-xs" id="capital-tracker-fleet-access-list" disabled>
                                                <i class="fas fa-id-card mr-1"></i> Access List Helper
                                            </button>
                                            <button type="button" class="btn btn-default btn-xs" id="capital-tracker-copy-selected-capitals" disabled>
                                                <i class="fas fa-copy mr-1"></i> Copy Selected
                                            </button>
                                        </div>
                                    </div>
                                    <div class="capital-tracker-fleet-selected-summary">
                                        <div class="capital-tracker-fleet-selected-grid"></div>
                                        <div class="capital-tracker-fleet-selected-breakdown"></div>
                                        <div class="capital-tracker-fleet-exchange-summary"></div>
                                    </div>
                                    <div class="capital-tracker-fleet-pagination"></div>
                                    <div class="capital-tracker-fleet-pilot-options"></div>
                                </div>
                            </div>
                        </div>

                        <h5>Capital Parking</h5>
                        <div class="table-responsive mb-4">
                            <table class="table table-sm table-hover" id="capital-tracker-fleet-parking-table">
                                <thead>
                                    <tr>
                                        <th>Region</th>
                                        <th>System</th>
                                        <th>Classes</th>
                                        <th class="text-right">Hulls</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>

                        <h5>Capital Hulls</h5>
                        <div class="table-responsive">
                            <table class="table table-sm table-hover" id="capital-tracker-fleet-hulls-table">
                                <thead>
                                    <tr>
                                        <th>Main Character</th>
                                        <th>Character</th>
                                        <th>Ship Class</th>
                                        <th>Ship Type</th>
                                        <th>Ship Name</th>
                                        <th>Location</th>
                                        <th>Source</th>
                                        <th>Fitting</th>
                                        <th class="text-right">View Fit</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('javascript')
    @include('seat-market-seeding::partials.fit-review-scripts')

    <script>
        $(function () {
            var capitalTrackerTables = [];
            var capitalTrackerRollupTables = {};
            var capitalTrackerFleetTables = {};
            var capitalTrackerFleetHulls = [];
            var capitalTrackerSelectedFleetHulls = {};
            var capitalTrackerIgnoredFleetCharacters = {};
            var capitalTrackerFleetOptionsPage = 1;
            var capitalTrackerFleetOptionsPageSize = 10;

            function initializeCapitalTrackerTable(selector, options) {
                var $table = $(selector);

                if (!$table.length || !$.fn.DataTable || $table.find('tbody td[colspan]').length) {
                    return null;
                }

                return $table.DataTable($.extend({
                    paging: true,
                    pageLength: 25,
                    lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']],
                    stateSave: true,
                    autoWidth: false,
                    language: {
                        zeroRecords: 'No rows match this search.'
                    }
                }, options || {}));
            }

            function destroyRollupTable(selector) {
                var $table = $(selector);

                if ($.fn.DataTable && $.fn.DataTable.isDataTable($table)) {
                    $table.DataTable().destroy();
                }
            }

            function initializeRollupTable(selector, options) {
                var $table = $(selector);

                if (!$table.length || !$.fn.DataTable || $table.find('tbody td[colspan]').length) {
                    return null;
                }

                return $table.DataTable($.extend({
                    paging: true,
                    pageLength: 10,
                    lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']],
                    autoWidth: false,
                    searching: true,
                    ordering: true,
                    stateSave: false,
                    language: {
                        zeroRecords: 'No rows match this search.'
                    }
                }, options || {}));
            }

            function classFilterMatches($row, classFilter) {
                if (!classFilter) {
                    return true;
                }

                if ($row.data('table-kind') === 'readiness') {
                    return classFilter === 'capital'
                        ? String($row.data('capital-ready')) === '1'
                        : String($row.data('supercapital-ready')) === '1';
                }

                return String($row.data('ship-class')) === classFilter;
            }

            function ownershipFilterMatches($row, ownershipFilter) {
                if (!ownershipFilter) {
                    return true;
                }

                return ownershipFilter === 'owned'
                    ? String($row.data('owned')) === '1'
                    : String($row.data('owned')) !== '1';
            }

            function shipGroupFilterMatches($row, shipGroupFilter) {
                if (!shipGroupFilter || $row.data('table-kind') !== 'hulls') {
                    return true;
                }

                return String($row.data('ship-group') || '') === shipGroupFilter;
            }

            function locationSystemFilterMatches($row, locationSystemFilter) {
                if (!locationSystemFilter || $row.data('table-kind') !== 'hulls') {
                    return true;
                }

                return String($row.data('location-system') || '') === locationSystemFilter;
            }

            if (!$.fn.DataTable) {
                return;
            }

            $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
                if (String(settings.nTable.id || '').indexOf('capital-tracker-') !== 0) {
                    return true;
                }

                var $row = $(settings.aoData[dataIndex].nTr);

                if (!$row.data('table-kind')) {
                    return true;
                }

                return classFilterMatches($row, $('#class').val())
                    && ownershipFilterMatches($row, $('#ownership').val())
                    && shipGroupFilterMatches($row, $('#ship_group').val())
                    && locationSystemFilterMatches($row, $('#location_system').val());
            });

            function applyCapitalTrackerFilters() {
                capitalTrackerTables.forEach(function (table) {
                    table.draw();
                });
            }

            function initializeCapitalTrackerTooltips() {
                if (!$.fn.tooltip) {
                    return;
                }

                $('.capital-tracker-table-shell [data-toggle="tooltip"], .capital-tracker-freshness [data-toggle="tooltip"]').tooltip({
                    container: 'body',
                    placement: 'top'
                });
            }

            function dataJson($element, name, fallback) {
                var raw = $element.attr('data-' + name);

                if (raw === undefined || raw === null || raw === '') {
                    return fallback;
                }

                try {
                    return JSON.parse(raw);
                } catch (error) {
                    return fallback;
                }
            }

            function escapeHtml(value) {
                return String(value === undefined || value === null ? '' : value)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            function exportQuantity(row) {
                var expected = parseInt(row.expected || 0, 10);
                var actual = parseInt(row.actual || 0, 10);

                return Math.max(0, expected - actual);
            }

            function multiBuyRows(rows) {
                return (rows || []).map(function (row) {
                    return {
                        type_id: row.type_id || null,
                        type_name: row.type_name || 'Unknown Item',
                        quantity: exportQuantity(row)
                    };
                }).filter(function (row) {
                    return row.quantity > 0;
                });
            }

            function multiBuyText(rows) {
                return multiBuyRows(rows).map(function (row) {
                    return row.type_name + "\t" + row.quantity;
                }).join("\n");
            }

            function aggregateMultiBuyRows(rows) {
                var aggregate = {};
                var ordered = [];

                $.each(multiBuyRows(rows), function (index, row) {
                    var key = String(row.type_id || '') + ':' + String(row.type_name || 'Unknown Item');

                    if (!aggregate[key]) {
                        aggregate[key] = {
                            type_id: row.type_id || null,
                            type_name: row.type_name || 'Unknown Item',
                            quantity: 0
                        };
                        ordered.push(aggregate[key]);
                    }

                    aggregate[key].quantity += parseInt(row.quantity || 0, 10);
                });

                return ordered.sort(function (left, right) {
                    return String(left.type_name).localeCompare(String(right.type_name));
                });
            }

            function aggregateMultiBuyText(rows) {
                return aggregateMultiBuyRows(rows).map(function (row) {
                    return row.type_name + "\t" + row.quantity;
                }).join("\n");
            }

            function renderCompareRows(rows) {
                return rows.map(function (row) {
                    var delta = parseInt(row.delta || 0, 10);
                    var deltaText = delta > 0 ? '+' + delta : String(delta);
                    var iconUrl = typeof window.marketSeedingTypeIconUrl === 'function'
                        ? window.marketSeedingTypeIconUrl(row.type_id, 32)
                        : '';
                    var icon = iconUrl
                        ? '<img src="' + escapeHtml(iconUrl) + '" alt="" class="capital-tracker-compare-item-icon">'
                        : '';

                    return '<tr>'
                        + '<td class="text-center">' + icon + '</td>'
                        + '<td>' + escapeHtml(row.type_name || 'Unknown Item') + '<div class="small text-muted">' + escapeHtml(row.slot_group || 'Other') + '</div></td>'
                        + '<td class="text-right">' + escapeHtml(row.expected || 0) + '</td>'
                        + '<td class="text-right">' + escapeHtml(row.actual || 0) + '</td>'
                        + '<td class="text-right">' + escapeHtml(deltaText) + '</td>'
                        + '</tr>';
                }).join('');
            }

            function renderMatchedRows(rows) {
                return rows.map(function (row) {
                    var iconUrl = typeof window.marketSeedingTypeIconUrl === 'function'
                        ? window.marketSeedingTypeIconUrl(row.type_id, 32)
                        : '';
                    var icon = iconUrl
                        ? '<img src="' + escapeHtml(iconUrl) + '" alt="" class="capital-tracker-compare-item-icon">'
                        : '';

                    return '<tr>'
                        + '<td class="text-center">' + icon + '</td>'
                        + '<td>' + escapeHtml(row.type_name || 'Unknown Item') + '</td>'
                        + '<td>' + escapeHtml(row.doctrine_slot_group || row.slot_group || 'Other') + '</td>'
                        + '<td>' + escapeHtml(row.current_slot_group || 'Other') + '</td>'
                        + '<td class="text-right">' + escapeHtml(row.actual || row.expected || 0) + '</td>'
                        + '</tr>';
                }).join('');
            }

            function renderCompareSection(title, rows, key, exportable) {
                rows = rows || [];

                if (!rows.length) {
                    return '';
                }

                var exportRows = exportable ? multiBuyRows(rows) : [];
                var exportButton = exportRows.length
                    ? '<button type="button" class="btn btn-default btn-xs capital-tracker-export-multibuy" data-export-key="' + escapeHtml(key) + '"><i class="fas fa-download"></i> Export Multi-Buy</button>'
                    : '';

                return '<div class="capital-tracker-compare-section">'
                    + '<div class="capital-tracker-compare-section-header">'
                    + '<div class="capital-tracker-compare-section-title">' + escapeHtml(title) + '</div>'
                    + exportButton
                    + '</div>'
                    + '<div class="table-responsive">'
                    + '<table class="table table-sm table-hover capital-tracker-compare-table" data-section-key="' + escapeHtml(key) + '">'
                    + '<thead><tr><th></th><th>Item</th><th class="text-right">Doctrine</th><th class="text-right">Current</th><th class="text-right">Delta</th></tr></thead>'
                    + '<tbody>' + renderCompareRows(rows) + '</tbody>'
                    + '</table>'
                    + '</div>'
                    + '</div>';
            }

            function renderCorrectSection(rows) {
                rows = rows || [];

                if (!rows.length) {
                    return '';
                }

                return '<div class="capital-tracker-compare-section">'
                    + '<div class="capital-tracker-compare-section-header">'
                    + '<div class="capital-tracker-compare-section-title">Correctly fit items</div>'
                    + '</div>'
                    + '<div class="table-responsive">'
                    + '<table class="table table-sm table-hover capital-tracker-compare-table" data-section-key="correct">'
                    + '<thead><tr><th></th><th>Item</th><th>Doctrine Location</th><th>Current Location</th><th class="text-right">Qty</th></tr></thead>'
                    + '<tbody>' + renderMatchedRows(rows) + '</tbody>'
                    + '</table>'
                    + '</div>'
                    + '</div>';
            }

            function renderLocationSection(title, rows, key) {
                rows = rows || [];

                if (!rows.length) {
                    return '';
                }

                return '<div class="capital-tracker-compare-section">'
                    + '<div class="capital-tracker-compare-section-header">'
                    + '<div class="capital-tracker-compare-section-title">' + escapeHtml(title) + '</div>'
                    + '</div>'
                    + '<div class="table-responsive">'
                    + '<table class="table table-sm table-hover capital-tracker-compare-table" data-section-key="' + escapeHtml(key) + '">'
                    + '<thead><tr><th></th><th>Item</th><th>Doctrine Location</th><th>Current Location</th><th class="text-right">Qty</th></tr></thead>'
                    + '<tbody>' + renderMatchedRows(rows) + '</tbody>'
                    + '</table>'
                    + '</div>'
                    + '</div>';
            }

            function formatWhole(value) {
                value = parseInt(value || 0, 10);

                return value.toLocaleString();
            }

            function fitTypeIconUrl(typeId, size) {
                if (typeof window.marketSeedingTypeIconUrl === 'function') {
                    return window.marketSeedingTypeIconUrl(typeId, size || 32);
                }

                typeId = parseInt(typeId || 0, 10);

                return typeId > 0 ? 'https://images.evetech.net/types/' + typeId + '/icon?size=' + (size || 32) : '';
            }

            function fitTypeRenderUrl(typeId, size) {
                if (typeof window.marketSeedingTypeRenderUrl === 'function') {
                    return window.marketSeedingTypeRenderUrl(typeId, size || 64);
                }

                typeId = parseInt(typeId || 0, 10);

                return typeId > 0 ? 'https://images.evetech.net/types/' + typeId + '/render?size=' + (size || 64) : '';
            }

            function canonicalFitSlotGroup(slotGroup) {
                slotGroup = slotGroup || 'Other';

                if (['Drone Bay', 'Fighter Bay', 'Fighter Tubes'].indexOf(slotGroup) !== -1) {
                    return 'Fighter/Drone Bay';
                }

                return slotGroup;
            }

            function fitItemKey(item) {
                return String(item.type_id || 0) + ':' + canonicalFitSlotGroup(item.slot_group || 'Other');
            }

            function fitQuantityMap(items) {
                var map = {};

                $.each(items || [], function (index, item) {
                    var key = fitItemKey(item);
                    var quantity = parseInt(item.quantity || 0, 10);

                    if (isNaN(quantity) || quantity < 1) {
                        quantity = 1;
                    }

                    map[key] = (map[key] || 0) + quantity;
                });

                return map;
            }

            function groupFitItems(items) {
                var groups = {};

                $.each(items || [], function (index, item) {
                    var group = item.slot_group || 'Other';
                    groups[group] = groups[group] || [];
                    groups[group].push(item);
                });

                return groups;
            }

            function combineFitItems(items) {
                var combined = {};
                var ordered = [];

                $.each(items || [], function (index, item) {
                    var key = String(item.type_id || 0) + ':' + String(item.type_name || '') + ':' + String(item.slot_group || 'Other');
                    var quantity = parseInt(item.quantity || 0, 10);

                    if (isNaN(quantity) || quantity < 1) {
                        quantity = 1;
                    }

                    if (!combined[key]) {
                        combined[key] = $.extend({}, item, {
                            quantity: 0
                        });
                        ordered.push(combined[key]);
                    }

                    combined[key].quantity += quantity;
                });

                return ordered;
            }

            function fitStatusIcon(isOk, title) {
                return '<span class="' + (isOk ? 'capital-tracker-fit-status-ok' : 'capital-tracker-fit-status-bad') + '" title="' + escapeHtml(title) + '">'
                    + '<i class="fas ' + (isOk ? 'fa-check' : 'fa-times') + '"></i>'
                    + '</span>';
            }

            function renderComparisonFitPanel(fit, comparisonMap, positiveTitle, negativeTitle) {
                fit = fit || {};

                var groups = groupFitItems(fit.items || []);
                var order = [
                    'High Slots',
                    'Medium Slots',
                    'Low Slots',
                    'Rigs',
                    'Service Slots',
                    'Subsystem Slots',
                    'Drone Bay',
                    'Fighter Bay',
                    'Fighter Tubes',
                    'Cargo',
                    'Fleet Hangar',
                    'Ammo Hold',
                    'Fuel Bay',
                    'Ship Maintenance Bay',
                    'Corporation Hangar',
                    'Infrastructure Hangar',
                    'Other'
                ];
                var labels = {
                    'High Slots': 'High power',
                    'Medium Slots': 'Medium power',
                    'Low Slots': 'Low power',
                    'Rigs': 'Rig Slot',
                    'Service Slots': 'Service Slot',
                    'Subsystem Slots': 'Subsystem Slot',
                    'Drone Bay': 'Drones',
                    'Fighter Bay': 'Fighter Bay',
                    'Fighter Tubes': 'Fighter Tubes',
                    'Cargo': 'Charges',
                    'Fleet Hangar': 'Fleet Hangar',
                    'Ammo Hold': 'Ammo Hold',
                    'Fuel Bay': 'Fuel Bay',
                    'Ship Maintenance Bay': 'Ship Maintenance Bay',
                    'Corporation Hangar': 'Corporation Hangar',
                    'Infrastructure Hangar': 'Infrastructure Hangar',
                    'Other': 'Other'
                };
                var slotGroups = '';

                $.each(order, function (index, groupName) {
                    var items = groups[groupName] || [];

                    if (!items.length) {
                        return;
                    }

                    slotGroups += '<div class="market-seeding-fit-slot-group">'
                        + '<div class="market-seeding-fit-slot-group-title">' + escapeHtml(labels[groupName] || groupName) + '</div>'
                        + $.map(combineFitItems(items), function (item) {
                            var iconUrl = fitTypeIconUrl(item.type_id, 32);
                            var icon = iconUrl
                                ? '<img src="' + escapeHtml(iconUrl) + '" alt="" class="market-seeding-fit-item-icon">'
                                : '';
                            var quantity = parseInt(item.quantity || 0, 10);
                            var matchingQuantity = comparisonMap[fitItemKey(item)] || 0;
                            var isOk = matchingQuantity >= quantity;

                            return '<div class="market-seeding-fit-slot-row">'
                                + icon
                                + '<span class="market-seeding-fit-slot-name">'
                                    + '<span class="text-muted">' + formatWhole(quantity) + 'x</span> ' + escapeHtml(item.type_name || 'Unknown Item')
                                + '</span>'
                                + '<span class="market-seeding-fit-row-status">' + fitStatusIcon(isOk, isOk ? positiveTitle : negativeTitle) + '</span>'
                                + '</div>';
                        }).join('')
                        + '</div>';
                });

                if (!slotGroups) {
                    slotGroups = '<div class="text-muted">No fitting items found.</div>';
                }

                var shipIconUrl = fitTypeRenderUrl(fit.ship_type_id, 64) || fitTypeIconUrl(fit.ship_type_id, 64);
                var shipIcon = shipIconUrl
                    ? '<img src="' + escapeHtml(shipIconUrl) + '" alt="" class="market-seeding-fit-ship-icon">'
                    : '';

                return '<div class="market-seeding-fit-panel">'
                    + '<div class="market-seeding-fit-window-bar">'
                        + '<i class="fas fa-paper-plane"></i>'
                        + '<span>Ship Fitting: ' + escapeHtml(fit.ship_type_name || 'Unknown Ship') + '</span>'
                    + '</div>'
                    + '<div class="market-seeding-fit-header">'
                        + shipIcon
                        + '<div class="market-seeding-fit-ship">'
                            + '<div class="market-seeding-fit-name-label">Fitting Name</div>'
                            + '<div class="market-seeding-fit-name-box">'
                                + '<span>' + escapeHtml(fit.fitting_name || 'Unnamed Fit') + '</span>'
                                + '<span class="market-seeding-fit-name-actions"></span>'
                            + '</div>'
                        + '</div>'
                    + '</div>'
                    + '<div class="market-seeding-fit-tabs"><span class="market-seeding-fit-tab-active">Fittings</span></div>'
                    + '<div class="market-seeding-fit-slots">' + slotGroups + '</div>'
                    + '</div>';
            }

            function renderFitColumn(title, fit, comparisonMap, positiveTitle, negativeTitle) {
                var body;

                if (fit) {
                    body = renderComparisonFitPanel(fit, comparisonMap || {}, positiveTitle, negativeTitle);
                } else {
                    body = '<div class="text-center text-muted">The fitting viewer could not be loaded.</div>';
                }

                return '<div class="capital-tracker-compare-fit-column">'
                    + '<div class="capital-tracker-compare-fit-title">' + escapeHtml(title) + '</div>'
                    + body
                    + '</div>';
            }

            function combineMismatchRows(diff) {
                return (diff.short || []).concat(diff.over || []);
            }

            function doctrineOptions(compare) {
                var options = compare.doctrine_options || [];

                if (options.length) {
                    return options;
                }

                return [{
                    doctrine_id: compare.doctrine_id || null,
                    doctrine_name: compare.doctrine_name || 'Doctrine',
                    percent: compare.percent || 0,
                    doctrine_fit: compare.doctrine_fit || null,
                    diff: compare.diff || {}
                }];
            }

            function selectedDoctrine(compare) {
                var options = doctrineOptions(compare);
                var selectedId = String(compare.selected_doctrine_id || (options[0] ? options[0].doctrine_id : ''));

                return options.find(function (option) {
                    return String(option.doctrine_id || '') === selectedId;
                }) || options[0] || {};
            }

            function renderDoctrineSelector(compare, selected) {
                var options = doctrineOptions(compare);

                if (options.length <= 1) {
                    return '';
                }

                return '<div class="form-group mb-3">'
                    + '<label for="capital-tracker-doctrine-select">Doctrine</label>'
                    + '<select id="capital-tracker-doctrine-select" class="form-control capital-tracker-doctrine-select">'
                    + options.map(function (option) {
                        var selectedAttr = String(option.doctrine_id || '') === String(selected.doctrine_id || '') ? ' selected' : '';

                        return '<option value="' + escapeHtml(option.doctrine_id || '') + '"' + selectedAttr + '>'
                            + escapeHtml(option.doctrine_name || option.name || 'Doctrine')
                            + ' - ' + escapeHtml(option.percent || 0) + '%'
                            + '</option>';
                    }).join('')
                    + '</select>'
                    + '</div>';
            }

            function filteredHullNodes() {
                if (hullsTable) {
                    return hullsTable.rows({ search: 'applied' }).nodes().toArray();
                }

                return $('#capital-tracker-hulls-table tbody tr[data-table-kind="hulls"]').toArray();
            }

            function filteredReadinessNodes() {
                if (readinessTable) {
                    return readinessTable.rows({ search: 'applied' }).nodes().toArray();
                }

                return $('#capital-tracker-readiness-table tbody tr[data-table-kind="readiness"]').toArray();
            }

            function compareFromHullNode(node) {
                var $button = $(node).find('.capital-tracker-compare-fit').first();

                if (!$button.length) {
                    return null;
                }

                return dataJson($button, 'compare', null);
            }

            function bestDoctrineForHullNode(node) {
                var compare = compareFromHullNode(node);

                if (!compare) {
                    return null;
                }

                return selectedDoctrine(compare);
            }

            function filteredDoctrineDiffRows(key) {
                var rows = [];

                $.each(filteredHullNodes(), function (index, node) {
                    var selected = bestDoctrineForHullNode(node);
                    var diff = selected ? (selected.diff || {}) : {};

                    if (!selected) {
                        return;
                    }

                    rows = rows.concat(key === 'mismatched' ? combineMismatchRows(diff) : (diff[key] || []));
                });

                return rows;
            }

            function filteredDoctrineDiffRowsAsync(key) {
                var compares = [];

                $.each(filteredHullNodes(), function (index, node) {
                    var compare = compareFromHullNode(node);

                    if (compare) {
                        compares.push(compare);
                    }
                });

                return Promise.all(compares.map(function (compare) {
                    return Promise.resolve(hydrateComparePayload(compare));
                })).then(function (hydratedCompares) {
                    var rows = [];

                    hydratedCompares.forEach(function (compare) {
                        var selected = selectedDoctrine(compare);
                        var diff = selected ? (selected.diff || {}) : {};

                        if (!selected) {
                            return;
                        }

                        rows = rows.concat(key === 'mismatched' ? combineMismatchRows(diff) : (diff[key] || []));
                    });

                    return rows;
                });
            }

            function updatePilotRollup() {
                var pilots = {};

                destroyRollupTable('#capital-tracker-pilot-rollup');

                $.each(filteredHullNodes(), function (index, node) {
                    var $row = $(node);
                    var main = String($row.data('main-character') || '-');
                    var selected = bestDoctrineForHullNode(node);
                    var percent = selected ? parseInt(selected.percent || 0, 10) : parseInt($row.data('doctrine-percent') || 0, 10);
                    var matched = selected ? percent >= 70 : String($row.data('doctrine-matched')) === '1';

                    if (!pilots[main]) {
                        pilots[main] = {
                            main: main,
                            hulls: 0,
                            doctrineHulls: 0,
                            ready: 0,
                            percentTotal: 0
                        };
                    }

                    pilots[main].hulls += 1;

                    if (selected) {
                        pilots[main].doctrineHulls += 1;
                        pilots[main].percentTotal += isNaN(percent) ? 0 : percent;

                        if (matched) {
                            pilots[main].ready += 1;
                        }
                    }
                });

                var rows = Object.values(pilots).sort(function (left, right) {
                    var leftAvg = left.doctrineHulls ? left.percentTotal / left.doctrineHulls : 0;
                    var rightAvg = right.doctrineHulls ? right.percentTotal / right.doctrineHulls : 0;

                    if (rightAvg !== leftAvg) {
                        return rightAvg - leftAvg;
                    }

                    return left.main.localeCompare(right.main);
                });

                var html = rows.map(function (pilot) {
                    var avg = pilot.doctrineHulls ? Math.round(pilot.percentTotal / pilot.doctrineHulls) + '%' : '-';
                    var badge = pilot.doctrineHulls && pilot.ready === pilot.doctrineHulls
                        ? 'badge-success'
                        : (pilot.ready > 0 ? 'badge-warning' : 'badge-secondary');

                    return '<tr>'
                        + '<td>' + escapeHtml(pilot.main) + '</td>'
                        + '<td class="text-right">' + escapeHtml(pilot.hulls) + '</td>'
                        + '<td class="text-right"><span class="badge ' + badge + '">' + escapeHtml(pilot.ready) + ' / ' + escapeHtml(pilot.doctrineHulls) + '</span></td>'
                        + '<td class="text-right">' + escapeHtml(avg) + '</td>'
                        + '</tr>';
                }).join('');

                $('#capital-tracker-pilot-rollup tbody').html(html || '<tr><td colspan="4" class="text-center text-muted capital-tracker-rollup-empty">No hulls match the current filters.</td></tr>');

                capitalTrackerRollupTables.pilots = initializeRollupTable('#capital-tracker-pilot-rollup', {
                    order: [[3, 'desc'], [0, 'asc']],
                    columnDefs: [
                        { className: 'text-right', targets: [1, 2, 3] }
                    ]
                });
            }

            function parkingBadgeClass(group) {
                group = String(group || '').toLowerCase();

                if (group.indexOf('lancer') !== -1) {
                    return 'badge-purple';
                }

                if (group.indexOf('haw') !== -1) {
                    return 'badge-info';
                }

                if (group.indexOf('anti-cap') !== -1) {
                    return 'badge-danger';
                }

                if (group.indexOf('mixed') !== -1) {
                    return 'badge-warning';
                }

                if (group.indexOf('dread') !== -1) {
                    return 'badge-dark';
                }

                if (group.indexOf('force auxiliary') !== -1) {
                    return 'badge-primary';
                }

                if (group.indexOf('command carrier') !== -1) {
                    return 'badge-info';
                }

                if (group.indexOf('carrier') !== -1 && group.indexOf('super') === -1) {
                    return 'badge-success';
                }

                if (group.indexOf('supercarrier') !== -1) {
                    return 'badge-warning';
                }

                if (group.indexOf('titan') !== -1) {
                    return 'badge-danger';
                }

                return 'badge-secondary';
            }

            function updateParkingRollup() {
                var systems = {};

                destroyRollupTable('#capital-tracker-parking-rollup');

                $.each(filteredHullNodes(), function (index, node) {
                    var $row = $(node);
                    var system = String($row.data('location-system') || 'Unknown');
                    var group = String($row.data('parking-group') || $row.data('ship-group') || 'Unknown');

                    if (!systems[system]) {
                        systems[system] = {
                            system: system,
                            hulls: 0,
                            groups: {}
                        };
                    }

                    systems[system].hulls += 1;
                    systems[system].groups[group] = (systems[system].groups[group] || 0) + 1;
                });

                var rows = Object.values(systems).sort(function (left, right) {
                    if (right.hulls !== left.hulls) {
                        return right.hulls - left.hulls;
                    }

                    return left.system.localeCompare(right.system);
                });

                var html = rows.map(function (system) {
                    var groups = Object.keys(system.groups).sort().map(function (group) {
                        return '<span class="badge ' + parkingBadgeClass(group) + ' mr-1 capital-tracker-parking-pill">' + escapeHtml(group) + ' ' + escapeHtml(system.groups[group]) + '</span>';
                    }).join('');

                    return '<tr>'
                        + '<td>' + escapeHtml(system.system) + '</td>'
                        + '<td>' + groups + '</td>'
                        + '<td class="text-right">' + escapeHtml(system.hulls) + '</td>'
                        + '</tr>';
                }).join('');

                $('#capital-tracker-parking-rollup tbody').html(html || '<tr><td colspan="3" class="text-center text-muted capital-tracker-rollup-empty">No hulls match the current filters.</td></tr>');

                capitalTrackerRollupTables.parking = initializeRollupTable('#capital-tracker-parking-rollup', {
                    order: [[2, 'desc'], [0, 'asc']],
                    columnDefs: [
                        { className: 'text-right', targets: [2] }
                    ]
                });
            }

            function normalizeFleetCharacterName(value) {
                return String(value || '').trim().replace(/\s+/g, ' ').toLowerCase();
            }

            function fleetCharacterNameFromLine(line) {
                return String(line || '').trim().split(/\t/)[0].trim();
            }

            function fleetCompositionFromLine(line) {
                var parts = String(line || '').trim().split(/\t/);
                var name = String(parts[0] || '').trim();

                if (!name) {
                    return null;
                }

                return {
                    name: name,
                    location: String(parts[1] || '').trim(),
                    ship_type: String(parts[2] || '').trim(),
                    ship_class: String(parts[3] || '').trim()
                };
            }

            function parseFleetCompositionRows() {
                var seen = {};

                return $('#capital-tracker-fleet-members').val()
                    .split(/\r?\n/)
                    .map(fleetCompositionFromLine)
                    .filter(function (row) {
                        var key = normalizeFleetCharacterName(row ? row.name : '');

                        if (!key || seen[key]) {
                            return false;
                        }

                        seen[key] = true;
                        return true;
                    });
            }

            function parseFleetCharacterNames() {
                var seen = {};

                return parseFleetCompositionRows()
                    .map(function (row) {
                        return row.name;
                    })
                    .filter(function (name) {
                        var key = normalizeFleetCharacterName(name);

                        if (!key || seen[key]) {
                            return false;
                        }

                        seen[key] = true;
                        return true;
                    });
            }

            function destroyFleetHelperTable(selector) {
                var $table = $(selector);

                if ($.fn.DataTable && $.fn.DataTable.isDataTable($table)) {
                    $table.DataTable().destroy();
                }
            }

            function initializeFleetHelperTables() {
                if (!$.fn.DataTable) {
                    return;
                }

                capitalTrackerFleetTables.parking = $('#capital-tracker-fleet-parking-table').DataTable({
                    paging: true,
                    pageLength: 10,
                    lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']],
                    autoWidth: false,
                    order: [[3, 'desc'], [0, 'asc'], [1, 'asc']],
                    columnDefs: [
                        { className: 'text-right', targets: [3] }
                    ],
                    language: {
                        zeroRecords: 'No systems found for this fleet.'
                    }
                });

                capitalTrackerFleetTables.hulls = $('#capital-tracker-fleet-hulls-table').DataTable({
                    paging: true,
                    pageLength: 25,
                    lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']],
                    autoWidth: false,
                    order: [[0, 'asc'], [1, 'asc'], [2, 'asc'], [3, 'asc']],
                    columnDefs: [
                        { orderable: false, searchable: false, targets: [8] }
                    ],
                    language: {
                        zeroRecords: 'No hulls found for this fleet.'
                    }
                });
            }

            function fleetFilterValue(selector) {
                return String($(selector).val() || '').toLowerCase();
            }

            @include('seat-capital-tracker::partials.fleet-helper-category-scripts')

            function populateFleetFilters(hulls) {
                var currentRegion = $('#capital-tracker-fleet-region-filter').val() || '';
                var currentSystem = $('#capital-tracker-fleet-system-filter').val() || '';
                var regions = {};
                var systems = {};

                hulls.forEach(function (hull) {
                    if (hull.location_region) {
                        regions[hull.location_region] = true;
                    }

                    if (hull.location_system) {
                        systems[hull.location_system] = true;
                    }
                });

                $('#capital-tracker-fleet-region-filter').html(
                    '<option value="">All regions</option>'
                    + Object.keys(regions).sort().map(function (region) {
                        return '<option value="' + escapeHtml(region) + '">' + escapeHtml(region) + '</option>';
                    }).join('')
                ).val(regions[currentRegion] ? currentRegion : '');

                $('#capital-tracker-fleet-system-filter').html(
                    '<option value="">All systems</option>'
                    + Object.keys(systems).sort().map(function (system) {
                        return '<option value="' + escapeHtml(system) + '">' + escapeHtml(system) + '</option>';
                    }).join('')
                ).val(systems[currentSystem] ? currentSystem : '');
            }

            function fleetTextMatches(hull, query) {
                if (!query) {
                    return true;
                }

                return [
                    hull.main_character_name,
                    hull.character_name,
                    hull.group_name,
                    hull.type_name,
                    hull.name,
                    hull.location,
                    hull.location_system,
                    hull.location_region,
                    fleetParkingGroup(hull),
                    (hull.doctrine_match || {}).name,
                    (hull.doctrine_match || {}).doctrine_name
                ].join(' ').toLowerCase().indexOf(query) !== -1;
            }

            function filteredFleetHulls() {
                var region = fleetFilterValue('#capital-tracker-fleet-region-filter');
                var system = fleetFilterValue('#capital-tracker-fleet-system-filter');
                var query = fleetFilterValue('#capital-tracker-fleet-text-filter');
                var categories = selectedFleetCategories();

                return capitalTrackerFleetHulls.filter(function (hull) {
                    if (categories.length === 0 || categories.indexOf(fleetHullCategory(hull)) === -1) {
                        return false;
                    }

                    if (region && String(hull.location_region || '').toLowerCase() !== region) {
                        return false;
                    }

                    if (system && String(hull.location_system || '').toLowerCase() !== system) {
                        return false;
                    }

                    return fleetTextMatches(hull, query);
                });
            }

            function renderFleetFilteredViews() {
                var hulls = filteredFleetHulls();

                destroyFleetHelperTable('#capital-tracker-fleet-parking-table');
                destroyFleetHelperTable('#capital-tracker-fleet-hulls-table');

                renderFleetParking(hulls);
                renderFleetPilotOptions(hulls);
                renderFleetHulls(hulls);
                renderFleetDoctrineSummary(hulls);
                initializeFleetHelperTables();
                initializeCapitalTrackerTooltips();
                updateFleetSelectedOptionState();
            }

            function resetFleetOptionsPage() {
                capitalTrackerFleetOptionsPage = 1;
            }

            function doctrineBadgeHtml(match) {
                match = match || {};

                if (match.matched) {
                    return '<span class="badge badge-success">' + escapeHtml(match.name || 'Doctrine') + ' - ' + escapeHtml(match.percent || 0) + '%</span>';
                }

                if (!match.has_doctrine) {
                    return '<span class="badge badge-dark">No Doctrine</span>';
                }

                return '<span class="badge badge-secondary">Not Doctrine - ' + escapeHtml(match.percent || 0) + '%</span>';
            }

            function hullLookupPayload(hull) {
                return {
                    character_id: hull.character_id,
                    item_id: hull.item_id || null,
                    source: hull.source || null,
                    type_id: hull.type_id || null
                };
            }

            function fleetFitPayload(hull) {
                return {
                    ship_type_id: hull.type_id,
                    ship_type_name: hull.type_name,
                    fitting_name: hull.name || hull.type_name,
                    items: [],
                    lookup: hullLookupPayload(hull)
                };
            }

            function fleetComparePayload(hull, fitPayload) {
                var match = hull.doctrine_match || {};

                return {
                    ship_type_name: hull.type_name,
                    ship_name: hull.name || hull.type_name,
                    doctrine_name: match.doctrine_name || match.name || 'Doctrine',
                    percent: match.percent || 0,
                    doctrine_fit: null,
                    doctrine_options: [],
                    current_fit: fitPayload,
                    diff: {},
                    lookup: hullLookupPayload(hull)
                };
            }

            function jsonAttr(payload) {
                return escapeHtml(JSON.stringify(payload || {}));
            }

            function fleetHullActions(hull) {
                var fitPayload = fleetFitPayload(hull);
                var comparePayload = fleetComparePayload(hull, fitPayload);
                var match = hull.doctrine_match || {};
                var html = '';

                if ((match.doctrine_options || []).length > 0 || match.has_doctrine) {
                    html += '<button type="button" class="btn btn-default btn-xs capital-tracker-compare-fit" data-compare="' + jsonAttr(comparePayload) + '" title="Compare doctrines">'
                        + '<i class="fas fa-list-ul"></i>'
                        + '</button> ';
                }

                html += '<button type="button" class="btn btn-default btn-xs capital-tracker-view-fit" data-fit="' + jsonAttr(fitPayload) + '" title="View current fit">'
                    + '<i class="fas fa-crosshairs"></i>'
                    + '</button>';

                return html;
            }

            function fleetDoctrineState(hull) {
                var match = hull.doctrine_match || {};

                if (match.matched) {
                    return 'ready';
                }

                if (match.has_doctrine) {
                    return 'not_doctrine';
                }

                return 'no_doctrine';
            }

            function fleetDoctrineStateLabel(state) {
                if (state === 'ready') {
                    return 'Doctrine Ready';
                }

                if (state === 'not_doctrine') {
                    return 'Not Doctrine';
                }

                return 'No Doctrine';
            }

            function fleetDoctrineStateBadge(state) {
                if (state === 'ready') {
                    return 'badge-success';
                }

                if (state === 'not_doctrine') {
                    return 'badge-secondary';
                }

                return 'badge-dark';
            }

            function pluralizeHull(count) {
                return count === 1 ? 'hull' : 'hulls';
            }

            function renderFleetDoctrineSummary(hulls) {
                var totals = {
                    ready: 0,
                    not_doctrine: 0,
                    no_doctrine: 0
                };
                var groups = {};

                hulls.forEach(function (hull) {
                    var state = fleetDoctrineState(hull);
                    var group = fleetParkingGroup(hull);

                    totals[state] += 1;

                    if (!groups[group]) {
                        groups[group] = {
                            ready: 0,
                            not_doctrine: 0,
                            no_doctrine: 0
                        };
                    }

                    groups[group][state] += 1;
                });

                $('.capital-tracker-fleet-summary-grid').html([
                    {
                        label: 'Total Hulls',
                        value: hulls.length,
                        tone: ''
                    },
                    {
                        label: 'Doctrine Ready',
                        value: totals.ready,
                        tone: 'text-success'
                    },
                    {
                        label: 'Not Doctrine',
                        value: totals.not_doctrine,
                        tone: 'text-warning'
                    },
                    {
                        label: 'No Doctrine',
                        value: totals.no_doctrine,
                        tone: 'text-muted'
                    }
                ].map(function (card) {
                    return '<div class="capital-tracker-fleet-summary-card rounded">'
                        + '<small class="text-muted">' + escapeHtml(card.label) + '</small>'
                        + '<strong class="' + card.tone + '">' + escapeHtml(card.value) + '</strong>'
                        + '</div>';
                }).join(''));

                var breakdown = [];

                Object.keys(groups).sort().forEach(function (group) {
                    ['ready', 'not_doctrine', 'no_doctrine'].forEach(function (state) {
                        var count = groups[group][state] || 0;

                        if (count <= 0) {
                            return;
                        }

                        breakdown.push('<span class="badge ' + fleetDoctrineStateBadge(state) + '">'
                            + escapeHtml(group) + ': '
                            + escapeHtml(count) + ' '
                            + escapeHtml(pluralizeHull(count)) + ' '
                            + escapeHtml(fleetDoctrineStateLabel(state))
                            + '</span>');
                    });
                });

                $('.capital-tracker-fleet-summary-breakdown').html(
                    breakdown.join('') || '<span class="text-muted">No capital hulls found for matched fleet accounts.</span>'
                );
            }

            function fleetPilotKey(hull) {
                return String(hull.character_id || hull.character_name || '');
            }

            function fleetOptionPill(hull, characterKey) {
                var state = fleetDoctrineState(hull);
                var location = hull.location_system || hull.location || 'Unknown';
                var region = hull.location_region ? ' / ' + hull.location_region : '';
                var label = fleetParkingGroup(hull) + ' - ' + (hull.type_name || 'Unknown Hull');
                var doctrine = fleetDoctrineStateLabel(state);
                var sacrifice = hull.fleet_sacrifice || null;
                var sacrificeHtml = sacrifice && sacrifice.ship_type
                    ? '<div class="small text-warning mt-1"><i class="fas fa-exchange-alt"></i> Exchanges ' + escapeHtml(sacrifice.ship_type) + (sacrifice.ship_class ? ' (' + escapeHtml(sacrifice.ship_class) + ')' : '') + '</div>'
                    : '';

                return '<button type="button" class="capital-tracker-fleet-option-pill rounded" data-character-key="' + escapeHtml(characterKey) + '" data-hull="' + jsonAttr(hull) + '">'
                    + '<div class="d-flex justify-content-between align-items-start">'
                    + '<strong>' + escapeHtml(label) + '</strong>'
                    + '<span class="badge ' + fleetDoctrineStateBadge(state) + ' ml-2">' + escapeHtml(doctrine) + '</span>'
                    + '</div>'
                    + '<div class="small text-muted mt-1">' + escapeHtml(location + region) + '</div>'
                    + '<div class="small text-muted">' + escapeHtml(hull.source === 'current_ship' ? 'Current Ship' : 'Asset') + (hull.name ? ' - ' + escapeHtml(hull.name) : '') + '</div>'
                    + sacrificeHtml
                    + '</button>';
            }

            function renderFleetPilotOptions(hulls) {
                var mains = {};
                var visibleCharacters = 0;
                var ignoredCharacters = 0;
                var totalHulls = 0;

                hulls.forEach(function (hull) {
                    var mainKey = String(hull.main_character_key || hull.main_character_id || hull.main_character_name || '-');
                    var characterKey = fleetPilotKey(hull);

                    if (!characterKey) {
                        return;
                    }

                    if (!mains[mainKey]) {
                        mains[mainKey] = {
                            key: mainKey,
                            name: hull.main_character_name || hull.main_character_id || '-',
                            characters: {},
                            hulls: 0
                        };
                    }

                    if (!mains[mainKey].characters[characterKey]) {
                        mains[mainKey].characters[characterKey] = {
                            key: characterKey,
                            name: hull.character_name || hull.character_id || '-',
                            hulls: []
                        };
                    }

                    mains[mainKey].characters[characterKey].hulls.push(hull);
                    mains[mainKey].hulls += 1;
                    totalHulls += 1;
                });

                var sortedMains = Object.values(mains).sort(function (left, right) {
                    if (right.hulls !== left.hulls) {
                        return right.hulls - left.hulls;
                    }

                    return String(left.name).localeCompare(String(right.name));
                });

                sortedMains.forEach(function (main) {
                    Object.values(main.characters).forEach(function (character) {
                        if (capitalTrackerIgnoredFleetCharacters[character.key]) {
                            ignoredCharacters += 1;
                        } else {
                            visibleCharacters += 1;
                        }
                    });
                });

                var pageSize = Math.max(1, parseInt(capitalTrackerFleetOptionsPageSize, 10) || 10);
                var totalPages = Math.max(1, Math.ceil(sortedMains.length / pageSize));

                if (capitalTrackerFleetOptionsPage > totalPages) {
                    capitalTrackerFleetOptionsPage = totalPages;
                }

                if (capitalTrackerFleetOptionsPage < 1) {
                    capitalTrackerFleetOptionsPage = 1;
                }

                var pageStart = (capitalTrackerFleetOptionsPage - 1) * pageSize;
                var pagedMains = sortedMains.slice(pageStart, pageStart + pageSize);
                var cards = pagedMains.map(function (main, index) {
                    var collapseId = 'capital-tracker-fleet-main-' + index;
                    var characters = Object.values(main.characters).sort(function (left, right) {
                        if (right.hulls.length !== left.hulls.length) {
                            return right.hulls.length - left.hulls.length;
                        }

                        return String(left.name).localeCompare(String(right.name));
                    });
                    var selected = characters.filter(function (character) {
                        return !capitalTrackerIgnoredFleetCharacters[character.key] && !!capitalTrackerSelectedFleetHulls[character.key];
                    }).length;
                    var ignored = characters.filter(function (character) {
                        return !!capitalTrackerIgnoredFleetCharacters[character.key];
                    }).length;
                    var body = characters.map(function (character) {
                        var isIgnored = !!capitalTrackerIgnoredFleetCharacters[character.key];
                        var options = character.hulls
                            .sort(function (left, right) {
                                return String(fleetParkingGroup(left)).localeCompare(String(fleetParkingGroup(right)))
                                    || String(left.type_name || '').localeCompare(String(right.type_name || ''));
                            })
                            .map(function (hull) {
                                return fleetOptionPill(hull, character.key);
                            })
                            .join('');

                        if (isIgnored) {
                            return '<div class="capital-tracker-fleet-character-row is-ignored" data-character-key="' + escapeHtml(character.key) + '">'
                                + '<div class="capital-tracker-fleet-character-meta">'
                                + '<div>'
                                + '<strong>' + escapeHtml(character.name) + '</strong>'
                                + '<div class="small text-muted">' + escapeHtml(character.hulls.length) + ' ' + escapeHtml(pluralizeHull(character.hulls.length)) + ' hidden from options</div>'
                                + '</div>'
                                + '</div>'
                                + '<div class="capital-tracker-fleet-ignored-note">'
                                + '<span class="text-muted"><i class="fas fa-eye-slash"></i> Ignored for this Fleet Helper run.</span>'
                                + '<button type="button" class="btn btn-default btn-xs capital-tracker-fleet-restore-character" data-character-key="' + escapeHtml(character.key) + '">'
                                + '<i class="fas fa-undo"></i> Restore'
                                + '</button>'
                                + '</div>'
                                + '</div>';
                        }

                        return '<div class="capital-tracker-fleet-character-row" data-character-key="' + escapeHtml(character.key) + '">'
                            + '<div class="capital-tracker-fleet-character-meta">'
                            + '<div>'
                            + '<strong>' + escapeHtml(character.name) + '</strong>'
                            + '<div class="small text-muted">' + escapeHtml(character.hulls.length) + ' ' + escapeHtml(pluralizeHull(character.hulls.length)) + ' available</div>'
                            + '</div>'
                            + '<button type="button" class="btn btn-default btn-xs capital-tracker-fleet-ignore-character" data-character-key="' + escapeHtml(character.key) + '" title="Hide this character from pilot options">'
                            + '<i class="fas fa-eye-slash"></i>'
                            + '</button>'
                            + '</div>'
                            + '<div class="capital-tracker-fleet-option-grid">' + options + '</div>'
                            + '</div>';
                    }).join('');

                    return '<div class="capital-tracker-fleet-main-card rounded">'
                        + '<button type="button" class="capital-tracker-fleet-main-header" data-toggle="collapse" data-target="#' + collapseId + '" aria-expanded="true" aria-controls="' + collapseId + '">'
                        + '<span><strong>' + escapeHtml(main.name) + '</strong><span class="text-muted ml-2">' + escapeHtml(characters.length) + ' pilots, ' + escapeHtml(main.hulls) + ' ' + escapeHtml(pluralizeHull(main.hulls)) + '</span></span>'
                        + '<span><span class="badge badge-warning capital-tracker-fleet-main-selected-count">' + escapeHtml(selected) + ' selected</span>'
                        + (ignored ? ' <span class="badge badge-secondary capital-tracker-fleet-main-ignored-count">' + escapeHtml(ignored) + ' ignored</span>' : '')
                        + '</span>'
                        + '</button>'
                        + '<div id="' + collapseId + '" class="collapse show">'
                        + body
                        + '</div>'
                        + '</div>';
                });

                $('.capital-tracker-fleet-pilot-options').html(cards.join('') || '<div class="text-muted mb-4">No pilot options match the current Fleet Helper filters.</div>');
                renderFleetPilotPagination(sortedMains.length, pageStart, Math.min(pageStart + pageSize, sortedMains.length), totalPages);
                $('.capital-tracker-fleet-options-count').text(
                    visibleCharacters + ' pilots, '
                    + ignoredCharacters + ' ignored, '
                    + totalHulls + ' ' + pluralizeHull(totalHulls)
                );

                updateFleetSelectedOptionState();
            }

            function renderFleetPilotPagination(totalAccounts, pageStart, pageEnd, totalPages) {
                if (totalAccounts <= 0) {
                    $('.capital-tracker-fleet-pagination').empty();
                    return;
                }

                $('.capital-tracker-fleet-pagination').html(
                    '<div class="text-muted">'
                    + 'Showing accounts ' + escapeHtml(pageStart + 1) + ' to ' + escapeHtml(pageEnd) + ' of ' + escapeHtml(totalAccounts)
                    + '</div>'
                    + '<div class="d-flex align-items-center flex-wrap">'
                    + '<label class="mb-0 mr-2 text-muted">Accounts per page'
                    + '<select class="form-control form-control-sm capital-tracker-fleet-page-size">'
                    + [5, 10, 25, 50].map(function (size) {
                        return '<option value="' + size + '"' + (size === capitalTrackerFleetOptionsPageSize ? ' selected' : '') + '>' + size + '</option>';
                    }).join('')
                    + '</select>'
                    + '</label>'
                    + '<div class="btn-group btn-group-sm" role="group" aria-label="Pilot option pages">'
                    + '<button type="button" class="btn btn-default capital-tracker-fleet-page-prev" ' + (capitalTrackerFleetOptionsPage <= 1 ? 'disabled' : '') + '><i class="fas fa-chevron-left"></i></button>'
                    + '<button type="button" class="btn btn-default disabled">Page ' + escapeHtml(capitalTrackerFleetOptionsPage) + ' / ' + escapeHtml(totalPages) + '</button>'
                    + '<button type="button" class="btn btn-default capital-tracker-fleet-page-next" ' + (capitalTrackerFleetOptionsPage >= totalPages ? 'disabled' : '') + '><i class="fas fa-chevron-right"></i></button>'
                    + '</div>'
                    + '</div>'
                );
            }

            function selectedFleetHulls() {
                return Object.keys(capitalTrackerSelectedFleetHulls).map(function (key) {
                    if (capitalTrackerIgnoredFleetCharacters[key]) {
                        return null;
                    }

                    return capitalTrackerSelectedFleetHulls[key];
                }).filter(Boolean);
            }

            function selectedFleetTotals(hulls) {
                var totals = {
                    ready: 0,
                    not_doctrine: 0,
                    no_doctrine: 0,
                    groups: {}
                };

                hulls.forEach(function (hull) {
                    var state = fleetDoctrineState(hull);
                    var group = fleetParkingGroup(hull);

                    totals[state] += 1;
                    totals.groups[group] = (totals.groups[group] || 0) + 1;
                });

                return totals;
            }

            function renderFleetSelectedSummary() {
                var hulls = selectedFleetHulls();
                var totals = selectedFleetTotals(hulls);

                $('#capital-tracker-copy-selected-capitals, #capital-tracker-fleet-access-list').prop('disabled', hulls.length === 0);

                $('.capital-tracker-fleet-selected-grid').html([
                    {
                        label: 'Selected Capitals',
                        value: hulls.length,
                        tone: ''
                    },
                    {
                        label: 'Doctrine Ready',
                        value: totals.ready,
                        tone: 'text-success'
                    },
                    {
                        label: 'Not Doctrine',
                        value: totals.not_doctrine,
                        tone: 'text-warning'
                    },
                    {
                        label: 'No Doctrine',
                        value: totals.no_doctrine,
                        tone: 'text-muted'
                    }
                ].map(function (card) {
                    return '<div class="capital-tracker-fleet-summary-card rounded">'
                        + '<small class="text-muted">' + escapeHtml(card.label) + '</small>'
                        + '<strong class="' + card.tone + '">' + escapeHtml(card.value) + '</strong>'
                        + '</div>';
                }).join(''));

                var breakdown = Object.keys(totals.groups).sort().map(function (group) {
                    var count = totals.groups[group];

                    return '<span class="badge ' + parkingBadgeClass(group) + '">'
                        + escapeHtml(group) + ': '
                        + escapeHtml(count) + ' '
                        + escapeHtml(pluralizeHull(count))
                        + '</span>';
                });

                $('.capital-tracker-fleet-selected-breakdown').html(
                    breakdown.join('') || '<span class="text-muted">Click one option per pilot to plan selected capitals.</span>'
                );

                renderFleetExchangeSummary(hulls);
            }

            function renderFleetExchangeSummary(hulls) {
                var exchanges = hulls.filter(function (hull) {
                    return hull.fleet_sacrifice && hull.fleet_sacrifice.ship_type;
                });
                var wasOpen = $('#capital-tracker-fleet-exchange-collapse').hasClass('show');

                if (!exchanges.length) {
                    $('.capital-tracker-fleet-exchange-summary').empty();
                    return;
                }

                $('.capital-tracker-fleet-exchange-summary').html(
                    '<button type="button" class="capital-tracker-fleet-exchange-header rounded" data-toggle="collapse" data-target="#capital-tracker-fleet-exchange-collapse" aria-expanded="' + (wasOpen ? 'true' : 'false') + '" aria-controls="capital-tracker-fleet-exchange-collapse">'
                    + '<span><strong>Exchanges</strong><span class="badge badge-warning ml-2">' + escapeHtml(exchanges.length) + '</span></span>'
                    + '<span class="text-muted"><i class="fas fa-chevron-down"></i></span>'
                    + '</button>'
                    + '<div id="capital-tracker-fleet-exchange-collapse" class="collapse' + (wasOpen ? ' show' : '') + '">'
                    + '<div class="capital-tracker-fleet-exchange-body rounded-bottom">'
                    + '<div class="table-responsive">'
                    + '<table class="table table-sm table-hover">'
                    + '<thead><tr><th>Character</th><th>Gives Up</th><th>Selected Capital</th><th>System</th></tr></thead>'
                    + '<tbody>'
                    + exchanges.sort(function (left, right) {
                        return String(left.character_name || left.character_id || '').localeCompare(String(right.character_name || right.character_id || ''));
                    }).map(function (hull) {
                        var sacrifice = hull.fleet_sacrifice || {};
                        var givesUp = sacrifice.ship_type || '-';
                        var selected = hull.type_name || 'Unknown Capital';

                        if (sacrifice.ship_class) {
                            givesUp += ' (' + sacrifice.ship_class + ')';
                        }

                        if (hull.name) {
                            selected += ' - ' + hull.name;
                        }

                        return '<tr>'
                            + '<td class="text-nowrap">' + escapeHtml(hull.character_name || hull.character_id || '-') + '</td>'
                            + '<td class="text-warning">' + escapeHtml(givesUp) + '</td>'
                            + '<td>' + escapeHtml(selected) + '</td>'
                            + '<td class="text-nowrap">' + escapeHtml(hull.location_system || hull.location || 'Unknown') + '</td>'
                            + '</tr>';
                    }).join('')
                    + '</tbody></table></div>'
                    + '</div>'
                    + '</div>'
                );
            }

            function selectedCapitalExportText() {
                return selectedFleetHulls()
                    .sort(function (left, right) {
                        return String(left.character_name || left.character_id || '').localeCompare(String(right.character_name || right.character_id || ''))
                            || String(left.location_system || left.location || '').localeCompare(String(right.location_system || right.location || ''))
                            || String(left.type_name || '').localeCompare(String(right.type_name || ''));
                    })
                    .map(function (hull) {
                        var character = hull.character_name || hull.character_id || '-';
                        var system = hull.location_system || hull.location || 'Unknown';
                        var selection = hull.type_name || 'Unknown Capital';
                        var match = hull.doctrine_match || {};
                        var sacrifice = hull.fleet_sacrifice || null;

                        if (hull.dread_weapon_profile && hull.dread_weapon_profile.label) {
                            selection += ' (' + hull.dread_weapon_profile.label + ')';
                        }

                        if (hull.name) {
                            selection += ' - ' + hull.name;
                        }

                        if (match.name) {
                            selection += ' [' + match.name + (match.percent ? ' ' + match.percent + '%' : '') + ']';
                        } else if (match.has_doctrine) {
                            selection += ' [Not Doctrine' + (match.percent ? ' ' + match.percent + '%' : '') + ']';
                        } else {
                            selection += ' [No Doctrine]';
                        }

                        if (sacrifice && sacrifice.ship_type) {
                            selection += ' - exchanges ' + sacrifice.ship_type;
                        }

                        return character + ' - ' + system + ' - ' + selection;
                    })
                    .join("\n");
            }

            function accessPilotKey(pilot) {
                return String(pilot.character_id || pilot.character_name || '').toLowerCase();
            }

            function accessGroupKey(prefix, id, name) {
                return prefix + ':' + (id || String(name || '').toLowerCase());
            }

            function knownAccessName(name) {
                name = String(name || '').trim();

                return name && name.toLowerCase() !== 'unknown' ? name : '';
            }

            function uniqueAccessPilots(pilots) {
                var byCharacter = {};

                pilots.forEach(function (pilot) {
                    var key = accessPilotKey(pilot);

                    if (!key) {
                        return;
                    }

                    byCharacter[key] = {
                        character_id: pilot.character_id || '',
                        character_name: pilot.character_name || pilot.character_id || '-',
                        corporation_id: pilot.corporation_id || '',
                        corporation_name: knownAccessName(pilot.corporation_name),
                        alliance_id: pilot.alliance_id || '',
                        alliance_name: knownAccessName(pilot.alliance_name)
                    };
                });

                return Object.values(byCharacter);
            }

            function accessListFromPilots(pilots) {
                pilots = uniqueAccessPilots(pilots);

                var minimumCorpPilots = 2;
                var minimumAllianceCorps = 2;
                var covered = {};
                var rows = [];
                var allianceGroups = {};
                var corpGroups = {};

                pilots.forEach(function (pilot) {
                    if (pilot.alliance_name) {
                        var allianceKey = accessGroupKey('alliance', pilot.alliance_id, pilot.alliance_name);

                        if (!allianceGroups[allianceKey]) {
                            allianceGroups[allianceKey] = {
                                id: pilot.alliance_id,
                                name: pilot.alliance_name,
                                pilots: [],
                                corps: {}
                            };
                        }

                        allianceGroups[allianceKey].pilots.push(pilot);

                        if (pilot.corporation_id || pilot.corporation_name) {
                            allianceGroups[allianceKey].corps[accessGroupKey('corp', pilot.corporation_id, pilot.corporation_name)] = pilot.corporation_name || ('Corporation #' + pilot.corporation_id);
                        }
                    }
                });

                Object.values(allianceGroups).forEach(function (alliance) {
                    var corpCount = Object.keys(alliance.corps).length;

                    if (corpCount < minimumAllianceCorps) {
                        return;
                    }

                    alliance.pilots.forEach(function (pilot) {
                        covered[accessPilotKey(pilot)] = true;
                    });

                    rows.push({
                        type: 'Alliance',
                        name: alliance.name,
                        pilots: alliance.pilots.length,
                        covered: corpCount + ' corps'
                    });
                });

                pilots.forEach(function (pilot) {
                    if (covered[accessPilotKey(pilot)]) {
                        return;
                    }

                    if (!pilot.corporation_name) {
                        return;
                    }

                    var corpKey = accessGroupKey('corp', pilot.corporation_id, pilot.corporation_name);

                    if (!corpGroups[corpKey]) {
                        corpGroups[corpKey] = {
                            id: pilot.corporation_id,
                            name: pilot.corporation_name,
                            pilots: []
                        };
                    }

                    corpGroups[corpKey].pilots.push(pilot);
                });

                Object.values(corpGroups).forEach(function (corp) {
                    if (corp.pilots.length < minimumCorpPilots) {
                        return;
                    }

                    corp.pilots.forEach(function (pilot) {
                        covered[accessPilotKey(pilot)] = true;
                    });

                    rows.push({
                        type: 'Corporation',
                        name: corp.name,
                        pilots: corp.pilots.length,
                        covered: corp.pilots.length + ' pilots'
                    });
                });

                pilots.forEach(function (pilot) {
                    if (covered[accessPilotKey(pilot)]) {
                        return;
                    }

                    rows.push({
                        type: 'Character',
                        name: pilot.character_name,
                        pilots: 1,
                        covered: pilot.corporation_name || pilot.alliance_name || '-'
                    });
                });

                return rows.sort(function (left, right) {
                    var order = { Alliance: 0, Corporation: 1, Character: 2 };

                    return (order[left.type] - order[right.type])
                        || String(left.name).localeCompare(String(right.name));
                });
            }

            function dashboardAccessPilots() {
                return filteredHullNodes().map(function (node) {
                    var $row = $(node);

                    return {
                        character_id: $row.data('character-id'),
                        character_name: $row.data('character-name'),
                        corporation_id: $row.data('corporation-id'),
                        corporation_name: $row.data('corporation-name'),
                        alliance_id: $row.data('alliance-id'),
                        alliance_name: $row.data('alliance-name')
                    };
                });
            }

            function renderAccessListModal(title, pilots) {
                var rows = accessListFromPilots(pilots);
                var uniquePilots = uniqueAccessPilots(pilots);
                var copyText = rows.map(function (row) {
                    return row.name;
                }).join("\n");

                $('#capital-tracker-access-list-modal-title').text(title);
                $('.capital-tracker-access-list-summary').text(
                    rows.length
                        ? rows.length + ' access list ' + (rows.length === 1 ? 'entry' : 'entries') + ' covering ' + uniquePilots.length + ' unique ' + (uniquePilots.length === 1 ? 'pilot' : 'pilots') + '.'
                        : 'No capital pilots found for this view.'
                );
                $('#capital-tracker-access-list-table tbody').html(rows.map(function (row) {
                    return '<tr>'
                        + '<td class="text-nowrap">' + escapeHtml(row.type) + '</td>'
                        + '<td><strong>' + escapeHtml(row.name) + '</strong></td>'
                        + '<td class="text-right">' + escapeHtml(row.pilots) + '</td>'
                        + '<td>' + escapeHtml(row.covered) + '</td>'
                        + '</tr>';
                }).join('') || '<tr><td colspan="4" class="text-center text-muted">No access list entries found.</td></tr>');
                $('#capital-tracker-access-list-copy').val(copyText);
                $('#capital-tracker-copy-access-list').prop('disabled', !copyText);
                $('#capital-tracker-access-list-modal').toggleClass('capital-tracker-stacked-modal', $('#capital-tracker-fleet-helper-modal').hasClass('show')).modal('show');
            }

            function copyTextToClipboard(text) {
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    return navigator.clipboard.writeText(text);
                }

                return new Promise(function (resolve, reject) {
                    var textarea = document.createElement('textarea');

                    textarea.value = text;
                    textarea.setAttribute('readonly', 'readonly');
                    textarea.style.position = 'fixed';
                    textarea.style.left = '-9999px';
                    document.body.appendChild(textarea);
                    textarea.select();

                    try {
                        document.execCommand('copy') ? resolve() : reject(new Error('Copy failed.'));
                    } catch (error) {
                        reject(error);
                    } finally {
                        document.body.removeChild(textarea);
                    }
                });
            }

            function updateFleetSelectedOptionState() {
                $('.capital-tracker-fleet-option-pill').each(function () {
                    var $option = $(this);
                    var characterKey = String($option.data('character-key') || '');
                    var hull = dataJson($option, 'hull', {}) || {};
                    var selected = capitalTrackerSelectedFleetHulls[characterKey];
                    var isSelected = selected && String(selected.item_id || selected.type_id || selected.name || '') === String(hull.item_id || hull.type_id || hull.name || '');

                    $option.toggleClass('is-selected', !!isSelected);
                    $option.attr('aria-pressed', isSelected ? 'true' : 'false');
                });

                $('.capital-tracker-fleet-main-card').each(function () {
                    var selectedCount = 0;

                    $(this).find('.capital-tracker-fleet-character-row').each(function () {
                        var characterKey = String($(this).data('character-key') || '');

                        if (characterKey && !capitalTrackerIgnoredFleetCharacters[characterKey] && capitalTrackerSelectedFleetHulls[characterKey]) {
                            selectedCount += 1;
                        }
                    });

                    $(this).find('.capital-tracker-fleet-main-selected-count').text(selectedCount + ' selected');
                });

                renderFleetSelectedSummary();
            }

            function renderFleetParking(hulls) {
                var systems = {};

                hulls.forEach(function (hull) {
                    var system = hull.location_system || 'Unknown';
                    var region = hull.location_region || 'Unknown';
                    var group = fleetParkingGroup(hull);

                    if (!systems[system]) {
                        systems[system] = {
                            system: system,
                            region: region,
                            hulls: 0,
                            groups: {}
                        };
                    }

                    systems[system].hulls += 1;
                    systems[system].groups[group] = (systems[system].groups[group] || 0) + 1;
                });

                var rows = Object.values(systems).sort(function (left, right) {
                    if (right.hulls !== left.hulls) {
                        return right.hulls - left.hulls;
                    }

                    return left.system.localeCompare(right.system);
                });

                $('#capital-tracker-fleet-parking-table tbody').html(rows.map(function (system) {
                    var groups = Object.keys(system.groups).sort().map(function (group) {
                        return '<span class="badge ' + parkingBadgeClass(group) + ' mr-1 capital-tracker-parking-pill">' + escapeHtml(group) + ' ' + escapeHtml(system.groups[group]) + '</span>';
                    }).join('');

                    return '<tr>'
                        + '<td>' + escapeHtml(system.region) + '</td>'
                        + '<td>' + escapeHtml(system.system) + '</td>'
                        + '<td>' + groups + '</td>'
                        + '<td class="text-right">' + escapeHtml(system.hulls) + '</td>'
                        + '</tr>';
                }).join(''));
            }

            function renderFleetHulls(hulls) {
                $('#capital-tracker-fleet-hulls-table tbody').html(hulls.map(function (hull) {
                    var location = escapeHtml(hull.location || 'Unknown');
                    var shipClass = escapeHtml(hull.group_name || '-');
                    var source = escapeHtml(hull.source === 'current_ship' ? 'Current Ship' : 'Asset');

                    if (hull.location_system) {
                        location += '<div class="small text-muted">' + escapeHtml(hull.location_system) + '</div>';
                    }

                    if (hull.dread_weapon_profile && hull.dread_weapon_profile.label) {
                        shipClass += ' <span class="badge ' + escapeHtml(hull.dread_weapon_profile.badge || 'badge-secondary') + ' ml-1">' + escapeHtml(hull.dread_weapon_profile.label) + '</span>';
                    }

                    if (hull.fleet_sacrifice && hull.fleet_sacrifice.ship_type) {
                        source += '<div class="small text-warning"><i class="fas fa-exchange-alt"></i> Exchanges ' + escapeHtml(hull.fleet_sacrifice.ship_type) + '</div>';
                    }

                    return '<tr>'
                        + '<td class="text-nowrap">' + escapeHtml(hull.main_character_name || hull.main_character_id || '-') + '</td>'
                        + '<td class="text-nowrap"><strong>' + escapeHtml(hull.character_name || hull.character_id || '-') + '</strong></td>'
                        + '<td class="text-nowrap">' + shipClass + '</td>'
                        + '<td class="text-nowrap"><strong>' + escapeHtml(hull.type_name || '-') + '</strong></td>'
                        + '<td>' + escapeHtml(hull.name || '-') + '</td>'
                        + '<td>' + location + '</td>'
                        + '<td class="text-nowrap">' + source + '</td>'
                        + '<td class="text-nowrap">' + doctrineBadgeHtml(hull.doctrine_match) + '</td>'
                        + '<td class="text-right text-nowrap">' + fleetHullActions(hull) + '</td>'
                        + '</tr>';
                }).join(''));
            }

            function runFleetHelper() {
                var names = parseFleetCharacterNames();
                var composition = parseFleetCompositionRows();
                var $button = $('#capital-tracker-run-fleet-helper');

                destroyFleetHelperTable('#capital-tracker-fleet-parking-table');
                destroyFleetHelperTable('#capital-tracker-fleet-hulls-table');
                $('#capital-tracker-fleet-parking-table tbody, #capital-tracker-fleet-hulls-table tbody').empty();
                $('.capital-tracker-fleet-pilot-options').empty();
                capitalTrackerSelectedFleetHulls = {};
                capitalTrackerIgnoredFleetCharacters = {};
                resetFleetOptionsPage();
                resetFleetCategoriesToDefault();
                capitalTrackerFleetHulls = [];
                $('#capital-tracker-fleet-region-filter, #capital-tracker-fleet-system-filter').html('<option value="">All</option>').val('');
                $('#capital-tracker-fleet-text-filter').val('');
                $('.capital-tracker-fleet-summary-grid, .capital-tracker-fleet-summary-breakdown, .capital-tracker-fleet-selected-grid, .capital-tracker-fleet-selected-breakdown, .capital-tracker-fleet-exchange-summary, .capital-tracker-fleet-pagination').empty();
                $('#capital-tracker-copy-selected-capitals, #capital-tracker-fleet-access-list').prop('disabled', true);
                $('.capital-tracker-fleet-helper-results').show();
                $('.capital-tracker-fleet-helper-unmatched').hide().empty();

                if (!names.length) {
                    $('.capital-tracker-fleet-helper-summary').text('Paste at least one fleet member.');
                    renderFleetSelectedSummary();
                    initializeFleetHelperTables();
                    return;
                }

                $('.capital-tracker-fleet-helper-summary').text('Checking fleet...');
                $button.prop('disabled', true);

                $.ajax({
                    method: 'POST',
                    url: '{{ route('capital-tracker.fleet-helper') }}',
                    data: {
                        _token: '{{ csrf_token() }}',
                        characters: names,
                        fleet_composition: composition
                    }
                }).done(function (response) {
                    var hulls = (response.hulls || []).sort(function (left, right) {
                        return String(left.main_character_name || left.main_character_id || '').localeCompare(String(right.main_character_name || right.main_character_id || ''))
                            || String(left.character_name || left.character_id || '').localeCompare(String(right.character_name || right.character_id || ''))
                            || String(left.group_name || '').localeCompare(String(right.group_name || ''))
                            || String(left.type_name || '').localeCompare(String(right.type_name || ''));
                    });

                    capitalTrackerFleetHulls = hulls;
                    populateFleetFilters(capitalTrackerFleetHulls);
                    renderFleetFilteredViews();

                    $('.capital-tracker-fleet-helper-summary').text(
                        (response.requested || names.length) + ' pasted, '
                        + (response.matched || 0) + ' matched, '
                        + (response.accounts || 0) + ' accounts, '
                        + hulls.length + ' hulls'
                    );

                    if ((response.unmatched || []).length > 0) {
                        $('.capital-tracker-fleet-helper-unmatched')
                            .html('<strong>Not found in SeAT:</strong> ' + escapeHtml(response.unmatched.join(', ')))
                            .show();
                    }

                    initializeCapitalTrackerTooltips();
                }).fail(function () {
                    $('.capital-tracker-fleet-helper-summary').text('Fleet Helper failed to load.');
                    $('.capital-tracker-fleet-pilot-options').empty();
                    $('#capital-tracker-fleet-hulls-table tbody').html('');
                    initializeFleetHelperTables();
                }).always(function () {
                    $button.prop('disabled', false);
                });
            }

            function updateSummaryMetrics() {
                var hullNodes = filteredHullNodes();
                var readinessNodes = filteredReadinessNodes();
                var hullAccounts = {};
                var hullCharacters = {};
                var readinessAccounts = {};
                var readinessCharacters = {};
                var capitalHulls = 0;
                var supercarriers = 0;
                var titans = 0;

                $.each(readinessNodes, function (index, node) {
                    var $row = $(node);
                    var characterId = String($row.data('character-id') || '');
                    var accountKey = String($row.data('main-character-key') || characterId);

                    if (characterId) {
                        readinessCharacters[characterId] = true;
                    }

                    if (accountKey) {
                        readinessAccounts[accountKey] = true;
                    }
                });

                $.each(hullNodes, function (index, node) {
                    var $row = $(node);
                    var characterId = String($row.data('character-id') || '');
                    var accountKey = String($row.data('main-character-key') || characterId);
                    var shipClass = String($row.data('ship-class') || '');
                    var shipGroup = String($row.data('ship-group') || '');

                    if (characterId) {
                        hullCharacters[characterId] = true;
                    }

                    if (accountKey) {
                        hullAccounts[accountKey] = true;
                    }

                    if (shipClass === 'capital') {
                        capitalHulls += 1;
                    }

                    if (shipGroup === 'Supercarrier') {
                        supercarriers += 1;
                    }

                    if (shipGroup === 'Titan') {
                        titans += 1;
                    }
                });

                var skillAccountCount = ($('#ship_group').val() || $('#location_system').val()) ? Object.keys(hullAccounts).length : Object.keys(readinessAccounts).length;
                var skillCharacterCount = ($('#ship_group').val() || $('#location_system').val()) ? Object.keys(hullCharacters).length : Object.keys(readinessCharacters).length;

                $('#capital-tracker-metric-pilots').text(skillAccountCount + ' / ' + skillCharacterCount);
                $('#capital-tracker-metric-capital-hulls').text(capitalHulls);
                $('#capital-tracker-metric-super-hulls').text(supercarriers + ' / ' + titans);
                $('#capital-tracker-metric-pilots-with-hulls').text(Object.keys(hullAccounts).length + ' / ' + Object.keys(hullCharacters).length);
                $('#capital-tracker-metric-total-hulls').text(hullNodes.length);
            }

            function updateDashboardRollups() {
                updateSummaryMetrics();
                updatePilotRollup();
                updateParkingRollup();
            }

            function initializeCompareTables() {
                if (!$.fn.DataTable) {
                    return;
                }

                $('.capital-tracker-compare-table').each(function () {
                    var $table = $(this);
                    var sectionKey = $table.data('section-key');

                    if ($.fn.DataTable.isDataTable($table)) {
                        $table.DataTable().columns.adjust();
                        return;
                    }

                    $table.DataTable({
                        paging: true,
                        pageLength: 10,
                        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']],
                        autoWidth: false,
                        searching: true,
                        ordering: true,
                        order: [[1, 'asc']],
                        columnDefs: [
                            { orderable: false, searchable: false, targets: [0] },
                            { className: 'text-right', targets: (sectionKey === 'correct' || sectionKey === 'misplaced') ? [4] : [2, 3, 4] }
                        ],
                        language: {
                            zeroRecords: 'No items match this search.'
                        }
                    });
                });
            }

            function renderCompareModal(compare) {
                var selected = selectedDoctrine(compare);
                var diff = selected.diff || {};
                var mismatchRows = combineMismatchRows(diff);
                var doctrineFit = selected.doctrine_fit || compare.doctrine_fit || {};
                var currentFit = compare.current_fit || {};
                var doctrineQuantityMap = fitQuantityMap(doctrineFit.items || []);
                var currentQuantityMap = fitQuantityMap(currentFit.items || []);
                var html = '<div class="mb-3">'
                    + '<div><strong>' + escapeHtml(compare.ship_name || compare.ship_type_name || 'Ship') + '</strong></div>'
                    + '<div class="text-muted">Compared with ' + escapeHtml(selected.doctrine_name || selected.name || compare.doctrine_name || 'Doctrine') + ' - ' + escapeHtml(selected.percent || 0) + '% match</div>'
                    + '</div>';

                html += renderDoctrineSelector(compare, selected);

                html += '<div class="capital-tracker-compare-fit-grid">'
                    + renderFitColumn('Doctrine Fit', doctrineFit, currentQuantityMap, 'Found on current fit', 'Missing from current fit')
                    + renderFitColumn('Current Fit', currentFit, doctrineQuantityMap, 'Matches doctrine', 'Not part of this doctrine')
                    + '</div>';

                html += renderCorrectSection(diff.correct);
                html += renderLocationSection('Modules in wrong location', diff.misplaced, 'misplaced');
                html += renderCompareSection('Missing items', diff.missing, 'missing', true);
                html += renderCompareSection('Mismatched items', mismatchRows, 'mismatched', true);
                html += renderCompareSection('Extra items', diff.extra, 'extra', false);

                if (html.indexOf('<table') === -1) {
                    html += '<div class="text-success">Current fit matches this doctrine exactly.</div>';
                }

                return html;
            }

            function showCompareModal(compare) {
                var options = doctrineOptions(compare);

                compare.selected_doctrine_id = options[0] ? options[0].doctrine_id : null;

                $('#capital-tracker-compare-modal').data('compare', compare);
                $('#capital-tracker-compare-modal-title').text((compare.ship_type_name || 'Ship') + ' Doctrine Comparison');
                $('.capital-tracker-compare-body').html(renderCompareModal(compare));
                $('#capital-tracker-compare-modal').addClass('capital-tracker-stacked-modal');

                if ($('#capital-tracker-compare-modal').hasClass('show')) {
                    initializeCompareTables();
                } else {
                    $('#capital-tracker-compare-modal').one('shown.bs.modal', initializeCompareTables).modal('show');
                }
            }

            function hydrateComparePayload(compare) {
                var lookup = compare.lookup || (compare.current_fit ? compare.current_fit.lookup : null);

                if (!lookup && (!compare.current_fit || !compare.current_fit.ship_type_id)) {
                    return $.Deferred().resolve(compare).promise();
                }

                return $.ajax({
                    method: 'POST',
                    url: '{{ route('capital-tracker.compare-fit') }}',
                    data: {
                        _token: '{{ csrf_token() }}',
                        ship_type_name: compare.ship_type_name || '',
                        ship_name: compare.ship_name || '',
                        lookup: lookup || null,
                        current_fit: compare.current_fit || null
                    }
                }).then(function (response) {
                    return response.compare || compare;
                }, function () {
                    return compare;
                });
            }

            function hydrateFitPayload(fit) {
                if (!fit || !fit.lookup || (fit.items && fit.items.length)) {
                    return $.Deferred().resolve(fit || {}).promise();
                }

                return $.ajax({
                    method: 'POST',
                    url: '{{ route('capital-tracker.fit') }}',
                    data: {
                        _token: '{{ csrf_token() }}',
                        lookup: fit.lookup
                    }
                }).then(function (response) {
                    return response.fit || fit;
                }, function () {
                    return fit;
                });
            }

            function downloadText(filename, text) {
                var blob = new Blob([text], { type: 'text/plain;charset=utf-8' });
                var url = URL.createObjectURL(blob);
                var link = document.createElement('a');

                link.href = url;
                link.download = filename;
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                URL.revokeObjectURL(url);
            }

            var readinessTable = initializeCapitalTrackerTable('#capital-tracker-readiness-table', {
                order: [[0, 'asc'], [1, 'asc']],
                stateSaveParams: function (settings, data) {
                    data.capitalTrackerSchema = 3;
                    data.capitalTrackerTable = 'readiness';
                },
                stateLoadParams: function (settings, data) {
                    return data.capitalTrackerSchema === 3 && data.capitalTrackerTable === 'readiness';
                }
            });

            var hullsTable = initializeCapitalTrackerTable('#capital-tracker-hulls-table', {
                order: [[0, 'asc'], [1, 'asc'], [2, 'asc'], [3, 'asc']],
                pageLength: 50,
                columnDefs: [
                    { orderable: false, searchable: false, targets: [8] }
                ],
                stateSaveParams: function (settings, data) {
                    data.capitalTrackerSchema = 4;
                    data.capitalTrackerTable = 'hulls';
                },
                stateLoadParams: function (settings, data) {
                    return data.capitalTrackerSchema === 4 && data.capitalTrackerTable === 'hulls';
                }
            });

            capitalTrackerTables = [readinessTable, hullsTable].filter(Boolean);
            $('.capital-tracker-data-table').on('draw.dt', initializeCapitalTrackerTooltips);
            $('#capital-tracker-readiness-table').on('draw.dt', updateSummaryMetrics);
            $('#capital-tracker-hulls-table').on('draw.dt', updateDashboardRollups);
            applyCapitalTrackerFilters();

            if (!hullsTable) {
                updateDashboardRollups();
            }

            initializeCapitalTrackerTooltips();

            $('#capital-tracker-filters').on('submit', function (event) {
                event.preventDefault();
                applyCapitalTrackerFilters();
            });

            $('#class, #ownership, #ship_group, #location_system').on('change', applyCapitalTrackerFilters);

            $('#capital-tracker-run-fleet-helper').on('click', runFleetHelper);

            $('#capital-tracker-fleet-region-filter, #capital-tracker-fleet-system-filter').on('change', function () {
                resetFleetOptionsPage();
                renderFleetFilteredViews();
            });
            $('#capital-tracker-fleet-text-filter').on('input', function () {
                resetFleetOptionsPage();
                renderFleetFilteredViews();
            });
            $(document).on('change', '.capital-tracker-fleet-category', function () {
                resetFleetOptionsPage();
                renderFleetFilteredViews();
            });
            $(document).on('click', '#capital-tracker-fleet-categories-all', function () {
                $('.capital-tracker-fleet-category').prop('checked', true);
                resetFleetOptionsPage();
                renderFleetFilteredViews();
            });
            $(document).on('click', '#capital-tracker-fleet-categories-default', function () {
                resetFleetCategoriesToDefault();
                resetFleetOptionsPage();
                renderFleetFilteredViews();
            });

            $('#capital-tracker-fleet-members').on('keydown', function (event) {
                if ((event.ctrlKey || event.metaKey) && event.key === 'Enter') {
                    event.preventDefault();
                    runFleetHelper();
                }
            });

            $(document).on('click', '.capital-tracker-fleet-option-pill', function () {
                var $option = $(this);
                var characterKey = String($option.data('character-key') || '');
                var hull = dataJson($option, 'hull', {}) || {};
                var selected = capitalTrackerSelectedFleetHulls[characterKey];
                var selectedKey = selected ? String(selected.item_id || selected.type_id || selected.name || '') : '';
                var hullKey = String(hull.item_id || hull.type_id || hull.name || '');

                if (!characterKey) {
                    return;
                }

                if (capitalTrackerIgnoredFleetCharacters[characterKey]) {
                    return;
                }

                if (selectedKey && selectedKey === hullKey) {
                    delete capitalTrackerSelectedFleetHulls[characterKey];
                } else {
                    capitalTrackerSelectedFleetHulls[characterKey] = hull;
                }

                updateFleetSelectedOptionState();
            });

            $(document).on('click', '.capital-tracker-fleet-page-prev', function () {
                if (capitalTrackerFleetOptionsPage <= 1) {
                    return;
                }

                capitalTrackerFleetOptionsPage -= 1;
                renderFleetPilotOptions(filteredFleetHulls());
            });

            $(document).on('click', '.capital-tracker-fleet-page-next', function () {
                capitalTrackerFleetOptionsPage += 1;
                renderFleetPilotOptions(filteredFleetHulls());
            });

            $(document).on('change', '.capital-tracker-fleet-page-size', function () {
                capitalTrackerFleetOptionsPageSize = parseInt($(this).val(), 10) || 10;
                resetFleetOptionsPage();
                renderFleetPilotOptions(filteredFleetHulls());
            });

            $(document).on('click', '.capital-tracker-fleet-ignore-character', function () {
                var characterKey = String($(this).data('character-key') || '');

                if (!characterKey) {
                    return;
                }

                capitalTrackerIgnoredFleetCharacters[characterKey] = true;
                delete capitalTrackerSelectedFleetHulls[characterKey];
                renderFleetPilotOptions(filteredFleetHulls());
            });

            $(document).on('click', '.capital-tracker-fleet-restore-character', function () {
                var characterKey = String($(this).data('character-key') || '');

                if (!characterKey) {
                    return;
                }

                delete capitalTrackerIgnoredFleetCharacters[characterKey];
                renderFleetPilotOptions(filteredFleetHulls());
            });

            $(document).on('click', '#capital-tracker-copy-selected-capitals', function () {
                var text = selectedCapitalExportText();
                var count = selectedFleetHulls().length;

                if (!text) {
                    return;
                }

                copyTextToClipboard(text).then(function () {
                    $('.capital-tracker-fleet-helper-summary').text('Copied ' + count + ' selected capital ' + (count === 1 ? 'choice' : 'choices') + '.');
                }).catch(function () {
                    downloadText('fleet-helper-capital-choices.txt', text + "\n");
                    $('.capital-tracker-fleet-helper-summary').text('Clipboard copy failed, so a text export was downloaded.');
                });
            });

            $(document).on('click', '#capital-tracker-dashboard-access-list', function () {
                renderAccessListModal('Dashboard Access List', dashboardAccessPilots());
            });

            $(document).on('click', '#capital-tracker-fleet-access-list', function () {
                renderAccessListModal('Fleet Helper Access List', selectedFleetHulls());
            });

            $(document).on('click', '#capital-tracker-copy-access-list', function () {
                var text = $('#capital-tracker-access-list-copy').val();

                if (!text) {
                    return;
                }

                copyTextToClipboard(text).catch(function () {
                    downloadText('capital-tracker-access-list.txt', text + "\n");
                });
            });

            $(document).on('click', '.capital-tracker-view-fit', function () {
                var fit = $(this).data('fit') || {};

                if (typeof fit === 'string') {
                    try {
                        fit = JSON.parse(fit || '{}');
                    } catch (error) {
                        fit = {};
                    }
                }

                $('#capital-tracker-fit-modal-title').text((fit.ship_type_name || 'Ship') + ' Fit');
                $('.capital-tracker-fit-modal-body').html('<div class="text-center text-muted py-4"><i class="fas fa-spinner fa-spin"></i> Loading current fit...</div>');
                $('#capital-tracker-fit-modal').addClass('capital-tracker-stacked-modal').modal('show');

                hydrateFitPayload(fit).then(function (loadedFit) {
                    $('#capital-tracker-fit-modal-title').text((loadedFit.ship_type_name || fit.ship_type_name || 'Ship') + ' Fit');

                    if (typeof window.marketSeedingFitPanel === 'function') {
                        $('.capital-tracker-fit-modal-body').html(window.marketSeedingFitPanel(loadedFit, {}));
                        if (!loadedFit.items || !loadedFit.items.length) {
                            $('.capital-tracker-fit-modal-body .market-seeding-fit-slots').append(
                                '<div class="small text-muted mt-2 text-left">No fitted modules, drones, or cargo were found under this ship in SeAT assets.</div>'
                            );
                        }
                    } else {
                        $('.capital-tracker-fit-modal-body').html('<div class="text-center text-muted">The fitting viewer could not be loaded.</div>');
                    }
                });
            });

            $(document).on('click', '.capital-tracker-compare-fit', function () {
                var compare = dataJson($(this), 'compare', {}) || {};

                $('#capital-tracker-compare-modal-title').text((compare.ship_type_name || 'Ship') + ' Doctrine Comparison');
                $('.capital-tracker-compare-body').html('<div class="text-center text-muted py-4"><i class="fas fa-spinner fa-spin"></i> Loading doctrine comparison...</div>');
                $('#capital-tracker-compare-modal').addClass('capital-tracker-stacked-modal').modal('show');

                hydrateComparePayload(compare).then(showCompareModal);
            });

            $('#capital-tracker-fit-modal, #capital-tracker-compare-modal, #capital-tracker-access-list-modal').on('hidden.bs.modal', function () {
                $(this).removeClass('capital-tracker-stacked-modal');

                if ($('#capital-tracker-fleet-helper-modal').hasClass('show')) {
                    $('body').addClass('modal-open');
                }
            });

            $(document).on('change', '.capital-tracker-doctrine-select', function () {
                var compare = $('#capital-tracker-compare-modal').data('compare') || {};

                compare.selected_doctrine_id = $(this).val();
                $('#capital-tracker-compare-modal').data('compare', compare);
                $('.capital-tracker-compare-body').html(renderCompareModal(compare));
                initializeCompareTables();
            });

            $(document).on('click', '.capital-tracker-export-multibuy', function () {
                var compare = $('#capital-tracker-compare-modal').data('compare') || {};
                var selected = selectedDoctrine(compare);
                var diff = selected.diff || {};
                var key = $(this).data('export-key');
                var rows = key === 'mismatched' ? combineMismatchRows(diff) : (diff[key] || []);
                var text = multiBuyText(rows);
                var safeDoctrineName = String(selected.doctrine_name || selected.name || compare.doctrine_name || 'doctrine').replace(/[^a-z0-9_-]+/gi, '-').replace(/^-+|-+$/g, '').toLowerCase() || 'doctrine';

                if (!text) {
                    return;
                }

                downloadText(safeDoctrineName + '-' + key + '-multibuy.txt', text + "\n");
            });

            $(document).on('click', '.capital-tracker-export-aggregate', function () {
                var $button = $(this);
                var key = $(this).data('aggregate-key');
                var originalHtml = $button.html();

                $button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Exporting...');

                filteredDoctrineDiffRowsAsync(key).then(function (rows) {
                    var text = aggregateMultiBuyText(rows);

                    if (text) {
                        downloadText('capital-tracker-' + key + '-multibuy.txt', text + "\n");
                    }
                }).catch(function () {
                    // Keep the click quiet; the modal compare button can still be used for a single hull.
                }).finally(function () {
                    $button.prop('disabled', false).html(originalHtml);
                });
            });
        });
    </script>
@endpush
