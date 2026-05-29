<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th width="50">
                    <input type="checkbox" id="selectAll">
                </th>
                <th>ID</th>
                <th>Title</th>
                <th>Category</th>
                <th>Subcategory</th>
                <th>Questions</th>
                <th>Type</th>
                <th>Status</th>
                <th>Featured</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($testSeries as $series)
                <tr>
                    <td>
                        <input type="checkbox" class="select-checkbox" value="{{ $series->id }}">
                    </td>
                    <td>{{ $series->id }}</td>
                    <td>
                        <strong>{{ $series->title }}</strong>
                        @if($series->description)
                            <small class="d-block text-muted">{{ Str::limit($series->description, 50) }}</small>
                        @endif
                    </td>
                    <td>{{ $series->category->name ?? 'N/A' }}</td>
                    <td>{{ $series->subcategory->name ?? 'N/A' }}</td>
                    <td>{{ $series->total_questions }}</td>
                    <td>{!! $series->type_badge !!}</td>
                    <td>
                        <span class="badge {{ $series->status ? 'badge-success' : 'badge-danger' }} status-badge" 
                              data-id="{{ $series->id }}" style="cursor: pointer;">
                            {{ $series->status ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <span class="badge {{ $series->is_featured ? 'badge-primary' : 'badge-secondary' }} featured-badge" 
                              data-id="{{ $series->id }}" style="cursor: pointer;">
                            {{ $series->is_featured ? 'Featured' : 'Normal' }}
                        </span>
                    </td>
                    <td>{{ $series->created_at->format('d M, Y') }}</td>
                    <td class="action-buttons">
                        @if($series->trashed())
                            <a href="{{ route('teacher.test-series.show', $series->id) }}" class="btn btn-sm btn-info" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <button class="btn btn-sm btn-success restore-btn" data-id="{{ $series->id }}" 
                                    title="Restore">
                                <i class="fas fa-redo"></i>
                            </button>
                            <button class="btn btn-sm btn-danger delete-btn" data-id="{{ $series->id }}" 
                                    data-force="true" title="Delete Permanently">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        @else
                            <a href="{{ route('teacher.test-series.show', $series->id) }}" class="btn btn-sm btn-info" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('teacher.test-series.edit', $series->id) }}" class="btn btn-sm btn-primary" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="{{ route('teacher.test-series.questions.index', $series->id) }}" class="btn btn-sm btn-warning" title="Manage Questions">
                                <i class="fas fa-question-circle"></i>
                            </a>
                            <button class="btn btn-sm btn-danger delete-btn" data-id="{{ $series->id }}" 
                                    title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" class="text-center py-4">
                        <div class="text-muted">
                            <i class="fas fa-inbox fa-2x mb-3"></i>
                            <p>No test series found.</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($testSeries->hasPages())
    {{ $testSeries->links('vendor.pagination') }}
@endif