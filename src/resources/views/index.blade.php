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
        .capital-tracker-table-shell .dataTables_info,
        .capital-tracker-table-shell .dataTables_paginate {
            padding-left: .25rem;
            padding-right: .25rem;
        }

        .capital-tracker-table-shell .dataTables_filter {
            display: none;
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
    </style>

    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start flex-wrap">
                <div>
                    <h4 class="mb-1">Pilot Readiness</h4>
                    <p class="text-muted mb-0">Tracked members with skills for capital and supercapital hulls.</p>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-2 col-6 mb-3">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted d-block">Groups</small>
                        <strong class="h4 mb-0">{{ $summary['tracked_entities'] }}</strong>
                    </div>
                </div>
                <div class="col-md-2 col-6 mb-3">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted d-block">Pilots</small>
                        <strong class="h4 mb-0">{{ $summary['pilots'] }}</strong>
                    </div>
                </div>
                <div class="col-md-2 col-6 mb-3">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted d-block">Capital Hulls</small>
                        <strong class="h4 mb-0 text-info">{{ $summary['capital_assets'] }}</strong>
                    </div>
                </div>
                @if($canSeeSupercaps)
                    <div class="col-md-2 col-6 mb-3">
                        <div class="border rounded p-3 h-100">
                            <small class="text-muted d-block">Supercarriers / Titans</small>
                            <strong class="h4 mb-0 text-warning">{{ $summary['supercarrier_assets'] }} / {{ $summary['titan_assets'] }}</strong>
                        </div>
                    </div>
                @endif
                <div class="col-md-2 col-6 mb-3">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted d-block">Pilots With Hulls</small>
                        <strong class="h4 mb-0 text-success">{{ $summary['with_assets'] }}</strong>
                    </div>
                </div>
                <div class="col-md-2 col-6 mb-3">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted d-block">Total Hulls</small>
                        <strong class="h4 mb-0">{{ $summary['total_hulls'] }}</strong>
                    </div>
                </div>
            </div>

            <form id="capital-tracker-filters" method="GET" action="{{ route('capital-tracker.index') }}" class="form-row align-items-end">
                <div class="form-group col-md-3">
                    <label for="class">Class</label>
                    <select name="class" id="class" class="form-control">
                        <option value="">Any</option>
                        <option value="capital" {{ $class === 'capital' ? 'selected' : '' }}>Capital</option>
                        @if($canSeeSupercaps)
                            <option value="supercapital" {{ $class === 'supercapital' ? 'selected' : '' }}>Supercapital</option>
                        @endif
                    </select>
                </div>
                <div class="form-group col-md-3">
                    <label for="ownership">Hull</label>
                    <select name="ownership" id="ownership" class="form-control">
                        <option value="">Any</option>
                        <option value="owned" {{ $ownership === 'owned' ? 'selected' : '' }}>Has capital asset</option>
                        <option value="missing" {{ $ownership === 'missing' ? 'selected' : '' }}>No capital asset</option>
                    </select>
                </div>
                <div class="form-group col-md-6">
                    <label for="search">Search</label>
                    <input type="text" name="search" id="search" value="{{ $search }}" class="form-control" placeholder="Character, corporation, alliance, ship family">
                </div>
            </form>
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
                        <tr data-table-kind="readiness" data-capital-ready="{{ $pilot['capital_ready'] ? '1' : '0' }}" data-supercapital-ready="{{ $pilot['supercapital_ready'] ? '1' : '0' }}" data-owned="{{ count($pilot['assets']) > 0 ? '1' : '0' }}">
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
                                @php
                                    $readiness = $pilot['readiness_by_group'][$groupId] ?? ['eligible' => false, 'ships' => [], 'assets' => []];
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
                                @endphp
                                <td class="text-center text-nowrap">
                                    @if($readiness['eligible'] && count($readiness['assets']) > 0)
                                        <span class="badge badge-primary" data-toggle="tooltip" data-html="true" title="{!! $assetTooltip !!}">Has One</span>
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

    <div class="card">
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
                        <th class="text-right">Fit</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($hulls as $hull)
                        <tr data-table-kind="hulls" data-ship-class="{{ $hull['ship_class'] }}" data-owned="1">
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
                            <td class="text-nowrap">{{ $hull['group_name'] ?: '-' }}</td>
                            <td class="text-nowrap">
                                <strong>{{ $hull['type_name'] }}</strong>
                                @if(($hull['source'] ?? null) === 'current_ship')
                                    <span class="badge badge-primary ml-1">Current</span>
                                @endif
                            </td>
                            <td>{{ $hull['name'] ?: '-' }}</td>
                            <td>
                                {{ $hull['location'] ?: 'Unknown' }}
                                @if($hull['location_flag'])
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
                            <td class="text-right text-nowrap">
                                @php
                                    $fitPayload = [
                                        'ship_type_id' => $hull['type_id'],
                                        'ship_type_name' => $hull['type_name'],
                                        'fitting_name' => $hull['name'] ?: $hull['type_name'],
                                        'items' => $hull['fit_items'] ?? [],
                                    ];
                                @endphp
                                <button
                                    type="button"
                                    class="btn btn-default btn-xs capital-tracker-view-fit"
                                    data-fit='@json($fitPayload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)'
                                    title="View current fit">
                                    <i class="fas fa-crosshairs"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                No capital hulls found for the current filters.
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
@endsection

@push('javascript')
    @include('seat-market-seeding::partials.fit-review-scripts')

    <script>
        $(function () {
            var capitalTrackerTables = [];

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

            if (!$.fn.DataTable) {
                return;
            }

            $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
                if (String(settings.nTable.id || '').indexOf('capital-tracker-') !== 0) {
                    return true;
                }

                var $row = $(settings.aoData[dataIndex].nTr);

                return classFilterMatches($row, $('#class').val())
                    && ownershipFilterMatches($row, $('#ownership').val());
            });

            function applyCapitalTrackerFilters() {
                var search = $('#search').val() || '';

                capitalTrackerTables.forEach(function (table) {
                    table.search(search).draw();
                });
            }

            function initializeCapitalTrackerTooltips() {
                if (!$.fn.tooltip) {
                    return;
                }

                $('.capital-tracker-table-shell [data-toggle="tooltip"]').tooltip({
                    container: 'body',
                    placement: 'top'
                });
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
                    { orderable: false, searchable: false, targets: [7] }
                ],
                stateSaveParams: function (settings, data) {
                    data.capitalTrackerSchema = 3;
                    data.capitalTrackerTable = 'hulls';
                },
                stateLoadParams: function (settings, data) {
                    return data.capitalTrackerSchema === 3 && data.capitalTrackerTable === 'hulls';
                }
            });

            capitalTrackerTables = [readinessTable, hullsTable].filter(Boolean);
            applyCapitalTrackerFilters();
            initializeCapitalTrackerTooltips();

            $('.capital-tracker-data-table').on('draw.dt', initializeCapitalTrackerTooltips);

            $('#capital-tracker-filters').on('submit', function (event) {
                event.preventDefault();
                applyCapitalTrackerFilters();
            });

            $('#class, #ownership').on('change', applyCapitalTrackerFilters);
            $('#search').on('input', applyCapitalTrackerFilters);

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

                if (typeof window.marketSeedingFitPanel === 'function') {
                    $('.capital-tracker-fit-modal-body').html(window.marketSeedingFitPanel(fit, {}));
                    if (!fit.items || !fit.items.length) {
                        $('.capital-tracker-fit-modal-body .market-seeding-fit-slots').append(
                            '<div class="small text-muted mt-2 text-left">No fitted modules, drones, or cargo were found under this ship in SeAT assets.</div>'
                        );
                    }
                } else {
                    $('.capital-tracker-fit-modal-body').html('<div class="text-center text-muted">The fitting viewer could not be loaded.</div>');
                }

                $('#capital-tracker-fit-modal').modal('show');
            });
        });
    </script>
@endpush
