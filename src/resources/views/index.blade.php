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

        @media (max-width: 991.98px) {
            .capital-tracker-compare-fit-grid {
                grid-template-columns: minmax(0, 1fr);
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
                <div class="form-group col-lg-2 col-md-4">
                    <label for="class">Readiness</label>
                    <select name="class" id="class" class="form-control">
                        <option value="">Any</option>
                        <option value="capital" {{ $class === 'capital' ? 'selected' : '' }}>Capital</option>
                        @if($canSeeSupercaps)
                            <option value="supercapital" {{ $class === 'supercapital' ? 'selected' : '' }}>Supercapital</option>
                        @endif
                    </select>
                </div>
                <div class="form-group col-lg-2 col-md-4">
                    <label for="ship_group">Ship Class</label>
                    <select name="ship_group" id="ship_group" class="form-control">
                        <option value="">Any</option>
                        @foreach($hullShipGroups as $hullShipGroup)
                            <option value="{{ $hullShipGroup }}" {{ request('ship_group') === $hullShipGroup ? 'selected' : '' }}>{{ $hullShipGroup }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-lg-2 col-md-4">
                    <label for="location_system">System</label>
                    <select name="location_system" id="location_system" class="form-control">
                        <option value="">Any</option>
                        @foreach($hullSystems as $hullSystem)
                            <option value="{{ $hullSystem }}" {{ request('location_system') === $hullSystem ? 'selected' : '' }}>{{ $hullSystem }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-lg-2 col-md-4">
                    <label for="ownership">Hull</label>
                    <select name="ownership" id="ownership" class="form-control">
                        <option value="">Any</option>
                        <option value="owned" {{ $ownership === 'owned' ? 'selected' : '' }}>Has capital asset</option>
                        <option value="missing" {{ $ownership === 'missing' ? 'selected' : '' }}>No capital asset</option>
                    </select>
                </div>
                <div class="form-group col-lg-4 col-md-8">
                    <label for="search">Search</label>
                    <input type="text" name="search" id="search" value="{{ $search }}" class="form-control" placeholder="Character, corporation, alliance, ship, system">
                </div>
            </form>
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
                        <tr
                            data-table-kind="hulls"
                            data-ship-class="{{ $hull['ship_class'] }}"
                            data-ship-group="{{ $hull['group_name'] }}"
                            data-location-system="{{ $hull['location_system'] ?? '' }}"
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
                                <?php $match = $hull['doctrine_match'] ?? ['has_doctrine' => false, 'matched' => false, 'name' => 'Not Doctrine', 'percent' => 0]; ?>
                                @if($match['matched'])
                                    <span class="badge badge-success">{{ $match['name'] }} - {{ $match['percent'] }}%</span>
                                @else
                                    <span class="badge badge-secondary">Not Doctrine - {{ $match['percent'] }}%</span>
                                @endif
                            </td>
                            <td class="text-right text-nowrap">
                                <?php
                                    $fitPayload = [
                                        'ship_type_id' => $hull['type_id'],
                                        'ship_type_name' => $hull['type_name'],
                                        'fitting_name' => $hull['name'] ?: $hull['type_name'],
                                        'items' => $hull['fit_items'] ?? [],
                                    ];
                                    $comparePayload = [
                                        'ship_type_name' => $hull['type_name'],
                                        'ship_name' => $hull['name'] ?: $hull['type_name'],
                                        'doctrine_name' => $match['doctrine_name'] ?? $match['name'] ?? 'Doctrine',
                                        'percent' => $match['percent'] ?? 0,
                                        'doctrine_fit' => $match['doctrine_fit'] ?? null,
                                        'doctrine_options' => $match['doctrine_options'] ?? [],
                                        'current_fit' => $fitPayload,
                                        'diff' => $match['diff'] ?? [],
                                    ];
                                ?>
                                @if(count($match['doctrine_options'] ?? []) > 0 || ($match['has_doctrine'] ?? false))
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
                                <?php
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
                                ?>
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

                return classFilterMatches($row, $('#class').val())
                    && ownershipFilterMatches($row, $('#ownership').val())
                    && shipGroupFilterMatches($row, $('#ship_group').val())
                    && locationSystemFilterMatches($row, $('#location_system').val());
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
            applyCapitalTrackerFilters();
            initializeCapitalTrackerTooltips();

            $('.capital-tracker-data-table').on('draw.dt', initializeCapitalTrackerTooltips);

            $('#capital-tracker-filters').on('submit', function (event) {
                event.preventDefault();
                applyCapitalTrackerFilters();
            });

            $('#class, #ownership, #ship_group, #location_system').on('change', applyCapitalTrackerFilters);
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

            $(document).on('click', '.capital-tracker-compare-fit', function () {
                var compare = dataJson($(this), 'compare', {}) || {};
                var options = doctrineOptions(compare);

                compare.selected_doctrine_id = options[0] ? options[0].doctrine_id : null;

                $('#capital-tracker-compare-modal').data('compare', compare);
                $('#capital-tracker-compare-modal-title').text((compare.ship_type_name || 'Ship') + ' Doctrine Comparison');
                $('.capital-tracker-compare-body').html(renderCompareModal(compare));
                $('#capital-tracker-compare-modal').one('shown.bs.modal', initializeCompareTables).modal('show');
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
        });
    </script>
@endpush
