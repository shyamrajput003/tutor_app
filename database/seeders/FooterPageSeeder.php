<?php

namespace Database\Seeders;

use App\Models\CmsPage;
use App\Models\FaqItem;
use Illuminate\Database\Seeder;

class FooterPageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            'privacy-policy' => [
                'title' => 'Privacy & Policy',
                'meta_title' => 'Privacy Policy | TutorWale',
                'meta_description' => 'Learn how TutorWale collects, uses, and protects your personal information.',
                'content' => $this->privacyContent(),
            ],
            'terms-conditions' => [
                'title' => 'Terms & Conditions',
                'meta_title' => 'Terms & Conditions | TutorWale',
                'meta_description' => 'Read the terms and conditions for using TutorWale services and platforms.',
                'content' => $this->termsContent(),
            ],
            'refund-policy' => [
                'title' => 'Refund Policy',
                'meta_title' => 'Refund Policy | TutorWale',
                'meta_description' => 'Understand our refund eligibility, process, and timelines for courses and packages.',
                'content' => $this->refundContent(),
            ],
            'faq' => [
                'title' => 'Frequently Asked Questions',
                'meta_title' => 'FAQ | TutorWale',
                'meta_description' => 'Find answers to common questions about courses, test series, payments, and tutor hiring.',
                'content' => '<p>Welcome to the TutorWale help centre. Browse the questions below or <a href="/contact">contact our support team</a> if you need further assistance.</p>',
            ],
        ];

        foreach ($pages as $slug => $data) {
            CmsPage::updateOrCreate(
                ['slug' => $slug],
                array_merge($data, ['is_active' => true])
            );
        }

        FaqItem::query()->delete();

        $faqs = [
            [
                'question' => 'What is TutorWale?',
                'answer' => '<p>TutorWale is an online learning platform offering test series, courses, e-store study materials, and verified home-tutor matching for students across India.</p>',
                'sort_order' => 1,
            ],
            [
                'question' => 'How do I register as a student?',
                'answer' => '<p>Click <strong>Register</strong> on the homepage, choose the Student role, fill in your details, and verify your account. You can then browse courses, test series, and post tuition requirements.</p>',
                'sort_order' => 2,
            ],
            [
                'question' => 'How can I purchase a course or test series?',
                'answer' => '<p>Select the course or test series you want, click <strong>Enroll</strong> or <strong>Buy Now</strong>, and complete payment via our secure PayU gateway. Access is granted immediately after successful payment.</p>',
                'sort_order' => 3,
            ],
            [
                'question' => 'What payment methods are accepted?',
                'answer' => '<p>We accept payments through PayU, including UPI, debit/credit cards, net banking, and popular wallets. All transactions are encrypted and processed on secure payment pages.</p>',
                'sort_order' => 4,
            ],
            [
                'question' => 'How do I post a tuition requirement?',
                'answer' => '<p>Log in as a student or parent, go to <strong>Requirements</strong>, and submit your subject, class, location, and budget. Verified teachers can apply, and you can unlock contact details after payment.</p>',
                'sort_order' => 5,
            ],
            [
                'question' => 'How do teachers join TutorWale?',
                'answer' => '<p>Teachers can register with the Teacher role, complete their profile with qualifications and subjects, and purchase a package to list test series or receive requirement leads in their area.</p>',
                'sort_order' => 6,
            ],
            [
                'question' => 'Can I get a refund on my purchase?',
                'answer' => '<p>Refunds are available in limited cases such as duplicate payments or technical errors. Please read our <a href="/refund-policy">Refund Policy</a> for full eligibility and timelines.</p>',
                'sort_order' => 7,
            ],
            [
                'question' => 'How do I contact support?',
                'answer' => '<p>Email us at <a href="mailto:Info@etutorwale.com">Info@etutorwale.com</a>, call <strong>09643 430 430</strong>, or visit our <a href="/contact">Contact</a> page. Support hours: Monday–Saturday, 08:00–20:00 IST.</p>',
                'sort_order' => 8,
            ],
            [
                'question' => 'Is my personal data safe?',
                'answer' => '<p>Yes. We follow industry-standard security practices and never sell your data to third parties. See our <a href="/privacy-policy">Privacy Policy</a> for details on data collection and usage.</p>',
                'sort_order' => 9,
            ],
            [
                'question' => 'Can I access purchased content on mobile?',
                'answer' => '<p>Yes. TutorWale works on modern mobile browsers, and our Android/iOS apps are available for download from the footer links on the website.</p>',
                'sort_order' => 10,
            ],
        ];

        foreach ($faqs as $faq) {
            FaqItem::create(array_merge($faq, ['is_active' => true]));
        }
    }

    protected function privacyContent(): string
    {
        return <<<'HTML'
<h2>1. Introduction</h2>
<p>Yadav Tutoring Wale Pvt Ltd ("TutorWale", "we", "us") respects your privacy. This policy explains what information we collect when you use etutorwale.com, our mobile applications, and related services.</p>

<h2>2. Information We Collect</h2>
<ul>
<li><strong>Account data:</strong> name, email, phone number, role (student, teacher, parent), and profile details.</li>
<li><strong>Payment data:</strong> transaction references processed via PayU; we do not store full card numbers.</li>
<li><strong>Usage data:</strong> pages visited, course progress, test attempts, and device/browser information.</li>
<li><strong>Communications:</strong> messages sent through contact forms, lead forms, and support enquiries.</li>
</ul>

<h2>3. How We Use Your Information</h2>
<p>We use your data to provide and improve our services, process enrollments, match tutors with requirements, send transactional notifications, prevent fraud, and comply with legal obligations.</p>

<h2>4. Sharing of Information</h2>
<p>We may share limited data with payment gateways, hosting providers, and verified teachers when you unlock contact details or enroll in their offerings. We do not sell personal information to advertisers.</p>

<h2>5. Cookies</h2>
<p>Our website uses cookies for session management, analytics, and preferences. You can disable cookies in your browser, though some features may not work correctly.</p>

<h2>6. Data Retention</h2>
<p>We retain account and transaction records as long as your account is active or as required by law, typically up to seven years for financial records.</p>

<h2>7. Your Rights</h2>
<p>You may request access, correction, or deletion of your personal data by emailing <a href="mailto:Info@etutorwale.com">Info@etutorwale.com</a>. We will respond within 30 business days.</p>

<h2>8. Contact</h2>
<p><strong>Yadav Tutoring Wale Pvt Ltd</strong><br>D 50 Mayur Vihar 3, Delhi, 110096 India<br>Email: Info@etutorwale.com | Phone: 09643 430 430</p>
<p><em>Last updated: May 2026</em></p>
HTML;
    }

    protected function termsContent(): string
    {
        return <<<'HTML'
<h2>1. Acceptance of Terms</h2>
<p>By accessing TutorWale, you agree to these Terms & Conditions. If you do not agree, please discontinue use of our platform.</p>

<h2>2. User Accounts</h2>
<p>You must provide accurate registration information and keep your login credentials confidential. You are responsible for all activity under your account.</p>

<h2>3. Services</h2>
<p>TutorWale provides online courses, test series, digital study materials, subscription packages, and tutor-student matching. Content availability may vary by region and package.</p>

<h2>4. Payments & Pricing</h2>
<p>All prices are listed in Indian Rupees (INR) unless stated otherwise. Payments are final upon successful gateway confirmation. Promotional discounts may be withdrawn at any time.</p>

<h2>5. Intellectual Property</h2>
<p>Course materials, test questions, logos, and platform design are owned by TutorWale or its licensors. You may not copy, redistribute, or resell content without written permission.</p>

<h2>6. Teacher & Student Conduct</h2>
<p>Users must not post false information, harass others, share exam content illegally, or circumvent payment systems. Violations may result in account suspension.</p>

<h2>7. Limitation of Liability</h2>
<p>TutorWale is not liable for indirect damages arising from service interruptions, third-party payment failures, or disputes between tutors and students beyond our platform policies.</p>

<h2>8. Modifications</h2>
<p>We may update these terms at any time. Continued use after changes constitutes acceptance of the revised terms.</p>

<h2>9. Governing Law</h2>
<p>These terms are governed by the laws of India. Disputes shall be subject to the exclusive jurisdiction of courts in Delhi.</p>
HTML;
    }

    protected function refundContent(): string
    {
        return <<<'HTML'
<h2>1. Overview</h2>
<p>At TutorWale, we aim for a fair refund process. This policy applies to courses, test series, e-store products, packages, and requirement unlock payments made on etutorwale.com.</p>

<h2>2. Eligible Refunds</h2>
<ul>
<li>Duplicate payment for the same product or enrollment.</li>
<li>Technical failure where payment succeeded but access was not granted within 48 hours.</li>
<li>Course or test series removed by TutorWale before you accessed any paid material.</li>
<li>Unauthorized transaction reported within 7 days with valid proof.</li>
</ul>

<h2>3. Non-Refundable Items</h2>
<ul>
<li>Partially completed courses or downloaded e-store materials.</li>
<li>Requirement unlock fees after teacher contact details have been viewed.</li>
<li>Subscription packages after activation or use of included benefits.</li>
<li>Instructor profile unlock payments once contact information is displayed.</li>
</ul>

<h2>4. Refund Request Process</h2>
<ol>
<li>Email <a href="mailto:Info@etutorwale.com">Info@etutorwale.com</a> with your registered email, order/transaction ID, and reason.</li>
<li>Our team will review the request within 5–7 business days.</li>
<li>Approved refunds are credited to the original payment method within 7–14 business days, depending on your bank.</li>
</ol>

<h2>5. Cancellations</h2>
<p>You may cancel a pending payment before completion at no charge. Completed payments follow the eligibility rules above.</p>

<h2>6. Contact</h2>
<p>For refund enquiries: <strong>09643 430 430</strong> | <strong>Info@etutorwale.com</strong><br>Working hours: Monday–Saturday, 08:00–20:00 IST.</p>
HTML;
    }
}
