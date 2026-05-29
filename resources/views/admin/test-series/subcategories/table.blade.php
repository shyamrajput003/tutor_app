<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th width="50">
                    <input type="checkbox" id="selectAll">
                </th>
                <th>ID</th>
                <th>Name</th>
                <th>Category</th>
                <th>Description</th>
                <th>Status</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($subcategories as $subcategory)
                <tr>
                    <td>
                        <input type="checkbox" class="select-checkbox" value="{{ $subcategory->id }}">
                    </td>
                    <td>{{ $subcategory->id }}</td>
                    <td>{{ $subcategory->name }}</td>
                    <td>{{ $subcategory->category->name ?? 'N/A' }}</td>
                    <td>{{ Str::limit($subcategory->description, 50) }}</td>
                    <td>
                        <span class="badge {{ $subcategory->status ? 'badge-success' : 'badge-danger' }} status-badge" 
                              data-id="{{ $subcategory->id }}" style="cursor: pointer;">
                            {{ $subcategory->status ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>{{ $subcategory->created_at->format('d M, Y h:i A') }}</td>
                    <td class="action-buttons">
                        @if($subcategory->trashed())
                            <button class="btn btn-sm btn-success restore-btn" data-id="{{ $subcategory->id }}" 
                                    title="Restore">
                                <i class="fas fa-redo"></i>
                            </button>
                            <button class="btn btn-sm btn-danger delete-btn" data-id="{{ $subcategory->id }}" 
                                    data-force="true" title="Delete Permanently">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        @else
                            <button class="btn btn-sm btn-primary edit-btn" data-id="{{ $subcategory->id }}" 
                                    title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger delete-btn" data-id="{{ $subcategory->id }}" 
                                    title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">No subcategories found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($subcategories->hasPages())
    {{ $subcategories->links('vendor.pagination') }}
@endif