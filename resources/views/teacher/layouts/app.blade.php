<!doctype html>
<html lang="en">
   <!-- Mirrored from demo.bootstrapdash.com/star-admin2-free/dist/themes/vertical-default-light/ by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 02 Jan 2026 15:13:22 GMT -->
   <head>
      <!-- Required meta tags -->
      <meta charset="utf-8" />
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
      <title>@yield('title', 'Teacher Panel')</title>
      @include('teacher.layouts.links')
      @include('teacher.layouts.custom_css')
   </head>
   <body class="with-welcome-text">
      <div class="container-scroller">
         @include('teacher.layouts.navbar')
         <!-- partial -->
         <div class="container-fluid page-body-wrapper">
            @include('teacher.layouts.sidebar')
            <!-- BEGIN: Content--> 
            @yield('content')
            <!-- END: Content-->
            @include('teacher.layouts.footer')
            <!-- partial -->
         </div>
         <!-- main-panel ends -->
      </div>
      <!-- page-body-wrapper ends -->
      </div>
      <!-- container-scroller -->
      @include('teacher.layouts.script')
      
      <div id="toastContainer" class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999; margin-top: 70px;">
          <!-- Toast notifications will appear here -->
      </div>
      
      @include('teacher.requirements.hidden-details-modal')
      
      <script>
         // Toast Notification Functions
         function showToast(type, title, message, duration = 5000) {
            const container = document.getElementById('toastContainer');
            
            // Create unique ID for toast
            const toastId = 'toast-' + Date.now();
            
            // Icon based on type
            let icon = '';
            let bgColor = '';
            
            switch(type) {
               case 'success':
                     icon = '<i class="fas fa-check-circle me-2"></i>';
                     bgColor = 'bg-success';
                     break;
               case 'error':
                     icon = '<i class="fas fa-times-circle me-2"></i>';
                     bgColor = 'bg-danger';
                     break;
               case 'warning':
                     icon = '<i class="fas fa-exclamation-triangle me-2"></i>';
                     bgColor = 'bg-warning';
                     break;
               case 'info':
                     icon = '<i class="fas fa-info-circle me-2"></i>';
                     bgColor = 'bg-info';
                     break;
            }
            
            const toastHtml = `
               <div id="${toastId}" class="toast ${bgColor} text-white" role="alert" aria-live="assertive" aria-atomic="true">
                     <div class="toast-header ${bgColor} text-white">
                        ${icon}
                        <strong class="me-auto">${title}</strong>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
                     </div>
                     <div class="toast-body">
                        ${message}
                     </div>
               </div>
            `;
            
            // Add toast to container
            container.insertAdjacentHTML('beforeend', toastHtml);
            
            // Initialize and show toast
            const toastElement = document.getElementById(toastId);
            const toast = new bootstrap.Toast(toastElement, {
               delay: duration
            });
            toast.show();
            
            // Remove toast from DOM after it hides
            toastElement.addEventListener('hidden.bs.toast', function () {
               this.remove();
            });
         }
         
         // Display session messages
         @if(session('success'))
            showToast('success', 'Success!', '{{ session('success') }}');
         @endif
         
         @if(session('error'))
            showToast('error', 'Error!', '{{ session('error') }}');
         @endif
         
         @if(session('warning'))
            showToast('warning', 'Warning!', '{{ session('warning') }}');
         @endif
         
         @if(session('info'))
            showToast('info', 'Info!', '{{ session('info') }}');
         @endif
      </script>
   </body>
   <!-- Mirrored from demo.bootstrapdash.com/star-admin2-free/dist/themes/vertical-default-light/ by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 02 Jan 2026 15:15:06 GMT -->
</html>