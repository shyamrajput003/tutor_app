@extends('admin.layouts.app')

@section('title', 'User Leads - TutorWale')

@section('content')
<style>
.lead-table img {
    width: 40px;
    height: 40px;
    object-fit: cover;
    border-radius: 50%;
}

.filter-section {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 25px;
    border: 1px solid #e9ecef;
}

.filter-label {
    font-size: 12px;
    font-weight: 600;
    color: #495057;
    margin-bottom: 5px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.active-filter-badge {
    background: #e7f3ff;
    border: 1px solid #b8daff;
    color: #004085;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 12px;
    margin-right: 8px;
    margin-bottom: 8px;
    display: inline-block;
}

.user-type-badge {
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
}

.user-type-student { background: #4caf50; color: white; }
.user-type-teacher { background: #2196f3; color: white; }
.user-type-parent { background: #ff9800; color: white; }
.user-type-staff { background: #9c27b0; color: white; }
.user-type-school-institute { background: #e91e63; color: white; }

.status-subscribed {
    background: #4caf50;
    color: white;
    padding: 3px 8px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 600;
}

.status-unsubscribed {
    background: #f44336;
    color: white;
    padding: 3px 8px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 600;
}

.info-card {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 20px;
    border-left: 4px solid #4CAF50;
}

.info-label {
    font-size: 12px;
    color: #6c757d;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 5px;
}

.info-value {
    font-size: 16px;
    font-weight: 600;
    color: #333;
}
</style>

<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        {{-- Header with Stats --}}
                        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
                            <div>
                                <h4 class="card-title mb-1">
                                    <i class="fas fa-users text-primary me-2"></i>
                                    User Leads
                                </h4>
                                <p class="text-muted mb-0">Manage all user inquiries and submissions</p>
                            </div>
                            <div class="mt-2 mt-sm-0">
                                <button class="btn btn-success" onclick="exportLeads()">
                                    <i class="fas fa-download me-2"></i> Export
                                </button>
                            </div>
                        </div>

                        {{-- Quick Stats --}}
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card bg-primary text-white">
                                    <div class="card-body p-3">
                                        <h6 class="mb-0">Total Leads</h6>
                                        <h3 class="mb-0">{{ \App\Models\UserLead::count() }}</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-success text-white">
                                    <div class="card-body p-3">
                                        <h6 class="mb-0">This Month</h6>
                                        <h3 class="mb-0">{{ \App\Models\UserLead::whereMonth('created_at', date('m'))->count() }}</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-info text-white">
                                    <div class="card-body p-3">
                                        <h6 class="mb-0">This Week</h6>
                                        <h3 class="mb-0">{{ \App\Models\UserLead::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count() }}</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-warning text-white">
                                    <div class="card-body p-3">
                                        <h6 class="mb-0">Today</h6>
                                        <h3 class="mb-0">{{ \App\Models\UserLead::whereDate('created_at', today())->count() }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Filter Section --}}
                        <div class="filter-section">
                            <form method="GET" action="{{ route('admin.leads.index') }}" id="filterForm">
                                <div class="row g-3">
                                    <div class="col-md-2">
                                        <div class="filter-label">Name</div>
                                        <input type="text" class="form-control" name="name" 
                                               placeholder="Search by name..." 
                                               value="{{ request('name') }}">
                                    </div>
                                    
                                    <div class="col-md-2">
                                        <div class="filter-label">Email</div>
                                        <input type="text" class="form-control" name="email" 
                                               placeholder="Search by email..." 
                                               value="{{ request('email') }}">
                                    </div>
                                    
                                    <div class="col-md-2">
                                        <div class="filter-label">Phone</div>
                                        <input type="text" class="form-control" name="phone" 
                                               placeholder="Search by phone..." 
                                               value="{{ request('phone') }}">
                                    </div>
                                    
                                    <div class="col-md-2">
                                        <div class="filter-label">User Type</div>
                                        <select class="form-select" name="user_type">
                                            <option value="">All Types</option>
                                            <option value="student" {{ request('user_type') == 'student' ? 'selected' : '' }}>Student</option>
                                            <option value="teacher" {{ request('user_type') == 'teacher' ? 'selected' : '' }}>Teacher</option>
                                            <option value="parent" {{ request('user_type') == 'parent' ? 'selected' : '' }}>Parent</option>
                                            <option value="staff" {{ request('user_type') == 'staff' ? 'selected' : '' }}>Staff</option>
                                            <option value="school/institute" {{ request('user_type') == 'school/institute' ? 'selected' : '' }}>School/Institute</option>
                                        </select>
                                    </div>
                                    
                                    <div class="col-md-2">
                                        <div class="filter-label">Date From</div>
                                        <input type="date" class="form-control" name="date_from" 
                                               value="{{ request('date_from') }}">
                                    </div>
                                    
                                    <div class="col-md-2">
                                        <div class="filter-label">Date To</div>
                                        <input type="date" class="form-control" name="date_to" 
                                               value="{{ request('date_to') }}">
                                    </div>
                                    
                                    <div class="col-md-12 d-flex gap-2">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-search me-2"></i> Search
                                        </button>
                                        <a href="{{ route('admin.leads.index') }}" class="btn btn-secondary">
                                            <i class="fas fa-undo me-2"></i> Reset
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>

                        {{-- Active Filters Display --}}
                        @if(request()->hasAny(['name', 'email', 'phone', 'user_type', 'date_from', 'date_to']))
                        <div class="mb-3">
                            <div class="d-flex flex-wrap align-items-center">
                                <span class="me-2"><i class="fas fa-filter text-primary"></i> Active Filters:</span>
                                
                                @if(request('name'))
                                    <span class="active-filter-badge">
                                        Name: "{{ request('name') }}"
                                        <a href="{{ route('admin.leads.index', array_merge(request()->except(['name', 'page']))) }}" class="ms-2 text-danger">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    </span>
                                @endif
                                
                                @if(request('email'))
                                    <span class="active-filter-badge">
                                        Email: "{{ request('email') }}"
                                        <a href="{{ route('admin.leads.index', array_merge(request()->except(['email', 'page']))) }}" class="ms-2 text-danger">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    </span>
                                @endif
                                
                                @if(request('phone'))
                                    <span class="active-filter-badge">
                                        Phone: "{{ request('phone') }}"
                                        <a href="{{ route('admin.leads.index', array_merge(request()->except(['phone', 'page']))) }}" class="ms-2 text-danger">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    </span>
                                @endif
                                
                                @if(request('user_type'))
                                    <span class="active-filter-badge">
                                        User Type: {{ ucfirst(str_replace('/', ' ', request('user_type'))) }}
                                        <a href="{{ route('admin.leads.index', array_merge(request()->except(['user_type', 'page']))) }}" class="ms-2 text-danger">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    </span>
                                @endif
                                
                                @if(request('date_from'))
                                    <span class="active-filter-badge">
                                        From: {{ request('date_from') }}
                                        <a href="{{ route('admin.leads.index', array_merge(request()->except(['date_from', 'page']))) }}" class="ms-2 text-danger">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    </span>
                                @endif
                                
                                @if(request('date_to'))
                                    <span class="active-filter-badge">
                                        To: {{ request('date_to') }}
                                        <a href="{{ route('admin.leads.index', array_merge(request()->except(['date_to', 'page']))) }}" class="ms-2 text-danger">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    </span>
                                @endif
                                
                                <a href="{{ route('admin.leads.index') }}" class="btn btn-sm btn-outline-secondary ms-2">
                                    <i class="fas fa-undo me-1"></i> Clear All
                                </a>
                            </div>
                        </div>
                        @endif

                        {{-- Leads Table --}}
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>User Type</th>
                                        <th>City</th>
                                        <th>Subject</th>
                                        <th>Submitted</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($leads as $lead)
                                    <tr>
                                        <td>{{ $lead->id }}</td>
                                        <td>
                                            <strong>{{ $lead->name }}</strong>
                                        </td>
                                        <td>
                                            <a href="mailto:{{ $lead->email }}">{{ $lead->email }}</a>
                                        </td>
                                        <td>{{ $lead->phone }}</td>
                                        <td>
                                            @php
                                                $typeClass = str_replace('/', '-', $lead->user_type);
                                            @endphp
                                            <span class="user-type-badge user-type-{{ $typeClass }}">
                                                {{ ucfirst(str_replace('/', ' ', $lead->user_type)) }}
                                            </span>
                                        </td>
                                        <td>{{ $lead->city ?? '—' }}</td>
                                        <td>
                                            @if($lead->subject)
                                                <span title="{{ $lead->subject }}">{{ Str::limit($lead->subject, 30) }}</span>
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td>
                                            <div>
                                                {{ $lead->created_at->format('d M Y') }}
                                                <br>
                                                <small class="text-muted">{{ $lead->created_at->format('h:i A') }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="action-buttons d-flex gap-2">
                                                <button class="btn btn-sm btn-info view-lead" data-id="{{ $lead->id }}" data-name="{{ $lead->name }}">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button class="btn btn-sm btn-danger delete-lead" data-id="{{ $lead->id }}" data-name="{{ $lead->name }}">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="9" class="text-center py-4">
                                            <i class="fas fa-inbox fa-2x text-muted mb-2 d-block"></i>
                                            No leads found
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{-- Pagination --}}
                        @if($leads->hasPages())
                            {{ $leads->appends(request()->query())->links('vendor.pagination') }}
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

{{-- View Lead Modal --}}
<div class="modal fade" id="viewLeadModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-user me-2"></i>
                    Lead Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="leadDetails">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary"></div>
                    <p class="mt-2">Loading...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Delete Confirmation Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Confirm Delete
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="mb-2">Are you sure you want to delete this lead?</p>
                <p class="text-danger small mb-0">
                    <i class="fas fa-info-circle me-1"></i>
                    This action cannot be undone.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Cancel
                </button>
                <button type="button" class="btn btn-danger" id="confirmDelete">
                    <i class="fas fa-trash me-1"></i> Delete Lead
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    let deleteId = null;

    // View Lead Details
    $('.view-lead').click(function() {
        const leadId = $(this).data('id');
        const leadName = $(this).data('name');
        
        $('#viewLeadModal').modal('show');
        
        $.ajax({
            url: '{{ url("admin/leads") }}/' + leadId,
            type: 'GET',
            success: function(response) {
                // Handle AJAX response - you'll need to create a separate endpoint
                // Or load the show view
                window.location.href = '{{ url("admin/leads") }}/' + leadId;
            },
            error: function() {
                $('#leadDetails').html(`
                    <div class="text-center py-4">
                        <i class="fas fa-error fa-2x text-danger mb-2 d-block"></i>
                        <p>Failed to load lead details.</p>
                    </div>
                `);
            }
        });
    });

    // Delete lead
    $('.delete-lead').click(function() {
        deleteId = $(this).data('id');
        $('#deleteModal').modal('show');
    });

    $('#confirmDelete').click(function() {
        if (!deleteId) return;
        
        const deleteBtn = $(this);
        deleteBtn.html('<i class="fas fa-spinner fa-spin me-1"></i> Deleting...').prop('disabled', true);
        
        $.ajax({
            url: '{{ url("admin/leads") }}/' + deleteId,
            type: 'DELETE',
            data: { _token: '{{ csrf_token() }}' },
            success: function(response) {
                if (response.success) {
                    showToast('success', response.message);
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
                } else {
                    showToast('error', response.message);
                    deleteBtn.html('Delete Lead').prop('disabled', false);
                    $('#deleteModal').modal('hide');
                }
            },
            error: function() {
                showToast('error', 'Failed to delete lead.');
                deleteBtn.html('Delete Lead').prop('disabled', false);
                $('#deleteModal').modal('hide');
            }
        });
    });

    function showToast(type, message) {
        const toastHtml = `
            <div class="toast align-items-center text-white bg-${type} border-0 show" role="alert" style="position: fixed; bottom: 20px; right: 20px; z-index: 9999;">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} me-2"></i>
                        ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        `;
        
        $('body').append(toastHtml);
        
        setTimeout(() => {
            $('.toast').remove();
        }, 5000);
    }

    function exportLeads() {
        // Get all filter values
        const name = $('input[name="name"]').val();
        const email = $('input[name="email"]').val();
        const phone = $('input[name="phone"]').val();
        const userType = $('select[name="user_type"]').val();
        const dateFrom = $('input[name="date_from"]').val();
        const dateTo = $('input[name="date_to"]').val();
        
        // Build URL with query parameters
        let url = '{{ route("admin.leads.export") }}?';
        if (name) url += 'name=' + encodeURIComponent(name) + '&';
        if (email) url += 'email=' + encodeURIComponent(email) + '&';
        if (phone) url += 'phone=' + encodeURIComponent(phone) + '&';
        if (userType) url += 'user_type=' + encodeURIComponent(userType) + '&';
        if (dateFrom) url += 'date_from=' + encodeURIComponent(dateFrom) + '&';
        if (dateTo) url += 'date_to=' + encodeURIComponent(dateTo) + '&';
        
        // Redirect to download
        window.location.href = url;
    }
</script>
@endsection