@extends('frontend.layouts.app')
@section('title', $title)
@section('content')

<!--Contact Two Start-->
<section class="contact-two mt-5">
    <div class="container">
        <ul class="row list-unstyled">
            <li class="col-xl-3 col-lg-6 col-md-6 wow fadeInLeft" data-wow-delay="100ms">
                <div class="contact-two__single">
                    <div class="contact-two__icon">
                        <img src="{{ asset('assets/frontend/images/icon/contact-two-icon-1.png') }}" alt="">
                    </div>
                    <h3 class="contact-two__title">Our Address</h3>
                    <p>Mayur Vihar 3<br> Delhi, 110096 India</p>
                </div>
            </li>
            <li class="col-xl-3 col-lg-6 col-md-6 wow fadeInLeft" data-wow-delay="200ms">
                <div class="contact-two__single">
                    <div class="contact-two__icon">
                        <img src="{{ asset('assets/frontend/images/icon/contact-two-icon-2.png') }}" alt="">
                    </div>
                    <h3 class="contact-two__title">Contact Number</h3>
                    <p> <a href="tel:09643 430 430">09643 430 430</a></p>
                </div>
            </li>
            <li class="col-xl-3 col-lg-6 col-md-6 wow fadeInRight" data-wow-delay="300ms">
                <div class="contact-two__single">
                    <div class="contact-two__icon">
                        <img src="{{ asset('assets/frontend/images/icon/contact-two-icon-3.png') }}" alt="">
                    </div>
                    <h3 class="contact-two__title">Email Addresss</h3>
                    <p> <a href="Info@etutorwale.com">Info@etutorwale.com</a></p>
                </div>
            </li>
            <li class="col-xl-3 col-lg-6 col-md-6 wow fadeInRight" data-wow-delay="400ms">
                <div class="contact-two__single">
                    <div class="contact-two__icon">
                        <img src="{{ asset('assets/frontend/images/icon/contact-two-icon-4.png') }}" alt="">
                    </div>
                    <h3 class="contact-two__title">Class Schedule</h3>
                    <p> 09:00 AM - 07:00 PM
                        <br> Monday - Saturday</p>
                </div>
            </li>
        </ul>
    </div>
</section>
<!--Contact Two End-->

<!--Contact Three Start-->
<section class="contact-three">
    <div class="container">
        <div class="row">
            <div class="col-xl-6 col-lg-6">
                <div class="contact-three__left">
                    <div class="contact-three__img">
                        <img src="{{ asset('assets/frontend/images/resources/contact-three-img-1.jpg') }}" alt="">
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-lg-6">
                <div class="contact-three__right">
                    <div class="section-title-two text-left sec-title-animation animation-style1">
                        <div class="section-title-two__tagline-box">
                            <div class="section-title-two__tagline-shape">
                                <img src="{{ asset('assets/frontend/images/shapes/section-title-two-shape-1.png') }}" alt="">
                            </div>
                            <span class="section-title-two__tagline">Get in Touch</span>
                        </div>
                        <h2 class="section-title-two__title title-animation">We're Here to Help and Ready to
                            Hear from You
                        </h2>
                    </div>
                    
                    <!-- Simple Form - Sirf Basic Details (Jaise Popup Me Tha) -->
                    <form id="contactForm">
                        @csrf
                        <div class="row">
                            <div class="col-xl-12">
                                <div class="contact-form-group">
                                    <input type="text" id="contact_name" name="name" placeholder="Full Name *" required>
                                    <div class="error-message" id="contactNameError"></div>
                                </div>
                            </div>
                            
                            <div class="col-xl-12">
                                <div class="contact-form-group">
                                    <input type="email" id="contact_email" name="email" placeholder="Email Address *" required>
                                    <div class="error-message" id="contactEmailError"></div>
                                </div>
                            </div>
                            
                            <div class="col-xl-12">
                                <div class="contact-form-group">
                                    <input type="tel" id="contact_phone" name="phone" placeholder="Phone Number *" required>
                                    <div class="error-message" id="contactPhoneError"></div>
                                </div>
                            </div>
                            
                            <div class="col-xl-12">
                                <div class="contact-form-group">
                                    <select id="contact_user_type" name="user_type" required>
                                        <option value="">Select Your Role *</option>
                                        <option value="student">📚 Student</option>
                                        <option value="teacher">👨‍🏫 Teacher</option>
                                        <option value="parent">👪 Parent</option>
                                        <option value="staff">💼 Staff</option>
                                        <option value="school/institute">🏫 School/Institute</option>
                                    </select>
                                    <div class="error-message" id="contactUserTypeError"></div>
                                </div>
                            </div>
                            
                            <div class="col-xl-12">
                                <div class="contact-form-group">
                                    <input type="text" id="city" name="city" placeholder="City">
                                </div>
                            </div>
                            
                            <div class="col-xl-12">
                                <div class="contact-three__input-box">
                                    <input type="text" name="subject" id="subject" placeholder="Write about your enquiry"
                                        required="">
                                </div>
                            </div>
                            <div class="col-xl-12">
                                <div class="contact-three__input-box text-message-box">
                                    <textarea name="message" id="message" placeholder="Write Your Message"></textarea>
                                </div>
                            </div>

                            <div class="col-xl-12">
                                <div class="contact-form-group">
                                    @include('frontend.partials.lead-captcha')
                                </div>
                            </div>
                            
                            <div class="col-xl-12">
                                <button type="submit" class="contact-submit-btn" id="contactSubmitBtn">
                                    <span id="contactBtnText">Submit</span>
                                    <span id="contactBtnLoader" style="display: none;">
                                        <span class="spinner"></span> Submitting...
                                    </span>
                                </button>
                            </div>
                        </div>
                    </form>
                    
                    <div id="contactResult"></div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--Contact Three End-->

<!--Contact Info One Start -->
<section class="contact-info-one">
    <div class="container">
        <ul class="list-unstyled contact-info-one__list">
            <li>
                <div class="contact-info-one__single">
                    <div class="contact-info-one__icon">
                        <span class="icon-envelope"></span>
                    </div>
                    <div class="contact-info-one__content">
                        <p class="contact-info-one__sub-title">Email Address:</p>
                        <h5 class="contact-info-one__email"><a href="mailto:Info@etutorwale.com">Info@etutorwale.com</a></h5>
                    </div>
                </div>
            </li>
            <li>
                <div class="contact-info-one__single">
                    <div class="contact-info-one__icon">
                        <span class="icon-phone"></span>
                    </div>
                    <div class="contact-info-one__content">
                        <p class="contact-info-one__sub-title">Phone Number</p>
                        <h5 class="contact-info-one__email"><a href="tel:09643 430 430">09643 430 430</a></h5>
                    </div>
                </div>
            </li>
            <li>
                <div class="contact-info-one__single">
                    <div class="contact-info-one__icon">
                        <span class="icon-location"></span>
                    </div>
                    <div class="contact-info-one__content">
                        <p class="contact-info-one__sub-title">Our Address</p>
                        <h5 class="contact-info-one__email">Mayur Vihar 3 Delhi, 110096 India</h5>
                    </div>
                </div>
            </li>
        </ul>
    </div>
</section>
<!--Contact Info One End -->

<style>
    /* Same styling as popup form */
    .contact-form-group {
        margin-bottom: 20px;
        position: relative;
    }
    
    .contact-form-group input,
    .contact-form-group select {
        width: 100%;
        padding: 14px 20px;
        border: 2px solid #e0e0e0;
        border-radius: 12px;
        font-size: 15px;
        transition: all 0.3s ease;
        outline: none;
        background: white;
        font-family: inherit;
    }
    
    .contact-form-group select {
        cursor: pointer;
        appearance: none;
        background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="%23666" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>');
        background-repeat: no-repeat;
        background-position: right 20px center;
    }
    
    .contact-form-group input:focus,
    .contact-form-group select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    
    .contact-form-group input.error,
    .contact-form-group select.error {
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
    
    .contact-submit-btn {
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
    
    .contact-submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
    }
    
    .contact-submit-btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }
    
    .spinner {
        display: inline-block;
        width: 18px;
        height: 18px;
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
    
    .success-toast {
        position: fixed;
        bottom: 30px;
        right: 30px;
        background: #10b981;
        color: white;
        padding: 15px 25px;
        border-radius: 10px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        z-index: 9999;
        animation: slideInRight 0.3s ease;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .error-toast {
        background: #ef4444;
    }
    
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
    
    .form-success-message {
        background: #10b981;
        color: white;
        padding: 15px 20px;
        border-radius: 12px;
        margin-top: 20px;
        text-align: center;
        animation: fadeInUp 0.5s ease;
    }
    
    @keyframes fadeInUp {
        from {
            transform: translateY(20px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }
</style>

<script>
    // Same validation functions as popup form
    function isValidEmail(email) {
        const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return regex.test(email);
    }
    
    function isValidPhone(phone) {
        const regex = /^[6-9]\d{9}$/;
        return regex.test(phone);
    }
    
    function showError(elementId, message) {
        const errorElement = document.getElementById(elementId);
        if (errorElement) {
            errorElement.textContent = message;
            errorElement.classList.add('show');
        }
    }
    
    function hideAllErrors() {
        document.querySelectorAll('.error-message').forEach(el => {
            el.classList.remove('show');
            el.textContent = '';
        });
        document.querySelectorAll('.contact-form-group input, .contact-form-group select, .lead-captcha__input').forEach(el => {
            el.classList.remove('error');
        });
    }
    
    function showToast(message, type = 'success') {
        const existingToast = document.querySelector('.success-toast');
        if (existingToast) {
            existingToast.remove();
        }
        
        const toast = document.createElement('div');
        toast.className = 'success-toast';
        if (type === 'error') {
            toast.classList.add('error-toast');
        }
        toast.innerHTML = `
            <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}" style="margin-right: 10px;"></i>
            ${message}
        `;
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.style.opacity = '0';
            setTimeout(() => toast.remove(), 300);
        }, 5000);
    }
    
    // Handle form submission
    document.getElementById('contactForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        hideAllErrors();
        
        // Get values - BASIC FIELDS
        const name = document.getElementById('contact_name').value.trim();
        const email = document.getElementById('contact_email').value.trim();
        const phone = document.getElementById('contact_phone').value.trim();
        const userType = document.getElementById('contact_user_type').value;
        const captchaInput = document.querySelector('#contactForm [data-captcha-input]');
        const captchaKeyInput = document.querySelector('#contactForm [data-captcha-key]');
        const captchaAnswer = captchaInput ? captchaInput.value.trim() : '';
        const captchaKey = captchaKeyInput ? captchaKeyInput.value : '';
        
        // Get values - OPTIONAL FIELDS (city, subject, message)
        const city = document.getElementById('city') ? document.getElementById('city').value.trim() : '';
        const subject = document.querySelector('input[name="subject"]') ? document.querySelector('input[name="subject"]').value.trim() : '';
        const message = document.querySelector('textarea[name="message"]') ? document.querySelector('textarea[name="message"]').value.trim() : '';
        
        let isValid = true;
        
        // Required field validations
        if (name.length < 2) {
            showError('contactNameError', 'Please enter your full name');
            document.getElementById('contact_name').classList.add('error');
            isValid = false;
        }
        
        if (!isValidEmail(email)) {
            showError('contactEmailError', 'Please enter a valid email address');
            document.getElementById('contact_email').classList.add('error');
            isValid = false;
        }
        
        if (!isValidPhone(phone)) {
            showError('contactPhoneError', 'Please enter a valid 10-digit mobile number');
            document.getElementById('contact_phone').classList.add('error');
            isValid = false;
        }
        
        if (!userType) {
            showError('contactUserTypeError', 'Please select your role');
            document.getElementById('contact_user_type').classList.add('error');
            isValid = false;
        }

        if (captchaAnswer === '') {
            const captchaErr = document.querySelector('#contactForm [data-lead-error="captcha_answer"]');
            if (captchaErr) {
                captchaErr.textContent = 'Please enter the captcha code';
                captchaErr.classList.add('show');
            }
            if (captchaInput) {
                captchaInput.classList.add('error');
            }
            isValid = false;
        }
        
        if (!isValid) return;
        
        // Show loading
        const submitBtn = document.getElementById('contactSubmitBtn');
        const btnText = document.getElementById('contactBtnText');
        const btnLoader = document.getElementById('contactBtnLoader');
        
        submitBtn.disabled = true;
        btnText.style.display = 'none';
        btnLoader.style.display = 'inline-block';
        
        try {
            // Sending ALL fields including optional ones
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
                    city: city,
                    subject: subject,
                    message: message,
                    captcha_answer: captchaAnswer,
                    captcha_key: captchaKey
                })
            });
            
            const data = await response.json();
            
            if (data.success) {
                localStorage.setItem('userLeadSubmitted', 'true');
                localStorage.setItem('userEmail', email);
                
                showToast('Thank you! We will contact you soon.', 'success');
                document.getElementById('contactForm').reset();
                
                const resultDiv = document.getElementById('contactResult');
                resultDiv.innerHTML = '<div class="form-success-message">✓ Thank you for contacting us! Our team will get back to you soon.</div>';
                setTimeout(() => {
                    resultDiv.innerHTML = '';
                }, 5000);
            } else {
                if (data.errors) {
                    if (data.captcha && typeof updateAllCaptchaWidgets === 'function') {
                        updateAllCaptchaWidgets(data.captcha);
                    }
                    if (data.errors.email) {
                        showError('contactEmailError', data.errors.email[0]);
                        document.getElementById('contact_email').classList.add('error');
                    }
                    if (data.errors.phone) {
                        showError('contactPhoneError', data.errors.phone[0]);
                        document.getElementById('contact_phone').classList.add('error');
                    }
                    if (data.errors.name) {
                        showError('contactNameError', data.errors.name[0]);
                        document.getElementById('contact_name').classList.add('error');
                    }
                    if (data.errors.user_type) {
                        showError('contactUserTypeError', data.errors.user_type[0]);
                        document.getElementById('contact_user_type').classList.add('error');
                    }
                    if (data.errors.captcha_answer) {
                        const captchaErr = document.querySelector('#contactForm [data-lead-error="captcha_answer"]');
                        if (captchaErr) {
                            captchaErr.textContent = data.errors.captcha_answer[0];
                            captchaErr.classList.add('show');
                        }
                        if (captchaInput) {
                            captchaInput.classList.add('error');
                        }
                    }
                } else {
                    showToast(data.message || 'Something went wrong!', 'error');
                }
            }
        } catch (error) {
            console.error('Error:', error);
            showToast('Network error. Please try again.', 'error');
        } finally {
            submitBtn.disabled = false;
            btnText.style.display = 'inline';
            btnLoader.style.display = 'none';
        }
    });
</script>

@endsection