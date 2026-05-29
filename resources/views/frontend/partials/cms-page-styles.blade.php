<style>
.cms-page-wrap .page-header__inner {
    padding: 140px 0 48px !important;
}

.cms-page-wrap .page-header {
    margin-top: 100px !important;
}

.cms-content-section {
    position: relative;
    padding: 50px 0 100px;
    background: linear-gradient(180deg, #ffffff 0%, #f6f8ff 55%, #eef2ff 100%);
}

.cms-layout {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 32px;
    align-items: start;
}

@media (max-width: 991px) {
    .cms-layout {
        grid-template-columns: 1fr;
    }
}

.cms-sidebar {
    position: sticky;
    top: 100px;
    background: #fff;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 10px 40px rgba(102, 126, 234, 0.12);
    border: 1px solid rgba(102, 126, 234, 0.1);
}

.cms-sidebar__title {
    font-size: 14px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #667eea;
    margin-bottom: 16px;
}

.cms-sidebar__nav {
    list-style: none;
    padding: 0;
    margin: 0;
}

.cms-sidebar__nav li {
    margin-bottom: 8px;
}

.cms-sidebar__nav a {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 14px;
    border-radius: 10px;
    color: #374151;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.2s ease;
}

.cms-sidebar__nav a:hover,
.cms-sidebar__nav a.active {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #fff;
}

.cms-sidebar__nav a i {
    width: 18px;
    text-align: center;
    opacity: 0.9;
}

.cms-main-card {
    background: #fff;
    border-radius: 20px;
    padding: 40px 44px;
    box-shadow: 0 12px 48px rgba(15, 23, 42, 0.08);
    border: 1px solid rgba(102, 126, 234, 0.08);
}

@media (max-width: 767px) {
    .cms-main-card {
        padding: 28px 22px;
    }
}

.cms-intro {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.08) 0%, rgba(118, 75, 162, 0.06) 100%);
    border-left: 4px solid #667eea;
    border-radius: 0 12px 12px 0;
    padding: 20px 24px;
    margin-bottom: 32px;
    color: #4b5563;
    line-height: 1.7;
}

.cms-intro p:last-child {
    margin-bottom: 0;
}

.cms-page-content {
    color: #374151;
    font-size: 16px;
    line-height: 1.8;
}

.cms-page-content h2 {
    color: #1e293b;
    font-size: 1.35rem;
    font-weight: 700;
    margin-top: 2rem;
    margin-bottom: 0.85rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid #eef2ff;
}

.cms-page-content h2:first-child {
    margin-top: 0;
}

.cms-page-content h3 {
    color: #334155;
    font-size: 1.1rem;
    font-weight: 600;
    margin-top: 1.5rem;
    margin-bottom: 0.65rem;
}

.cms-page-content p {
    margin-bottom: 1rem;
}

.cms-page-content ul,
.cms-page-content ol {
    margin-bottom: 1.25rem;
    padding-left: 1.5rem;
}

.cms-page-content li {
    margin-bottom: 0.4rem;
}

.cms-page-content a {
    color: #667eea;
    font-weight: 500;
}

.cms-page-content a:hover {
    color: #764ba2;
}

.cms-page-content table {
    width: 100%;
    margin-bottom: 1.25rem;
    border-collapse: collapse;
    border-radius: 8px;
    overflow: hidden;
}

.cms-page-content table td,
.cms-page-content table th {
    border: 1px solid #e2e8f0;
    padding: 10px 14px;
}

.cms-help-box {
    margin-top: 36px;
    padding: 24px;
    background: #f8fafc;
    border-radius: 12px;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
}

.cms-help-box p {
    margin: 0;
    color: #64748b;
}

.cms-help-box .thm-btn {
    white-space: nowrap;
}

/* FAQ accordion — theme-compatible, hide module counter */
.cms-faq-accrodion.faq-one-accrodion .accrodion-title::before {
    content: "+" !important;
    font-family: inherit !important;
    font-weight: 700 !important;
    font-size: 20px !important;
}

.cms-faq-accrodion.faq-one-accrodion .accrodion.active .accrodion-title::before {
    content: "−" !important;
    color: #fff !important;
}

.cms-faq-accrodion.faq-one-accrodion .accrodion-title__count {
    display: none !important;
}

.cms-faq-accrodion.faq-one-accrodion .accrodion-title {
    padding-left: 55px;
}

.cms-faq-accrodion .accrodion-title-text h4 {
    margin: 0;
    font-size: 17px;
    font-weight: 600;
    line-height: 1.4;
    color: inherit;
}

.cms-faq-accrodion .accrodion.active .accrodion-title-text h4 {
    color: #fff;
}

.cms-faq-accrodion .accrodion-content .inner {
    padding: 8px 25px 22px 55px;
    color: #4b5563;
    line-height: 1.75;
}

.cms-faq-accrodion .accrodion-content .inner p:last-child {
    margin-bottom: 0;
}

.cms-faq-accrodion .accrodion {
    margin-bottom: 12px;
}

.cms-faq-accrodion .accrodion:last-child {
    margin-bottom: 0;
}
</style>
