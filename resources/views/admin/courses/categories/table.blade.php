<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th width="50">
                    <input type="checkbox" id="selectAll">
                </th>
                <th>ID</th>
                <th>Name</th>
                <th>Image</th>
                <th>Courses</th>
                <th>Subcategories</th>
                <th>Sort Order</th>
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
                        <div class="d-flex align-items-center">
                            @if($category->image_url)
                                <img src="{{ $category->image_url }}" alt="{{ $category->name }}" 
                                     class="rounded-circle me-2" width="40" height="40">
                            @endif
                            <div>
                                <strong>{{ $category->name }}</strong>
                                @if($category->description)
                                    <small class="d-block text-muted">{{ Str::limit($category->description, 30) }}</small>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td>
                        @if($category->image_url)
                            <img src="{{ $category->image_url }}" alt="Image" width="40" height="40" class="rounded">
                        @else
                            <span class="text-muted">No Image</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge bg-primary">{{ $category->courses_count ?? 0 }}</span>
                    </td>
                    <td>
                        <span class="badge bg-info">{{ $category->subcategories_count ?? 0 }}</span>
                    </td>
                    <td>{{ $category->sort_order ?? 0 }}</td>
                    <td>
                        <span class="badge {{ $category->status ? 'badge-success' : 'badge-danger' }} status-badge" 
                              data-id="{{ $category->id }}" style="cursor: pointer;">
                            {{ $category->status ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>{{ $category->created_at->format('d M, Y h:i A') }}</td>
                    <td class="action-buttons">
                        <button class="btn btn-sm btn-primary edit-btn" data-id="{{ $category->id }}" 
                                title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-danger delete-btn" data-id="{{ $category->id }}" 
                                title="Delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center">No categories found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($categories->hasPages())
    {{ $categories->links('vendor.pagination') }}
@endif