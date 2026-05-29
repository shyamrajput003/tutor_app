<!-- Home lead capture (same endpoint & table as modal / contact) -->
<section class="home-lead-section section-padding">
    <div class="container">
        <div class="home-lead-card">
            <div class="home-lead-card__gradient-border"></div>
            <div class="home-lead-card__inner">
                <div id="homeLeadFormMain">
                    <div class="home-lead-card__header">
                        <div class="home-lead-card__icon">
                            <i class="fas fa-user-graduate" aria-hidden="true"></i>
                        </div>
                        <h2 class="home-lead-card__title">Welcome to TutorWale!</h2>
                        <p class="home-lead-card__subtitle">Please share your details to get personalized learning recommendations</p>
                    </div>

                    <form id="homeUserInfoForm" class="lead-capture-form"
                          data-success-hide="#homeLeadFormMain"
                          data-success-show="#homeLeadSuccessSection">
                        @csrf
                        <div class="form-group">
                            <input type="text" name="name" placeholder="Full Name *" required autocomplete="name">
                            <div class="error-message" data-lead-error="name"></div>
                        </div>
                        <div class="form-group">
                            <input type="email" name="email" placeholder="Email Address *" required autocomplete="email">
                            <div class="error-message" data-lead-error="email"></div>
                        </div>
                        <div class="form-group">
                            <input type="tel" name="phone" placeholder="Phone Number *" required autocomplete="tel">
                            <div class="error-message" data-lead-error="phone"></div>
                        </div>
                        <div class="form-group">
                            <select name="user_type" required>
                                <option value="">Select Your Role *</option>
                                <option value="student">Student</option>
                                <option value="teacher">Teacher</option>
                                <option value="parent">Parent</option>
                                <option value="staff">Staff</option>
                                <option value="school/institute">School/Institute</option>
                            </select>
                            <div class="error-message" data-lead-error="user_type"></div>
                        </div>

                        @include('frontend.partials.lead-captcha')

                        <button type="submit" class="submit-btn home-lead-card__submit">
                            <span data-lead-btn-text>Get Started</span>
                            <span data-lead-btn-loader style="display: none;">
                                <span class="spinner"></span> Submitting...
                            </span>
                        </button>
                    </form>
                </div>

                <div id="homeLeadSuccessSection" class="home-lead-success" style="display: none;">
                    <div class="success-message">
                        <div class="success-icon">
                            <i class="fas fa-check" aria-hidden="true"></i>
                        </div>
                        <h3>Thank You!</h3>
                        <p>We have received your details. Our team will contact you soon with personalized recommendations.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .home-lead-section {
        padding-top: 70px;
        padding-bottom: 70px;
        background: linear-gradient(180deg, #f8f9ff 0%, #ffffff 45%, #f5f7fb 100%);
    }

    .home-lead-card {
        position: relative;
        max-width: 640px;
        margin: 0 auto;
        border-radius: 24px;
        padding: 3px;
        background: linear-gradient(120deg, #6190ff 0%, #7b61ff 55%, #6190ff 100%);
        box-shadow: 0 20px 50px rgba(97, 144, 255, 0.22);
    }

    .home-lead-card__gradient-border {
        display: none;
    }

    .home-lead-card__inner {
        background: #fff;
        border-radius: 21px;
        padding: 40px 36px 32px;
    }

    .home-lead-card__header {
        text-align: center;
        margin-bottom: 28px;
    }

    .home-lead-card__icon {
        width: 72px;
        height: 72px;
        margin: 0 auto 18px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #6190ff 0%, #7b61ff 100%);
        color: #fff;
        font-size: 32px;
    }

    .home-lead-card__title {
        font-size: 28px;
        font-weight: 700;
        color: #1f2f3e;
        margin-bottom: 10px;
    }

    .home-lead-card__subtitle {
        color: #6b7280;
        font-size: 15px;
        line-height: 1.55;
        margin: 0 auto;
        max-width: 420px;
    }

    .home-lead-card .form-group input,
    .home-lead-card .form-group select {
        border-radius: 14px;
        border: 2px solid #e5e7eb;
    }

    .home-lead-card__submit {
        background: linear-gradient(90deg, #6190ff 0%, #7b61ff 100%);
        border-radius: 14px;
        margin-top: 6px;
    }

    .home-lead-card__submit:hover {
        box-shadow: 0 8px 24px rgba(97, 144, 255, 0.45);
    }

    .home-lead-success .success-message {
        padding: 24px 8px 8px;
    }

    .home-lead-success .success-message h3 {
        color: #1f2f3e;
    }

    @media (max-width: 575px) {
        .home-lead-card__inner {
            padding: 28px 20px 24px;
        }

        .home-lead-card__title {
            font-size: 22px;
        }
    }
</style>
