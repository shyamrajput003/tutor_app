<div class="material-item card mb-3" data-id="{{ $material->id }}">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h6 class="mb-1">
                    <i class="fas fa-file-pdf text-danger me-2"></i>
                    {{ $material->title }}
                    {!! $material->access_type_badge !!}
                    @if(!$material->is_active)
                        <span class="badge bg-secondary">Inactive</span>
                    @endif
                </h6>
                <small class="text-muted">
                    Size: {{ $material->file_size_formatted }} | 
                    Downloads: {{ $material->download_count }}
                </small>
            </div>
            <div class="btn-group">
                <a href="{{ $material->file_url }}" target="_blank" 
                   class="btn btn-sm btn-outline-primary" title="View PDF">
                    <i class="fas fa-eye"></i>
                </a>
                <a href="{{ route('admin.courses.materials.download', [$material->course_id, $material->id]) }}" 
                   class="btn btn-sm btn-outline-success" title="Download PDF">
                    <i class="fas fa-download"></i>
                </a>
                <button type="button" class="btn btn-sm btn-outline-warning edit-material" 
                        data-id="{{ $material->id }}" title="Edit">
                    <i class="fas fa-edit"></i>
                </button>
                <button type="button" class="btn btn-sm btn-outline-danger delete-material" 
                        data-id="{{ $material->id }}" title="Delete">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
        
        @if($material->description)
            <p class="mb-0">{{ $material->description }}</p>
        @endif
    </div>
</div>