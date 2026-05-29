<style>
    /* Pagination Styles */
    .pagination {
        margin-bottom: 0;
    }
    .page-item.active .page-link {
        background-color: #1e88e5;
        border-color: #1e88e5;
    }
    .page-link {
        color: #1e88e5;
        padding: 0.5rem 0.75rem;
        font-size: 14px;
        border-radius: 4px;
        margin: 0 2px;
    }
    .page-link:hover {
        background-color: #e9ecef;
        border-color: #dee2e6;
    }
    .page-item.disabled .page-link {
        color: #6c757d;
    }
    .page-link i {
        font-size: 12px;
    }
    .text-muted {
        font-size: 14px;
        color: #6c757d;
    }
</style>

<style>
    .select2-container {
        width: 100% !important;
    }
    .badge {
        cursor: pointer;
    }
    .action-buttons {
        white-space: nowrap;
    }
    .table-responsive {
        overflow-x: auto;
    }
</style>

<style>
    /* PDF Preview Styles */
.preview-pdf .card {
    border: 2px dashed #ddd;
    background: #f8f9fa;
}

.preview-pdf .card:hover {
    border-color: #dc3545;
}

/* PDF Access Badges */
.badge.bg-pdf-free { background: #28a745; }
.badge.bg-pdf-paid { background: #ffc107; color: #212529; }
.badge.bg-pdf-enrolled { background: #17a2b8; }

/* PDF Icon Animation */
.fa-file-pdf {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); }
}

/* PDF Upload Progress */
.pdf-upload-progress {
    height: 5px;
    background: #e9ecef;
    border-radius: 3px;
    overflow: hidden;
    margin-top: 10px;
}

.pdf-upload-progress-bar {
    height: 100%;
    background: #28a745;
    transition: width 0.3s ease;
}
</style>