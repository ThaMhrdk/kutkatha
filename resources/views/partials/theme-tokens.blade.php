<style>
    :root {
        --primary-color: #4A90A4;
        --primary-hover: #3B7A8C;
        --primary-soft: #EDF5F7;
        --secondary-color: #6BB5A2;
        --secondary-soft: #EAF5F2;
        --accent-color: #F5A962;
        --accent-soft: #FEF5EC;
        --dark-color: #2C3E50;
        --dark-surface: #233342;
        --light-color: #F6F8FA;
        --surface-color: #FFFFFF;
        --border-color: #E2E8F0;
        --text-main: #1E293B;
        --text-muted-custom: #64748B;
        --bs-primary: #4A90A4;
        --bs-primary-rgb: 74, 144, 164;
        --bs-body-color: #1E293B;
        --bs-heading-color: #1E293B;
        --bs-link-color: #3A7A8C;
        --bs-link-color-rgb: 58, 122, 140;
        --bs-link-hover-color: #2B5E6D;
        --bs-link-hover-color-rgb: 43, 94, 109;
    }

    body {
        font-family: 'Plus Jakarta Sans', 'Poppins', sans-serif;
        background-color: var(--light-color);
        color: var(--text-main);
    }

    .text-dark {
        color: var(--text-main) !important;
    }

    .card-header h4,
    .card-header h5,
    .top-navbar h5 {
        font-weight: 700;
        color: var(--text-main);
        letter-spacing: -0.01em;
    }

    .text-white h1,
    .text-white h2,
    .text-white h3,
    .text-white h4,
    .text-white h5,
    .text-white h6,
    .hero-section h1,
    .hero-section h2,
    .hero-section h3,
    .footer h1,
    .footer h2,
    .footer h3,
    .footer h4,
    .footer h5,
    .footer h6,
    .bg-primary-custom h1,
    .bg-primary-custom h2,
    .bg-primary-custom h3,
    .bg-primary-custom h4,
    .bg-primary-custom h5,
    .bg-primary-custom h6,
    .app-download-band h1,
    .app-download-band h2,
    .app-download-band h3,
    .app-download-band h4,
    .app-download-band h5,
    .app-download-band h6 {
        color: #FFFFFF !important;
    }

    .text-primary-custom,
    .text-primary {
        color: var(--primary-color) !important;
    }

    .bg-primary-custom {
        background-color: var(--primary-color) !important;
    }

    .bg-secondary-custom {
        background-color: var(--secondary-color) !important;
    }

    .bg-primary-light {
        background-color: rgba(74, 144, 164, 0.12) !important;
    }

    .bg-secondary-light {
        background-color: rgba(107, 181, 162, 0.14) !important;
    }

    .bg-warning-light {
        background-color: rgba(245, 169, 98, 0.16) !important;
    }

    .btn-primary {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
        font-weight: 500;
        border-radius: 10px;
    }

    .btn-primary:hover,
    .btn-primary:focus,
    .btn-primary:active {
        background-color: var(--primary-hover) !important;
        border-color: var(--primary-hover) !important;
    }

    .btn-outline-primary {
        color: var(--primary-color);
        border-color: var(--primary-color);
        font-weight: 500;
        border-radius: 10px;
    }

    .btn-outline-primary:hover,
    .btn-outline-primary:focus,
    .btn-outline-primary:active {
        background-color: var(--primary-color) !important;
        border-color: var(--primary-color) !important;
        color: #FFFFFF !important;
    }

    .btn-secondary {
        background-color: var(--secondary-color);
        border-color: var(--secondary-color);
        color: #FFFFFF;
        border-radius: 10px;
    }

    .btn-secondary:hover {
        background-color: #579E8C;
        border-color: #579E8C;
        color: #FFFFFF;
    }

    .btn-outline-info {
        color: var(--primary-color);
        border-color: #9EC5D0;
        border-radius: 10px;
    }

    .btn-outline-info:hover {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
        color: #FFFFFF;
    }

    .btn-accent {
        background-color: var(--accent-color);
        border-color: var(--accent-color);
        color: #FFFFFF;
        border-radius: 10px;
    }

    .btn-sm {
        border-radius: 8px;
    }

    .card {
        background-color: var(--surface-color);
        border: 1px solid var(--border-color);
        border-radius: 14px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    }

    .card-header {
        background-color: var(--surface-color);
        border-bottom: 1px solid #EDF2F7;
        padding: 0.95rem 1.25rem;
    }

    .card-header:first-child {
        border-radius: 14px 14px 0 0;
    }

    .card-footer:last-child {
        border-radius: 0 0 14px 14px;
    }

    .border-primary {
        border-color: rgba(74, 144, 164, 0.35) !important;
    }

    .form-control,
    .form-select {
        border-color: #CBD5E1;
        border-radius: 10px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(74, 144, 164, 0.16);
    }

    .form-check-input:checked {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
    }

    .input-group-text {
        background-color: #F8FAFC;
        border-color: #CBD5E1;
        color: #64748B;
    }

    .table {
        --bs-table-hover-bg: #F8FAFC;
    }

    .table thead th {
        background-color: #F8FAFC;
        color: #475569;
        font-size: 0.78rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        border-bottom: 1px solid var(--border-color);
        padding-top: 0.75rem;
        padding-bottom: 0.75rem;
    }

    .table td {
        vertical-align: middle;
        border-color: #EEF2F6;
    }

    code {
        color: #2D6272;
        background-color: var(--primary-soft);
        padding: 0.2rem 0.48rem;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.82rem;
        white-space: nowrap;
    }

    .badge {
        border-radius: 999px;
        font-weight: 600;
        padding: 0.38em 0.72em;
        font-size: 0.75rem;
    }

    .badge.bg-primary {
        background-color: #E6F3F6 !important;
        color: #2D6272 !important;
        border: 1px solid #C5E2EA;
    }

    .badge.bg-success {
        background-color: #E6F4F1 !important;
        color: #0F5132 !important;
        border: 1px solid #B7E4D8;
    }

    .badge.bg-warning {
        background-color: #FEF3C7 !important;
        color: #92400E !important;
        border: 1px solid #FDE68A;
    }

    .badge.bg-danger {
        background-color: #FEE2E2 !important;
        color: #991B1B !important;
        border: 1px solid #FECACA;
    }

    .badge.bg-info {
        background-color: #E0F2FE !important;
        color: #075985 !important;
        border: 1px solid #BAE6FD;
    }

    .badge.bg-secondary {
        background-color: #F1F5F9 !important;
        color: #475569 !important;
        border: 1px solid #E2E8F0;
    }

    .page-link {
        color: var(--primary-color);
        border-color: var(--border-color);
    }

    .page-link:hover {
        color: var(--primary-hover);
        background-color: var(--primary-soft);
    }

    .page-item.active .page-link {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
        color: #FFFFFF;
    }

    .modal-content {
        border: 1px solid var(--border-color);
        border-radius: 16px;
        box-shadow: 0 12px 32px rgba(15, 23, 42, 0.14);
    }

    .article-placeholder {
        background-color: var(--primary-soft);
    }

    .auth-icon-badge {
        background-color: var(--primary-soft);
        border: 1px solid #D5E4EA;
    }

    .article-thumb-wrap {
        overflow: hidden;
    }

    .article-thumb-wrap img,
    .article-thumb-wrap .article-placeholder {
        transition: transform 0.25s ease;
    }

    .article-card-clickable {
        cursor: pointer;
        transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .article-card-clickable:hover {
        transform: translateY(-2px);
        border-color: var(--primary-color) !important;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08) !important;
    }

    .article-card-clickable:hover .article-thumb-wrap img {
        transform: scale(1.03);
    }

    .article-card-clickable:hover .article-card-title {
        color: var(--primary-color) !important;
    }

    .article-row-clickable {
        cursor: pointer;
        transition: background-color 0.18s ease, border-color 0.18s ease;
    }

    .article-row-clickable:hover {
        background-color: var(--primary-soft);
    }

    .article-row-clickable:hover .article-card-title {
        color: var(--primary-color) !important;
    }

    .app-download-band {
        background-color: #2F6677;
        border-top: 1px solid rgba(255, 255, 255, 0.12);
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }

    .btn-mobile-download {
        background-color: var(--secondary-color);
        border: 1px solid var(--secondary-color);
        color: #0F2933 !important;
        font-weight: 600;
        border-radius: 10px;
        transition: background-color 0.2s ease, border-color 0.2s ease, transform 0.15s ease;
    }

    .btn-mobile-download:hover,
    .btn-mobile-download:focus,
    .btn-mobile-download:active {
        background-color: #5CA693 !important;
        border-color: #5CA693 !important;
        color: #091D24 !important;
        transform: translateY(-1px);
    }

    .mobile-preview-card {
        background-color: rgba(255, 255, 255, 0.10);
        border: 1px solid rgba(255, 255, 255, 0.20);
        border-radius: 16px;
        backdrop-filter: blur(6px);
    }

    .mobile-feature-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background-color: rgba(255, 255, 255, 0.14);
        color: #FFFFFF;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .mobile-step-badge {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background-color: var(--primary-soft);
        color: var(--primary-hover);
        font-weight: 700;
        font-size: 0.82rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .footer a.footer-link:hover {
        opacity: 1 !important;
        color: #FFFFFF !important;
        text-decoration: underline !important;
    }

    [data-theme="dark"] {
        --bs-body-color: #E2E8F0;
        --bs-heading-color: #F8FAFC;
        --bs-link-color: #7AC4D6;
        --bs-link-color-rgb: 122, 196, 214;
        --bs-link-hover-color: #9ED6E4;
        --bs-link-hover-color-rgb: 158, 214, 228;
    }

    [data-theme="dark"] body {
        --bs-link-color: #7AC4D6;
        --bs-link-hover-color: #9ED6E4;
        background-color: #0F172A;
        color: #E2E8F0;
    }

    [data-theme="dark"] .card-header h4,
    [data-theme="dark"] .card-header h5,
    [data-theme="dark"] .top-navbar h5 {
        color: #F8FAFC;
    }

    [data-theme="dark"] .bg-light {
        background-color: #162032 !important;
        color: #E2E8F0;
    }

    [data-theme="dark"] .bg-white {
        background-color: #1E293B !important;
        color: #E2E8F0;
    }

    [data-theme="dark"] .text-dark,
    [data-theme="dark"] .text-body {
        color: #F1F5F9 !important;
    }

    [data-theme="dark"] .text-muted {
        color: #94A3B8 !important;
    }

    [data-theme="dark"] .border,
    [data-theme="dark"] .border-top,
    [data-theme="dark"] .border-bottom,
    [data-theme="dark"] .border-start,
    [data-theme="dark"] .border-end {
        border-color: #334155 !important;
    }

    [data-theme="dark"] .navbar,
    [data-theme="dark"] .top-navbar,
    [data-theme="dark"] .card,
    [data-theme="dark"] .card-header,
    [data-theme="dark"] .card-footer,
    [data-theme="dark"] .modal-content,
    [data-theme="dark"] .stat-card,
    [data-theme="dark"] .list-group-item {
        background-color: #1E293B !important;
        border-color: #334155 !important;
        color: #E2E8F0;
    }

    [data-theme="dark"] .card:hover {
        border-color: #475569 !important;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.32);
    }

    [data-theme="dark"] .article-placeholder,
    [data-theme="dark"] .auth-icon-badge {
        background-color: #253348 !important;
        border-color: #334155 !important;
    }

    [data-theme="dark"] .article-row-clickable:hover {
        background-color: #253348 !important;
    }

    [data-theme="dark"] .article-card-clickable:hover .article-card-title,
    [data-theme="dark"] .article-row-clickable:hover .article-card-title {
        color: #7AC4D6 !important;
    }

    [data-theme="dark"] .navbar-light .navbar-nav .nav-link,
    [data-theme="dark"] .navbar-light .navbar-nav .nav-link.show,
    [data-theme="dark"] .navbar-light .navbar-nav .show > .nav-link {
        color: #CBD5E1 !important;
    }

    [data-theme="dark"] .navbar-light .navbar-nav .nav-link:hover,
    [data-theme="dark"] .navbar-light .navbar-nav .nav-link.active {
        color: #7AC4D6 !important;
        background-color: rgba(74, 144, 164, 0.18);
    }

    [data-theme="dark"] .navbar-light .navbar-toggler {
        border-color: #334155;
        color: #E2E8F0;
    }

    [data-theme="dark"] .navbar-light .navbar-toggler-icon {
        filter: invert(1) brightness(1.4);
    }

    [data-theme="dark"] .dropdown-menu {
        background-color: #1E293B;
        border-color: #334155;
        color: #E2E8F0;
        box-shadow: 0 10px 28px rgba(0, 0, 0, 0.45);
    }

    [data-theme="dark"] .dropdown-item {
        color: #E2E8F0;
    }

    [data-theme="dark"] .dropdown-item:hover,
    [data-theme="dark"] .dropdown-item:focus {
        background-color: #29384E;
        color: #FFFFFF;
    }

    [data-theme="dark"] .dropdown-divider {
        border-top-color: #334155;
    }

    [data-theme="dark"] .stat-card h2 {
        color: #F8FAFC;
    }

    [data-theme="dark"] .stat-card h6 {
        color: #94A3B8 !important;
    }

    [data-theme="dark"] .stat-card.primary i {
        background-color: rgba(74, 144, 164, 0.22);
        color: #7AC4D6;
    }

    [data-theme="dark"] .stat-card.success i {
        background-color: rgba(107, 181, 162, 0.22);
        color: #7AD1BC;
    }

    [data-theme="dark"] .stat-card.warning i {
        background-color: rgba(245, 169, 98, 0.22);
        color: #F7BE84;
    }

    [data-theme="dark"] .stat-card.danger i {
        background-color: rgba(220, 76, 70, 0.22);
        color: #FCA5A5;
    }

    [data-theme="dark"] .badge.bg-light {
        background-color: #29384E !important;
        color: #E2E8F0 !important;
        border: 1px solid #334155;
    }

    [data-theme="dark"] .badge.bg-primary {
        background-color: rgba(74, 144, 164, 0.22) !important;
        color: #93D5E6 !important;
        border-color: rgba(74, 144, 164, 0.45);
    }

    [data-theme="dark"] .badge.bg-success {
        background-color: rgba(107, 181, 162, 0.22) !important;
        color: #8BE0CB !important;
        border-color: rgba(107, 181, 162, 0.45);
    }

    [data-theme="dark"] .badge.bg-warning {
        background-color: rgba(245, 169, 98, 0.22) !important;
        color: #FBD38D !important;
        border-color: rgba(245, 169, 98, 0.45);
    }

    [data-theme="dark"] .badge.bg-danger {
        background-color: rgba(220, 76, 70, 0.22) !important;
        color: #FCA5A5 !important;
        border-color: rgba(220, 76, 70, 0.45);
    }

    [data-theme="dark"] .badge.bg-info {
        background-color: rgba(56, 189, 248, 0.2) !important;
        color: #7DD3FC !important;
        border-color: rgba(56, 189, 248, 0.4);
    }

    [data-theme="dark"] .badge.bg-secondary {
        background-color: #334155 !important;
        color: #E2E8F0 !important;
        border-color: #475569;
    }

    [data-theme="dark"] .btn-close {
        filter: invert(1) grayscale(100%) brightness(200%);
    }

    [data-theme="dark"] .btn-outline-primary {
        color: #7AC4D6;
        border-color: #4A90A4;
    }

    [data-theme="dark"] .btn-outline-secondary {
        color: #CBD5E1;
        border-color: #475569;
    }

    [data-theme="dark"] .page-link {
        background-color: #1E293B;
        border-color: #334155;
        color: #CBD5E1;
    }

    [data-theme="dark"] .page-link:hover {
        background-color: #29384E;
        color: #FFFFFF;
    }

    [data-theme="dark"] .breadcrumb-item,
    [data-theme="dark"] .breadcrumb-item.active {
        color: #94A3B8;
    }

    [data-theme="dark"] .alert-secondary {
        background-color: #1E293B;
        border-color: #334155;
        color: #CBD5E1;
    }

    [data-theme="dark"] .alert-info {
        background-color: rgba(74, 144, 164, 0.18);
        border-color: rgba(74, 144, 164, 0.4);
        color: #E2E8F0;
    }

    [data-theme="dark"] .table {
        --bs-table-color: #E2E8F0;
        --bs-table-bg: transparent;
        --bs-table-hover-bg: #263549;
    }

    [data-theme="dark"] .table thead th {
        background-color: #0F172A;
        color: #CBD5E1;
        border-color: #334155;
    }

    [data-theme="dark"] .table td {
        border-color: #334155;
    }

    [data-theme="dark"] .form-control,
    [data-theme="dark"] .form-select,
    [data-theme="dark"] .input-group-text {
        background-color: #0F172A;
        border-color: #334155;
        color: #E2E8F0;
    }

    [data-theme="dark"] .form-control:disabled,
    [data-theme="dark"] .form-select:disabled {
        background-color: #1E293B;
        color: #94A3B8;
    }

    [data-theme="dark"] code {
        color: #93D5E6;
        background-color: #253348;
    }

    [data-theme="dark"] .mobile-step-badge {
        background-color: #253348;
        color: #7AC4D6;
    }
</style>
