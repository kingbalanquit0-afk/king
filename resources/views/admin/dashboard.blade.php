




<x-app-layout>


    <style>
        /* =========================================
           KV ADMIN DASHBOARD
        ========================================= */

        :root {
            --bg: #070b16;
            --panel: #101a2d;
            --panel-2: #0b1220;
            --blue: #38bdf8;
            --purple: #818cf8;
            --green: #34d399;
            --text: #f1f5f9;
            --muted: #94a3b8;
            --border: rgba(255,255,255,.08);
        }

        header.bg-white.shadow {
            background: var(--bg) !important;
            border-bottom: 1px solid var(--border);
            box-shadow: none !important;
        }

        .dash-topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 5px 0;
        }

        .dash-topbar h2 {
            color: white;
            font-size: 19px;
            font-weight: 750;
            margin-top: 3px;
        }

        .eyebrow {
            font-size: 9px;
            letter-spacing: 3px;
            color: var(--blue);
            font-weight: 800;
        }

        .system-status {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 9px 13px;
            background: rgba(52,211,153,.07);
            border: 1px solid rgba(52,211,153,.17);
            border-radius: 30px;
            color: var(--green);
            font-size: 10px;
            font-weight: 700;
        }

        .status-dot {
            width: 7px;
            height: 7px;
            background: var(--green);
            border-radius: 50%;
            box-shadow: 0 0 10px var(--green);
        }

        .admin-shell {
            min-height: 100vh;
            background: var(--bg);
            color: var(--text);
            padding: 32px 20px 50px;
        }

        .admin-layout {
            max-width: 1550px;
            margin: auto;
            display: grid;
            grid-template-columns: 250px minmax(0,1fr);
            gap: 25px;
            align-items: start;
        }

        /* SIDEBAR */

        .sidebar {
            position: sticky;
            top: 22px;
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 20px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 23px;
            border-bottom: 1px solid var(--border);
        }

        .brand-logo {
            width: 43px;
            height: 43px;
            border-radius: 13px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg,var(--blue),var(--purple));
            color: #070b16;
            font-weight: 900;
            font-size: 17px;
        }

        .brand h3 {
            font-size: 15px;
            font-weight: 800;
        }

        .brand p {
            font-size: 9px;
            color: #64748b;
            letter-spacing: 1.5px;
            margin-top: 3px;
        }

        .nav-label {
            color: #64748b;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 2px;
            margin: 25px 0 10px 10px;
        }

        .admin-nav {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            margin-bottom: 4px;
            border-radius: 10px;
            color: #94a3b8;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: .25s ease;
        }

        .admin-nav svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        .admin-nav:hover,
        .admin-nav.active {
            background: rgba(56,189,248,.10);
            color: var(--blue);
        }

        .admin-nav.active {
            box-shadow: inset 3px 0 var(--blue);
        }

        .sidebar-bottom {
            margin-top: 30px;
            padding: 16px;
            border-radius: 13px;
            border: 1px solid rgba(56,189,248,.12);
            background: linear-gradient(135deg,#10233d,#11152b);
        }

        .sidebar-bottom h4 {
            font-size: 11px;
            font-weight: 800;
        }

        .sidebar-bottom p {
            font-size: 10px;
            color: #8291a8;
            line-height: 1.7;
            margin-top: 7px;
        }

        /* MAIN */

        .main-content {
            min-width: 0;
        }

        .section-anchor {
            scroll-margin-top: 25px;
        }

        .panel {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 18px;
            overflow: hidden;
            transition: border-color .25s ease;
        }

        .panel:hover {
            border-color: rgba(56,189,248,.17);
        }

        /* HERO */

        .hero {
            position: relative;
            overflow: hidden;
            padding: 38px;
            border: 1px solid rgba(56,189,248,.15);
            border-radius: 20px;
            background:
                radial-gradient(ellipse at 90% 10%,rgba(129,140,248,.15),transparent 35%),
                radial-gradient(ellipse at 5% 100%,rgba(56,189,248,.12),transparent 40%),
                linear-gradient(135deg,#132440,#0b1220 75%);
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 650px;
        }

        .hero-tag {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            font-size: 9px;
            color: var(--blue);
            letter-spacing: 3px;
            font-weight: 800;
        }

        .hero h1 {
            font-size: clamp(28px,4vw,43px);
            line-height: 1.2;
            font-weight: 850;
            letter-spacing: -1.5px;
            margin-top: 20px;
        }

        .gradient-text {
            background: linear-gradient(90deg,var(--blue),var(--purple));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .hero-description {
            color: #94a3b8;
            font-size: 12px;
            line-height: 1.9;
            max-width: 490px;
            margin-top: 15px;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 27px;
        }

        .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            padding: 12px 17px;
            border-radius: 9px;
            font-size: 11px;
            font-weight: 800;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: .25s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
            filter: brightness(1.1);
        }

        .btn-primary {
            background: var(--blue);
            color: #070b16;
        }

        .btn-secondary {
            background: rgba(255,255,255,.05);
            border: 1px solid var(--border);
            color: white;
        }

        .hero-watermark {
            position: absolute;
            right: 35px;
            bottom: -35px;
            font-size: 170px;
            font-weight: 950;
            color: rgba(255,255,255,.025);
            pointer-events: none;
        }

        /* STATISTICS */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3,minmax(0,1fr));
            gap: 14px;
            margin-top: 18px;
        }

        .stat-card {
            position: relative;
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 20px;
            overflow: hidden;
            transition: .25s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            border-color: rgba(56,189,248,.3);
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-label {
            font-size: 10px;
            color: var(--muted);
        }

        .stat-icon {
            width: 39px;
            height: 39px;
            display: grid;
            place-items: center;
            border-radius: 11px;
        }

        .stat-icon svg {
            width: 19px;
            height: 19px;
        }

        .stat-value {
            font-size: 23px;
            font-weight: 850;
            margin-top: 16px;
        }

        .stat-footer {
            color: #64748b;
            font-size: 9px;
            margin-top: 10px;
        }

        /* SECTION HEADERS */

        .content-heading {
            margin: 34px 0 18px;
        }

        .content-heading span {
            color: var(--blue);
            font-size: 9px;
            font-weight: 850;
            letter-spacing: 3px;
        }

        .content-heading h2 {
            font-size: 23px;
            font-weight: 800;
            margin-top: 6px;
        }

        .content-heading p {
            font-size: 11px;
            color: #64748b;
            margin-top: 5px;
        }

        .panel-header {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 22px 25px;
            border-bottom: 1px solid var(--border);
        }

        .panel-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            flex-shrink: 0;
        }

        .panel-icon svg {
            width: 20px;
            height: 20px;
        }

        .panel-header h3 {
            font-size: 15px;
            font-weight: 800;
        }

        .panel-header p {
            color: #64748b;
            font-size: 10px;
            margin-top: 4px;
        }

        .panel-body {
            padding: 25px;
        }

        .two-column {
            display: grid;
            grid-template-columns: repeat(2,minmax(0,1fr));
            gap: 25px;
        }

        .field-title {
            font-size: 12px;
            font-weight: 800;
            margin-bottom: 14px;
        }

        /* UPLOAD */

        .upload-zone {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 32px 15px;
            min-height: 180px;
            border: 1px dashed rgba(148,163,184,.3);
            border-radius: 13px;
            background: rgba(7,11,22,.4);
            cursor: pointer;
            transition: .25s ease;
        }

        .upload-zone:hover,
        .upload-zone.dragging {
            border-color: var(--blue);
            background: rgba(56,189,248,.06);
        }

        .upload-zone svg {
            width: 32px;
            height: 32px;
            color: var(--blue);
            margin-bottom: 14px;
        }

        .upload-zone strong {
            font-size: 12px;
        }

        .upload-zone small {
            font-size: 9px;
            color: #64748b;
            margin-top: 8px;
        }

        .file-name {
            color: var(--blue);
            font-size: 10px;
            margin-top: 12px;
            overflow-wrap: anywhere;
        }

        .hint {
            color: #64748b;
            font-size: 9px;
            margin-top: 8px;
        }

        .admin-btn {
            width: 100%;
            margin-top: 18px;
            padding: 13px;
            border: none;
            border-radius: 9px;
            background: var(--blue);
            color: #070b16;
            font-size: 11px;
            font-weight: 850;
            cursor: pointer;
            transition: .2s ease;
        }

        .admin-btn:hover {
            background: #0ea5e9;
            transform: translateY(-2px);
        }

        .purple-btn {
            background: var(--purple);
            color: white;
        }

        .purple-btn:hover {
            background: #6366f1;
        }

        .green-btn {
            background: var(--green);
            color: #070b16;
        }

        .green-btn:hover {
            background: #10b981;
        }

        /* CURRENT FILE */

        .current-box {
            min-height: 180px;
            height: 100%;
            padding: 20px;
            border: 1px solid var(--border);
            background: var(--panel-2);
            border-radius: 13px;
        }

        .file-info {
            display: flex;
            align-items: center;
            gap: 13px;
            min-width: 0;
        }

        .file-symbol {
            width: 46px;
            height: 46px;
            flex-shrink: 0;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: rgba(56,189,248,.1);
            color: var(--blue);
        }

        .file-symbol svg {
            width: 22px;
            height: 22px;
        }

        .file-info h4 {
            font-size: 11px;
            font-weight: 750;
            overflow-wrap: anywhere;
        }

        .available {
            font-size: 9px;
            color: var(--green);
            margin-top: 6px;
        }

        .action-grid {
            display: grid;
            grid-template-columns: repeat(2,minmax(0,1fr));
            gap: 9px;
            margin-top: 24px;
        }

        .action-link,
        .delete-btn {
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 11px;
            border-radius: 8px;
            font-size: 10px;
            font-weight: 750;
            text-decoration: none;
            cursor: pointer;
            transition: .2s ease;
        }

        .action-link {
            color: white;
            background: rgba(255,255,255,.05);
            border: 1px solid var(--border);
        }

        .action-link:hover {
            background: rgba(255,255,255,.1);
        }

        .action-download {
            background: var(--blue);
            color: #070b16;
            border: 0;
        }

        .delete-btn {
            width: 100%;
            border: 1px solid rgba(248,113,113,.15);
            background: rgba(248,113,113,.08);
            color: #f87171;
        }

        .delete-btn:hover {
            background: rgba(248,113,113,.17);
        }

        .empty-state {
            min-height: 150px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .empty-state svg {
            width: 30px;
            height: 30px;
            color: #475569;
        }

        .empty-state p {
            font-size: 11px;
            color: #94a3b8;
            margin-top: 12px;
        }

        .empty-state small {
            font-size: 9px;
            color: #64748b;
            margin-top: 5px;
        }

        /* CERTIFICATES */

        .gallery-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin: 30px 0 17px;
        }

        .gallery-toolbar h4 {
            font-size: 12px;
            font-weight: 800;
        }

        .gallery-toolbar p {
            font-size: 9px;
            color: #64748b;
            margin-top: 4px;
        }

        .image-count {
            padding: 8px 12px;
            border-radius: 8px;
            color: var(--purple);
            background: rgba(129,140,248,.1);
            font-size: 10px;
            font-weight: 800;
        }

        .admin-input {
            width: 100%;
            background: var(--panel-2);
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 12px 14px;
            color: white;
            font-size: 11px;
            outline: none;
            transition: .2s ease;
        }

        .admin-input:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(56,189,248,.08);
        }

        .admin-input::placeholder {
            color: #64748b;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(3,minmax(0,1fr));
            gap: 15px;
            margin-top: 17px;
        }

        .certificate-card {
            background: var(--panel-2);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
            transition: .25s ease;
        }

        .certificate-card:hover {
            border-color: rgba(129,140,248,.4);
            transform: translateY(-3px);
        }

        .certificate-image {
            height: 165px;
            background: #080e1a;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: zoom-in;
        }

        .certificate-image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transition: .35s ease;
        }

        .certificate-card:hover img {
            transform: scale(1.04);
        }

        .certificate-details {
            padding: 13px;
        }

        .certificate-filename {
            font-size: 10px;
            font-weight: 750;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .certificate-details small {
            display: block;
            font-size: 9px;
            color: #64748b;
            margin-top: 6px;
        }

        .certificate-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 7px;
            margin-top: 13px;
        }

        .certificate-actions .action-link,
        .certificate-actions .delete-btn {
            font-size: 9px;
            padding: 9px 5px;
        }

        /* PROFILE */

        .profile-preview-box {
            min-height: 300px;
            padding: 25px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: var(--panel-2);
            border: 1px solid var(--border);
            border-radius: 13px;
        }

        .profile-frame {
            width: 170px;
            height: 170px;
            border: 2px solid rgba(56,189,248,.3);
            padding: 5px;
            border-radius: 22px;
            background: rgba(56,189,248,.05);
            overflow: hidden;
        }

        .profile-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 16px;
        }

        .profile-placeholder {
            width: 100%;
            height: 100%;
            display: grid;
            place-items: center;
            color: #64748b;
        }

        .profile-placeholder svg {
            width: 55px;
            height: 55px;
        }

        .profile-preview-box h4 {
            font-size: 12px;
            font-weight: 800;
            margin-top: 17px;
        }

        .profile-preview-box p {
            font-size: 9px;
            color: #64748b;
            margin-top: 7px;
            text-align: center;
        }

        /* ALERTS */

        .alert {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 15px 17px;
            border-radius: 12px;
            margin-bottom: 18px;
            font-size: 11px;
        }

        .alert-success {
            color: var(--green);
            background: rgba(52,211,153,.08);
            border: 1px solid rgba(52,211,153,.17);
        }

        .alert-error {
            color: #f87171;
            background: rgba(248,113,113,.08);
            border: 1px solid rgba(248,113,113,.17);
        }

        /* FOOTER */

        .admin-footer {
            border-top: 1px solid var(--border);
            text-align: center;
            padding: 25px 10px;
            margin-top: 35px;
        }

        .admin-footer strong {
            color: var(--blue);
            font-size: 12px;
        }

        .admin-footer p {
            color: #64748b;
            font-size: 9px;
            margin-top: 7px;
        }

        /* IMAGE MODAL */

        .image-modal {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 25px;
            background: rgba(2,6,15,.94);
            backdrop-filter: blur(12px);
        }

        .image-modal.open {
            display: flex;
        }

        .modal-content {
            position: relative;
            max-width: 900px;
            width: 100%;
            text-align: center;
        }

        .modal-content img {
            max-width: 100%;
            max-height: 80vh;
            object-fit: contain;
            border-radius: 10px;
        }

        .modal-close {
            position: absolute;
            top: -40px;
            right: 0;
            color: white;
            font-size: 25px;
            background: none;
            border: none;
            cursor: pointer;
        }

        /* ANIMATIONS */

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(12px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .main-content > * {
            animation: fadeUp .5s ease both;
        }

        /* RESPONSIVE */

        @media(max-width: 1100px) {
            .admin-layout {
                grid-template-columns: 215px minmax(0,1fr);
                gap: 17px;
            }

            .gallery-grid {
                grid-template-columns: repeat(2,minmax(0,1fr));
            }
        }

        @media(max-width: 850px) {
            .admin-layout {
                grid-template-columns: 1fr;
            }

            .sidebar {
                position: relative;
                top: 0;
                padding: 15px;
            }

            .brand {
                padding-bottom: 12px;
            }

            .sidebar-bottom {
                display: none;
            }

            .sidebar-nav {
                display: flex;
                gap: 7px;
                overflow-x: auto;
                padding-bottom: 4px;
            }

            .nav-label {
                margin-top: 14px;
            }

            .admin-nav {
                white-space: nowrap;
                flex-shrink: 0;
                margin: 0;
            }
        }

        @media(max-width: 600px) {
            .admin-shell {
                padding: 18px 12px 35px;
            }

            .dash-topbar h2 {
                font-size: 16px;
            }

            .system-status {
                font-size: 8px;
                padding: 8px;
            }

            .hero {
                padding: 25px 20px;
            }

            .hero h1 {
                font-size: 29px;
            }

            .hero-watermark {
                font-size: 100px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .two-column {
                grid-template-columns: 1fr;
            }

            .panel-body {
                padding: 17px;
            }

            .panel-header {
                padding: 18px;
            }

            .gallery-grid {
                grid-template-columns: repeat(2,minmax(0,1fr));
                gap: 10px;
            }

            .certificate-image {
                height: 125px;
            }

            .profile-preview-box {
                min-height: 270px;
            }
        }

        @media(max-width: 380px) {
            .gallery-grid {
                grid-template-columns: 1fr;
            }

            .hero-actions {
                flex-direction: column;
            }

            .hero-actions .btn {
                width: 100%;
            }
        }

        @media(prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
                scroll-behavior: auto !important;
            }
        }

        /* =========================================
   DARK HEADER - LARAVEL BREEZE
========================================= */

header.bg-white.shadow {
    background: #101a2d !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
    box-shadow: none !important;
}

header.bg-white.shadow nav,
header.bg-white.shadow .max-w-7xl {
    background: transparent !important;
}

header.bg-white.shadow h2,
header.bg-white.shadow a,
header.bg-white.shadow button {
    color: #f1f5f9 !important;
}

header.bg-white.shadow svg {
    color: #cbd5e1 !important;
}

/* =========================================
   BUTTONS
========================================= */

.admin-dashboard button,
.admin-dashboard .btn,
.admin-dashboard a.button {
    font-size: 14px !important;
    padding: 11px 18px !important;
    min-height: 42px;
    font-weight: 600;
    border-radius: 10px;
}

/* =========================================
   NAVIGATION
========================================= */

.admin-dashboard .sidebar a,
.admin-dashboard .nav-link {
    font-size: 15px !important;
    padding: 13px 16px !important;
    border-radius: 10px;
}

/* =========================================
   CARDS AND CONTENT
========================================= */

.admin-dashboard .card,
.admin-dashboard .stat-card,
.admin-dashboard .content-card {
    padding: 25px !important;
    border-radius: 16px;
}

.admin-dashboard .stat-card strong,
.admin-dashboard .stat-card .number {
    font-size: 30px !important;
    font-weight: 700;
}

.admin-dashboard input,
.admin-dashboard select,
.admin-dashboard textarea {
    font-size: 15px !important;
    padding: 12px 14px !important;
    min-height: 44px;
}

.admin-dashboard small,
.admin-dashboard .text-sm {
    font-size: 13px !important;
}

/* =========================================
   RESPONSIVE
========================================= */

@media (max-width: 768px) {
    .admin-dashboard h1 {
        font-size: 26px !important;
    }

    .admin-dashboard h2 {
        font-size: 20px !important;
    }

    .admin-dashboard .card,
    .admin-dashboard .stat-card,
    .admin-dashboard .content-card {
        padding: 18px !important;
    }
}

/* =========================================
   REMOVE LARAVEL BREEZE WHITE HEADER
========================================= */

/* Main header */
body:has(.admin-shell) header,
body:has(.admin-shell) header.bg-white,
body:has(.admin-shell) header.shadow,
body:has(.admin-shell) header.bg-white.shadow {
    background: #070b16 !important;
    background-color: #070b16 !important;
    border: none !important;
    border-bottom: 1px solid rgba(255,255,255,.08) !important;
    box-shadow: none !important;
}

/* Header inner container */
body:has(.admin-shell) header nav,
body:has(.admin-shell) header .max-w-7xl {
    background: transparent !important;
}

/* Header text and buttons */
body:has(.admin-shell) header h2,
body:has(.admin-shell) header a,
body:has(.admin-shell) header button,
body:has(.admin-shell) header span {
    color: #f1f5f9 !important;
}

/* Header icons */
body:has(.admin-shell) header svg {
    color: #cbd5e1 !important;
}

/* Laravel page background */
body:has(.admin-shell) .min-h-screen {
    background: #070b16 !important;
}

/* =========================================
   DASHBOARD SIZE IMPROVEMENTS
========================================= */

/* General text */
.admin-shell {
    font-size: 15px;
}

/* Sidebar */
.sidebar {
    padding: 23px !important;
}

.brand-logo {
    width: 48px;
    height: 48px;
    font-size: 19px;
}

.brand h3 {
    font-size: 17px !important;
}

.brand p {
    font-size: 11px !important;
}

.nav-label {
    font-size: 11px !important;
}

.admin-nav {
    font-size: 14px !important;
    padding: 14px !important;
    gap: 13px;
}

.admin-nav svg {
    width: 20px;
    height: 20px;
}

.sidebar-bottom h4 {
    font-size: 14px !important;
}

.sidebar-bottom p {
    font-size: 12px !important;
}

/* Top header */
.dash-topbar h2 {
    font-size: 23px !important;
}

.eyebrow {
    font-size: 11px !important;
}

.system-status {
    font-size: 12px !important;
    padding: 11px 16px;
}

/* Hero */
.hero {
    padding: 45px !important;
}

.hero-tag {
    font-size: 11px !important;
}

.hero h1 {
    font-size: clamp(34px, 4vw, 48px) !important;
}

.hero-description {
    font-size: 15px !important;
    line-height: 1.8;
}

.btn {
    font-size: 14px !important;
    padding: 14px 21px !important;
}

/* Statistics */
.stats-grid {
    gap: 18px;
    margin-top: 22px;
}

.stat-card {
    padding: 24px !important;
}

.stat-label {
    font-size: 12px !important;
}

.stat-value {
    font-size: 27px !important;
}

.stat-footer {
    font-size: 12px !important;
}

.stat-icon {
    width: 45px;
    height: 45px;
}

/* Section headings */
.content-heading {
    margin: 40px 0 22px;
}

.content-heading span {
    font-size: 11px !important;
}

.content-heading h2 {
    font-size: 28px !important;
}

.content-heading p {
    font-size: 14px !important;
}

/* Panel headers */
.panel-header {
    padding: 25px 28px !important;
}

.panel-icon {
    width: 49px;
    height: 49px;
}

.panel-header h3 {
    font-size: 19px !important;
}

.panel-header p {
    font-size: 13px !important;
}

.panel-body {
    padding: 30px !important;
}

/* Upload and form */
.field-title {
    font-size: 16px !important;
}

.upload-zone {
    min-height: 205px;
    padding: 35px 20px;
}

.upload-zone svg {
    width: 38px;
    height: 38px;
}

.upload-zone strong {
    font-size: 15px !important;
}

.upload-zone small {
    font-size: 12px !important;
}

.file-name {
    font-size: 13px !important;
}

.hint {
    font-size: 12px !important;
}

.admin-btn {
    font-size: 14px !important;
    padding: 15px 20px !important;
}

/* Current resume */
.current-box {
    padding: 25px;
}

.file-symbol {
    width: 52px;
    height: 52px;
}

.file-info h4 {
    font-size: 14px !important;
}

.available {
    font-size: 11px !important;
}

.action-link,
.delete-btn {
    font-size: 13px !important;
    padding: 13px !important;
}

/* Certificate gallery */
.gallery-toolbar h4 {
    font-size: 16px !important;
}

.gallery-toolbar p {
    font-size: 12px !important;
}

.image-count {
    font-size: 12px !important;
    padding: 10px 14px;
}

.admin-input {
    font-size: 14px !important;
    padding: 15px 17px !important;
}

.gallery-grid {
    gap: 18px;
}

.certificate-image {
    height: 190px;
}

.certificate-details {
    padding: 16px;
}

.certificate-filename {
    font-size: 13px !important;
}

.certificate-details small {
    font-size: 11px !important;
}

.certificate-actions .action-link,
.certificate-actions .delete-btn {
    font-size: 12px !important;
    padding: 11px 7px !important;
}

/* Profile */
.profile-preview-box {
    min-height: 340px;
    padding: 30px;
}

.profile-frame {
    width: 190px;
    height: 190px;
}

.profile-preview-box h4 {
    font-size: 16px !important;
}

.profile-preview-box p {
    font-size: 12px !important;
}

/* Alerts and footer */
.alert {
    font-size: 14px !important;
    padding: 17px 20px;
}

.admin-footer strong {
    font-size: 15px !important;
}

.admin-footer p {
    font-size: 12px !important;
}

/* Empty states */
.empty-state p {
    font-size: 14px !important;
}

.empty-state small {
    font-size: 12px !important;
}

/* Mobile adjustments */
@media(max-width: 850px) {
    .admin-shell {
        padding: 22px 16px 40px;
    }

    .hero {
        padding: 30px !important;
    }

    .panel-body {
        padding: 22px !important;
    }
}

@media(max-width: 600px) {
    .dash-topbar h2 {
        font-size: 19px !important;
    }

    .hero h1 {
        font-size: 32px !important;
    }

    .content-heading h2 {
        font-size: 23px !important;
    }

    .stat-value {
        font-size: 25px !important;
    }

    .panel-header h3 {
        font-size: 17px !important;
    }

    .certificate-image {
        height: 145px;
    }

    .profile-frame {
        width: 160px;
        height: 160px;
    }
}

/* FORCE DARK BACKGROUND ON LARAVEL DEFAULT TOP AREA */
body:has(.admin-shell),
body:has(.admin-shell) .min-h-screen {
    background: #070b16 !important;
    background-color: #070b16 !important;
}

body:has(.admin-shell) nav,
body:has(.admin-shell) nav.bg-white,
body:has(.admin-shell) header,
body:has(.admin-shell) header.bg-white,
body:has(.admin-shell) header.shadow,
body:has(.admin-shell) header.bg-white.shadow {
    background: #070b16 !important;
    background-color: #070b16 !important;
    border-color: rgba(255,255,255,.08) !important;
    box-shadow: none !important;
}

body:has(.admin-shell) nav *,
body:has(.admin-shell) header * {
    color: #f1f5f9 !important;
}

body:has(.admin-shell) nav svg,
body:has(.admin-shell) header svg {
    color: #cbd5e1 !important;
}

body:has(.admin-shell) nav .border-gray-100,
body:has(.admin-shell) header .border-gray-100 {
    border-color: rgba(255,255,255,.08) !important;
}

/* REMOVE DEFAULT LARAVEL TOP NAVIGATION AND HEADER */

body:has(.admin-shell) .min-h-screen > nav,
body:has(.admin-shell) .min-h-screen > header {
    display: none !important;
}

/* Remove unnecessary top spacing */
body:has(.admin-shell) .min-h-screen {
    background: #070b16 !important;
}

body:has(.admin-shell) .min-h-screen > main {
    padding-top: 0 !important;
    margin-top: 0 !important;
}

/* LOGOUT BUTTON */

.logout-form {
    margin: 5px 0 0;
}

.logout-nav {
    width: 100%;
    border: none;
    background: transparent;
    text-align: left;
    cursor: pointer;
    font-family: inherit;
}

.logout-nav:hover {
    background: rgba(248,113,113,.10) !important;
    color: #f87171 !important;
}

.logout-nav svg {
    color: #f87171;
}



/* =========================================
   SIDEBAR & NAVIGATION - REFINED DESIGN
   Add this at the END of your existing CSS
========================================= */

/* Sidebar container */
.sidebar {
    background: linear-gradient(
        180deg,
        #111c30 0%,
        #0d1627 100%
    ) !important;

    border: 1px solid rgba(148, 163, 184, .12) !important;
    border-radius: 20px !important;
    padding: 22px 16px !important;

    box-shadow:
        0 18px 45px rgba(0, 0, 0, .18),
        inset 0 1px 0 rgba(255, 255, 255, .025);

    overflow: hidden;
}

/* Brand area */
.brand {
    gap: 13px !important;
    padding: 4px 7px 22px !important;
    border-bottom: 1px solid rgba(148, 163, 184, .12) !important;
}

.brand-logo {
    width: 46px !important;
    height: 46px !important;
    border-radius: 14px !important;

    background: linear-gradient(
        145deg,
        #38bdf8 0%,
        #818cf8 100%
    ) !important;

    color: #07111f !important;
    font-size: 17px !important;
    font-weight: 900 !important;

    box-shadow: 0 7px 20px rgba(56, 189, 248, .16);
    position: relative;
    flex-shrink: 0;
}

.brand h3 {
    color: #f8fafc !important;
    font-size: 15px !important;
    font-weight: 850 !important;
    letter-spacing: .5px;
    line-height: 1.3;
}

.brand p {
    color: #71829c !important;
    font-size: 9px !important;
    letter-spacing: 2px !important;
    font-weight: 750;
}

/* Navigation section labels */
.nav-label {
    color: #71829c !important;
    font-size: 9px !important;
    font-weight: 850 !important;
    letter-spacing: 1.8px !important;

    margin: 23px 0 10px 10px !important;
}

/* Main navigation list */
.sidebar-nav {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

/* All navigation links */
.admin-nav {
    position: relative;
    display: flex;
    align-items: center;
    gap: 13px !important;

    min-height: 46px;
    padding: 11px 13px !important;
    margin: 0 !important;

    border: 1px solid transparent;
    border-radius: 11px !important;

    color: #9aa9bf !important;
    font-size: 12px !important;
    font-weight: 650 !important;
    letter-spacing: .1px;

    background: transparent;
    text-decoration: none;

    transition:
        background .2s ease,
        color .2s ease,
        border-color .2s ease,
        transform .2s ease;
}

/* Navigation icons */
.admin-nav svg {
    width: 19px !important;
    height: 19px !important;
    flex-shrink: 0;

    color: #71829c;
    transition: color .2s ease, transform .2s ease;
}

/* Hover state */
.admin-nav:hover {
    color: #e2e8f0 !important;
    background: rgba(148, 163, 184, .07) !important;
    border-color: rgba(148, 163, 184, .08);

    transform: translateX(2px);
}

.admin-nav:hover svg {
    color: #cbd5e1;
}

/* Active navigation */
.admin-nav.active {
    color: #7dd3fc !important;

    background: linear-gradient(
        90deg,
        rgba(56, 189, 248, .15),
        rgba(56, 189, 248, .055)
    ) !important;

    border-color: rgba(56, 189, 248, .15) !important;
    box-shadow: none !important;

    font-weight: 750 !important;
}

/* Active left indicator */
.admin-nav.active::before {
    content: "";
    position: absolute;

    left: -1px;
    top: 11px;
    bottom: 11px;

    width: 3px;
    border-radius: 0 5px 5px 0;

    background: #38bdf8;
    box-shadow: 0 0 12px rgba(56, 189, 248, .35);
}

.admin-nav.active svg {
    color: #38bdf8 !important;
}

/* Quick access - website link */
.sidebar > .nav-label:nth-of-type(2) {
    margin-top: 25px !important;
    padding-top: 19px;
    border-top: 1px solid rgba(148, 163, 184, .10);
}

.sidebar > a.admin-nav[target="_blank"] {
    color: #a5b4fc !important;
    background: rgba(129, 140, 248, .055);
    border: 1px solid rgba(129, 140, 248, .10);
}

.sidebar > a.admin-nav[target="_blank"] svg {
    color: #818cf8 !important;
}

.sidebar > a.admin-nav[target="_blank"]:hover {
    background: rgba(129, 140, 248, .12) !important;
    border-color: rgba(129, 140, 248, .22) !important;
    color: #c7d2fe !important;
}

/* Logout */
.logout-form {
    margin: 7px 0 0 !important;
    padding-top: 10px;
    border-top: 1px solid rgba(148, 163, 184, .10);
}

.logout-nav {
    min-height: 44px;
    color: #fca5a5 !important;
    background: rgba(248, 113, 113, .045) !important;
    border: 1px solid rgba(248, 113, 113, .09) !important;
}

.logout-nav svg {
    color: #f87171 !important;
}

.logout-nav:hover {
    color: #fecaca !important;
    background: rgba(248, 113, 113, .12) !important;
    border-color: rgba(248, 113, 113, .20) !important;
    transform: translateX(2px);
}

/* Sidebar bottom information card */
.sidebar-bottom {
    margin-top: 25px !important;
    padding: 16px !important;

    border-radius: 13px !important;
    border: 1px solid rgba(56, 189, 248, .12) !important;

    background: linear-gradient(
        135deg,
        rgba(56, 189, 248, .075),
        rgba(129, 140, 248, .045)
    ) !important;
}

.sidebar-bottom > div {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 34px;
    height: 34px;
    margin-bottom: 12px;

    border-radius: 10px;
    background: rgba(56, 189, 248, .10);
}

.sidebar-bottom h4 {
    color: #e2e8f0 !important;
    font-size: 12px !important;
    font-weight: 800 !important;
}

.sidebar-bottom p {
    color: #8291a8 !important;
    font-size: 10px !important;
    line-height: 1.75 !important;
    margin-top: 7px !important;
}

/* Keyboard accessibility */
.admin-nav:focus-visible {
    outline: 2px solid rgba(56, 189, 248, .75);
    outline-offset: 3px;
}

/* Responsive sidebar */
@media (max-width: 850px) {
    .sidebar {
        padding: 16px !important;
        border-radius: 16px !important;
    }

    .brand {
        padding: 2px 5px 15px !important;
    }

    .sidebar-nav {
        flex-direction: row;
        gap: 7px;
    }

    .admin-nav {
        min-height: 42px;
        padding: 10px 12px !important;
    }

    .admin-nav.active::before {
        left: 10px;
        right: 10px;
        top: auto;
        bottom: -1px;

        width: auto;
        height: 3px;
        border-radius: 5px 5px 0 0;
    }

    .sidebar > .nav-label:nth-of-type(2) {
        margin-top: 18px !important;
        padding-top: 15px;
    }

    .sidebar-bottom {
        display: none;
    }
}

@media (max-width: 600px) {
    .sidebar {
        padding: 13px !important;
    }

    .brand-logo {
        width: 42px !important;
        height: 42px !important;
    }

    .sidebar-nav {
        overflow-x: auto;
        scrollbar-width: thin;
        padding: 2px 1px 8px;
    }

    .sidebar-nav .admin-nav {
        flex-shrink: 0;
        font-size: 11px !important;
    }

    .sidebar > a.admin-nav[target="_blank"],
    .logout-nav {
        font-size: 11px !important;
    }
}

/* ADMIN DASHBOARD BRAND TEXT */

.sidebar .brand .brand-text h3 {
    font-size: 20px !important;
    font-weight: 800 !important;
    line-height: 1.3 !important;
    margin: 0 !important;
    color: #f1f5f9 !important;
}

.sidebar .brand .brand-text p {
    font-size: 10px !important;
    font-weight: 700 !important;
    letter-spacing: 1.5px !important;
    margin-top: 8px !important;
}

/* BASKETBALL PROFILE IMAGE UPLOAD - AIM & SHOOT */
.profile-upload-zone { position:relative; overflow:hidden; }
.profile-shot-stage {
    position:relative; width:100%; height:260px; margin-bottom:15px;
    overflow:hidden; border-radius:16px; background:#101a2d;
    border:1px dashed rgba(148,163,184,.55); isolation:isolate;
}
/* AIMING TRAJECTORY */
.profile-shot-path {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    overflow: visible;
    pointer-events: none;
    z-index: 4;
}

.profile-shot-path .aim-path {
    fill: none;
    stroke: #34d399;
    stroke-width: 4;
    stroke-dasharray: 11 8;
    stroke-linecap: round;
    stroke-linejoin: round;
    opacity: 0;
    filter:
        drop-shadow(0 0 4px rgba(52, 211, 153, .7))
        drop-shadow(0 0 9px rgba(52, 211, 153, .25));
    transition: opacity .12s ease;
}

.profile-shot-path .aim-path.visible {
    opacity: 1;
}

.profile-shot-path .aim-path.good {
    stroke: #34d399;
}

.profile-shot-path .aim-path.bad {
    stroke: #fb7185;
}

.profile-shot-path .aim-dot {
    fill: #34d399;
    stroke: #ecfdf5;
    stroke-width: 1.5;
    opacity: 0;
    filter: drop-shadow(0 0 5px rgba(52, 211, 153, .8));
}

.profile-shot-path .aim-dot.visible {
    opacity: 1;
}
.profile-hoop { position:absolute; top:28px; right:18%; width:95px; height:125px; z-index:2; pointer-events:none; }
.hoop-backboard { position:absolute; top:0; right:0; width:43px; height:45px; border:2px solid #64748b; border-radius:3px; background:#d1d5db; }
.hoop-rim { position:absolute; top:49px; right:-7px; width:66px; height:11px; border:3px solid #f97316; border-radius:50%; z-index:4; background:rgba(249,115,22,.08); }
.hoop-net { position:absolute; top:57px; right:0; width:52px; height:38px; border-left:1.5px solid #cbd5e1; border-right:1.5px solid #cbd5e1; border-bottom:1.5px solid #cbd5e1; clip-path:polygon(0 0,100% 0,72% 100%,28% 100%); background:repeating-linear-gradient(60deg,transparent 0 8px,#cbd5e1 8px 9.5px),repeating-linear-gradient(-60deg,transparent 0 8px,#cbd5e1 8px 9.5px); }
.profile-shot-file {
    position:absolute; left:8%; top:auto; bottom:12px; width:58px; height:70px;
    object-fit:cover; border-radius:8px; border:2px solid #f8fafc;
    box-shadow:0 5px 14px rgba(0,0,0,.35); opacity:0; z-index:5;
    cursor:grab; touch-action:none; user-select:none; transform:rotate(-8deg);
    transition:left .28s ease,top .28s ease,bottom .28s ease,transform .2s ease,opacity .25s ease;
}
.profile-shot-file {
    position: absolute;
    left: 8%;
    top: auto;
    bottom: 12px;

    width: 68px;
    height: 82px;

    object-fit: cover;
    border-radius: 9px;
    border: 2px solid #f8fafc;

    box-shadow: 0 6px 18px rgba(0, 0, 0, .4);

    opacity: 0;
    z-index: 6;

    cursor: grab;
    touch-action: none;
    user-select: none;

    transform: rotate(-8deg);

    transition:
        left .28s ease,
        top .28s ease,
        bottom .28s ease,
        transform .2s ease,
        opacity .25s ease;
}

.profile-upload-zone.has-file .profile-shot-file {
    opacity: 1;
}

.profile-shot-file.is-dragging {
    cursor: grabbing;
    transition: none;
    transform: rotate(0) scale(1.08);
    z-index: 10;
}

.profile-shot-file.is-made {
    pointer-events: none;
}

.profile-shot-file.is-missed {
    animation: profileMiss .35s ease;
}
@keyframes profileMiss { 0%,100%{transform:rotate(-8deg)} 35%{transform:rotate(-15deg) translateX(-5px)} 70%{transform:rotate(4deg) translateX(5px)} }
.shot-message { position:absolute; left:0; bottom:12px; width:100%; text-align:center; font-size:9px; font-weight:800; letter-spacing:1.3px; color:#64748b; pointer-events:none; z-index:1; }
.profile-upload-zone.is-aiming .shot-message { color:#35b982; }
.profile-upload-zone.is-shooting .shot-message { color:#34d399; }
.profile-upload-icon { width:32px; height:32px; color:var(--blue); margin-bottom:14px; }
@media(max-width:600px) { .profile-shot-stage { height:245px; } .profile-hoop { right:12%; transform:scale(.9); transform-origin:top right; } }
@media(prefers-reduced-motion:reduce) { .profile-shot-file,.profile-shot-file.is-missed { animation:none!important; transition:none!important; } }

    </style>


    <div class="admin-shell">

        <div class="admin-layout">

            {{-- SIDEBAR --}}

            <aside class="sidebar">

                <div class="brand">
                    <div class=""></div>

                    <div class="brand-text">
                        <h3>Admin
                            Dashboard</h3>
                        <p>PORTFOLIO MANAGEMENT</p>
                    </div>
                </div>

                <p class="nav-label">MAIN MENU</p>

                <nav class="sidebar-nav">

                    <a href="#overview" class="admin-nav active">
                        <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-6v-7h-4v7H4a1 1 0 0 1-1-1z"/>
                        </svg>
                        Overview
                    </a>

                    <a href="#resume" class="admin-nav">
                        <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <path d="M14 2v6h6M8 13h8M8 17h8"/>
                        </svg>
                        Resume
                    </a>

                    <a href="#certificates" class="admin-nav">
                        <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <rect x="3" y="3" width="18" height="18" rx="3"/>
                            <circle cx="9" cy="9" r="2"/>
                            <path d="m21 15-5-5L5 21"/>
                        </svg>
                        Certificates
                    </a>


                    <a href="#messages" class="admin-nav">

                        <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                            <path d="m3 7 9 6 9-6"/>
                        </svg>

                        <span>Messages</span>

                        @if($messages->where('is_read', false)->count() > 0)
                            <span class="message-badge">
                                {{ $messages->where('is_read', false)->count() }}
                            </span>
                        @endif

                    </a>


                    <a href="#profile" class="admin-nav">
                        <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M4 21a8 8 0 0 1 16 0"/>
                        </svg>
                        Profile Picture
                    </a>

                </nav>

                <p class="nav-label">QUICK ACCESS</p>

                <a href="{{ url('/') }}" target="_blank" class="admin-nav">
                    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path d="M14 3h7v7M10 14 21 3M19 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h6"/>
                    </svg>
                    Visit Live Website
                </a>
                <form method="POST" action="{{ route('logout') }}" class="logout-form">
                    @csrf

                    <button type="submit" class="admin-nav logout-nav">
                        <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path d="M10 17l5-5-5-5"/>
                            <path d="M15 12H3"/>
                            <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/>
                        </svg>
                        Logout
                    </button>
                </form>

                <div class="sidebar-bottom">
                    <div style="color:var(--blue);font-size:20px;">✦</div>
                    <h4>Your Creative Space</h4>
                    <p>Manage your digital identity and keep your portfolio looking professional.</p>
                </div>

            </aside>


            {{-- MAIN CONTENT --}}

            <main class="main-content">

                {{-- NOTIFICATIONS --}}

                @if(session('success'))
                    <div class="alert alert-success">
                        <span>✓</span>
                        <div>{{ session('success') }}</div>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-error">
                        <span>!</span>
                        <div>
                            <strong>Please check the following:</strong>
                            @foreach($errors->all() as $error)
                                <p style="margin-top:5px;">{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                @endif


                {{-- OVERVIEW --}}

                <section id="overview" class="section-anchor">

                    <div class="hero">

                        <div class="hero-content">

                            <div class="hero-tag">
                                <span>✦</span>
                                PORTFOLIO CONTROL CENTER
                            </div>

                            <h1>
                                Welcome Back,<br>
                                <span class="gradient-text">King Vincent.</span>
                            </h1>

                            <p class="hero-description">
                                Your portfolio, your identity, your achievements.
                                Manage all your professional content in one centralized workspace.
                            </p>

                            <div class="hero-actions">

                                <a href="{{ url('/') }}" target="_blank" class="btn btn-primary">
                                    Explore Portfolio ↗
                                </a>

                                <a href="#resume" class="btn btn-secondary">
                                    Manage Content ↓
                                </a>

                            </div>

                        </div>

                        <div class="hero-watermark">ADMIN</div>

                    </div>


                    {{-- STATISTICS --}}

                    <div class="stats-grid">

                        <div class="stat-card">
                            <div class="stat-top">
                                <span class="stat-label">RESUME STATUS</span>
                                <div class="stat-icon" style="background:rgba(56,189,248,.1);color:var(--blue);">
                                    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                        <path d="M14 2v6h6M8 13h8M8 17h8"/>
                                    </svg>
                                </div>
                            </div>

                            <div class="stat-value" style="color:{{ $resume ? '#34d399' : '#94a3b8' }}">
                                {{ $resume ? 'Available' : 'Not Uploaded' }}
                            </div>

                            <p class="stat-footer">
                                {{ $resume ? 'Your professional resume is online.' : 'Upload your resume to get started.' }}
                            </p>
                        </div>


                        <div class="stat-card">
                            <div class="stat-top">
                                <span class="stat-label">TOTAL CERTIFICATES</span>
                                <div class="stat-icon" style="background:rgba(129,140,248,.1);color:var(--purple);">
                                    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path d="m12 3 2.5 5.5L20 11l-5.5 2.5L12 19l-2.5-5.5L4 11l5.5-2.5z"/>
                                        <path d="m19 15 1.2 2.3L22 18l-1.8.7L19 21l-1.2-2.3L16 18l1.8-.7z"/>
                                    </svg>
                                </div>
                            </div>

                            <div class="stat-value">
                                {{ $certificates->count() }}
                            </div>

                            <p class="stat-footer">Uploaded achievements and credentials.</p>
                        </div>


                        <div class="stat-card">
                            <div class="stat-top">
                                <span class="stat-label">PROFILE PICTURE</span>
                                <div class="stat-icon" style="background:rgba(52,211,153,.1);color:var(--green);">
                                    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <circle cx="12" cy="8" r="4"/>
                                        <path d="M4 21a8 8 0 0 1 16 0"/>
                                    </svg>
                                </div>
                            </div>

                            <div class="stat-value" style="color:{{ $siteSetting && $siteSetting->profile_image_path ? '#34d399' : '#94a3b8' }}">
                                {{ $siteSetting && $siteSetting->profile_image_path ? 'Active' : 'Default' }}
                            </div>

                            <p class="stat-footer">Current homepage profile image.</p>
                        </div>

                    </div>

                </section>


                {{-- MANAGEMENT HEADING --}}

                <div class="content-heading">
                    <span>CONTENT MANAGEMENT</span>
                    <h2>Manage Your Portfolio</h2>
                    <p>Customize, update and maintain your website content.</p>
                </div>


                {{-- RESUME MANAGEMENT --}}

                <section id="resume" class="panel section-anchor">

                    <div class="panel-header">

                        <div class="panel-icon" style="background:rgba(56,189,248,.1);color:var(--blue);">
                            <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                <path d="M14 2v6h6M8 13h8M8 17h8"/>
                            </svg>
                        </div>

                        <div>
                            <h3>Resume Management</h3>
                            <p>Upload, preview and manage your professional resume.</p>
                        </div>

                    </div>


                    <div class="panel-body two-column">

                        {{-- UPLOAD RESUME --}}

                        <div>

                            <h4 class="field-title">Upload New Resume</h4>

                            <form action="{{ route('admin.resume.store') }}"
                                  method="POST"
                                  enctype="multipart/form-data">

                                @csrf

                                <label for="resume-file" class="upload-zone">
                                    <svg fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                                        <path d="M12 16V4m-5 5 5-5 5 5"/>
                                        <path d="M4 16v4h16v-4"/>
                                    </svg>

                                    <strong>Choose Your Resume</strong>
                                    <small>Click here to browse your files</small>
                                    <small>PDF, PNG, JPG, WEBP, DOC, DOCX</small>

                                    <input type="file"
                                           id="resume-file"
                                           name="resume"
                                           accept=".pdf,.png,.jpg,.jpeg,.webp,.doc,.docx"
                                           required
                                           hidden>
                                </label>

                                <p id="resume-name" class="file-name">No file selected.</p>
                                <p class="hint">Maximum file size: 10 MB</p>

                                <button type="submit" class="admin-btn">
                                    Upload / Replace Resume →
                                </button>

                            </form>

                        </div>


                        {{-- CURRENT RESUME --}}

                        <div>

                            <h4 class="field-title">Current Resume</h4>

                            <div class="current-box">

                                @if($resume)

                                    <div class="file-info">
                                        <div class="file-symbol">
                                            <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                                <path d="M14 2v6h6"/>
                                            </svg>
                                        </div>

                                        <div style="min-width:0;">
                                            <h4>{{ $resume->original_name }}</h4>
                                            <p class="available">● RESUME AVAILABLE</p>
                                        </div>
                                    </div>

                                    <div class="action-grid">
                                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('s3')->url($resume->file_path) }}"
                                           target="_blank"
                                           class="action-link">
                                            Preview File ↗
                                        </a>

                                        <a href="{{ route('resume.download') }}"
                                           class="action-link action-download">
                                            Download ↓
                                        </a>
                                    </div>

                                    <form action="{{ route('admin.resume.destroy') }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete your resume?')"
                                          style="margin-top:10px;">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="delete-btn">
                                            Delete Current Resume
                                        </button>

                                    </form>

                                @else

                                    <div class="empty-state">
                                        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                            <path d="M14 2v6h6"/>
                                        </svg>
                                        <p>No resume uploaded yet.</p>
                                        <small>Your uploaded resume will appear here.</small>
                                    </div>

                                @endif

                            </div>

                        </div>

                    </div>

                </section>


                {{-- CERTIFICATES MANAGEMENT --}}

                <section id="certificates" class="panel section-anchor" style="margin-top:22px;">

                    <div class="panel-header">

                        <div class="panel-icon" style="background:rgba(129,140,248,.1);color:var(--purple);">
                            <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <rect x="3" y="3" width="18" height="18" rx="3"/>
                                <circle cx="9" cy="9" r="2"/>
                                <path d="m21 15-5-5L5 21"/>
                            </svg>
                        </div>

                        <div>
                            <h3>Certificates Management</h3>
                            <p>Showcase your professional achievements and credentials.</p>
                        </div>

                    </div>


                    <div class="panel-body">

                        {{-- UPLOAD CERTIFICATES --}}

                        <form action="{{ route('admin.certificates.store') }}"
                              method="POST"
                              enctype="multipart/form-data">

                            @csrf

                            <label for="certificates-files" class="upload-zone">
                                <svg fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                                    <rect x="3" y="3" width="18" height="18" rx="3"/>
                                    <path d="M12 8v8m-4-4h8"/>
                                </svg>

                                <strong>Select Certificate Images</strong>
                                <small>Choose multiple images at once</small>
                                <small>JPG, JPEG, PNG, WEBP</small>

                                <input type="file"
                                       id="certificates-files"
                                       name="certificates[]"
                                       accept=".jpg,.jpeg,.png,.webp"
                                       multiple
                                       required
                                       hidden>
                            </label>

                            <div style="display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-top:12px;">
                                <p id="certificate-count" class="file-name" style="margin:0;">
                                    No images selected.
                                </p>
                                <p class="hint" style="margin:0;">Maximum 5 MB per image</p>
                            </div>

                            <div id="certificate-preview" class="gallery-grid"></div>

                            <button type="submit" class="admin-btn purple-btn" style="width:auto;padding:13px 25px;">
                                + Upload Certificates
                            </button>

                        </form>


                        {{-- UPLOADED GALLERY --}}

                        <div class="gallery-toolbar">

                            <div>
                                <h4>Uploaded Certificates</h4>
                                <p>Manage your existing portfolio gallery.</p>
                            </div>

                            <span class="image-count">
                                {{ $certificates->count() }} TOTAL IMAGES
                            </span>

                        </div>


                        <input type="search"
                               id="certificate-search"
                               class="admin-input"
                               placeholder="⌕  Search certificates by filename...">

                        <div id="certificate-gallery" class="gallery-grid">

                            @forelse($certificates as $certificate)

                                <div class="certificate-card certificate-item">

                                    <div class="certificate-image"
                                         data-image="{{ \Illuminate\Support\Facades\Storage::disk('s3')->url($certificate->file_path) }}"
                                         data-name="{{ $certificate->original_name }}">

                                         <img src="{{ \Illuminate\Support\Facades\Storage::disk('s3')->url($certificate->file_path) }}"
                                             alt="{{ $certificate->original_name }}"
                                             loading="lazy">

                                    </div>

                                    <div class="certificate-details">

                                        <p class="certificate-filename"
                                           title="{{ $certificate->original_name }}">
                                            {{ $certificate->original_name }}
                                        </p>

                                        <small>Portfolio Certificate</small>

                                        <div class="certificate-actions">

                                            <button type="button"
                                                    class="action-link preview-certificate"
                                                    data-image="{{ \Illuminate\Support\Facades\Storage::disk('s3')->url($certificate->file_path) }}"
                                                    data-name="{{ $certificate->original_name }}">
                                                Preview
                                            </button>

                                            <form action="{{ route('admin.certificates.destroy', $certificate->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Delete this certificate?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="delete-btn">
                                                    Delete
                                                </button>

                                            </form>

                                        </div>

                                    </div>

                                </div>

                            @empty

                                <div class="empty-state" style="grid-column:1/-1;">
                                    <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <rect x="3" y="3" width="18" height="18" rx="3"/>
                                        <circle cx="9" cy="9" r="2"/>
                                        <path d="m21 15-5-5L5 21"/>
                                    </svg>
                                    <p>No certificates uploaded yet.</p>
                                    <small>Upload your achievements to populate this gallery.</small>
                                </div>

                            @endforelse

                        </div>

                        <p id="certificate-no-results"
                           class="hidden"
                           style="text-align:center;color:#64748b;font-size:11px;padding:30px;">
                            No matching certificates found.
                        </p>

                    </div>

                </section>


            {{-- MESSAGES MANAGEMENT --}}

            <section id="messages" class="panel section-anchor" style="margin-top:22px;">

                <div class="panel-header">

                    <div class="panel-icon" style="background:rgba(56,189,248,.1);color:var(--blue);">
                        <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                            <path d="m3 7 9 6 9-6"/>
                        </svg>
                    </div>

                    <div>
                        <h3>Messages Inbox</h3>
                        <p>View and manage messages sent by visitors through your Hire Me form.</p>
                    </div>

                </div>

                <div class="panel-body">

                    {{-- MESSAGE STATISTICS --}}

                    <div style="display:flex;gap:15px;flex-wrap:wrap;margin-bottom:25px;">

                        <div>
                            <strong style="font-size:24px;">
                                {{ $messages->count() }}
                            </strong>
                            <p class="hint">TOTAL MESSAGES</p>
                        </div>

                        <div>
                            <strong style="font-size:24px;color:#38bdf8;">
                                {{ $messages->where('is_read', false)->count() }}
                            </strong>
                            <p class="hint">UNREAD MESSAGES</p>
                        </div>

                        <div>
                            <strong style="font-size:24px;color:#34d399;">
                                {{ $messages->where('is_read', true)->count() }}
                            </strong>
                            <p class="hint">READ MESSAGES</p>
                        </div>

                    </div>

                    {{-- MESSAGE LIST --}}

                    <div style="display:flex;flex-direction:column;gap:15px;">

                        @forelse($messages as $message)

                            <div class="current-box" style="padding:20px;">

                                {{-- MESSAGE HEADER --}}

                                <div style="display:flex;justify-content:space-between;gap:15px;flex-wrap:wrap;">

                                    <div style="min-width:0;">

                                        <h4 style="margin:0 0 6px;">
                                            {{ $message->name }}
                                        </h4>

                                        <p style="margin:0 0 6px;">
                                            {{ $message->email }}
                                        </p>

                                        <strong>
                                            {{ $message->subject }}
                                        </strong>

                                        <p class="hint" style="margin-top:7px;">
                                            {{ $message->created_at?->format('M d, Y - h:i A') }}
                                        </p>

                                    </div>

                                    <div>
                                        @if($message->is_read)
                                            <span style="color:#34d399;font-size:11px;font-weight:700;">
                                                ● READ
                                            </span>
                                        @else
                                            <span style="color:#38bdf8;font-size:11px;font-weight:700;">
                                                ● NEW MESSAGE
                                            </span>
                                        @endif
                                    </div>

                                </div>

                                {{-- MESSAGE CONTENT --}}

                                <details style="margin-top:15px;">

                                    <summary style="cursor:pointer;font-size:12px;font-weight:700;color:var(--blue);">
                                        View Full Message
                                    </summary>

                                    <div style="margin-top:15px;padding:15px;border-radius:10px;background:rgba(148,163,184,.06);">

                                        <p style="white-space:pre-wrap;overflow-wrap:anywhere;margin:0;line-height:1.8;">
                                            {{ $message->message }}
                                        </p>

                                    </div>

                                </details>

                                {{-- MESSAGE ACTIONS --}}

                                <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:18px;">

                                    @if(!$message->is_read)

                                        <form action="{{ route('admin.messages.read', $message->id) }}"
                                            method="POST">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit" class="admin-btn">
                                                Mark as Read
                                            </button>

                                        </form>

                                    @endif

                                    <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: ' . $message->subject) }}"
                                    class="action-link">
                                        Reply via Email ↗
                                    </a>

                                    <form action="{{ route('admin.messages.destroy', $message->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this message?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="delete-btn">
                                            Delete Message
                                        </button>

                                    </form>

                                </div>

                            </div>

                        @empty

                            
                        <div class="empty-state">

                            <svg class="empty-state-icon" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor"
                                stroke-width="1.6" stroke-linecap="round"
                                stroke-linejoin="round">
                                <rect x="3" y="5" width="18" height="14" rx="2.5"/>
                                <path d="m3 7 9 6 9-6"/>
                            </svg>

                            <p>No messages yet.</p>

                            <small>Messages sent through your Hire Me form will appear here.</small>

                        </div>


                        @endforelse

                    </div>

                </div>

            </section>



                {{-- PROFILE PICTURE --}}

                <section id="profile" class="panel section-anchor" style="margin-top:22px;">

                    <div class="panel-header">

                        <div class="panel-icon" style="background:rgba(52,211,153,.1);color:var(--green);">
                            <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <circle cx="12" cy="8" r="4"/>
                                <path d="M4 21a8 8 0 0 1 16 0"/>
                            </svg>
                        </div>

                        <div>
                            <h3>Profile Picture Management</h3>
                            <p>Personalize the main profile image displayed on your homepage.</p>
                        </div>

                    </div>


                    <div class="panel-body two-column">

                        {{-- UPLOAD PROFILE --}}

                        <div>

                            <h4 class="field-title">Change Profile Picture</h4>

                            <form action="{{ route('admin.profile-picture.store') }}"
                                  method="POST"
                                  enctype="multipart/form-data">

                                @csrf

                                
                        
<label for="profile_image" class="upload-zone profile-upload-zone">

    <div class="profile-shot-stage" id="profile-shot-stage">

        <!-- Dashed shooting path -->
        <svg class="profile-shot-path" viewBox="0 0 420 260" preserveAspectRatio="none" aria-hidden="true">
            <path id="profile-aim-path" class="aim-path" d=""/>
            <circle id="profile-aim-dot" class="aim-dot" cx="0" cy="0" r="4"/>
        </svg>

        <!-- Basketball hoop -->
        <div class="profile-hoop">
            <div class="hoop-backboard"></div>
            <div class="hoop-rim"></div>
            <div class="hoop-net"></div>
        </div>

        <!-- Selected image flies into the hoop -->
        <img id="profile-shot-file"
             class="profile-shot-file"
             src=""
             alt="Selected profile picture">

        <div class="shot-message" id="shot-message">
            SELECT A FILE AND SHOOT!
        </div>

    </div>

    <svg class="profile-upload-icon"
         viewBox="0 0 24 24"
         fill="none"
         stroke="currentColor"
         stroke-width="1.7"
         stroke-linecap="round"
         stroke-linejoin="round">
        <path d="M12 16V4"/>
        <path d="m7 9 5-5 5 5"/>
        <path d="M4 16v4h16v-4"/>
    </svg>

    <strong>Choose Profile Image</strong>
    <small>Select your image and shoot it into the hoop!</small>
    <small>JPG, JPEG, PNG, WEBP · Max 5 MB</small>

    <input type="file"
           id="profile_image"
           name="profile_image"
           accept=".jpg,.jpeg,.png,.webp"
           required
           hidden>

</label>

                                <p id="profile-name" class="file-name">No file selected.</p>
                                <p class="hint">Maximum file size: 5 MB</p>

                                <button type="submit" class="admin-btn green-btn">
                                    Upload / Update Picture →
                                </button>

                            </form>

                        </div>


                        {{-- PREVIEW --}}

                        <div>

                            <h4 class="field-title">Homepage Image Preview</h4>

                            <div class="profile-preview-box">

                                <div class="profile-frame">

                                    <img id="profile-preview"
                                         src="{{ $siteSetting && $siteSetting->profile_image_path ? \Illuminate\Support\Facades\Storage::disk('s3')->url($siteSetting->profile_image_path) : '' }}"
                                         alt="Profile Picture"
                                         class="{{ $siteSetting && $siteSetting->profile_image_path ? '' : 'hidden' }}">

                                    <div id="profile-placeholder"
                                         class="profile-placeholder {{ $siteSetting && $siteSetting->profile_image_path ? 'hidden' : '' }}">

                                        <svg fill="none" stroke="currentColor" stroke-width="1.3" viewBox="0 0 24 24">
                                            <circle cx="12" cy="8" r="4"/>
                                            <path d="M4 21a8 8 0 0 1 16 0"/>
                                        </svg>

                                    </div>

                                </div>

                                <h4>King Vincent</h4>

                                <p id="profile-status">
                                    {{ $siteSetting && $siteSetting->profile_image_path ? 'Custom profile picture is active.' : 'Currently using default KV placeholder.' }}
                                </p>

                                @if($siteSetting && $siteSetting->profile_image_path)

                                    <form action="{{ route('admin.profile-picture.destroy') }}"
                                          method="POST"
                                          style="width:100%;margin-top:20px;"
                                          onsubmit="return confirm('Remove your current profile picture?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="delete-btn">
                                            Remove Profile Picture
                                        </button>

                                    </form>

                                @endif

                            </div>

                        </div>

                    </div>

                </section>


                {{-- FOOTER --}}

                <footer class="admin-footer">

                    <strong>KV STUDIO</strong>

                    <p>Portfolio Administration System</p>

                    <p>Designed for King Vincent's Portfolio.</p>

                </footer>

            </main>

        </div>

    </div>


    {{-- IMAGE PREVIEW MODAL --}}

    <div id="image-modal" class="image-modal">

        <div class="modal-content">

            <button type="button" class="modal-close" id="modal-close">×</button>

            <img id="modal-image" src="" alt="Certificate Preview">

            <p id="modal-caption"
               style="color:#94a3b8;font-size:11px;margin-top:12px;"></p>

        </div>

    </div>


    {{-- JAVASCRIPT --}}

    <script>

        document.addEventListener('DOMContentLoaded', function() {

            /* =====================================
               FILE NAME DISPLAY
            ===================================== */

            const resumeInput = document.getElementById('resume-file');
            const resumeName = document.getElementById('resume-name');

            resumeInput.addEventListener('change', function() {
                resumeName.textContent = this.files.length
                    ? '✓ Selected: ' + this.files[0].name
                    : 'No file selected.';
            });


            /* =====================================
               DRAG AND DROP
            ===================================== */

            document.querySelectorAll('.upload-zone').forEach(zone => {

                const input = zone.querySelector('input[type="file"]');

                ['dragenter', 'dragover'].forEach(eventName => {
                    zone.addEventListener(eventName, function(e) {
                        e.preventDefault();
                        zone.classList.add('dragging');
                    });
                });

                ['dragleave', 'drop'].forEach(eventName => {
                    zone.addEventListener(eventName, function(e) {
                        e.preventDefault();
                        zone.classList.remove('dragging');
                    });
                });

                zone.addEventListener('drop', function(e) {

                    const files = e.dataTransfer.files;

                    if (files.length) {
                        input.files = files;
                        input.dispatchEvent(new Event('change', { bubbles: true }));
                    }

                });

            });


            /* =====================================
               CERTIFICATE IMAGE PREVIEW
            ===================================== */

            const certificateInput = document.getElementById('certificates-files');
            const certificatePreview = document.getElementById('certificate-preview');
            const certificateCount = document.getElementById('certificate-count');

            certificateInput.addEventListener('change', function() {

                certificatePreview.innerHTML = '';

                const files = Array.from(this.files);

                certificateCount.textContent = files.length
                    ? files.length + ' image(s) selected.'
                    : 'No images selected.';

                files.forEach(file => {

                    if (!file.type.startsWith('image/')) return;

                    const reader = new FileReader();

                    reader.onload = function(e) {

                        const card = document.createElement('div');
                        card.className = 'certificate-card';

                        const imageBox = document.createElement('div');
                        imageBox.className = 'certificate-image';

                        const image = document.createElement('img');
                        image.src = e.target.result;
                        image.alt = file.name;

                        const details = document.createElement('div');
                        details.className = 'certificate-details';

                        const filename = document.createElement('p');
                        filename.className = 'certificate-filename';
                        filename.textContent = file.name;

                        const label = document.createElement('small');
                        label.textContent = 'Ready to upload';

                        imageBox.appendChild(image);
                        details.appendChild(filename);
                        details.appendChild(label);

                        card.appendChild(imageBox);
                        card.appendChild(details);

                        certificatePreview.appendChild(card);

                    };

                    reader.readAsDataURL(file);

                });

            });


            

const profileInput = document.getElementById('profile_image');
const profilePreview = document.getElementById('profile-preview');
const profilePlaceholder = document.getElementById('profile-placeholder');
const profileName = document.getElementById('profile-name');
const profileStatus = document.getElementById('profile-status');
const profileUploadZone = document.querySelector('.profile-upload-zone');
const profileShotStage = document.getElementById('profile-shot-stage');
const profileShotFile = document.getElementById('profile-shot-file');
const profileRim = document.querySelector('.hoop-rim');
const shotMessage = document.getElementById('shot-message');
const aimPath = document.getElementById('profile-aim-path');
const aimDot = document.getElementById('profile-aim-dot');
const profileForm = profileInput.closest('form');
const profileSubmitButton = profileForm.querySelector('button[type="submit"]');


let shotComplete = false;
let isDraggingFile = false;
let isUploadingFile = false;
let pointerId = null;

let pointerStartX = 0;
let pointerStartY = 0;

let fileStartX = 0;
let fileStartY = 0;

let anchorX = 0;
let anchorY = 0;

let shotAimValid = false;

const MAX_PULL = 130;
const POWER_MULTIPLIER = 7;
const GRAVITY = 900;

function getStageScale() {
    const rect = profileShotStage.getBoundingClientRect();

    return {
        x: profileShotStage.clientWidth / rect.width,
        y: profileShotStage.clientHeight / rect.height
    };
}

function getRimPosition() {
    const stageRect = profileShotStage.getBoundingClientRect();
    const rimRect = profileRim.getBoundingClientRect();
    const scale = getStageScale();

    return {
        left: (rimRect.left - stageRect.left) * scale.x,
        right: (rimRect.right - stageRect.left) * scale.x,
        top: (rimRect.top - stageRect.top) * scale.y,
        bottom: (rimRect.bottom - stageRect.top) * scale.y,
        centerX: (rimRect.left + rimRect.width / 2 - stageRect.left) * scale.x,
        centerY: (rimRect.top + rimRect.height / 2 - stageRect.top) * scale.y
    };
}

function calculateTrajectory(pullX, pullY) {
    const velocityX = pullX * POWER_MULTIPLIER;
    const velocityY = pullY * POWER_MULTIPLIER;

    const points = [];
    const dt = 0.015;
    const duration = 2;

    const hoop = getRimPosition();

    let willEnterHoop = false;
    let crossingPoint = null;

    const start = {
        x: anchorX,
        y: anchorY
    };

    let previous = null;

    for (let t = 0; t <= duration; t += dt) {
        const point = {
            x: start.x + velocityX * t,
            y: start.y + velocityY * t +
                0.5 * GRAVITY * t * t,
            t: t
        };

        points.push(point);

        // Check if the trajectory crosses the center of the rim.
        if (
            previous &&
            velocityX > 0 &&
            previous.x <= hoop.centerX &&
            point.x >= hoop.centerX
        ) {
            const ratio =
                (hoop.centerX - previous.x) /
                (point.x - previous.x);

            const crossingY =
                previous.y + (point.y - previous.y) * ratio;

            crossingPoint = {
                x: hoop.centerX,
                y: crossingY,
                t: previous.t + (point.t - previous.t) * ratio
            };

            // The image must pass through the rim opening.
            willEnterHoop =
                crossingY >= hoop.top - 5 &&
                crossingY <= hoop.bottom + 8;

            break;
        }

        previous = point;

        if (
            point.x > profileShotStage.clientWidth + 100 ||
            point.x < -100 ||
            point.y > profileShotStage.clientHeight + 150
        ) {
            break;
        }
    }

    return {
        points,
        willEnterHoop,
        crossingPoint
    };
}

function convertStagePointToSvg(x, y) {
    const stageRect = profileShotStage.getBoundingClientRect();

    const clientX =
        stageRect.left + x / getStageScale().x;

    const clientY =
        stageRect.top + y / getStageScale().y;

    const point = aimPath.ownerSVGElement.createSVGPoint();

    point.x = clientX;
    point.y = clientY;

    const matrix = aimPath.ownerSVGElement.getScreenCTM();

    if (!matrix) return { x: 0, y: 0 };

    const result = point.matrixTransform(matrix.inverse());

    return {
        x: result.x,
        y: result.y
    };
}

function updateAimGuide(pullX, pullY) {
    const trajectory = calculateTrajectory(pullX, pullY);

    if (trajectory.points.length < 2) return;

    const svgPoints = trajectory.points.map(point =>
        convertStagePointToSvg(point.x, point.y)
    );

    const pathData = svgPoints
        .map((point, index) =>
            `${index === 0 ? 'M' : 'L'} ${point.x} ${point.y}`
        )
        .join(' ');

    aimPath.setAttribute('d', pathData);

    aimPath.classList.add('visible');

    aimPath.classList.toggle(
        'good',
        trajectory.willEnterHoop
    );

    aimPath.classList.toggle(
        'bad',
        !trajectory.willEnterHoop
    );

    const lastPoint = svgPoints[svgPoints.length - 1];

    aimDot.setAttribute('cx', lastPoint.x);
    aimDot.setAttribute('cy', lastPoint.y);
    aimDot.classList.add('visible');

    shotAimValid = trajectory.willEnterHoop;

    shotMessage.textContent = trajectory.willEnterHoop
        ? 'PERFECT AIM — RELEASE TO SHOOT!'
        : 'ADJUST YOUR PULL TO AIM AT THE RING!';
}

function hideAimGuide() {
    aimPath.classList.remove('visible', 'good', 'bad');
    aimDot.classList.remove('visible');
    aimPath.setAttribute('d', '');
}


/* Do not submit the form until the file has been successfully shot. */
profileForm.addEventListener('submit', function(event) {
    if (!shotComplete || isUploadingFile) {
        event.preventDefault();
        if (!shotComplete) profileStatus.textContent = 'Shoot your file into the hoop first!';
        return;
    }
    isUploadingFile = true;
    if (profileSubmitButton) {
        profileSubmitButton.disabled = true;
        profileSubmitButton.textContent = 'Uploading Picture...';
    }
    profileStatus.textContent = 'Uploading your profile picture...';
});

profileInput.addEventListener('change', function() {
    const file = this.files[0];
    shotComplete = false;
    isUploadingFile = false;
    isDraggingFile = false;
    pointerId = null;
    profileShotFile.classList.remove('is-dragging', 'is-made', 'is-missed');
    profileUploadZone.classList.remove('is-shooting', 'is-aiming');
    hideAimGuide();
    if (profileSubmitButton) {
        profileSubmitButton.disabled = false;
        profileSubmitButton.textContent = 'Upload / Update Picture →';
    }
    if (!file) {
        profileName.textContent = 'No file selected.';
        profileStatus.textContent = '';
        profileUploadZone.classList.remove('has-file');
        return;
    }
    const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
    if (!allowedTypes.includes(file.type)) {
        profileName.textContent = 'Choose a JPG, PNG, or WEBP image.';
        profileInput.value = '';
        profileUploadZone.classList.remove('has-file');
        return;
    }
    if (file.size > 5 * 1024 * 1024) {
        profileName.textContent = 'Image must be 5 MB or smaller.';
        profileInput.value = '';
        profileUploadZone.classList.remove('has-file');
        return;
    }
    const reader = new FileReader();
    reader.onload = function(event) {
        const imageData = event.target.result;
        profilePreview.src = imageData;
        profilePreview.classList.remove('hidden');
        profilePlaceholder.classList.add('hidden');
        profileShotFile.src = imageData;
        profileShotFile.style.display = 'block';
        profileShotFile.style.visibility = 'visible';
        profileUploadZone.classList.add('has-file');
        resetFilePosition();
        profileName.textContent = file.name;
        profileStatus.textContent = 'Drag the image, aim toward the hoop, then release to shoot.';
        shotMessage.textContent = 'SELECTED FILE — DRAG TO AIM';
    };
    reader.readAsDataURL(file);
});

function resetFilePosition() {
    profileShotFile.style.left = '8%';
    profileShotFile.style.top = 'auto';
    profileShotFile.style.bottom = '12px';
    profileShotFile.style.transform = 'rotate(-8deg)';
}


profileShotFile.addEventListener('pointerdown', function(event) {
    if (!profileInput.files.length || shotComplete || isUploadingFile) return;

    event.preventDefault();
    event.stopPropagation();

    isDraggingFile = true;
    pointerId = event.pointerId;

    const stageRect = profileShotStage.getBoundingClientRect();
    const fileRect = profileShotFile.getBoundingClientRect();
    const scale = getStageScale();

    pointerStartX = event.clientX;
    pointerStartY = event.clientY;

    fileStartX = (fileRect.left - stageRect.left) * scale.x;
    fileStartY = (fileRect.top - stageRect.top) * scale.y;

    anchorX = fileStartX + profileShotFile.offsetWidth / 2;
    anchorY = fileStartY + profileShotFile.offsetHeight / 2;

    profileShotFile.style.left = fileStartX + 'px';
    profileShotFile.style.top = fileStartY + 'px';
    profileShotFile.style.bottom = 'auto';

    profileShotFile.classList.add('is-dragging');
    profileShotFile.classList.remove('is-missed');

    profileUploadZone.classList.add('is-aiming');

    profileShotFile.setPointerCapture(event.pointerId);
});

profileShotFile.addEventListener('pointermove', function(event) {
    if (!isDraggingFile || event.pointerId !== pointerId) return;

    event.preventDefault();

    const scale = getStageScale();

    // Calculate how far the user pulls from the original position.
    let pullX = (pointerStartX - event.clientX) * scale.x;
    let pullY = (pointerStartY - event.clientY) * scale.y;

    const distance = Math.hypot(pullX, pullY);

    // Limit maximum pulling distance.
    if (distance > MAX_PULL) {
        const ratio = MAX_PULL / distance;
        pullX *= ratio;
        pullY *= ratio;
    }

    // Move the thumbnail opposite the intended launch direction.
    profileShotFile.style.left =
        (anchorX - pullX - profileShotFile.offsetWidth / 2) + 'px';

    profileShotFile.style.top =
        (anchorY - pullY - profileShotFile.offsetHeight / 2) + 'px';

    profileShotFile.style.bottom = 'auto';

    // Draw the predicted flight path.
    updateAimGuide(pullX, pullY);
});

function releaseShot(event) {
    if (!isDraggingFile || event.pointerId !== pointerId) return;

    isDraggingFile = false;
    pointerId = null;

    profileShotFile.classList.remove('is-dragging');
    profileUploadZone.classList.remove('is-aiming');

    const scale = getStageScale();

    const fileRect = profileShotFile.getBoundingClientRect();

    const currentLeft =
        (fileRect.left - profileShotStage.getBoundingClientRect().left) * scale.x;

    const currentTop =
        (fileRect.top - profileShotStage.getBoundingClientRect().top) * scale.y;

    const currentCenterX =
        currentLeft + profileShotFile.offsetWidth / 2;

    const currentCenterY =
        currentTop + profileShotFile.offsetHeight / 2;

    // Pull vector is the opposite of the launch direction.
    const pullX = anchorX - currentCenterX;
    const pullY = anchorY - currentCenterY;

    const power = Math.hypot(pullX, pullY);

    hideAimGuide();

    if (power < 12) {
        returnFileToStart();
        shotMessage.textContent = 'PULL THE IMAGE TO SHOOT!';
        return;
    }

    const trajectory = calculateTrajectory(pullX, pullY);

    // Return the thumbnail to its original launch point.
    profileShotFile.style.left = fileStartX + 'px';
    profileShotFile.style.top = fileStartY + 'px';
    profileShotFile.style.bottom = 'auto';
    profileShotFile.style.transform = 'none';

    animateShot(trajectory);
}

profileShotFile.addEventListener('pointerup', releaseShot);

profileShotFile.addEventListener('pointercancel', function() {
    if (!isDraggingFile) return;

    isDraggingFile = false;
    pointerId = null;

    profileShotFile.classList.remove('is-dragging');
    profileUploadZone.classList.remove('is-aiming');

    hideAimGuide();
    returnFileToStart();
});

function animateShot(trajectory) {
    const points = trajectory.points;

    if (points.length < 2) {
        missShot();
        return;
    }

    shotMessage.textContent = 'SHOT IN PROGRESS!';

    const totalTime = points[points.length - 1].t;

    const keyframes = points.map(point => ({
        transform:
            `translate(${point.x - anchorX}px, ${point.y - anchorY}px)`,
        opacity: 1,
        offset: point.t / totalTime
    }));

    keyframes.push({
        transform:
            `translate(${points[points.length - 1].x - anchorX}px, ${points[points.length - 1].y - anchorY}px) scale(.45)`,
        opacity: 0,
        offset: 1
    });

    const animation = profileShotFile.animate(keyframes, {
        duration: totalTime * 1000,
        easing: 'linear',
        fill: 'forwards'
    });

    animation.onfinish = function() {
        if (trajectory.willEnterHoop) {
            makeShot();
        } else {
            missShot();
        }
    };
}

function makeShot() {
    if (shotComplete || isUploadingFile) return;

    shotComplete = true;

    profileUploadZone.classList.add('is-shooting');
    profileShotFile.classList.add('is-made');

    shotMessage.textContent = 'SHOT MADE! UPLOADING...';
    profileName.textContent = 'Nice shot! Uploading your image...';
    profileStatus.textContent = 'Your file successfully reached the hoop.';

    setTimeout(function() {
        profileForm.requestSubmit();
    }, 150);
}

function missShot() {
    hideAimGuide();

    profileShotFile.getAnimations().forEach(animation => {
        animation.cancel();
    });

    profileShotFile.classList.add('is-missed');

    shotMessage.textContent = 'MISSED! ADJUST YOUR AIM AND TRY AGAIN!';
    profileName.textContent = 'You missed the hoop. Try another pull.';
    profileStatus.textContent = 'Your image has not been uploaded.';

    returnFileToStart();
}

function returnFileToStart() {
    profileShotFile.getAnimations().forEach(animation => {
        animation.cancel();
    });

    profileShotFile.style.transition =
        'left .35s ease, top .35s ease, transform .35s ease';

    profileShotFile.style.left = '8%';
    profileShotFile.style.top = 'auto';
    profileShotFile.style.bottom = '12px';
    profileShotFile.style.transform = 'rotate(-8deg)';

    setTimeout(function() {
        profileShotFile.style.transition = '';
        profileShotFile.classList.remove('is-missed');
    }, 400);
}


/* Close the DOMContentLoaded callback so the dashboard JavaScript runs */
        });


    </script>

</x-app-layout>

































