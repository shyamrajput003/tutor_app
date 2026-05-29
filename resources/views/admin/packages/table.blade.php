<div class="table-responsive">
    <table class="table table-hover">

        <thead>
            <tr>
                <th width="50">
                    <input type="checkbox" id="selectAll">
                </th>
                <th>ID</th>
                <th>Package Details</th>
                <th>Target</th>
                <th>Type</th>
                <th>Subcategory</th>
                <th>Durations</th>
                <th>Pricing</th>
                <th>Items</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($packages as $package)
                <tr>

                    <td>
                        <input type="checkbox" class="select-checkbox" value="{{ $package->id }}">
                    </td>

                    <td>
                        {{ $package->id }}
                    </td>

                    <td>
                        <strong>{{ $package->name }}</strong>

                        @if ($package->description)
                            <small class="d-block text-muted">
                                {{ \Illuminate\Support\Str::limit($package->description, 50) }}
                            </small>
                        @endif
                    </td>

                    <td>
                        <span class="badge {{ $package->target_type == 'teacher' ? 'badge-warning' : 'badge-info' }}">
                            {{ ucfirst($package->target_type ?? 'student') }}
                        </span>
                    </td>

                    <td>
                        <span class="badge badge-info">
                            {{ ucfirst(str_replace('_', ' ', $package->package_type)) }}
                        </span>
                    </td>

                    <td>
                        @if ($package->subcategory)

                            {{ $package->subcategory->name }}

                            <br>

                            <small class="text-muted">
                                {{ $package->subcategory->category->name ?? '' }}
                            </small>

                        @else
                            <span class="text-muted">N/A</span>
                        @endif
                    </td>

                    <td>
                        @if (!empty($package->duration_names))

                            <span class="badge badge-secondary">
                                {{ count($package->duration_names) }}
                            </span>

                            <small class="d-block text-muted">
                                {{ implode(', ', $package->duration_names) }}
                            </small>

                            <small class="d-block text-success">
                                From ₹{{ number_format($package->min_price, 0) }}
                            </small>

                        @else
                            <span class="text-muted">No durations</span>
                        @endif
                    </td>

                    <td>
                        @if ($package->discounted_price)
                            <div class="text-danger">
                                <del>₹{{ number_format($package->price, 0) }}</del>
                            </div>

                            <div class="text-success fw-bold">
                                ₹{{ number_format($package->discounted_price, 0) }}
                            </div>
                        @else
                            <div class="fw-bold">
                                ₹{{ number_format($package->price, 0) }}
                            </div>
                        @endif
                    </td>

                    <td>
                        <span class="badge badge-secondary">
                            {{ $package->included_items_count }}
                        </span>
                    </td>

                    <td>
                        <span
                            class="badge {{ $package->is_active ? 'badge-success' : 'badge-danger' }} status-badge"
                            data-id="{{ $package->id }}"
                            style="cursor:pointer">

                            {{ $package->is_active ? 'Active' : 'Inactive' }}

                        </span>
                    </td>

                    <td class="action-buttons">

                        <a href="{{ route('admin.packages.show', $package->id) }}"
                           class="btn btn-sm btn-info"
                           title="View">
                            <i class="fas fa-eye"></i>
                        </a>

                        <a href="{{ route('admin.packages.edit', $package->id) }}"
                           class="btn btn-sm btn-primary"
                           title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>

                        <button
                            class="btn btn-sm btn-danger delete-btn"
                            data-id="{{ $package->id }}"
                            title="Delete">

                            <i class="fas fa-trash"></i>

                        </button>

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="11" class="text-center">
                        No Packages Found
                    </td>
                </tr>

            @endforelse
        </tbody>

    </table>
</div>


@if ($packages->hasPages())
    {{ $packages->links('vendor.pagination') }}
@endif