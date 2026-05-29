<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>

<!-- plugins:js -->
<script src="{{ asset('assets/admin/js/vendor.bundle.base.js') }}"></script>
<script src="{{ asset('assets/admin/js/bootstrap-datepicker.min.js') }}"></script>

<!-- Plugin js for this page -->
<script src="{{ asset('assets/admin/js/chart.umd.js') }}"></script>
<script src="{{ asset('assets/admin/js/progressbar.min.js') }}"></script>

<!-- inject:js -->
<script src="{{ asset('assets/admin/js/off-canvas.js') }}"></script>
<script src="{{ asset('assets/admin/js/hoverable-collapse.js') }}"></script>
<script src="{{ asset('assets/admin/js/template.js') }}"></script>
<script src="{{ asset('assets/admin/js/settings.js') }}"></script>
<script src="{{ asset('assets/admin/js/todolist.js') }}"></script>

<!-- Custom js for this page-->
<script src="{{ asset('assets/admin/js/jquery.cookie.js') }}"></script>
<script src="{{ asset('assets/admin/js/dashboard.js') }}"></script>

<!-- Bootstrap 4 JS (NOT Bootstrap 5) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Flatpickr JS -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
document.getElementById('markAllNavbarNotifications')?.addEventListener('click', function (e) {
    e.preventDefault();
    e.stopPropagation();
    fetch('{{ route('admin.payments.notifications.mark-all-read') }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}',
            'Accept': 'application/json',
        },
    }).then(() => window.location.reload());
});
</script>

