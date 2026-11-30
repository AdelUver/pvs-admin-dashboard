<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Admin.Private Value Society</title>
    <meta name="description"
        content="Private Value Society – exklusive Community für Finanzbildung, starke Kontakte und reale Events.">

    <link rel="stylesheet" href="<?= CSS_URL ?>/root.css">
    <script src="<?= JS_URL ?>/app.js" defer></script>
    <link rel="icon" href="<?= IMAGES_URL ?>/logo/pvs_logo.png" type="image/png">

    <script src="<?= ICONS_URL ?>/fontawesome.js"></script>
    <script src="<?= JS_URL ?>/jquery-4.0.0.min.js"></script>
</head>
<style>
    @scope {

        .dashboard-ui,
        .dashboard-ui * {
            box-sizing: border-box;
        }

        .dashboard-ui {
            min-height: 100vh;
            margin: 0;
            color: var(--pvs-text-dark);
            font-family: var(--pvs-font-main);
            background: #f4f6fb;
        }

        .dashboard-ui .main-content {
            min-height: 100vh;
            margin-left: 260px;
            transition: margin-left .25s ease;
        }

        .dashboard-ui .main-content.expanded {
            margin-left: 80px;
        }

        .dashboard-ui .content {
            width: min(100%, 1600px);
            margin: 0 auto;
            padding: clamp(1rem, 2.5vw, 2rem);
        }

        .dashboard-ui .sidebar-backdrop {
            display: none;
        }

        .dashboard-ui .container,
        .dashboard-ui .container-fluid {
            width: 100%;
            margin: 0 auto;
            padding-right: 1rem;
            padding-left: 1rem;
        }

        .dashboard-ui .row {
            display: flex;
            flex-wrap: wrap;
            margin-right: -.75rem;
            margin-left: -.75rem;
        }

        .dashboard-ui .row>[class^="col-"],
        .dashboard-ui .row>[class*=" col-"] {
            box-sizing: border-box;
            flex: 0 0 100%;
            min-width: 0;
            max-width: 100%;
            padding-right: .75rem;
            padding-left: .75rem;
        }

        .dashboard-ui .col-12 {
            width: 100%;
        }

        .dashboard-ui .d-flex {
            display: flex;
        }

        .dashboard-ui .justify-content-between {
            justify-content: space-between;
        }

        .dashboard-ui .justify-content-center {
            justify-content: center;
        }

        .dashboard-ui .justify-content-end {
            justify-content: flex-end;
        }

        .dashboard-ui .align-items-center {
            align-items: center;
        }

        .dashboard-ui .text-center {
            text-align: center;
        }

        .dashboard-ui .fw-bold {
            font-weight: 700;
        }

        .dashboard-ui .text-muted {
            color: #6b7280;
        }

        .dashboard-ui .text-primary,
        .dashboard-ui .bg-primary {
            color: var(--pvs-gold-dark);
        }

        .dashboard-ui .text-success {
            color: #15803d;
        }

        .dashboard-ui .text-info {
            color: #0369a1;
        }

        .dashboard-ui .text-warning {
            color: #a16207;
        }

        .dashboard-ui .text-danger {
            color: #b91c1c;
        }

        .dashboard-ui .text-secondary,
        .dashboard-ui .bg-secondary {
            color: #4b5563;
        }

        .dashboard-ui .border-primary {
            border-color: var(--pvs-gold);
        }

        .dashboard-ui .border-success {
            border-color: #16a34a;
        }

        .dashboard-ui .border-info {
            border-color: #0284c7;
        }

        .dashboard-ui .border-warning {
            border-color: #eab308;
        }

        .dashboard-ui .border-danger {
            border-color: #dc2626;
        }

        .dashboard-ui .border-secondary {
            border-color: #6b7280;
        }

        .dashboard-ui .mb-0 {
            margin-bottom: 0;
        }

        .dashboard-ui .mb-1 {
            margin-bottom: .25rem;
        }

        .dashboard-ui .mb-2 {
            margin-bottom: .5rem;
        }

        .dashboard-ui .mb-3 {
            margin-bottom: 1rem;
        }

        .dashboard-ui .mb-4 {
            margin-bottom: 1.5rem;
        }

        .dashboard-ui .mt-2 {
            margin-top: .5rem;
        }

        .dashboard-ui .mt-3 {
            margin-top: 1rem;
        }

        .dashboard-ui .mt-4 {
            margin-top: 1.5rem;
        }

        .dashboard-ui .mt-5 {
            margin-top: 3rem;
        }

        .dashboard-ui .me-2 {
            margin-right: .5rem;
        }

        .dashboard-ui .p-0 {
            padding: 0;
        }

        .dashboard-ui .px-3 {
            padding-right: 1rem;
            padding-left: 1rem;
        }

        .dashboard-ui .py-5 {
            padding-top: 3rem;
            padding-bottom: 3rem;
        }

        .dashboard-ui .pb-3 {
            padding-bottom: 1rem;
        }

        .dashboard-ui .pb-5 {
            padding-bottom: 3rem;
        }

        .dashboard-ui .pt-5 {
            padding-top: 3rem;
        }

        .dashboard-ui .mx-auto {
            margin-right: auto;
            margin-left: auto;
        }

        .dashboard-ui .w-100 {
            width: 100%;
        }

        .dashboard-ui .g-3 {
            row-gap: 1rem;
        }

        .dashboard-ui .g-4 {
            row-gap: 1.5rem;
        }

        .dashboard-ui .rounded-pill {
            border-radius: 999px;
        }

        .dashboard-ui .shadow-sm {
            box-shadow: 0 .125rem .35rem rgba(0, 0, 0, .12);
        }

        .dashboard-ui .d-none {
            display: none;
        }

        .dashboard-ui .card {
            overflow: hidden;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            background: #fff;
        }

        .dashboard-ui .card-header {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid #e5e7eb;
            background: #f9fafb;
        }

        .dashboard-ui .card-body {
            padding: 1.25rem;
        }

        .dashboard-ui .btn {
            display: inline-flex;
            min-height: 38px;
            align-items: center;
            justify-content: center;
            gap: .45rem;
            padding: .5rem .85rem;
            border: 1px solid transparent;
            border-radius: 7px;
            background: #e5e7eb;
            color: #111827;
            font: inherit;
            line-height: 1.2;
            text-decoration: none;
            cursor: pointer;
            transition: background-color .15s ease, border-color .15s ease, color .15s ease;
        }

        .dashboard-ui .btn:hover {
            filter: brightness(.95);
        }

        .dashboard-ui .btn-primary {
            background: var(--pvs-gold);
            color: var(--pvs-text-dark);
        }

        .dashboard-ui .btn-success {
            background: #15803d;
            color: #fff;
        }

        .dashboard-ui .btn-warning {
            background: #eab308;
            color: #111827;
        }

        .dashboard-ui .btn-secondary {
            background: #4b5563;
            color: #fff;
        }

        .dashboard-ui .btn-outline-primary,
        .dashboard-ui .btn-outline-success,
        .dashboard-ui .btn-outline-danger,
        .dashboard-ui .btn-outline-warning,
        .dashboard-ui .btn-outline-info {
            background: transparent;
        }

        .dashboard-ui .btn-outline-primary {
            border-color: var(--pvs-gold);
            color: var(--pvs-gold-dark);
        }

        .dashboard-ui .btn-outline-success {
            border-color: #15803d;
            color: #15803d;
        }

        .dashboard-ui .btn-outline-danger {
            border-color: #dc2626;
            color: #b91c1c;
        }

        .dashboard-ui .btn-outline-warning {
            border-color: #ca8a04;
            color: #a16207;
        }

        .dashboard-ui .btn-outline-info {
            border-color: #0284c7;
            color: #0369a1;
        }

        .dashboard-ui .btn-sm {
            min-height: 32px;
            padding: .35rem .55rem;
            font-size: .875rem;
        }

        .dashboard-ui .form-control,
        .dashboard-ui .form-select {
            display: block;
            width: 100%;
            min-height: 40px;
            padding: .5rem .7rem;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #fff;
            color: #111827;
            font: inherit;
        }

        .dashboard-ui .form-control:focus,
        .dashboard-ui .form-select:focus {
            border-color: var(--pvs-gold);
            outline: 3px solid var(--pvs-gold-soft);
        }

        .dashboard-ui .form-label {
            display: inline-block;
            margin-bottom: .35rem;
            font-weight: 600;
        }

        .dashboard-ui .table-responsive {
            overflow-x: auto;
            overscroll-behavior-x: contain;
            -webkit-overflow-scrolling: touch;
        }

        .dashboard-ui .table {
            width: 100%;
            border-collapse: collapse;
            color: inherit;
        }

        .dashboard-ui .table th,
        .dashboard-ui .table td {
            padding: .7rem;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
            vertical-align: middle;
        }

        .dashboard-ui .table th {
            font-weight: 600;
            white-space: nowrap;
        }

        .dashboard-ui .table-hover tbody tr:hover {
            background: #f8fafc;
        }

        .dashboard-ui .table-striped tbody tr:nth-child(even),
        .dashboard-ui .table-light {
            background: #f8fafc;
        }

        .dashboard-ui .table-bordered th,
        .dashboard-ui .table-bordered td {
            border: 1px solid #e5e7eb;
        }

        .dashboard-ui .table-sm th,
        .dashboard-ui .table-sm td {
            padding: .45rem;
        }

        .dashboard-ui .badge {
            display: inline-block;
            padding: .25rem .55rem;
            border-radius: 999px;
            background: #e5e7eb;
            color: #374151;
            font-size: .85rem;
        }

        .dashboard-ui .badge.bg-primary {
            background: var(--pvs-gold-soft);
            color: var(--pvs-gold-dark);
        }

        .dashboard-ui .badge.bg-success {
            background: #dcfce7;
            color: #166534;
        }

        .dashboard-ui .badge.bg-secondary {
            background: #e5e7eb;
            color: #374151;
        }

        .dashboard-ui .badge.bg-danger {
            background: #fee2e2;
            color: #b91c1c;
        }

        .dashboard-ui .filter-box {
            margin-bottom: 1.25rem;
            padding: 1.25rem;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 5px 15px rgba(0, 0, 0, .08);
        }

        .dashboard-ui .section-heading {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .dashboard-ui .page-title {
            margin: 0;
            font-size: clamp(1.65rem, 3vw, 2rem);
            line-height: 1.2;
        }

        .dashboard-ui .action-btn {
            width: 40px;
            height: 40px;
            padding: 0;
        }

        .dashboard-ui .table-responsive:focus-visible {
            outline: 3px solid var(--pvs-gold);
            outline-offset: 3px;
        }

        .dashboard-ui dialog.app-modal {
            width: min(94vw, 760px);
            max-width: none;
            max-height: 90vh;
            margin: auto;
            padding: 0;
            overflow: visible;
            border: 0;
            border-radius: 12px;
            background: transparent;
            color: var(--pvs-text-dark);
        }

        .dashboard-ui dialog.app-modal.modal-xl {
            width: min(94vw, 1100px);
        }

        .dashboard-ui dialog.app-modal::backdrop {
            background: rgba(15, 23, 42, .62);
        }

        .dashboard-ui .modal-content {
            display: flex;
            max-height: 90vh;
            flex-direction: column;
            overflow: hidden;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 24px 70px rgba(0, 0, 0, .28);
        }

        .dashboard-ui .modal-content>form {
            display: flex;
            min-height: 0;
            flex-direction: column;
            overflow: hidden;
        }

        .dashboard-ui .modal-header,
        .dashboard-ui .modal-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1rem 1.25rem;
            border-bottom: 1px solid #e5e7eb;
        }

        .dashboard-ui .modal-footer {
            justify-content: flex-end;
            border-top: 1px solid #e5e7eb;
            border-bottom: 0;
        }

        .dashboard-ui .modal-body {
            min-height: 0;
            flex: 1;
            overflow: auto;
            padding: 1.25rem;
        }

        .dashboard-ui .modal-title {
            margin: 0;
            font-size: 1.25rem;
            line-height: 1.3;
        }

        .dashboard-ui .btn-close {
            min-width: 36px;
            min-height: 36px;
            padding: 0;
            border: 0;
            border-radius: 50%;
            background: transparent;
            color: #4b5563;
            font-size: 1.5rem;
            cursor: pointer;
        }

        .dashboard-ui .btn-close::before {
            content: "\00d7";
        }

        @media (min-width: 576px) {
            .dashboard-ui .container {
                max-width: 540px;
            }
        }

        @media (min-width: 768px) {
            .dashboard-ui .container {
                max-width: 720px;
            }

            .dashboard-ui .col-md-3 {
                width: 25%;
                max-width: 25%;
                flex-basis: 25%;
            }

            .dashboard-ui .col-md-4 {
                width: 33.333333%;
                max-width: 33.333333%;
                flex-basis: 33.333333%;
            }

            .dashboard-ui .col-md-6 {
                width: 50%;
                max-width: 50%;
                flex-basis: 50%;
            }

            .dashboard-ui .col-md-8 {
                width: 66.666667%;
                max-width: 66.666667%;
                flex-basis: 66.666667%;
            }
        }

        @media (min-width: 992px) {
            .dashboard-ui .container {
                max-width: 960px;
            }

            .dashboard-ui .col-lg-1 {
                width: 8.333333%;
                max-width: 8.333333%;
                flex-basis: 8.333333%;
            }

            .dashboard-ui .col-lg-2 {
                width: 16.666667%;
                max-width: 16.666667%;
                flex-basis: 16.666667%;
            }

            .dashboard-ui .col-lg-3 {
                width: 25%;
                max-width: 25%;
                flex-basis: 25%;
            }

            .dashboard-ui .col-lg-4 {
                width: 33.333333%;
                max-width: 33.333333%;
                flex-basis: 33.333333%;
            }

            .dashboard-ui .col-lg-8 {
                width: 66.666667%;
                max-width: 66.666667%;
                flex-basis: 66.666667%;
            }
        }

        @media (min-width: 1200px) {
            .dashboard-ui .container {
                max-width: 1140px;
            }

            .dashboard-ui .col-xl-3 {
                width: 25%;
                max-width: 25%;
                flex-basis: 25%;
            }

            .dashboard-ui .col-xl-4 {
                width: 33.333333%;
                max-width: 33.333333%;
                flex-basis: 33.333333%;
            }
        }

        @media (max-width: 991px) {
            .dashboard-ui .content {
                padding: 1.25rem;
            }
        }

        @media (max-width: 767px) {

            .dashboard-ui .row>[class^="col-"],
            .dashboard-ui .row>[class*=" col-"] {
                width: 100%;
            }

            .dashboard-ui .main-content,
            .dashboard-ui .main-content.expanded {
                margin-left: 0;
            }

            .dashboard-ui .content {
                padding: 1rem;
            }

            .dashboard-ui .sidebar-backdrop:not([hidden]) {
                position: fixed;
                z-index: 19;
                inset: 0;
                display: block;
                width: 100%;
                height: 100%;
                border: 0;
                background: rgba(0, 0, 0, .55);
            }

            .dashboard-ui.sidebar-open {
                overflow: hidden;
            }

            .dashboard-ui .table {
                min-width: 680px;
            }

            .dashboard-ui dialog .table {
                min-width: 0;
                table-layout: fixed;
                overflow-wrap: anywhere;
            }

            .dashboard-ui dialog .table-responsive .table {
                min-width: 680px;
                table-layout: auto;
            }

            .dashboard-ui .filter-box .row {
                gap: .75rem;
            }

            .dashboard-ui .section-heading {
                align-items: flex-start;
            }

            .dashboard-ui .section-heading>.btn {
                width: 100%;
            }

            .dashboard-ui dialog.app-modal,
            .dashboard-ui dialog.app-modal.modal-xl {
                width: calc(100vw - 1rem);
                max-height: 94vh;
            }
        }
    }
</style>