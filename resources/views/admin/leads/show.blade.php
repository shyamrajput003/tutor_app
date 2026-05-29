@extends('admin.layouts.app')

@section('title', 'Lead Details - ' . $lead->name)

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row mb-4">
            <div class="col-12">
                <a href="{{ route('admin.leads.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Back to Leads
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">
                            <i class="fas fa-user me-2 text-primary"></i>
                            Lead Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="info-card">
                                    <div class="info-label">Full Name</div>
                                    <div class="info-value">{{ $lead->name }}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-card">
                                    <div class="info-label">Email Address</div>
                                    <div class="info-value">
                                        <a href="mailto:{{ $lead->email }}">{{ $lead->email }}</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-card">
                                    <div class="info-label">Phone Number</div>
                                    <div class="info-value">
                                        <a href="tel:{{ $lead->phone }}">{{ $lead->phone }}</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-card">
                                    <div class="info-label">User Type</div>
                                    <div class="info-value">
                                        <span class="user-type-badge user-type-{{ str_replace('/', '-', $lead->user_type) }}">
                                            {{ ucfirst(str_replace('/', ' ', $lead->user_type)) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            @if($lead->city)
                            <div class="col-md-6">
                                <div class="info-card">
                                    <div class="info-label">City</div>
                                    <div class="info-value">{{ $lead->city }}</div>
                                </div>
                            </div>
                            @endif
                            @if($lead->subject)
                            <div class="col-md-12">
                                <div class="info-card">
                                    <div class="info-label">Subject</div>
                                    <div class="info-value">{{ $lead->subject }}</div>
                                </div>
                            </div>
                            @endif
                            @if($lead->message)
                            <div class="col-md-12">
                                <div class="info-card">
                                    <div class="info-label">Message</div>
                                    <div class="info-value">{{ $lead->message }}</div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card mb-3">
                    <div class="card-header bg-white">
                        <h6 class="mb-0">Submission Details</h6>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm">
                            <tr>
                                <th>Lead ID:</th>
                                <td>#{{ $lead->id }}</td>
                            </tr>
                            <tr>
                                <th>IP Address:</th>
                                <td>{{ $lead->ip_address ?? '—' }}</td>
                            </tr>
                            <tr>
                                <th>User Agent:</th>
                                <td><small>{{ Str::limit($lead->user_agent, 50) ?? '—' }}</small></td>
                            </tr>
                            <tr>
                                <th>Newsletter:</th>
                                <td>
                                    @if($lead->is_subscribed)
                                        <span class="status-subscribed">Subscribed</span>
                                    @else
                                        <span class="status-unsubscribed">Unsubscribed</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Created:</th>
                                <td>{{ $lead->created_at->format('d M Y, h:i A') }}</td>
                            </tr>
                            <tr>
                                <th>Last Updated:</th>
                                <td>{{ $lead->updated_at->format('d M Y, h:i A') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header bg-white">
                        <h6 class="mb-0">Actions</h6>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="mailto:{{ $lead->email }}" class="btn btn-primary">
                                <i class="fas fa-envelope me-2"></i> Send Email
                            </a>
                            <a href="tel:{{ $lead->phone }}" class="btn btn-info">
                                <i class="fas fa-phone me-2"></i> Call Now
                            </a>
                            <button type="button" class="btn btn-danger" onclick="deleteLead({{ $lead->id }})">
                                <i class="fas fa-trash me-2"></i> Delete Lead
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<style>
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

<script>
function deleteLead(id) {
    if (confirm('Are you sure you want to delete this lead?')) {
        $.ajax({
            url: '{{ url("admin/leads") }}/' + id,
            type: 'DELETE',
            data: { _token: '{{ csrf_token() }}' },
            success: function(response) {
                if (response.success) {
                    window.location.href = '{{ route("admin.leads.index") }}';
                } else {
                    alert('Failed to delete lead.');
                }
            },
            error: function() {
                alert('Error occurred while deleting.');
            }
        });
    }
}
</script>
@endsection