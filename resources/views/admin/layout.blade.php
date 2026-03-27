<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') — BEST Safari Tanzania</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin-forms.css') }}">
    <style>
        :root {
            --primary:       #1a7a3c;
            --primary-dark:  #145f2e;
            --primary-light: #22a050;
            --primary-pale:  #eaf6ee;
            --accent:        #f59e0b;
            --sidebar-bg:    #0b1f12;
            --sidebar-hover: rgba(255,255,255,0.06);
            --sidebar-active:#1a7a3c;
            --topbar-bg:     #ffffff;
            --body-bg:       #f0f4f8;
            --card-bg:       #ffffff;
            --text-dark:     #1e293b;
            --text-muted:    #64748b;
            --border:        #e2e8f0;
            --shadow-sm:     0 1px 3px rgba(0,0,0,.06), 0 1px 2px rgba(0,0,0,.04);
            --shadow-md:     0 4px 16px rgba(0,0,0,.08);
            --shadow-lg:     0 12px 40px rgba(0,0,0,.12);
            --radius:        12px;
            --radius-sm:     8px;
            --radius-xs:     6px;
            --sidebar-width: 270px;
            --sidebar-collapsed: 72px;
            --topbar-height: 64px;
            --transition:    .25s cubic-bezier(.4,0,.2,1);
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--body-bg);
            color: var(--text-dark);
            margin: 0;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* ─── SIDEBAR ─────────────────────────────────────────── */
        #sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, #0b1f12 0%, #0f2d1a 40%, #112a16 100%);
            display: flex;
            flex-direction: column;
            z-index: 1040;
            transition: width var(--transition), transform var(--transition);
            overflow: hidden;
        }

        #sidebar::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 200px;
            background: radial-gradient(ellipse at 30% 0%, rgba(26,122,60,.15) 0%, transparent 70%);
            pointer-events: none;
        }

        .sidebar-scroll {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            scrollbar-width: thin;
            scrollbar-color: rgba(255,255,255,.08) transparent;
        }

        .sidebar-scroll::-webkit-scrollbar { width: 3px; }
        .sidebar-scroll::-webkit-scrollbar-thumb { background: rgba(255,255,255,.12); border-radius: 3px; }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 20px 20px 18px;
            border-bottom: 1px solid rgba(255,255,255,.06);
            text-decoration: none;
            position: relative;
            z-index: 1;
        }

        .sidebar-brand-icon {
            width: 42px; height: 42px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem; color: white;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(26,122,60,.3);
        }

        .sidebar-brand-text {
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
        }

        .sidebar-brand-text strong {
            display: block;
            color: white;
            font-size: .92rem;
            font-weight: 700;
            letter-spacing: .3px;
        }

        .sidebar-brand-text span {
            color: rgba(255,255,255,.4);
            font-size: .7rem;
            font-weight: 400;
        }

        .sidebar-section-label {
            padding: 22px 20px 8px;
            font-size: .62rem;
            font-weight: 700;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            color: rgba(255,255,255,.25);
            white-space: nowrap;
            overflow: hidden;
        }

        .sidebar-nav { padding: 6px 10px; flex: 1; }

        .sidebar-nav .nav-item { margin-bottom: 1px; }

        .sidebar-nav .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            border-radius: var(--radius-sm);
            color: rgba(255,255,255,.6);
            font-size: .84rem;
            font-weight: 500;
            text-decoration: none;
            transition: all var(--transition);
            position: relative;
            white-space: nowrap;
            overflow: hidden;
        }

        .sidebar-nav .nav-link:hover {
            background: var(--sidebar-hover);
            color: rgba(255,255,255,.9);
            transform: translateX(2px);
        }

        .sidebar-nav .nav-link.active {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            box-shadow: 0 4px 16px rgba(26,122,60,.35);
        }

        .sidebar-nav .nav-link.active::before {
            content: '';
            position: absolute;
            left: -10px;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 24px;
            background: white;
            border-radius: 0 4px 4px 0;
        }

        .sidebar-nav .nav-link i {
            font-size: 1.1rem;
            width: 22px;
            text-align: center;
            flex-shrink: 0;
            transition: transform var(--transition);
        }

        .sidebar-nav .nav-link:hover i {
            transform: scale(1.1);
        }

        .sidebar-nav .nav-link .nav-badge {
            margin-left: auto;
            background: var(--accent);
            color: #000;
            font-size: .62rem;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 20px;
            line-height: 1.4;
        }

        .sidebar-footer {
            padding: 14px 10px;
            border-top: 1px solid rgba(255,255,255,.06);
        }

        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-radius: var(--radius-sm);
            background: rgba(255,255,255,.04);
            transition: background var(--transition);
        }

        .sidebar-user:hover {
            background: rgba(255,255,255,.08);
        }

        .sidebar-user-avatar {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: .82rem; color: white; font-weight: 700;
            flex-shrink: 0;
        }

        .sidebar-user-info {
            overflow: hidden;
            white-space: nowrap;
        }

        .sidebar-user-info strong {
            display: block;
            color: white;
            font-size: .78rem;
            font-weight: 600;
        }

        .sidebar-user-info span {
            color: rgba(255,255,255,.35);
            font-size: .68rem;
        }

        /* Sidebar collapse button */
        .sidebar-collapse-btn {
            position: absolute;
            top: 22px;
            right: -14px;
            width: 28px; height: 28px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 50%;
            display: none;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 1050;
            font-size: .7rem;
            color: var(--text-muted);
            box-shadow: var(--shadow-sm);
            transition: all var(--transition);
        }

        .sidebar-collapse-btn:hover {
            background: var(--primary-pale);
            color: var(--primary);
            border-color: var(--primary);
        }

        @media (min-width: 992px) {
            .sidebar-collapse-btn { display: flex; }
        }

        /* ─── TOPBAR ──────────────────────────────────────────── */
        #topbar {
            position: fixed;
            top: 0;
            left: var(--sidebar-width);
            right: 0;
            height: var(--topbar-height);
            background: var(--topbar-bg);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            padding: 0 28px;
            gap: 16px;
            z-index: 1030;
            box-shadow: 0 1px 4px rgba(0,0,0,.04);
            transition: left var(--transition);
        }

        .topbar-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.3rem;
            color: var(--text-dark);
            cursor: pointer;
            padding: 6px 8px;
            border-radius: var(--radius-xs);
            transition: all var(--transition);
        }

        .topbar-toggle:hover { background: var(--body-bg); }

        .topbar-breadcrumb {
            flex: 1;
        }

        .topbar-breadcrumb .breadcrumb {
            margin: 0;
            font-size: .82rem;
            background: none;
            padding: 0;
        }

        .topbar-breadcrumb .breadcrumb-item a {
            color: var(--text-muted);
            text-decoration: none;
            transition: color var(--transition);
        }

        .topbar-breadcrumb .breadcrumb-item a:hover {
            color: var(--primary);
        }

        .topbar-breadcrumb .breadcrumb-item.active {
            color: var(--text-dark);
            font-weight: 600;
        }

        .topbar-breadcrumb .breadcrumb-item + .breadcrumb-item::before {
            color: var(--border);
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .topbar-btn {
            width: 38px; height: 38px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: white;
            display: flex; align-items: center; justify-content: center;
            color: var(--text-muted);
            font-size: 1rem;
            cursor: pointer;
            transition: all var(--transition);
            text-decoration: none;
            position: relative;
        }

        .topbar-btn:hover {
            background: var(--primary-pale);
            border-color: var(--primary);
            color: var(--primary);
            transform: translateY(-1px);
        }

        .topbar-btn .notification-dot {
            position: absolute;
            top: 6px; right: 6px;
            width: 8px; height: 8px;
            background: #ef4444;
            border-radius: 50%;
            border: 2px solid white;
        }

        .topbar-divider {
            width: 1px;
            height: 28px;
            background: var(--border);
            margin: 0 4px;
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 14px 6px 6px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: white;
            cursor: pointer;
            transition: all var(--transition);
            text-decoration: none;
        }

        .topbar-user:hover {
            background: var(--primary-pale);
            border-color: var(--primary);
            box-shadow: var(--shadow-sm);
        }

        .topbar-user-avatar {
            width: 32px; height: 32px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: .75rem; color: white; font-weight: 700;
        }

        .topbar-user-name {
            font-size: .82rem;
            font-weight: 600;
            color: var(--text-dark);
        }

        .topbar-user-role {
            font-size: .68rem;
            color: var(--text-muted);
            display: block;
            line-height: 1;
        }

        /* ─── MAIN CONTENT ────────────────────────────────────── */
        #main-content {
            margin-left: var(--sidebar-width);
            margin-top: var(--topbar-height);
            padding: 28px;
            min-height: calc(100vh - var(--topbar-height));
            transition: margin-left var(--transition);
        }

        /* ─── PAGE HEADER ─────────────────────────────────────── */
        .page-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 28px;
            flex-wrap: wrap;
            gap: 16px;
        }

        .page-header-left h1 {
            font-size: 1.55rem;
            font-weight: 800;
            color: var(--text-dark);
            margin: 0 0 4px;
            letter-spacing: -.3px;
        }

        .page-header-left p {
            font-size: .875rem;
            color: var(--text-muted);
            margin: 0;
        }

        /* ─── CARDS ───────────────────────────────────────────── */
        .card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
            transition: box-shadow var(--transition), transform var(--transition);
        }

        .card:hover { box-shadow: var(--shadow-md); }

        .card-header {
            background: transparent;
            border-bottom: 1px solid var(--border);
            padding: 16px 20px;
            font-weight: 600;
            font-size: .9rem;
            color: var(--text-dark);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .card-header.primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            border-bottom: none;
            border-radius: var(--radius) var(--radius) 0 0;
        }

        .card-header.primary i { color: rgba(255,255,255,.8); }

        .card-body { padding: 20px; }

        .card-footer {
            background: #fafbfc;
            border-top: 1px solid var(--border);
            padding: 12px 20px;
            border-radius: 0 0 var(--radius) var(--radius);
        }

        /* ─── STAT CARDS ──────────────────────────────────────── */
        .stat-card {
            border: 1px solid var(--border);
            border-radius: var(--radius);
            background: white;
            padding: 22px;
            display: flex;
            align-items: flex-start;
            gap: 16px;
            transition: all var(--transition);
            box-shadow: var(--shadow-sm);
            position: relative;
            overflow: hidden;
        }

        .stat-card::after {
            content: '';
            position: absolute;
            top: 0; right: 0;
            width: 100px; height: 100px;
            border-radius: 50%;
            opacity: .04;
            transform: translate(30%, -30%);
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-md);
        }

        .stat-icon {
            width: 52px; height: 52px;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.35rem;
            flex-shrink: 0;
            transition: transform var(--transition);
        }

        .stat-card:hover .stat-icon {
            transform: scale(1.08);
        }

        .stat-icon.green  { background: #dcfce7; color: #16a34a; }
        .stat-icon.blue   { background: #dbeafe; color: #2563eb; }
        .stat-icon.amber  { background: #fef3c7; color: #d97706; }
        .stat-icon.purple { background: #ede9fe; color: #7c3aed; }
        .stat-icon.rose   { background: #ffe4e6; color: #e11d48; }
        .stat-icon.cyan   { background: #cffafe; color: #0891b2; }

        .stat-card.green::after  { background: #16a34a; }
        .stat-card.blue::after   { background: #2563eb; }
        .stat-card.amber::after  { background: #d97706; }
        .stat-card.purple::after { background: #7c3aed; }

        .stat-info { flex: 1; }

        .stat-label {
            font-size: .72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .7px;
            color: var(--text-muted);
            margin-bottom: 6px;
        }

        .stat-value {
            font-size: 1.85rem;
            font-weight: 800;
            color: var(--text-dark);
            line-height: 1;
            margin-bottom: 8px;
        }

        .stat-sub {
            font-size: .78rem;
            color: var(--text-muted);
        }

        .stat-sub .text-success { color: #16a34a !important; }
        .stat-sub .text-danger  { color: #dc2626 !important; }

        /* ─── TABLES ──────────────────────────────────────────── */
        .table {
            margin: 0;
            font-size: .875rem;
        }

        .table thead th {
            background: #f8fafc;
            color: var(--text-muted);
            font-size: .7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .7px;
            padding: 12px 16px;
            border-bottom: 2px solid var(--border);
            white-space: nowrap;
        }

        .table tbody td {
            padding: 14px 16px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
            color: var(--text-dark);
        }

        .table tbody tr:last-child td { border-bottom: none; }

        .table tbody tr {
            transition: background var(--transition);
        }

        .table tbody tr:hover td { background: #f8fafc; }

        .table-img {
            width: 48px; height: 48px;
            border-radius: 10px;
            object-fit: cover;
            border: 2px solid var(--border);
            transition: transform var(--transition);
        }

        .table tbody tr:hover .table-img {
            transform: scale(1.08);
        }

        .table-img-placeholder {
            width: 48px; height: 48px;
            border-radius: 10px;
            background: var(--primary-pale);
            display: flex; align-items: center; justify-content: center;
            color: var(--primary);
            font-size: 1.1rem;
            border: 2px solid var(--border);
            flex-shrink: 0;
        }

        /* ─── BADGES ──────────────────────────────────────────── */
        .badge {
            font-size: .7rem;
            font-weight: 600;
            padding: 5px 10px;
            border-radius: 20px;
            letter-spacing: .2px;
        }

        .badge.bg-success  { background: #dcfce7 !important; color: #15803d !important; }
        .badge.bg-danger   { background: #fee2e2 !important; color: #dc2626 !important; }
        .badge.bg-warning  { background: #fef3c7 !important; color: #b45309 !important; }
        .badge.bg-secondary{ background: #f1f5f9 !important; color: #475569 !important; }
        .badge.bg-info     { background: #dbeafe !important; color: #1d4ed8 !important; }
        .badge.bg-primary  { background: #dcfce7 !important; color: #15803d !important; }

        /* ─── BUTTONS ─────────────────────────────────────────── */
        .btn {
            font-weight: 600;
            font-size: .84rem;
            border-radius: var(--radius-sm);
            transition: all var(--transition);
            letter-spacing: .1px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            border-color: var(--primary);
            color: white;
            box-shadow: 0 2px 8px rgba(26,122,60,.2);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);
            border-color: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 4px 16px rgba(26,122,60,.3);
        }

        .btn-outline-primary {
            border-color: var(--primary);
            color: var(--primary);
        }

        .btn-outline-primary:hover {
            background: var(--primary);
            border-color: var(--primary);
            transform: translateY(-1px);
        }

        .btn-warning {
            background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);
            border-color: #f59e0b;
            color: white;
        }

        .btn-warning:hover {
            background: linear-gradient(135deg, #d97706 0%, #f59e0b 100%);
            border-color: #d97706;
            color: white;
            transform: translateY(-1px);
        }

        .btn-danger {
            background: linear-gradient(135deg, #ef4444 0%, #f87171 100%);
            border-color: #ef4444;
            color: white;
        }

        .btn-danger:hover {
            background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%);
            border-color: #dc2626;
            transform: translateY(-1px);
        }

        .btn-sm { padding: 6px 14px; font-size: .78rem; }

        .btn-icon {
            width: 34px; height: 34px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: var(--radius-sm);
        }

        /* ─── FORMS ───────────────────────────────────────────── */
        .form-control, .form-select {
            border: 1.5px solid var(--border);
            border-radius: var(--radius-sm);
            padding: .6rem .9rem;
            font-size: .875rem;
            color: var(--text-dark);
            transition: all var(--transition);
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(26,122,60,.1);
        }

        .form-label {
            font-size: .82rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: .4rem;
        }

        .form-text {
            font-size: .75rem;
            color: var(--text-muted);
        }

        .form-check-input:checked {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        /* ─── ALERTS ──────────────────────────────────────────── */
        .alert {
            border: none;
            border-radius: var(--radius-sm);
            font-size: .875rem;
            padding: 14px 18px;
            animation: slideDown .3s ease;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .alert-success {
            background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
            color: #15803d;
            border-left: 4px solid #16a34a;
        }

        .alert-danger {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #dc2626;
            border-left: 4px solid #ef4444;
        }

        .alert-info {
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
            color: #1d4ed8;
            border-left: 4px solid #3b82f6;
        }

        .alert-warning {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            color: #b45309;
            border-left: 4px solid #f59e0b;
        }

        /* ─── PAGINATION ──────────────────────────────────────── */
        .pagination {
            gap: 4px;
            flex-wrap: wrap;
            justify-content: center;
        }
        .pagination .page-link {
            border-radius: 8px !important;
            margin: 0 2px;
            border: 1px solid var(--border);
            color: var(--text-dark);
            font-size: .82rem;
            font-weight: 500;
            min-width: 40px;
            text-align: center;
            transition: all var(--transition);
        }

        .pagination .page-link:hover {
            background: var(--primary-pale);
            border-color: var(--primary);
            color: var(--primary);
        }

        .pagination .page-item.active .page-link {
            background: var(--primary);
            border-color: var(--primary);
        }

        .pagination .page-item.disabled .page-link {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .pagination .page-link i {
            font-size: 0.75rem;
        }

        /* ─── SEARCH BAR ──────────────────────────────────────── */
        .search-bar {
            position: relative;
        }

        .search-bar i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: .9rem;
        }

        .search-bar input {
            padding-left: 38px;
        }

        /* ─── EMPTY STATE ─────────────────────────────────────── */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-state-icon {
            width: 80px; height: 80px;
            background: var(--primary-pale);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 2rem;
            color: var(--primary);
            margin: 0 auto 20px;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .empty-state h5 {
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 8px;
        }

        .empty-state p {
            font-size: .875rem;
            color: var(--text-muted);
            margin-bottom: 20px;
        }

        /* ─── RESPONSIVE ──────────────────────────────────────── */
        @media (max-width: 991.98px) {
            #sidebar {
                transform: translateX(-100%);
            }

            #sidebar.show {
                transform: translateX(0);
            }

            #topbar {
                left: 0;
            }

            #main-content {
                margin-left: 0;
            }

            .topbar-toggle {
                display: flex;
            }

            .sidebar-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,.5);
                z-index: 1039;
                backdrop-filter: blur(2px);
            }

            .sidebar-overlay.show {
                display: block;
                animation: fadeIn .2s ease;
            }

            .sidebar-collapse-btn { display: none !important; }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* ─── MISC ────────────────────────────────────────────── */
        .text-primary { color: var(--primary) !important; }
        .bg-primary   { background: var(--primary) !important; }

        .divider {
            height: 1px;
            background: var(--border);
            margin: 8px 0;
        }

        .fw-600 { font-weight: 600; }
        .fw-700 { font-weight: 700; }

        /* Image preview */
        .img-preview-wrap {
            position: relative;
            display: inline-block;
        }

        .img-preview-wrap img {
            border-radius: var(--radius-sm);
            border: 2px solid var(--border);
            max-width: 220px;
            max-height: 160px;
            object-fit: cover;
            transition: transform var(--transition);
        }

        .img-preview-wrap:hover img {
            transform: scale(1.02);
        }

        .img-preview-wrap .remove-img {
            position: absolute;
            top: -8px; right: -8px;
            width: 26px; height: 26px;
            background: #ef4444;
            color: white;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: .7rem;
            cursor: pointer;
            border: 2px solid white;
            transition: all var(--transition);
            box-shadow: 0 2px 8px rgba(239,68,68,.3);
        }

        .img-preview-wrap .remove-img:hover {
            background: #dc2626;
            transform: scale(1.1);
        }

        /* Upload area */
        .upload-area {
            border: 2px dashed var(--border);
            border-radius: var(--radius);
            padding: 28px;
            text-align: center;
            cursor: pointer;
            transition: all var(--transition);
            background: #fafbfc;
        }

        .upload-area:hover, .upload-area.dragover {
            border-color: var(--primary);
            background: var(--primary-pale);
        }

        .upload-area i {
            font-size: 2.2rem;
            color: var(--text-muted);
            transition: all var(--transition);
        }

        .upload-area:hover i {
            color: var(--primary);
            transform: translateY(-2px);
        }

        /* Action buttons group */
        .action-btns {
            display: flex;
            gap: 6px;
            align-items: center;
        }

        .action-btns .btn {
            padding: 5px 10px;
            font-size: .78rem;
        }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        /* Loading skeleton */
        .skeleton {
            background: linear-gradient(90deg, #f1f5f9 25%, #e2e8f0 50%, #f1f5f9 75%);
            background-size: 200% 100%;
            animation: shimmer 1.5s infinite;
            border-radius: var(--radius-sm);
        }

        @keyframes shimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        /* Tooltip custom */
        [data-tooltip] {
            position: relative;
        }

        [data-tooltip]:hover::after {
            content: attr(data-tooltip);
            position: absolute;
            bottom: calc(100% + 6px);
            left: 50%;
            transform: translateX(-50%);
            background: var(--text-dark);
            color: white;
            font-size: .7rem;
            font-weight: 500;
            padding: 4px 10px;
            border-radius: 6px;
            white-space: nowrap;
            z-index: 100;
        }

        /* Footer */
        .admin-footer {
            margin-top: 40px;
            padding: 20px 0;
            border-top: 1px solid var(--border);
            text-align: center;
            font-size: .75rem;
            color: var(--text-muted);
        }
    </style>
    @yield('styles')
</head>
<body>

<!-- Sidebar Overlay (mobile) -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- ─── SIDEBAR ─────────────────────────────────────────────── -->
<nav id="sidebar">
    <button class="sidebar-collapse-btn" id="sidebarCollapseBtn" title="Collapse sidebar">
        <i class="bi bi-chevron-left"></i>
    </button>

    <a class="sidebar-brand" href="{{ route('admin.dashboard') }}">
        <div class="sidebar-brand-icon">
            <i class="bi bi-tree-fill"></i>
        </div>
        <div class="sidebar-brand-text">
            <strong>BEST Safari</strong>
            <span>Admin Panel</span>
        </div>
    </a>

    <div class="sidebar-scroll">
        <div class="sidebar-nav">
            <div class="sidebar-section-label">Main</div>

            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link @if(Route::currentRouteName() == 'admin.dashboard') active @endif"
                       href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-grid-1x2-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
            </ul>

            <div class="sidebar-section-label" style="margin-top:8px;">Content</div>

            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link @if(str_starts_with(Route::currentRouteName(), 'admin.destinations')) active @endif"
                       href="{{ route('admin.destinations.index') }}">
                        <i class="bi bi-geo-alt-fill"></i>
                        <span>Destinations</span>
                        <span class="nav-badge">{{ \App\Models\Destination::count() }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link @if(str_starts_with(Route::currentRouteName(), 'admin.packages')) active @endif"
                       href="{{ route('admin.packages.index') }}">
                        <i class="bi bi-suitcase-fill"></i>
                        <span>Packages</span>
                        <span class="nav-badge">{{ \App\Models\Package::count() }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link @if(str_starts_with(Route::currentRouteName(), 'admin.hiking')) active @endif"
                       href="{{ route('admin.hiking.index') }}">
                        <i class="bi bi-signpost-2"></i>
                        <span>Hiking Tours</span>
                        <span class="nav-badge">{{ \App\Models\HikingTour::count() }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link @if(str_starts_with(Route::currentRouteName(), 'admin.enquiries')) active @endif"
                       href="{{ route('admin.enquiries.index') }}">
                        <i class="bi bi-chat-dots-fill"></i>
                        <span>Enquiries</span>
                        <span class="nav-badge">{{ \App\Models\Enquiry::where('status', 'pending')->count() }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link @if(str_starts_with(Route::currentRouteName(), 'admin.posts')) active @endif"
                       href="{{ route('admin.posts.index') }}">
                        <i class="bi bi-file-richtext-fill"></i>
                        <span>Blog Posts</span>
                        <span class="nav-badge">{{ \App\Models\Post::count() }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link @if(str_starts_with(Route::currentRouteName(), 'admin.categories')) active @endif"
                       href="{{ route('admin.categories.index') }}">
                        <i class="bi bi-tags-fill"></i>
                        <span>Categories</span>
                    </a>
                </li>
            </ul>

            <div class="sidebar-section-label" style="margin-top:8px;">Media & SEO</div>

            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link @if(str_starts_with(Route::currentRouteName(), 'admin.media')) active @endif"
                       href="{{ route('admin.media.index') }}">
                        <i class="bi bi-images"></i>
                        <span>Media Library</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link @if(str_starts_with(Route::currentRouteName(), 'admin.seo')) active @endif"
                       href="{{ route('admin.seo.index') }}">
                        <i class="bi bi-graph-up-arrow"></i>
                        <span>SEO Settings</span>
                    </a>
                </li>
            </ul>

            <div class="sidebar-section-label" style="margin-top:8px;">Website</div>

            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/') }}" target="_blank">
                        <i class="bi bi-box-arrow-up-right"></i>
                        <span>View Website</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="sidebar-user-avatar">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div class="sidebar-user-info">
                <strong>{{ Auth::user()->name }}</strong>
                <span>Administrator</span>
            </div>
        </div>
    </div>
</nav>

<!-- ─── TOPBAR ───────────────────────────────────────────────── -->
<header id="topbar">
    <button class="topbar-toggle" id="sidebarToggle">
        <i class="bi bi-list"></i>
    </button>

    <div class="topbar-breadcrumb">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}"><i class="bi bi-house-fill"></i> Dashboard</a>
                </li>
                @yield('breadcrumb')
            </ol>
        </nav>
    </div>

    <div class="topbar-actions">
        <a href="{{ url('/') }}" target="_blank" class="topbar-btn" title="View Website">
            <i class="bi bi-globe2"></i>
        </a>

        <div class="topbar-divider"></div>

        <div class="dropdown">
            <a class="topbar-user dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false"
               style="text-decoration:none;">
                <div class="topbar-user-avatar">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="d-none d-md-block">
                    <span class="topbar-user-name">{{ Auth::user()->name }}</span>
                    <span class="topbar-user-role">Administrator</span>
                </div>
                <i class="bi bi-chevron-down" style="font-size:.6rem; color:var(--text-muted); margin-left:4px;"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0" style="border-radius:12px; min-width:200px; margin-top:8px;">
                <li>
                    <span class="dropdown-item-text small text-muted px-3 py-2">
                        Signed in as<br><strong class="text-dark">{{ Auth::user()->email }}</strong>
                    </span>
                </li>
                <li><hr class="dropdown-divider my-1"></li>
                <li>
                    <a class="dropdown-item px-3 py-2" href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-grid-1x2 me-2 text-muted"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a class="dropdown-item px-3 py-2" href="{{ url('/') }}" target="_blank">
                        <i class="bi bi-globe2 me-2 text-muted"></i> View Website
                    </a>
                </li>
                <li><hr class="dropdown-divider my-1"></li>
                <li>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger fw-600 px-3 py-2">
                            <i class="bi bi-box-arrow-right me-2"></i> Sign Out
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>

<!-- ─── MAIN CONTENT ─────────────────────────────────────────── -->
<main id="main-content">
    @if($errors->any() && !request()->routeIs('admin.dashboard'))
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <div class="d-flex align-items-start gap-2">
                <i class="bi bi-exclamation-circle-fill mt-1"></i>
                <div>
                    <strong>Please fix the following errors:</strong>
                    <ul class="mb-0 mt-1 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-check-circle-fill"></i>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')

    <div class="admin-footer">
        <span>&copy; {{ date('Y') }} BEST Safari Tanzania. Admin Panel v2.0</span>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // ─── Sidebar toggle (mobile) ───────────────────────────────
    const sidebar  = document.getElementById('sidebar');
    const overlay  = document.getElementById('sidebarOverlay');
    const toggle   = document.getElementById('sidebarToggle');

    function openSidebar() {
        sidebar.classList.add('show');
        overlay.classList.add('show');
    }

    function closeSidebar() {
        sidebar.classList.remove('show');
        overlay.classList.remove('show');
    }

    if (toggle)  toggle.addEventListener('click', openSidebar);
    if (overlay) overlay.addEventListener('click', closeSidebar);

    // ─── Sidebar collapse (desktop) ───────────────────────────
    const collapseBtn = document.getElementById('sidebarCollapseBtn');
    if (collapseBtn) {
        collapseBtn.addEventListener('click', () => {
            document.body.classList.toggle('sidebar-collapsed');
            const icon = collapseBtn.querySelector('i');
            if (document.body.classList.contains('sidebar-collapsed')) {
                icon.className = 'bi bi-chevron-right';
                localStorage.setItem('sidebarCollapsed', '1');
            } else {
                icon.className = 'bi bi-chevron-left';
                localStorage.setItem('sidebarCollapsed', '0');
            }
        });

        // Restore state
        if (localStorage.getItem('sidebarCollapsed') === '1') {
            document.body.classList.add('sidebar-collapsed');
            collapseBtn.querySelector('i').className = 'bi bi-chevron-right';
        }
    }

    // ─── Auto-dismiss alerts ───────────────────────────────────
    document.querySelectorAll('.alert-dismissible').forEach(el => {
        setTimeout(() => {
            const a = bootstrap.Alert.getOrCreateInstance(el);
            if (a) a.close();
        }, 5000);
    });

    // ─── Image preview on file input ──────────────────────────
    function initImagePreviews() {
        document.querySelectorAll('input[type="file"][data-preview]').forEach(input => {
            input.addEventListener('change', function () {
                const targetId = this.getAttribute('data-preview');
                const target   = document.getElementById(targetId);
                if (!target) return;
                const file = this.files[0];
                if (file && file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = e => {
                        target.src = e.target.result;
                        target.closest('.img-preview-wrap')?.classList.remove('d-none');
                        target.classList.remove('d-none');
                    };
                    reader.readAsDataURL(file);
                }
            });
        });
    }

    // ─── Table search ──────────────────────────────────────────
    function initTableSearch() {
        document.querySelectorAll('[data-table-search]').forEach(input => {
            const selector = input.getAttribute('data-table-search');
            input.addEventListener('input', () => {
                const q = input.value.toLowerCase();
                document.querySelectorAll(selector + ' tbody tr').forEach(tr => {
                    tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
                });
            });
        });
    }

    // ─── Bulk select ───────────────────────────────────────────
    function initBulkSelect() {
        document.querySelectorAll('.select-all-checkbox').forEach(master => {
            master.addEventListener('change', () => {
                const table = master.closest('table');
                if (!table) return;
                table.querySelectorAll('.row-checkbox').forEach(cb => cb.checked = master.checked);
                toggleBulkBar(table);
            });
        });

        document.addEventListener('change', e => {
            if (e.target?.classList.contains('row-checkbox')) {
                toggleBulkBar(e.target.closest('table'));
            }
        });
    }

    function toggleBulkBar(table) {
        if (!table) return;
        const any = Array.from(table.querySelectorAll('.row-checkbox')).some(cb => cb.checked);
        const bar = table.closest('.card')?.querySelector('.bulk-actions-bar');
        if (bar) bar.style.display = any ? 'flex' : 'none';
    }

    // ─── Confirm delete ────────────────────────────────────────
    function confirmDelete(form, name) {
        Swal.fire({
            title: 'Are you sure?',
            text: 'Delete "' + name + '"? This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
        return false;
    }

    document.addEventListener('DOMContentLoaded', () => {
        initImagePreviews();
        initTableSearch();
        initBulkSelect();
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
@yield('scripts')
<script>
// Character count validation for excerpt field
document.addEventListener('DOMContentLoaded', function() {
    var excerptField = document.getElementById('excerpt');
    if (excerptField) {
        var countDisplay = document.getElementById('excerptCount');
        var errorDisplay = document.getElementById('excerptError');
        var maxLength = 500;
        
        function updateCount() {
            var currentLength = excerptField.value.length;
            if (countDisplay) {
                countDisplay.textContent = currentLength;
            }
            
            if (currentLength > maxLength) {
                excerptField.style.borderColor = '#dc3545';
                excerptField.style.borderWidth = '2px';
                excerptField.style.borderStyle = 'solid';
                if (errorDisplay) {
                    errorDisplay.style.display = 'block';
                }
            } else {
                excerptField.style.borderColor = '';
                excerptField.style.borderWidth = '';
                excerptField.style.borderStyle = '';
                if (errorDisplay) {
                    errorDisplay.style.display = 'none';
                }
            }
        }
        
        excerptField.addEventListener('input', updateCount);
        updateCount(); // Run on load
    }
});
</script>
</body>
</html>
