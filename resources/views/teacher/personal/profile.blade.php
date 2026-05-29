@extends('teacher.layouts.app')
@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="page-header">
            <h3 class="page-title">Admin Profile</h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('teacher/dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Profile</li>
                </ol>
            </nav>
        </div>
        
        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li><i class="fas fa-exclamation-circle me-2"></i> {{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <!-- Left Profile Column -->
                            <div class="col-lg-4">
                                <!-- Profile Header -->
                                <div class="border-bottom text-center pb-4 position-relative">
                                    <div class="profile-image-container mb-3">
                                        <img src="{{ asset('assets/teacher/images/faces/face12.jpg') }}" 
                                             alt="profile"
                                             class="img-lg rounded-circle mb-3" 
                                             id="profileImage"
                                             style="width: 150px; height: 150px; object-fit: cover;">
                                        <button type="button" 
                                                class="btn btn-sm btn-primary position-absolute"
                                                style="bottom: 20px; right: 100px;"
                                                data-bs-toggle="modal" 
                                                data-bs-target="#changeImageModal">
                                            <i class="fas fa-camera"></i>
                                        </button>
                                    </div>
                                    <div class="mb-3">
                                        <h3 class="mb-1">{{ $admin->name }}</h3>
                                        <div class="d-flex align-items-center justify-content-center">
                                            <h6 class="mb-0 me-2 text-muted">
                                                <i class="fas fa-user-tag me-1"></i>
                                                {{ ucfirst($admin->type) }}
                                            </h6>
                                        </div>
                                        <div class="mt-2">
                                            <span class="badge bg-{{ $admin->is_active ? 'success' : 'danger' }}">
                                                <i class="fas fa-circle me-1"></i>
                                                {{ $admin->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </div>
                                    </div>
                                    <p class="text-muted mb-3">{{ $admin->email }}</p>
                                    <div class="d-flex justify-content-center">
                                        <button class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                                            <i class="fas fa-edit me-1"></i> Edit Profile
                                        </button>
                                        <button class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                                            <i class="fas fa-key me-1"></i> Change Password
                                        </button>
                                    </div>
                                </div>

                                <!-- Skills Section -->
                                <div class="border-bottom py-4">
                                    <h5 class="mb-3">Skills & Expertise</h5>
                                    <div class="mb-3">
                                        <span class="badge bg-info me-1 mb-2">Administration</span>
                                        <span class="badge bg-info me-1 mb-2">Management</span>
                                        <span class="badge bg-info me-1 mb-2">System Control</span>
                                        <span class="badge bg-info me-1 mb-2">User Management</span>
                                        <span class="badge bg-info me-1 mb-2">Dashboard Analytics</span>
                                    </div>
                                </div>

                                <!-- Progress Stats -->
                                <div class="border-bottom py-4">
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between mb-2">
                                            <span class="text-muted">Profile Completion</span>
                                            <span class="text-primary">75%</span>
                                        </div>
                                        <div class="progress" style="height: 8px;">
                                            <div class="progress-bar bg-primary" style="width: 75%"></div>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between mb-2">
                                            <span class="text-muted">Activity Level</span>
                                            <span class="text-success">85%</span>
                                        </div>
                                        <div class="progress" style="height: 8px;">
                                            <div class="progress-bar bg-success" style="width: 85%"></div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Contact Information -->
                                <div class="py-4">
                                    <h5 class="mb-3">Contact Information</h5>
                                    <div class="list-group list-group-flush">
                                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                            <div>
                                                <i class="fas fa-envelope text-primary me-2"></i>
                                                <span>Email</span>
                                            </div>
                                            <span class="text-muted">{{ $admin->email }}</span>
                                        </div>
                                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                            <div>
                                                <i class="fas fa-sign-in-alt text-primary me-2"></i>
                                                <span>Last Login</span>
                                            </div>
                                            <span class="text-muted">
                                                {{ \Carbon\Carbon::parse($admin->last_login_at)->format('d M Y, h:i A') }}
                                            </span>
                                        </div>
                                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                            <div>
                                                <i class="fas fa-globe text-primary me-2"></i>
                                                <span>Last Login IP</span>
                                            </div>
                                            <span class="text-muted">{{ $admin->last_login_ip }}</span>
                                        </div>
                                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                            <div>
                                                <i class="fas fa-calendar-alt text-primary me-2"></i>
                                                <span>Member Since</span>
                                            </div>
                                            <span class="text-muted">
                                                {{ \Carbon\Carbon::parse($admin->created_at)->format('d M Y') }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Content Column -->
                            <div class="col-lg-8">
                                <!-- Action Buttons -->
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <h4 class="mb-0">Activity Dashboard</h4>
                                    <div>
                                        <button class="btn btn-outline-primary me-2">
                                            <i class="fas fa-download me-1"></i> Export
                                        </button>
                                    </div>
                                </div>

                                <!-- Tab Navigation -->
                                <div class="mt-4">
                                    <ul class="nav nav-tabs" id="profileTab" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="activity-tab" data-bs-toggle="tab" 
                                                    data-bs-target="#activity" type="button" role="tab">
                                                <i class="fas fa-chart-line me-1"></i> Activity
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="messages-tab" data-bs-toggle="tab" 
                                                    data-bs-target="#messages" type="button" role="tab">
                                                <i class="fas fa-comments me-1"></i> Messages
                                                <span class="badge bg-danger ms-1">3</span>
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="settings-tab" data-bs-toggle="tab" 
                                                    data-bs-target="#settings" type="button" role="tab">
                                                <i class="fas fa-cog me-1"></i> Settings
                                            </button>
                                        </li>
                                    </ul>
                                    
                                    <div class="tab-content p-3 border border-top-0 rounded-bottom" id="profileTabContent">
                                        <!-- Activity Tab -->
                                        <div class="tab-pane fade show active" id="activity" role="tabpanel">
                                            <h5 class="mb-3">Recent Activities</h5>
                                            <div class="timeline">
                                                @foreach($activityLogs as $log)
                                                <div class="timeline-item">
                                                    <div class="timeline-badge bg-{{ $log['color'] }}">
                                                        <i class="fas {{ $log['icon'] }}"></i>
                                                    </div>
                                                    <div class="timeline-panel">
                                                        <div class="timeline-heading">
                                                            <h6 class="timeline-title">{{ $log['action'] }}</h6>
                                                            <small class="text-muted">
                                                                <i class="far fa-clock"></i> 
                                                                {{ \Carbon\Carbon::parse($log['created_at'])->diffForHumans() }}
                                                            </small>
                                                        </div>
                                                        <div class="timeline-body">
                                                            <p>{{ $log['description'] }}</p>
                                                            @if($log['ip_address'])
                                                            <small class="text-muted">IP: {{ $log['ip_address'] }}</small>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        
                                        <!-- Messages Tab -->
                                        <div class="tab-pane fade" id="messages" role="tabpanel">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <h5 class="mb-0">Messages</h5>
                                                <button class="btn btn-sm btn-primary">
                                                    <i class="fas fa-plus me-1"></i> New Message
                                                </button>
                                            </div>
                                            <div class="alert alert-info">
                                                <i class="fas fa-info-circle me-2"></i>
                                                No new messages
                                            </div>
                                        </div>
                                        
                                        <!-- Settings Tab -->
                                        <div class="tab-pane fade" id="settings" role="tabpanel">
                                            <h5 class="mb-3">Profile Settings</h5>
                                            <form action="{{ url('teacher/profile/settings') }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="mb-3">
                                                    <label class="form-label">Email Notifications</label>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" id="emailNotifications" name="email_notifications" value="1" checked>
                                                        <label class="form-check-label" for="emailNotifications">
                                                            Receive email notifications
                                                        </label>
                                                    </div>
                                                </div>
                                                <button type="submit" class="btn btn-primary">Save Settings</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <!-- Quick Stats -->
                                <div class="row mt-4">
                                    <div class="col-md-4">
                                        <div class="card bg-primary text-white">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <h6 class="text-white">Total Logins</h6>
                                                        <h4 class="mb-0">{{ $stats['total_logins'] }}</h4>
                                                    </div>
                                                    <i class="fas fa-sign-in-alt fa-2x"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="card bg-success text-white">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <h6 class="text-white">Active Days</h6>
                                                        <h4 class="mb-0">{{ $stats['active_days'] }}</h4>
                                                    </div>
                                                    <i class="fas fa-calendar-check fa-2x"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="card bg-info text-white">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <h6 class="text-white">Tasks Completed</h6>
                                                        <h4 class="mb-0">{{ $stats['tasks_completed'] }}</h4>
                                                    </div>
                                                    <i class="fas fa-tasks fa-2x"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- Modals -->
<!-- Edit Profile Modal -->
<div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editProfileModalLabel">Edit Profile</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ url('teacher/profile/update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ $admin->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ $admin->email }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone Number (Optional)</label>
                        <input type="text" class="form-control" id="phone" name="phone" value="{{ $admin->phone ?? '' }}">
                    </div>
                    <div class="mb-3">
                        <label for="current_password" class="form-label">Current Password (for verification)</label>
                        <input type="password" class="form-control" id="current_password" name="current_password" required>
                        <small class="text-muted">Enter your current password to save changes</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Change Password Modal -->
<div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="changePasswordModalLabel">Change Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <!-- FIXED FORM ACTION - Line 163 -->
            <form action="{{ url('teacher/profile/password') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="current_password" class="form-label">Current Password</label>
                        <input type="password" class="form-control" id="current_password" name="current_password" required>
                    </div>
                    <div class="mb-3">
                        <label for="new_password" class="form-label">New Password</label>
                        <input type="password" class="form-control" id="new_password" name="new_password" required minlength="8">
                        <small class="text-muted">Minimum 8 characters</small>
                    </div>
                    <div class="mb-3">
                        <label for="new_password_confirmation" class="form-label">Confirm New Password</label>
                        <input type="password" class="form-control" id="new_password_confirmation" name="new_password_confirmation" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Password</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Profile Image Upload Modal -->
<div class="modal fade" id="changeImageModal" tabindex="-1" aria-labelledby="changeImageModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="changeImageModalLabel">Upload Profile Picture</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ url('teacher/profile/image') }}" method="POST" enctype="multipart/form-data" id="imageUploadForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="profile_image" class="form-label">Select Image</label>
                        <input type="file" class="form-control" id="profile_image" name="profile_image" accept="image/*" required>
                        <small class="text-muted">Max file size: 2MB | Supported formats: JPEG, PNG, JPG, GIF</small>
                    </div>
                    <div class="text-center">
                        <img id="imagePreview" src="#" alt="Preview" style="max-width: 200px; display: none;" class="img-fluid rounded mb-3">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="uploadImageBtn">
                        <i class="fas fa-upload me-1"></i> Upload
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add CSS for Timeline -->
<style>
    .timeline {
        position: relative;
        padding: 20px 0;
    }
    .timeline-item {
        position: relative;
        padding-left: 40px;
        margin-bottom: 30px;
    }
    .timeline-badge {
        position: absolute;
        left: 0;
        top: 0;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
    }
    .timeline-panel {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 15px;
        position: relative;
    }
    .timeline-title {
        font-size: 1rem;
        margin-bottom: 5px;
    }
    .timeline-body {
        font-size: 0.9rem;
        color: #666;
    }
    .profile-image-container {
        position: relative;
        display: inline-block;
    }
    .list-group-item {
        border: none;
        padding: 10px 0;
    }
</style>

<!-- JavaScript for Image Preview and AJAX Upload -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Image Preview
    const profileImageInput = document.getElementById('profile_image');
    const imagePreview = document.getElementById('imagePreview');
    
    if (profileImageInput) {
        profileImageInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                    imagePreview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        });
    }
    
    // AJAX Form Submission for Image Upload
    const imageUploadForm = document.getElementById('imageUploadForm');
    if (imageUploadForm) {
        imageUploadForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const uploadBtn = document.getElementById('uploadImageBtn');
            const originalBtnText = uploadBtn.innerHTML;
            
            uploadBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Uploading...';
            uploadBtn.disabled = true;
            
            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update profile image
                    document.getElementById('profileImage').src = data.image_url;
                    
                    // Show success message
                    alert('Profile image uploaded successfully!');
                    
                    // Close modal
                    const modal = bootstrap.Modal.getInstance(document.getElementById('changeImageModal'));
                    modal.hide();
                    
                    // Reset form
                    imageUploadForm.reset();
                    imagePreview.style.display = 'none';
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while uploading the image.');
            })
            .finally(() => {
                uploadBtn.innerHTML = originalBtnText;
                uploadBtn.disabled = false;
            });
        });
    }
    
    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);
});
</script>

@endsection