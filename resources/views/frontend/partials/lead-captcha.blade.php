@once
<style>
    .lead-captcha-group {
        margin-bottom: 4px;
    }

    .lead-captcha__label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #4b5563;
        margin-bottom: 8px;
    }

    .lead-captcha__row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 10px;
        padding: 8px 12px;
        background: #eef4fa;
        border-radius: 10px;
        border: 2px solid #d8e3ef;
    }

    .lead-captcha__image-wrap {
        flex: 1;
        min-height: 56px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e8f0f8;
        border-radius: 6px;
        overflow: hidden;
    }

    .lead-captcha__image {
        display: block;
        max-width: 100%;
        height: 56px;
        width: auto;
        user-select: none;
        pointer-events: none;
    }

    .lead-captcha__refresh {
        flex-shrink: 0;
        width: 36px;
        height: 36px;
        border: none;
        border-radius: 8px;
        background: #fff;
        color: #667eea;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: background 0.15s ease, color 0.15s ease;
    }

    .lead-captcha__refresh:hover {
        background: #667eea;
        color: #fff;
    }

    .lead-captcha__input {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        font-size: 15px;
        letter-spacing: 2px;
        text-transform: uppercase;
        transition: border-color 0.2s ease;
    }

    .lead-captcha__input:focus {
        outline: none;
        border-color: #667eea;
    }

    .lead-captcha__input.error {
        border-color: #ef4444;
    }

    .home-lead-card .lead-captcha__input {
        border-radius: 14px;
    }

    .contact-form-group .lead-captcha__input {
        border-radius: 12px;
    }
</style>
@endonce

@php
    $captcha = get_lead_captcha();
@endphp
<div class="form-group lead-captcha-group" data-lead-captcha>
    <label class="lead-captcha__label">Security Check *</label>
    <div class="lead-captcha__row">
        <div class="lead-captcha__image-wrap">
            <img src="{{ $captcha['image_url'] }}"
                 alt="Captcha code"
                 class="lead-captcha__image"
                 data-captcha-image
                 width="160"
                 height="56"
                 decoding="async">
        </div>
        <button type="button" class="lead-captcha__refresh" data-captcha-refresh title="Get new captcha" aria-label="Refresh captcha">
            <i class="fas fa-sync-alt" aria-hidden="true"></i>
        </button>
    </div>
    <input type="text"
           name="captcha_answer"
           class="lead-captcha__input"
           data-captcha-input
           placeholder="Enter captcha *"
           required
           autocomplete="off"
           autocapitalize="characters"
           spellcheck="false"
           maxlength="8">
    <input type="hidden" name="captcha_key" data-captcha-key value="{{ $captcha['key'] }}">
    <div class="error-message" data-lead-error="captcha_answer"></div>
</div>
