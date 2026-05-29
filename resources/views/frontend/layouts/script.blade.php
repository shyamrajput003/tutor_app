<script src="{{ asset('assets/frontend/js/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('assets/frontend/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/frontend/js/jarallax.min.js') }}"></script>
<script src="{{ asset('assets/frontend/js/jquery.ajaxchimp.min.js') }}"></script>
<script src="{{ asset('assets/frontend/js/jquery.appear.min.js') }}"></script>
<script src="{{ asset('assets/frontend/js/swiper.min.js') }}"></script>
<script src="{{ asset('assets/frontend/js/jquery.magnific-popup.min.js') }}"></script>
<script src="{{ asset('assets/frontend/js/jquery.validate.min.js') }}"></script>
<script src="{{ asset('assets/frontend/js/odometer.min.js') }}"></script>
<script src="{{ asset('assets/frontend/js/wNumb.min.js') }}"></script>
<script src="{{ asset('assets/frontend/js/wow.js') }}"></script>
<script src="{{ asset('assets/frontend/js/isotope.js') }}"></script>
<script src="{{ asset('assets/frontend/js/owl.carousel.min.js') }}"></script>
<script src="{{ asset('assets/frontend/js/jquery-ui.js') }}"></script>
<script src="{{ asset('assets/frontend/js/jquery.nice-select.min.js') }}"></script>
<script src="{{ asset('assets/frontend/js/marquee.min.js') }}"></script>
<script src="{{ asset('assets/frontend/js/aos.js') }}"></script>
<script src="{{ asset('assets/frontend/js/gsap/gsap.js') }}"></script>
<script src="{{ asset('assets/frontend/js/gsap/ScrollTrigger.js') }}"></script>
<script src="{{ asset('assets/frontend/js/gsap/SplitText.js') }}"></script>
<script src="{{ asset('assets/frontend/js/script.js') }}"></script>


<!-- User Info Popup Modal - Starts -->
<style>
    /* Modal Overlay */
    .user-info-modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.8);
        backdrop-filter: blur(10px);
        z-index: 999999;
        justify-content: center;
        align-items: center;
        animation: fadeIn 0.3s ease;
    }

    .user-info-modal.active {
        display: flex;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    /* Modal Container */
    .user-info-container {
        position: relative;
        width: 90%;
        max-width: 550px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 25px;
        padding: 3px;
        animation: slideUp 0.5s ease;
    }

    @keyframes slideUp {
        from {
            transform: translateY(50px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    /* Modal Content */
    .user-info-content {
        background: white;
        border-radius: 22px;
        padding: 40px 35px;
        position: relative;
    }

    /* Close Button */
    .close-modal {
        position: absolute;
        top: 15px;
        right: 20px;
        font-size: 28px;
        cursor: pointer;
        color: #999;
        transition: all 0.3s ease;
        width: 35px;
        height: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #f5f5f5;
    }

    .close-modal:hover {
        color: #667eea;
        transform: rotate(90deg);
        background: #eef2ff;
    }

    /* Header */
    .popup-header {
        text-align: center;
        margin-bottom: 30px;
    }

    .popup-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
    }

    .popup-icon i {
        font-size: 35px;
        color: white;
    }

    .popup-header h2 {
        font-size: 28px;
        color: #333;
        margin-bottom: 10px;
        font-weight: 700;
    }

    .popup-header p {
        color: #666;
        font-size: 14px;
        line-height: 1.5;
    }

    /* Form Styles */
    .form-group {
        margin-bottom: 20px;
        position: relative;
    }

    .form-group input,
    .form-group select {
        width: 100%;
        padding: 14px 20px;
        border: 2px solid #e0e0e0;
        border-radius: 12px;
        font-size: 15px;
        transition: all 0.3s ease;
        outline: none;
        background: white;
    }

    .form-group select {
        cursor: pointer;
        appearance: none;
        background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="%23666" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>');
        background-repeat: no-repeat;
        background-position: right 20px center;
    }

    .form-group input:focus,
    .form-group select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .form-group input.error,
    .form-group select.error {
        border-color: #ef4444;
    }

    .error-message {
        color: #ef4444;
        font-size: 12px;
        margin-top: 5px;
        display: none;
    }

    .error-message.show {
        display: block;
    }

    /* Submit Button */
    .submit-btn {
        width: 100%;
        padding: 15px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-top: 10px;
    }

    .submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
    }

    .submit-btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }

    /* Loading Spinner */
    .spinner {
        display: inline-block;
        width: 20px;
        height: 20px;
        border: 2px solid rgba(255,255,255,0.3);
        border-radius: 50%;
        border-top-color: white;
        animation: spin 0.6s linear infinite;
        margin-right: 8px;
        vertical-align: middle;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    /* Success Message */
    .success-message {
        text-align: center;
        padding: 20px;
    }

    .success-message .success-icon {
        width: 80px;
        height: 80px;
        background: #10b981;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
    }

    .success-message .success-icon i {
        font-size: 40px;
        color: white;
    }

    .success-message h3 {
        font-size: 24px;
        color: #333;
        margin-bottom: 10px;
    }

    .success-message p {
        color: #666;
        margin-bottom: 20px;
    }

    .close-success-btn {
        padding: 12px 30px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .user-info-content {
            padding: 30px 20px;
        }
        
        .popup-header h2 {
            font-size: 24px;
        }
        
        .form-group input,
        .form-group select {
            padding: 12px 16px;
            font-size: 14px;
        }
    }
</style>

<div id="userInfoModal" class="user-info-modal">
    <div class="user-info-container">
        <div class="user-info-content">
            <div class="close-modal" onclick="closeModal()">
                <i class="fas fa-times"></i>
            </div>
            
            <!-- Form Section -->
            <div id="popupFormSection">
                <div class="popup-header">
                    <div class="popup-icon">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <h2>Welcome to TutorWale!</h2>
                    <p>Please share your details to get personalized<br>learning recommendations</p>
                </div>
                
                <form id="userInfoForm" class="lead-capture-form"
                      data-success-hide="#popupFormSection"
                      data-success-show="#popupSuccessSection">
                    @csrf
                    <div class="form-group">
                        <input type="text" id="name" name="name" placeholder="Full Name *" required>
                        <div class="error-message" data-lead-error="name" id="nameError"></div>
                    </div>
                    
                    <div class="form-group">
                        <input type="email" id="email" name="email" placeholder="Email Address *" required>
                        <div class="error-message" data-lead-error="email" id="emailError"></div>
                    </div>
                    
                    <div class="form-group">
                        <input type="tel" id="phone" name="phone" placeholder="Phone Number *" required>
                        <div class="error-message" data-lead-error="phone" id="phoneError"></div>
                    </div>
                    
                    <div class="form-group">
                        <select id="user_type" name="user_type" required>
                            <option value="">Select Your Role *</option>
                            <option value="student">📚 Student</option>
                            <option value="teacher">👨‍🏫 Teacher</option>
                            <option value="parent">👪 Parent</option>
                            <option value="staff">💼 Staff</option>
                            <option value="school/institute">🏫 School/Institute</option>
                        </select>
                        <div class="error-message" data-lead-error="user_type" id="userTypeError"></div>
                    </div>

                    @include('frontend.partials.lead-captcha')

                    <button type="submit" class="submit-btn" id="submitBtn">
                        <span data-lead-btn-text id="btnText">Get Started</span>
                        <span data-lead-btn-loader id="btnLoader" style="display: none;">
                            <span class="spinner"></span> Submitting...
                        </span>
                    </button>
                </form>
            </div>
            
            <!-- Success Section (Hidden initially) -->
            <div id="popupSuccessSection" style="display: none;">
                <div class="success-message">
                    <div class="success-icon">
                        <i class="fas fa-check"></i>
                    </div>
                    <h3>Thank You! 🎉</h3>
                    <p>We've received your details. Our team will<br>contact you soon with exclusive offers!</p>
                    <button class="close-success-btn" onclick="closeModal()">Explore Now</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    let modalTimeout;
    
    // Check if user has already submitted the form (LocalStorage se check)
    function hasUserSubmitted() {
        return localStorage.getItem('userLeadSubmitted') === 'true';
    }
    
    // Check if modal was already shown before (LocalStorage se check)
    // This makes the popup appear only once across revisits/refresh/new tabs.
    function wasModalShownBefore() {
        return localStorage.getItem('popupShown') === 'true';
    }
    
    function setModalShownBefore() {
        localStorage.setItem('popupShown', 'true');
    }
    
    // Show modal after 5 seconds
    function showModalWithDelay() {
        // Agar user ne form submit kar diya hai to popup mat dikhao
        if (hasUserSubmitted()) {
            return;
        }
        
        // Agar pehle kabhi popup dikh chuka hai to mat dikhao
        if (wasModalShownBefore()) {
            return;
        }
        
        modalTimeout = setTimeout(function() {
            if (!hasUserSubmitted() && !wasModalShownBefore()) {
                document.getElementById('userInfoModal').classList.add('active');
                setModalShownBefore(); // Mark kar do ki popup dikh chuka hai
            }
        }, 5000);
    }
    
    // Close modal
    window.closeModal = function() {
        document.getElementById('userInfoModal').classList.remove('active');
    }
    
    // Validate email format
    function isValidEmail(email) {
        const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return regex.test(email);
    }
    
    // Validate phone number
    function isValidPhone(phone) {
        const regex = /^[6-9]\d{9}$/;
        return regex.test(phone);
    }
    
    const leadCaptchaRefreshUrl = @json(route('lead.captcha'));

    function updateAllCaptchaWidgets(captcha) {
        if (!captcha) {
            return;
        }
        document.querySelectorAll('[data-lead-captcha]').forEach(function(group) {
            const imageEl = group.querySelector('[data-captcha-image]');
            const keyEl = group.querySelector('[data-captcha-key]');
            const inputEl = group.querySelector('[data-captcha-input]');
            if (imageEl && captcha.image_url) {
                imageEl.src = captcha.image_url;
            }
            if (keyEl) {
                keyEl.value = captcha.key;
            }
            if (inputEl) {
                inputEl.value = '';
                inputEl.classList.remove('error');
            }
            const err = group.querySelector('[data-lead-error="captcha_answer"]');
            if (err) {
                err.classList.remove('show');
                err.textContent = '';
            }
        });
    }

    async function refreshLeadCaptcha() {
        const response = await fetch(leadCaptchaRefreshUrl, {
            headers: { 'Accept': 'application/json' }
        });
        const data = await response.json();
        updateAllCaptchaWidgets(data.captcha);
        return data.captcha;
    }

    document.addEventListener('click', function(e) {
        const refreshBtn = e.target.closest('[data-captcha-refresh]');
        if (!refreshBtn) {
            return;
        }
        e.preventDefault();
        refreshBtn.disabled = true;
        refreshLeadCaptcha()
            .catch(function() {
                alert('Could not refresh captcha. Please reload the page.');
            })
            .finally(function() {
                refreshBtn.disabled = false;
            });
    });

    function clearLeadFormErrors(form) {
        form.querySelectorAll('.error-message').forEach(function(el) {
            el.classList.remove('show');
            el.textContent = '';
        });
        form.querySelectorAll('.form-group input, .form-group select, .lead-captcha__input').forEach(function(el) {
            el.classList.remove('error');
        });
    }

    function wireLeadCaptureForm(form) {
        if (!form || form.dataset.leadWired === '1') {
            return;
        }
        form.dataset.leadWired = '1';

        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            clearLeadFormErrors(form);

            const nameInput = form.querySelector('[name="name"]');
            const emailInput = form.querySelector('[name="email"]');
            const phoneInput = form.querySelector('[name="phone"]');
            const userTypeInput = form.querySelector('[name="user_type"]');
            const captchaInput = form.querySelector('[data-captcha-input]');
            const captchaKeyInput = form.querySelector('[data-captcha-key]');

            const name = nameInput ? nameInput.value.trim() : '';
            const email = emailInput ? emailInput.value.trim() : '';
            const phone = phoneInput ? phoneInput.value.trim() : '';
            const userType = userTypeInput ? userTypeInput.value : '';
            const captchaAnswer = captchaInput ? captchaInput.value.trim() : '';
            const captchaKey = captchaKeyInput ? captchaKeyInput.value : '';

            let isValid = true;

            function showFieldError(field, message) {
                const err = form.querySelector('[data-lead-error="' + field + '"]');
                const input = form.querySelector('[name="' + field + '"]');
                if (err) {
                    err.textContent = message;
                    err.classList.add('show');
                }
                if (input) {
                    input.classList.add('error');
                }
                isValid = false;
            }

            if (name.length < 2) {
                showFieldError('name', 'Please enter your full name');
            }
            if (!isValidEmail(email)) {
                showFieldError('email', 'Please enter a valid email address');
            }
            if (!isValidPhone(phone)) {
                showFieldError('phone', 'Please enter a valid 10-digit mobile number');
            }
            if (!userType) {
                showFieldError('user_type', 'Please select your role');
            }
            if (captchaAnswer === '') {
                showFieldError('captcha_answer', 'Please enter the captcha code');
            }

            if (!isValid) {
                return;
            }

            const submitBtn = form.querySelector('[type="submit"]');
            const btnText = form.querySelector('[data-lead-btn-text]');
            const btnLoader = form.querySelector('[data-lead-btn-loader]');

            if (submitBtn) {
                submitBtn.disabled = true;
            }
            if (btnText) {
                btnText.style.display = 'none';
            }
            if (btnLoader) {
                btnLoader.style.display = 'inline-block';
            }

            try {
                const response = await fetch('{{ route("lead.store") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        name: name,
                        email: email,
                        phone: phone,
                        user_type: userType,
                        captcha_answer: captchaAnswer,
                        captcha_key: captchaKey
                    })
                });

                const data = await response.json();

                if (data.success) {
                    localStorage.setItem('userLeadSubmitted', 'true');
                    localStorage.setItem('userEmail', email);

                    const hideSel = form.getAttribute('data-success-hide');
                    const showSel = form.getAttribute('data-success-show');
                    if (hideSel) {
                        const hideEl = document.querySelector(hideSel);
                        if (hideEl) {
                            hideEl.style.display = 'none';
                        }
                    }
                    if (showSel) {
                        const showEl = document.querySelector(showSel);
                        if (showEl) {
                            showEl.style.display = 'block';
                        }
                    }
                } else if (data.errors) {
                    if (data.captcha) {
                        updateAllCaptchaWidgets(data.captcha);
                    }
                    if (data.errors.email) {
                        showFieldError('email', data.errors.email[0]);
                    }
                    if (data.errors.name) {
                        showFieldError('name', data.errors.name[0]);
                    }
                    if (data.errors.phone) {
                        showFieldError('phone', data.errors.phone[0]);
                    }
                    if (data.errors.user_type) {
                        showFieldError('user_type', data.errors.user_type[0]);
                    }
                    if (data.errors.captcha_answer) {
                        showFieldError('captcha_answer', data.errors.captcha_answer[0]);
                    }
                } else {
                    alert(data.message || 'Something went wrong. Please try again.');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Network error. Please check your connection and try again.');
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                }
                if (btnText) {
                    btnText.style.display = 'inline';
                }
                if (btnLoader) {
                    btnLoader.style.display = 'none';
                }
            }
        });
    }
    
    // Close modal when clicking outside
    var userInfoModalEl = document.getElementById('userInfoModal');
    if (userInfoModalEl) {
        userInfoModalEl.addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    }
    
    // Show modal when page loads
    document.addEventListener('DOMContentLoaded', function() {
        showModalWithDelay();

        document.querySelectorAll('form.lead-capture-form').forEach(wireLeadCaptureForm);
        
        // Add CSRF meta tag if not present
        if (!document.querySelector('meta[name="csrf-token"]')) {
            const meta = document.createElement('meta');
            meta.name = 'csrf-token';
            meta.content = '{{ csrf_token() }}';
            document.head.appendChild(meta);
        }
    });
    
    // Reset function for testing (remove in production)
    window.resetLeadForm = function() {
        localStorage.removeItem('userLeadSubmitted');
        localStorage.removeItem('userEmail');
        localStorage.removeItem('popupShown');
        location.reload();
    };
    // Callback button click handler - Popup open karega
    document.getElementById('callbackBtn')?.addEventListener('click', function(e) {
        e.preventDefault();
        
        // Check if user already submitted form
        if (localStorage.getItem('userLeadSubmitted') === 'true') {
            // Agar already submit kar chuke hain to thank you message dikhao
            showToast('Thank you! Our team will contact you soon.', 'success');
            return;
        }
        
        // Popup open karo
        const modal = document.getElementById('userInfoModal');
        if (modal) {
            modal.classList.add('active');
            
            // Clear any existing timeout
            if (window.modalTimeout) {
                clearTimeout(window.modalTimeout);
            }
        }
    });
    
    // Toast function agar pehle se nahi hai to add karo
    function showToast(message, type = 'success') {
        // Remove existing toast
        const existingToast = document.querySelector('.custom-toast');
        if (existingToast) {
            existingToast.remove();
        }
        
        // Create toast element
        const toast = document.createElement('div');
        toast.className = 'custom-toast';
        toast.style.cssText = `
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: ${type === 'success' ? '#10b981' : '#ef4444'};
            color: white;
            padding: 15px 25px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            z-index: 999999;
            animation: slideInRight 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
        `;
        toast.innerHTML = `
            <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i>
            ${message}
        `;
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.style.opacity = '0';
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }
    
    // Add slideInRight animation if not exists
    if (!document.querySelector('#toastAnimation')) {
        const style = document.createElement('style');
        style.id = 'toastAnimation';
        style.textContent = `
            @keyframes slideInRight {
                from {
                    transform: translateX(100%);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }
            .custom-toast {
                animation: slideInRight 0.3s ease;
            }
        `;
        document.head.appendChild(style);
    }
    
</script>
<!-- User Info Popup Modal - Ends -->
