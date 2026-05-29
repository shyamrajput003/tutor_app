<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th width="50">
                    <input type="checkbox" id="selectAll">
                </th>
                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Type</th>
                <th>Description</th>
                <th>Status</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
                <tr>
                    <td>
                        <input type="checkbox" class="select-checkbox" value="{{ $category->id }}">
                    </td>
                    <td>{{ $category->id }}</td>
                    <td>
                        <div class="category-image-wrapper" style="width: 60px; height: 60px; overflow: hidden; border-radius: 8px; border: 1px solid #ddd; padding: 3px; background: #fff;">
                            <img src="{{ $category->image_url }}" 
                                 alt="{{ $category->name }}" 
                                 style="width: 100%; height: 100%; object-fit: cover; border-radius: 5px;"
                                 onerror="this.onerror=null; this.src='{{ asset('uploads/categories/no-image.jfif') }}';">
                        </div>
                    </td>
                    <td>{{ $category->name }}</td>
                    <td>
                        <span class="badge badge-info">{{ $category->type_label ?? category_type_label($category->type) }}</span>
                    </td>
                    <td>{{ Str::limit($category->description, 50) }}</td>
                    <td>
                        <span class="badge {{ $category->status ? 'badge-success' : 'badge-danger' }} status-badge" 
                              data-id="{{ $category->id }}" style="cursor: pointer;">
                            {{ $category->status ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>{{ $category->created_at->format('d M, Y h:i A') }}</td>
                    <td class="action-buttons">
                        @if($category->trashed())
                            <button class="btn btn-sm btn-success restore-btn" data-id="{{ $category->id }}" 
                                    title="Restore">
                                <i class="fas fa-redo"></i>
                            </button>
                            <button class="btn btn-sm btn-danger delete-btn" data-id="{{ $category->id }}" 
                                    data-force="true" title="Delete Permanently">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        @else
                            <button class="btn btn-sm btn-primary edit-btn" data-id="{{ $category->id }}" 
                                    title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-info view-image-btn" data-id="{{ $category->id }}" 
                                    data-image="{{ $category->image_url }}" title="View Image">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-danger delete-btn" data-id="{{ $category->id }}" 
                                    title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">No categories found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($categories->hasPages())
    {{ $categories->links('vendor.pagination') }}
@endif

<!-- Image Preview Modal -->
<div class="modal fade" id="imagePreviewModal" tabindex="-1" role="dialog" aria-labelledby="imagePreviewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imagePreviewModalLabel">Category Image</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <img id="previewImage" src="" alt="Category Image" style="max-width: 100%; max-height: 400px; border-radius: 8px;">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<style>
.category-image-wrapper {
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    transition: transform 0.2s;
    cursor: pointer;
}
.category-image-wrapper:hover {
    transform: scale(1.1);
}
</style>

<script src="https://code.jquery.com/jquery-4.0.0.js" integrity="sha256-9fsHeVnKBvqh3FB2HYu7g2xseAZ5MlN6Kz/qnkASV8U=" crossorigin="anonymous"></script>

<script>
$(document).ready(function() {
    // Image preview on click
    $(document).on('click', '.category-image-wrapper', function() {
        var imgSrc = $(this).find('img').attr('src');
        $('#previewImage').attr('src', imgSrc);
        $('#imagePreviewModal').modal('show');
    });
    
    // View image button click
    $(document).on('click', '.view-image-btn', function() {
        var imageUrl = $(this).data('image');
        $('#previewImage').attr('src', imageUrl);
        $('#imagePreviewModal').modal('show');
    });
});
</script>