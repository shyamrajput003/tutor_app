<!-- Hidden Details Modal -->
<div class="modal fade" id="hiddenDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update Hidden Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('teacher.requirements.hidden-details') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        These details will be visible to students after they make payment.
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Full Address</label>
                            <textarea name="full_address" class="form-control" rows="2">{{ auth()->user()->teacherHiddenDetails->full_address ?? '' }}</textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Alternate Phone</label>
                            <input type="text" name="alternate_phone" class="form-control" 
                                   value="{{ auth()->user()->teacherHiddenDetails->alternate_phone ?? '' }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">WhatsApp Number</label>
                            <input type="text" name="whatsapp_number" class="form-control" 
                                   value="{{ auth()->user()->teacherHiddenDetails->whatsapp_number ?? '' }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Private Email</label>
                            <input type="email" name="email_private" class="form-control" 
                                   value="{{ auth()->user()->teacherHiddenDetails->email_private ?? '' }}">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Experience Details</label>
                            <textarea name="experience_details" class="form-control" rows="3">{{ auth()->user()->teacherHiddenDetails->experience_details ?? '' }}</textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Qualification Documents (PDF)</label>
                            <input type="file" name="qualification_documents" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                            @if(auth()->user()->teacherHiddenDetails->qualification_documents ?? false)
                                <small class="text-success">
                                    <i class="fas fa-check me-1"></i> Already uploaded
                                </small>
                            @endif
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Video Introduction</label>
                            <input type="file" name="video_intro" class="form-control" accept="video/*">
                            @if(auth()->user()->teacherHiddenDetails->video_intro_url ?? false)
                                <small class="text-success">
                                    <i class="fas fa-check me-1"></i> Already uploaded
                                </small>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>