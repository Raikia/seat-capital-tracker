@extends('web::layouts.grids.12')

@section('title', 'Capital Tracker Settings')
@section('page_header', 'Capital Tracker Settings')

@section('content')
    @include('seat-market-seeding::partials.fit-review-styles')

    <style>
        .capital-tracker-settings-fit-body .market-seeding-fit-panel {
            text-align: left;
        }

        .capital-tracker-settings-fit-body .market-seeding-fit-slot-name .text-muted {
            color: inherit !important;
        }

        .capital-tracker-edit-doctrine-eft {
            font-family: Menlo, Monaco, Consolas, "Liberation Mono", monospace;
            min-height: 520px;
            white-space: pre;
        }

        .capital-tracker-settings-table-shell .dataTables_wrapper {
            padding: 1rem;
        }

        .capital-tracker-settings-table-shell table.dataTable {
            margin-bottom: .75rem !important;
            margin-top: .75rem !important;
        }

        .capital-tracker-settings-table-shell .dataTables_length select {
            display: inline-block;
            margin-left: .35rem;
            margin-right: .35rem;
            min-width: 72px;
            width: auto;
        }
    </style>

    <div class="row">
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="card-title">Track Corporation</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('capital-tracker.settings.entities.store') }}" method="POST" class="capital-tracker-entity-form">
                        {{ csrf_field() }}
                        <input type="hidden" name="entity_type" value="corporation">
                        <input type="hidden" name="name" class="capital-tracker-selected-name">
                        <div class="form-group">
                            <label>Corporation</label>
                            <select name="entity_id" class="form-control capital-tracker-entity-select" data-search-url="{{ route('capital-tracker.settings.search.corporations') }}" data-placeholder="Search corporations..." required style="width: 100%;"></select>
                        </div>
                        <div class="form-group">
                            <label>Notes</label>
                            <input type="text" name="notes" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-secondary btn-sm">
                            <i class="fas fa-plus"></i> Add Corporation
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="card-title">Track Alliance</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('capital-tracker.settings.entities.store') }}" method="POST" class="capital-tracker-entity-form">
                        {{ csrf_field() }}
                        <input type="hidden" name="entity_type" value="alliance">
                        <input type="hidden" name="name" class="capital-tracker-selected-name">
                        <div class="form-group">
                            <label>Alliance</label>
                            <select name="entity_id" class="form-control capital-tracker-entity-select" data-search-url="{{ route('capital-tracker.settings.search.alliances') }}" data-placeholder="Search alliances..." required style="width: 100%;"></select>
                        </div>
                        <div class="form-group">
                            <label>Notes</label>
                            <input type="text" name="notes" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-secondary btn-sm">
                            <i class="fas fa-plus"></i> Add Alliance
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title">Tracking Options</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('capital-tracker.settings.options.update') }}" method="POST">
                {{ csrf_field() }}
                <div class="custom-control custom-checkbox mb-3">
                    <input
                        type="checkbox"
                        name="include_associated_alts"
                        value="1"
                        class="custom-control-input"
                        id="capital-tracker-include-associated-alts"
                        {{ $includeAssociatedAlts ? 'checked' : '' }}>
                    <label class="custom-control-label" for="capital-tracker-include-associated-alts">
                        Include associated alts for tracked groups
                    </label>
                    <div class="small text-muted mt-1">
                        When enabled, any account with a character in a tracked corporation or alliance will include all characters on that account.
                    </div>
                </div>
                <button type="submit" class="btn btn-secondary btn-sm">
                    <i class="fas fa-save"></i> Save Options
                </button>
            </form>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title">Tracked Groups</h3>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-sm mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Type</th>
                        <th>ID</th>
                        <th>Notes</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($entities as $entity)
                        <tr>
                            <td>{{ $entity->name ?: $entity->entity_id }}</td>
                            <td>{{ ucfirst($entity->entity_type) }}</td>
                            <td>{{ $entity->entity_id }}</td>
                            <td class="text-muted">{{ $entity->notes }}</td>
                            <td class="text-right">
                                <form action="{{ route('capital-tracker.settings.entities.destroy', $entity) }}" method="POST">
                                    {{ csrf_field() }}
                                    {{ method_field('DELETE') }}
                                    <button type="submit" class="btn btn-link btn-sm text-danger">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-muted">No corporations or alliances configured yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title">Linked seat-fitting Doctrines</h3>
        </div>
        <div class="card-body">
            @if($seatFittingAvailable)
                <form action="{{ route('capital-tracker.settings.seat-fitting-doctrines.store') }}" method="POST" class="mb-3">
                    {{ csrf_field() }}
                    <div class="form-group">
                        <label>seat-fitting Doctrine</label>
                        <select
                            name="source_doctrine_id"
                            class="form-control capital-tracker-seat-fitting-doctrine-select"
                            data-search-url="{{ route('capital-tracker.settings.search.seat-fitting-doctrines') }}"
                            data-placeholder="Search seat-fitting doctrines..."
                            required
                            style="width: 100%;"></select>
                    </div>
                    <button type="submit" class="btn btn-secondary btn-sm">
                        <i class="fas fa-link"></i> Link Doctrine
                    </button>
                </form>
            @else
                <div class="text-muted mb-3">The seat-fitting plugin is not installed or its tables are not available.</div>
            @endif

            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead>
                        <tr>
                            <th>Doctrine</th>
                            <th>Source ID</th>
                            <th>Last Sync</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($linkedDoctrines as $linkedDoctrine)
                            <tr>
                                <td>{{ $linkedDoctrine->source_doctrine_name }}</td>
                                <td>{{ $linkedDoctrine->source_doctrine_id }}</td>
                                <td>{{ $linkedDoctrine->last_synced_at ? $linkedDoctrine->last_synced_at->diffForHumans() : 'Not synced yet' }}</td>
                                <td class="text-right">
                                    <form action="{{ route('capital-tracker.settings.seat-fitting-doctrines.destroy', $linkedDoctrine) }}" method="POST" class="d-inline capital-tracker-unlink-seat-fitting-doctrine">
                                        {{ csrf_field() }}
                                        {{ method_field('DELETE') }}
                                        <button type="submit" class="btn btn-link btn-sm text-danger">Unlink</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-muted">No seat-fitting doctrines linked yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title">Add Doctrine Fit</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('capital-tracker.settings.doctrine-fits.store') }}" method="POST">
                {{ csrf_field() }}
                <div class="form-group">
                    <label>Load Saved Character Fit</label>
                    <select
                        class="form-control capital-tracker-saved-fitting-select"
                        data-search-url="{{ route('capital-tracker.settings.search.saved-fittings') }}"
                        data-load-url-template="{{ route('capital-tracker.settings.saved-fittings.show', ['fittingId' => '__FITTING_ID__']) }}"
                        data-placeholder="Search your characters' saved fittings..."
                        style="width: 100%;"></select>
                </div>
                <div class="form-group">
                    <label>Doctrine Name</label>
                    <input type="text" name="name" class="form-control capital-tracker-doctrine-name" placeholder="Optional. Uses the EFT fit name when blank.">
                </div>
                <div class="form-group">
                    <label>EFT Fit</label>
                    <textarea name="eft_text" class="form-control capital-tracker-doctrine-eft" rows="10" required placeholder="[Phoenix Navy Issue, Example Doctrine]&#10;Capital Torpedo Launcher II&#10;..."></textarea>
                </div>
                <button type="submit" class="btn btn-secondary btn-sm">
                    <i class="fas fa-plus"></i> Add Doctrine Fit
                </button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Doctrine Fits</h3>
        </div>
        <div class="card-body table-responsive p-0 capital-tracker-settings-table-shell">
            <table id="capital-tracker-doctrines-table" class="table table-sm table-hover mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Ship</th>
                        <th>Class</th>
                        <th>Items</th>
                        <th class="text-right"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($doctrineFits as $doctrineFit)
                        <?php
                            $fitPayload = [
                                'ship_type_id' => $doctrineFit->ship_type_id,
                                'ship_type_name' => $doctrineFit->ship_type_name,
                                'fitting_name' => $doctrineFit->name,
                                'items' => $doctrineFit->parsed_fit['items'] ?? [],
                            ];
                        ?>
                        <tr>
                            <td>
                                {{ $doctrineFit->name }}
                                @if($doctrineFit->is_linked)
                                    <div class="small text-muted">
                                        <span class="badge badge-info">seat-fitting</span>
                                        {{ $doctrineFit->source_doctrine_name }}
                                    </div>
                                @endif
                            </td>
                            <td>{{ $doctrineFit->ship_type_name }}</td>
                            <td>{{ ucfirst($doctrineFit->ship_class) }}</td>
                            <td>{{ count($doctrineFit->parsed_fit['items'] ?? []) }}</td>
                            <td class="text-right text-nowrap">
                                <button
                                    type="button"
                                    class="btn btn-default btn-xs capital-tracker-settings-view-fit"
                                    data-fit='{!! e(json_encode($fitPayload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)) !!}'
                                    title="View fit">
                                    <i class="fas fa-crosshairs"></i>
                                </button>
                                @if(!$doctrineFit->is_linked)
                                    <button
                                        type="button"
                                        class="btn btn-default btn-xs capital-tracker-edit-doctrine"
                                        data-action="{{ route('capital-tracker.settings.doctrine-fits.update', $doctrineFit) }}"
                                        data-name='{!! e(json_encode($doctrineFit->name, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)) !!}'
                                        data-eft='{!! e(json_encode($doctrineFit->eft_text, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)) !!}'
                                        title="Edit doctrine">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <form action="{{ route('capital-tracker.settings.doctrine-fits.destroy', $doctrineFit) }}" method="POST" class="d-inline capital-tracker-delete-doctrine">
                                        {{ csrf_field() }}
                                        {{ method_field('DELETE') }}
                                        <button type="submit" class="btn btn-link btn-xs text-danger" title="Delete doctrine">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-muted">No doctrine fits configured yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="capital-tracker-edit-doctrine-modal" tabindex="-1" role="dialog" aria-labelledby="capital-tracker-edit-doctrine-title" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <form method="POST" class="modal-content capital-tracker-edit-doctrine-form">
                {{ csrf_field() }}
                {{ method_field('PUT') }}
                <div class="modal-header">
                    <h5 class="modal-title" id="capital-tracker-edit-doctrine-title">Edit Doctrine Fit</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Doctrine Name</label>
                        <input type="text" name="name" class="form-control capital-tracker-edit-doctrine-name">
                    </div>
                    <div class="form-group mb-0">
                        <label>EFT Fit</label>
                        <textarea name="eft_text" class="form-control capital-tracker-edit-doctrine-eft" rows="14" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-secondary">Save Doctrine Fit</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="capital-tracker-settings-fit-modal" tabindex="-1" role="dialog" aria-labelledby="capital-tracker-settings-fit-title" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="capital-tracker-settings-fit-title">Doctrine Fit</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="capital-tracker-settings-fit-body"></div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('javascript')
    @include('seat-market-seeding::partials.fit-review-scripts')

    <script>
        $(function () {
            function dataJson($element, name, fallback) {
                var raw = $element.attr('data-' + name);

                if (raw === undefined || raw === null || raw === '') {
                    return fallback;
                }

                try {
                    return JSON.parse(raw);
                } catch (error) {
                    return raw;
                }
            }

            if ($.fn.DataTable && !$('#capital-tracker-doctrines-table tbody td[colspan]').length) {
                $('#capital-tracker-doctrines-table').DataTable({
                    paging: true,
                    pageLength: 25,
                    lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']],
                    stateSave: true,
                    autoWidth: false,
                    order: [[1, 'asc'], [0, 'asc']],
                    columnDefs: [
                        { orderable: false, searchable: false, targets: [4] }
                    ],
                    language: {
                        zeroRecords: 'No doctrine fits match this search.'
                    },
                    stateSaveParams: function (settings, data) {
                        data.capitalTrackerDoctrineSchema = 1;
                    },
                    stateLoadParams: function (settings, data) {
                        return data.capitalTrackerDoctrineSchema === 1;
                    }
                });
            }

            $('.capital-tracker-entity-select').each(function () {
                var $select = $(this);

                $select.select2({
                    ajax: {
                        url: $select.data('search-url'),
                        dataType: 'json',
                        delay: 250,
                        data: function (params) {
                            return {
                                q: params.term || ''
                            };
                        },
                        processResults: function (data) {
                            return data;
                        }
                    },
                    minimumInputLength: 2,
                    placeholder: $select.data('placeholder'),
                    width: '100%',
                    allowClear: true
                }).on('select2:select', function (event) {
                    var selected = event.params.data || {};
                    $select.closest('form').find('.capital-tracker-selected-name').val(selected.name || selected.text || '');
                }).on('select2:clear', function () {
                    $select.closest('form').find('.capital-tracker-selected-name').val('');
                });
            });

            $('.capital-tracker-saved-fitting-select').each(function () {
                var $select = $(this);

                function fittingNameFromPayload(payload) {
                    if (payload.fit && payload.fit.fitting_name) {
                        return payload.fit.fitting_name;
                    }

                    var displayName = String(payload.name || '');
                    var match = displayName.match(/^[^:]+:\s*(.*?)\s*\([^)]+\)$/);

                    return match ? match[1] : displayName;
                }

                $select.select2({
                    ajax: {
                        url: $select.data('search-url'),
                        dataType: 'json',
                        delay: 250,
                        data: function (params) {
                            return {
                                q: params.term || ''
                            };
                        },
                        processResults: function (data) {
                            return data;
                        }
                    },
                    minimumInputLength: 2,
                    placeholder: $select.data('placeholder'),
                    width: '100%',
                    allowClear: true
                }).on('select2:select', function (event) {
                    var selected = event.params.data || {};
                    var template = String($select.data('load-url-template') || '');
                    var url = template.replace('__FITTING_ID__', encodeURIComponent(selected.id || ''));

                    if (!selected.id || !url) {
                        return;
                    }

                    $.getJSON(url, function (payload) {
                        $('.capital-tracker-doctrine-name').val(fittingNameFromPayload(payload || {}));
                        $('.capital-tracker-doctrine-eft').val(payload.eft_text || '');
                    });
                });
            });

            $('.capital-tracker-seat-fitting-doctrine-select').each(function () {
                var $select = $(this);

                $select.select2({
                    ajax: {
                        url: $select.data('search-url'),
                        dataType: 'json',
                        delay: 250,
                        data: function (params) {
                            return {
                                q: params.term || ''
                            };
                        },
                        processResults: function (data) {
                            return data;
                        }
                    },
                    minimumInputLength: 0,
                    placeholder: $select.data('placeholder'),
                    width: '100%',
                    allowClear: true
                });
            });

            $('.capital-tracker-edit-doctrine').on('click', function () {
                var $button = $(this);
                var doctrineName = dataJson($button, 'name', '') || '';
                var eftText = dataJson($button, 'eft', '') || '';

                $('.capital-tracker-edit-doctrine-form').attr('action', $button.data('action'));
                $('.capital-tracker-edit-doctrine-name').val(doctrineName);
                $('.capital-tracker-edit-doctrine-eft').val(eftText);
                $('#capital-tracker-edit-doctrine-modal').modal('show');
            });

            $('.capital-tracker-delete-doctrine').on('submit', function (event) {
                if (!confirm('Delete this doctrine fit?')) {
                    event.preventDefault();
                }
            });

            $('.capital-tracker-unlink-seat-fitting-doctrine').on('submit', function (event) {
                if (!confirm('Unlink this seat-fitting doctrine and remove its imported fits?')) {
                    event.preventDefault();
                }
            });

            $('.capital-tracker-settings-view-fit').on('click', function () {
                var fit = dataJson($(this), 'fit', {}) || {};

                $('#capital-tracker-settings-fit-title').text((fit.fitting_name || 'Doctrine') + ' Fit');

                if (typeof window.marketSeedingFitPanel === 'function') {
                    $('.capital-tracker-settings-fit-body').html(window.marketSeedingFitPanel(fit, {}));
                } else {
                    $('.capital-tracker-settings-fit-body').html('<div class="text-center text-muted">The fitting viewer could not be loaded.</div>');
                }

                $('#capital-tracker-settings-fit-modal').modal('show');
            });
        });
    </script>
@endpush
