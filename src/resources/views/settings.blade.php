@extends('web::layouts.grids.12')

@section('title', 'Capital Tracker Settings')
@section('page_header', 'Capital Tracker Settings')

@section('content')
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

    <div class="card">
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
@endsection

@push('javascript')
    <script>
        $(function () {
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
        });
    </script>
@endpush
