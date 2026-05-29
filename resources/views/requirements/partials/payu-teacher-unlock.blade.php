@php
    $payuSource = $payuSource ?? 'public';
    $unlockMoney = (float) ($requirement->unlock_amount ?? 99);
    if ($unlockMoney < 1) {
        $unlockMoney = 99;
    }
@endphp

<div class="modal fade payment-modal" id="requirementPayuModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color:#fff;">
                <h5 class="modal-title">
                    <i class="fas fa-lock-open me-2"></i> Unlock teacher contact (phone &amp; email)
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-7">
                        <form id="requirementPayuForm">
                            @csrf
                            <input type="hidden" name="requirement_id" value="{{ $requirement->id }}">
                            <input type="hidden" name="teacher_id" id="requirement_payu_teacher_id">
                            <input type="hidden" name="amount" value="{{ $unlockMoney }}">

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Your name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" value="{{ auth()->user()->name ?? '' }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Email</label>
                                <input type="email" name="email" class="form-control" value="{{ auth()->user()->email ?? '' }}" @if(auth()->check()) readonly @endif>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Mobile <span class="text-danger">*</span></label>
                                <input type="tel" name="mobile" class="form-control"
                                       value="{{ auth()->user()->phone ?? '' }}" required>
                            </div>

                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="requirementPayuTerms" required>
                                <label class="form-check-label" for="requirementPayuTerms">
                                    I agree to the terms and refund policy for this unlock payment.
                                </label>
                            </div>

                            <button type="submit" class="btn btn-success w-100 py-2" id="requirementPayuSubmit" disabled>
                                <i class="fas fa-credit-card me-2"></i> Pay ₹{{ number_format($unlockMoney, 2) }} &amp; unlock
                            </button>
                            <p class="text-muted small mt-2 mb-0">Secured by PayU.</p>
                        </form>
                    </div>
                    <div class="col-md-5">
                        <div class="p-3 bg-light rounded">
                            <h6 class="mb-3 fw-bold">Summary</h6>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Unlock</span>
                                <span class="fw-bold">₹{{ number_format($unlockMoney, 2) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted small">Platform (10%)</span>
                                <span class="text-muted small">₹{{ number_format($unlockMoney * 0.10, 2) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted small">Teacher receives</span>
                                <span class="text-success small fw-bold">₹{{ number_format($unlockMoney * 0.90, 2) }}</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between fw-bold">
                                <span>Total</span>
                                <span class="text-primary">₹{{ number_format($unlockMoney, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="requirementTeacherContactModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Teacher contact details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center" id="requirementTeacherContactBody">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    var payuSource = @json($payuSource);
    var requirementId = {{ (int) $requirement->id }};
    var payuCreateUrl = @json(route('payment.payu.create-order'));
    var checkStatusUrl = @json(url('/payment/check-status/'.$requirement->id));
    var hiddenDetailsBase = @json(url('/payment/teacher'));

    function requirementModalInstance(el) {
        if (!el) return null;
        if (window.bootstrap && bootstrap.Modal) {
            if (typeof bootstrap.Modal.getOrCreateInstance === 'function') {
                return bootstrap.Modal.getOrCreateInstance(el);
            }
            var existing = typeof bootstrap.Modal.getInstance === 'function' ? bootstrap.Modal.getInstance(el) : null;
            if (existing) return existing;
            return new bootstrap.Modal(el);
        }
        return null;
    }

    function openRequirementPayuModal() {
        var el = document.getElementById('requirementPayuModal');
        var modal = requirementModalInstance(el);
        if (modal) { modal.show(); return; }
        if (window.jQuery && jQuery.fn.modal) { jQuery(el).modal('show'); }
    }

    function closeRequirementPayuModal() {
        var el = document.getElementById('requirementPayuModal');
        var modal = requirementModalInstance(el);
        if (modal) { modal.hide(); return; }
        if (window.jQuery && jQuery.fn.modal) { jQuery(el).modal('hide'); }
    }

    function openTeacherContactModal() {
        var el = document.getElementById('requirementTeacherContactModal');
        var modal = requirementModalInstance(el);
        if (modal) { modal.show(); return; }
        if (window.jQuery && jQuery.fn.modal) { jQuery(el).modal('show'); }
    }

    window.requirementUnlockTeacher = function (teacherId) {
        var input = document.getElementById('requirement_payu_teacher_id');
        if (input) input.value = teacherId;
        openRequirementPayuModal();
    };

    window.unlockRequirementTeacher = window.requirementUnlockTeacher;
    window.unlockTeacher = window.requirementUnlockTeacher;

    var termsEl = document.getElementById('requirementPayuTerms');
    var submitBtn = document.getElementById('requirementPayuSubmit');
    if (termsEl && submitBtn) {
        termsEl.addEventListener('change', function () {
            submitBtn.disabled = !this.checked;
        });
    }

    var payForm = document.getElementById('requirementPayuForm');
    if (payForm) {
        payForm.addEventListener('submit', function (e) {
            e.preventDefault();
            var payButton = document.getElementById('requirementPayuSubmit');
            var originalText = payButton.innerHTML;
            payButton.disabled = true;
            payButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Processing...';

            var formData = new FormData(payForm);
            var email = (formData.get('email') || '').toString();
            var mobile = (formData.get('mobile') || '').toString();
            var name = (formData.get('name') || '').toString();

            if (!name.trim()) {
                alert('Please enter your name.');
                payButton.disabled = false;
                payButton.innerHTML = originalText;
                return;
            }
            if (!/^\d{10}$/.test(mobile.replace(/\D/g, ''))) {
                alert('Please enter a valid 10-digit mobile number.');
                payButton.disabled = false;
                payButton.innerHTML = originalText;
                return;
            }

            fetch(payuCreateUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    requirement_id: formData.get('requirement_id'),
                    teacher_id: formData.get('teacher_id'),
                    amount: formData.get('amount'),
                    name: name,
                    mobile: mobile,
                    email: email,
                    source: payuSource
                })
            })
                .then(function (r) { return r.json(); })
                .then(function (data) {
                    if (data.success) {
                        var payuForm = document.createElement('form');
                        payuForm.method = 'POST';
                        payuForm.action = data.action_url;
                        Object.keys(data.params).forEach(function (key) {
                            var input = document.createElement('input');
                            input.type = 'hidden';
                            input.name = key;
                            input.value = data.params[key];
                            payuForm.appendChild(input);
                        });
                        document.body.appendChild(payuForm);
                        payuForm.submit();
                    } else {
                        alert('Failed to start payment: ' + (data.message || 'Unknown error'));
                        payButton.disabled = false;
                        payButton.innerHTML = originalText;
                    }
                })
                .catch(function () {
                    alert('Something went wrong. Please try again.');
                    payButton.disabled = false;
                    payButton.innerHTML = originalText;
                });
        });
    }

    window.requirementShowTeacherContact = function (teacherId) {
        fetch(checkStatusUrl + '/' + teacherId, { headers: { 'Accept': 'application/json' } })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (data.has_access) {
                    var detailUrl = hiddenDetailsBase + '/' + teacherId + '/hidden-details?requirement_id=' + encodeURIComponent(requirementId);
                    fetch(detailUrl, { headers: { 'Accept': 'application/json' } })
                        .then(function (r) { return r.json(); })
                        .then(function (res) {
                            if (res.success && res.data) {
                                var d = res.data;
                                var html = '<div class="contact-details text-start">' +
                                    '<h5 class="text-center mb-3">' + (d.teacher_name || 'Teacher') + '</h5>' +
                                    '<p><i class="fas fa-phone-alt me-2"></i> <strong>Phone:</strong> ' + (d.phone || '—') + '</p>' +
                                    '<p><i class="fas fa-envelope me-2"></i> <strong>Email:</strong> ' + (d.email || '—') + '</p>' +
                                    (d.whatsapp ? '<p><i class="fab fa-whatsapp me-2"></i> <strong>WhatsApp:</strong> ' + d.whatsapp + '</p>' : '') +
                                    (d.full_address ? '<p><i class="fas fa-map-marker-alt me-2"></i> ' + d.full_address + '</p>' : '') +
                                    (d.experience ? '<p><i class="fas fa-briefcase me-2"></i> ' + d.experience + '</p>' : '') +
                                    '</div>';
                                document.getElementById('requirementTeacherContactBody').innerHTML = html;
                                openTeacherContactModal();
                            } else {
                                alert('Could not load teacher details.');
                            }
                        });
                } else {
                    window.requirementUnlockTeacher(teacherId);
                }
            });
    };

    window.showRequirementTeacherContact = window.requirementShowTeacherContact;
    window.showTeacherContact = window.requirementShowTeacherContact;
})();
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof window.requirementShowTeacherContact !== 'function') {
        return;
    }

    var tid = {{ session('unlock_teacher_id') ? (int) session('unlock_teacher_id') : 'null' }};
    if (tid > 0) {
        window.requirementShowTeacherContact(tid);
        return;
    }

    var params = new URLSearchParams(window.location.search);
    var queryTid = parseInt(params.get('unlock_teacher_id') || '', 10);
    if (queryTid > 0) {
        window.requirementShowTeacherContact(queryTid);
    }
});
</script>
