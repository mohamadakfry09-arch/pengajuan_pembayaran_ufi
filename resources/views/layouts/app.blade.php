<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Pengajuan Pembayaran') - PT Universal Furniture Industries</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-icon.png') }}">
    
    <!-- Google Fonts: Plus Jakarta Sans (SaaS Standard) & Roboto Mono (Formal Currency Numbers) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Roboto+Mono:wght@500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome Pro / Free Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            /* Palette Enterprise White & Maroon (PT Universal Furniture Industries) */
            --sidebar-bg: #ffffff;
            --sidebar-card-bg: #fff5f6;
            --sidebar-border: #f1e2e4;
            --sidebar-text: #475569;
            --sidebar-text-active: #881337;
            
            --primary: #881337;
            --primary-hover: #700c2a;
            --primary-gradient: linear-gradient(135deg, #881337 0%, #700c2a 100%);
            --primary-light: #fff1f2;
            --primary-ring: rgba(136, 19, 55, 0.18);
            
            --brand-maroon: #881337;
            --brand-maroon-dark: #700c2a;
            --brand-maroon-deep: #4c0519;
            --brand-maroon-gradient: linear-gradient(135deg, #881337 0%, #700c2a 100%);
            
            --bg-body: #fbf9f9;
            --card-bg: #ffffff;
            --border-color: #e8dadd;
            --border-hover: #d4bec2;
            
            --text-dark: #1e293b;
            --text-body: #334155;
            --text-muted: #64748b;
            --text-light: #94a3b8;
            
            --success: #10b981;
            --success-light: #ecfdf5;
            --warning: #f59e0b;
            --warning-light: #fffbeb;
            --danger: #ef4444;
            --danger-light: #fef2f2;
            --info: #881337;
            --info-light: #fff1f2;
            --purple: #881337;
            --purple-light: #fff1f2;
            
            --radius-xs: 4px;
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --radius-xl: 20px;
            
            --shadow-xs: 0 1px 2px rgba(0, 0, 0, 0.04);
            --shadow-sm: 0 1px 3px rgba(136, 19, 55, 0.05), 0 1px 2px rgba(0, 0, 0, 0.03);
            --shadow-md: 0 4px 12px -2px rgba(136, 19, 55, 0.08), 0 2px 6px -1px rgba(0, 0, 0, 0.03);
            --shadow-lg: 0 12px 28px -4px rgba(136, 19, 55, 0.12), 0 4px 12px -2px rgba(0, 0, 0, 0.04);
            --shadow-primary: 0 4px 14px 0 rgba(136, 19, 55, 0.35);
            
            --transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        body {
            background-color: var(--bg-body);
            background-image: radial-gradient(#e2e8f0 1.2px, transparent 1.2px);
            background-size: 24px 24px;
            color: var(--text-body);
            min-height: 100vh;
            display: flex;
            font-size: 14px;
            line-height: 1.5;
        }

        /* Formal Corporate Financial Typography for Currency Numbers */
        .currency-formal, .nominal-badge, .nominal-cell, .stat-card-value, .table-nominal, .data-nominal-formal {
            font-family: 'Roboto Mono', 'Consolas', monospace !important;
            font-variant-numeric: tabular-nums;
            letter-spacing: -0.2px;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 7px;
            height: 7px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* App Wrapper */
        .app-container {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }

        /* ================= SIDEBAR STYLING ================= */
        /* ================= SIDEBAR STYLING (WHITE & MAROON) ================= */
        .sidebar {
            width: 270px;
            background: #ffffff;
            color: var(--text-dark);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            position: sticky;
            top: 0;
            height: 100vh;
            z-index: 50;
            border-right: 1px solid var(--sidebar-border);
            box-shadow: 2px 0 16px rgba(136, 19, 55, 0.04);
            transition: var(--transition);
        }

        .sidebar-brand-wrapper {
            padding: 24px 18px 22px 18px;
            border-bottom: 1px solid var(--sidebar-border);
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            width: 100%;
        }

        .sidebar-brand-logo {
            max-height: 58px;
            width: auto;
            max-width: 220px;
            object-fit: contain;
            transition: var(--transition);
            margin: 0 auto;
            display: block;
        }

        .sidebar-brand-logo:hover {
            transform: scale(1.03);
        }

        /* User Mini Profile in Sidebar */
        .sidebar-user {
            margin: 16px 14px 8px 14px;
            padding: 12px 14px;
            background: #fdf2f4;
            border: 1px solid #fecdd3;
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 2px 6px rgba(136, 19, 55, 0.04);
        }

        .user-avatar-wrap {
            position: relative;
            flex-shrink: 0;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--primary-gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 15px;
            color: #ffffff;
            box-shadow: 0 2px 8px rgba(136, 19, 55, 0.35);
            border: 2px solid #ffffff;
        }

        .user-status-online {
            position: absolute;
            bottom: -1px;
            right: -1px;
            width: 11px;
            height: 11px;
            background: #10b981;
            border: 2px solid #ffffff;
            border-radius: 50%;
            box-shadow: 0 0 6px #10b981;
        }

        .user-meta {
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .user-display-name {
            font-size: 13.5px;
            font-weight: 700;
            color: #1e293b;
            line-height: 1.25;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .user-role-badge-row {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 3px;
        }

        .user-role-text {
            font-size: 11px;
            font-weight: 700;
            color: #881337;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .user-dept-text {
            font-size: 11px;
            color: #64748b;
            font-weight: 600;
        }

        /* Navigation Menu */
        .sidebar-nav {
            flex: 1;
            padding: 12px 14px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .nav-section-label {
            font-size: 10.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #9e717b;
            padding: 14px 12px 6px 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-section-label::after {
            content: "";
            flex: 1;
            height: 1px;
            background: #f1e2e4;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            color: #475569;
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 600;
            border-radius: var(--radius-sm);
            transition: var(--transition);
            position: relative;
        }

        .nav-link i {
            font-size: 15px;
            width: 22px;
            text-align: center;
            color: #881337;
            transition: var(--transition);
        }

        .nav-link:hover {
            color: #881337;
            background: #fff1f2;
            transform: translateX(3px);
        }

        .nav-link:hover i {
            color: #700c2a;
        }

        .nav-link.active {
            background: var(--primary-gradient);
            color: #ffffff;
            font-weight: 700;
            box-shadow: 0 4px 14px rgba(136, 19, 55, 0.35);
        }

        .nav-link.active i {
            color: #ffffff;
        }

        .nav-link-badge {
            margin-left: auto;
            padding: 2px 7px;
            border-radius: 999px;
            font-size: 10.5px;
            font-weight: 700;
            background: #fff1f2;
            color: #881337;
            border: 1px solid #fecdd3;
        }

        .nav-link.active .nav-link-badge {
            background: rgba(255, 255, 255, 0.25);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        /* Sidebar Footer */
        .sidebar-footer {
            padding: 16px 14px;
            border-top: 1px solid var(--sidebar-border);
            display: flex;
            flex-direction: column;
            gap: 10px;
            background: #ffffff;
        }

        .sidebar-server-chip {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 12px;
            background: #fdf2f4;
            border: 1px solid #fecdd3;
            border-radius: var(--radius-sm);
            font-size: 11px;
            color: #881337;
            font-weight: 600;
        }

        .sidebar-server-chip .chip-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #10b981;
            box-shadow: 0 0 6px #10b981;
        }

        .btn-logout-sidebar {
            width: 100%;
            background: #ffffff;
            border: 1.5px solid #fecdd3;
            color: #881337;
            padding: 10px 14px;
            border-radius: var(--radius-sm);
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: var(--transition);
        }

        .btn-logout-sidebar:hover {
            background: #881337;
            border-color: #881337;
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(136, 19, 55, 0.25);
        }

        /* ================= MAIN WORKSPACE AREA ================= */
        .main-workspace {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
            overflow-x: hidden;
        }

        /* ================= PREMIUM FROSTED TOPBAR ================= */
        .topbar {
            height: 68px;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.85);
            padding: 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            position: sticky;
            top: 0;
            z-index: 40;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
            flex-shrink: 1;
        }

        .topbar-breadcrumbs {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            flex-shrink: 0;
        }

        .breadcrumb-org {
            display: flex;
            align-items: center;
            gap: 7px;
            text-decoration: none;
            flex-shrink: 0;
        }

        .breadcrumb-org-logo {
            height: 30px;
            width: auto;
            object-fit: contain;
            display: block;
            flex-shrink: 0;
        }

        .breadcrumb-org-text {
            display: flex;
            flex-direction: column;
            justify-content: center;
            font-size: 9px;
            font-weight: 800;
            line-height: 1.15;
            color: #1e293b;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }

        .breadcrumb-sep {
            color: #cbd5e1;
            font-size: 11px;
            flex-shrink: 0;
        }

        .breadcrumb-active {
            font-weight: 700;
            font-size: 12.5px;
            color: var(--text-dark);
            background: #f1f5f9;
            padding: 4px 10px;
            border-radius: 6px;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .topbar-search-wrapper {
            position: relative;
            width: 220px;
            flex-shrink: 1;
        }

        .topbar-search-box {
            display: flex;
            align-items: center;
            background: #f1f5f9;
            border: 1.5px solid #e2e8f0;
            border-radius: var(--radius-sm);
            padding: 0 10px;
            height: 38px;
            width: 100%;
            transition: var(--transition);
        }

        .topbar-search-box:focus-within {
            background: #ffffff;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--primary-ring);
        }

        .topbar-search-box i {
            color: #94a3b8;
            font-size: 13px;
            margin-right: 8px;
            flex-shrink: 0;
            transition: var(--transition);
        }

        .topbar-search-box:focus-within i,
        .topbar-search-box button:hover i {
            color: var(--primary);
        }

        .topbar-search-input {
            border: none;
            background: transparent;
            outline: none;
            font-size: 12.5px;
            color: var(--text-dark);
            width: 100%;
            min-width: 0;
        }

        .topbar-search-input::placeholder {
            color: #94a3b8;
            font-size: 12px;
        }

        .search-clear-btn {
            background: transparent;
            border: none;
            color: #94a3b8;
            cursor: pointer;
            padding: 0 4px;
            font-size: 13px;
            display: none;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .search-clear-btn:hover {
            color: var(--danger);
        }

        /* Live Search Popup Dropdown */
        .search-dropdown-popup {
            position: absolute;
            top: calc(100% + 8px);
            left: 0;
            width: 380px;
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            box-shadow: 0 16px 36px -4px rgba(15, 23, 42, 0.16), 0 6px 16px -2px rgba(15, 23, 42, 0.08);
            z-index: 1000;
            display: none;
            overflow: hidden;
            animation: searchFadeIn 0.16s ease-out;
        }

        @keyframes searchFadeIn {
            from { opacity: 0; transform: translateY(-6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .search-dropdown-header {
            padding: 10px 14px;
            background: #f8fafc;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 11px;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .search-dropdown-list {
            max-height: 320px;
            overflow-y: auto;
        }

        .search-dropdown-item {
            padding: 10px 14px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            text-decoration: none;
            color: var(--text-dark);
            transition: var(--transition);
        }

        .search-dropdown-item:last-child {
            border-bottom: none;
        }

        .search-dropdown-item:hover {
            background: #eff6ff;
        }

        .search-item-info {
            display: flex;
            flex-direction: column;
            gap: 2px;
            overflow: hidden;
        }

        .search-item-title {
            font-size: 13px;
            font-weight: 700;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .search-item-sub {
            font-size: 11.5px;
            color: var(--text-muted);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .search-item-right {
            text-align: right;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 4px;
            flex-shrink: 0;
        }

        .search-item-nominal {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--text-dark);
        }

        .search-dropdown-footer {
            padding: 10px 14px;
            background: #f8fafc;
            border-top: 1px solid var(--border-color);
            text-align: center;
        }

        .search-dropdown-footer a {
            font-size: 12px;
            font-weight: 700;
            color: var(--primary);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .search-dropdown-footer a:hover {
            text-decoration: underline;
        }

        .search-empty-state {
            padding: 24px 16px;
            text-align: center;
            color: var(--text-muted);
            font-size: 12.5px;
        }

        .search-spinner {
            display: inline-block;
            width: 16px;
            height: 16px;
            border: 2px solid #cbd5e1;
            border-top-color: var(--primary);
            border-radius: 50%;
            animation: spinSearch 0.6s linear infinite;
        }

        @keyframes spinSearch {
            to { transform: rotate(360deg); }
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .topbar-datetime {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 6px;
            background: #ffffff;
            border: 1.5px solid var(--border-color);
            padding: 6px 10px;
            border-radius: var(--radius-sm);
            white-space: nowrap;
        }

        .topbar-datetime i {
            color: var(--primary);
            font-size: 13px;
        }

        .topbar-btn-quick {
            padding: 7px 13px;
            background: var(--primary-gradient);
            color: #ffffff;
            border: none;
            border-radius: var(--radius-sm);
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            box-shadow: var(--shadow-primary);
            transition: var(--transition);
            white-space: nowrap;
        }

        .topbar-btn-quick:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 14px rgba(136, 19, 55, 0.35);
        }

        .btn-topbar-icon {
            width: 38px;
            height: 38px;
            border-radius: var(--radius-sm);
            background: #ffffff;
            border: 1px solid var(--border-color);
            color: #64748b;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
            position: relative;
            text-decoration: none;
        }

        .btn-topbar-icon:hover {
            background: #f8fafc;
            color: var(--text-dark);
            border-color: #cbd5e1;
        }

        .badge-dot-notif {
            position: absolute;
            top: 7px;
            right: 7px;
            width: 8px;
            height: 8px;
            background: #ef4444;
            border-radius: 50%;
            border: 2px solid #ffffff;
        }

        .topbar-profile-chip {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 4px 12px 4px 4px;
            background: #ffffff;
            border: 1.5px solid var(--border-color);
            border-radius: 999px;
            text-decoration: none;
            transition: var(--transition);
        }

        .topbar-profile-chip:hover {
            border-color: #cbd5e1;
            box-shadow: var(--shadow-sm);
        }

        .topbar-profile-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--primary-gradient);
            color: #ffffff;
            font-weight: 800;
            font-size: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .topbar-profile-info {
            display: flex;
            flex-direction: column;
            line-height: 1.15;
        }

        .topbar-profile-name {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--text-dark);
        }

        .topbar-profile-role {
            font-size: 10.5px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: capitalize;
        }

        /* ================= PAGE CONTENT BODY ================= */
        .content-body {
            padding: 28px 32px 64px 32px;
            flex: 1;
        }

        /* Alert Boxes */
        .alert-box {
            padding: 14px 18px;
            border-radius: var(--radius-md);
            font-size: 13.5px;
            font-weight: 500;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: var(--shadow-xs);
            animation: slideDown 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .alert-box.success {
            background: var(--success-light);
            border: 1px solid #a7f3d0;
            color: #065f46;
        }

        .alert-box.error {
            background: var(--danger-light);
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        /* Standard Cards & Surfaces */
        .card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            padding: 24px;
            margin-bottom: 24px;
            transition: var(--transition);
        }

        .card:hover {
            box-shadow: var(--shadow-md);
        }

        /* Standard Buttons */
        .btn-primary {
            background: var(--primary-gradient);
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: var(--radius-sm);
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: var(--transition);
            box-shadow: var(--shadow-primary);
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(29, 104, 216, 0.45);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .btn-outline {
            background: #ffffff;
            color: var(--text-body);
            border: 1.5px solid var(--border-color);
            padding: 9px 18px;
            border-radius: var(--radius-sm);
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: var(--transition);
        }

        .btn-outline:hover {
            background: #f8fafc;
            border-color: var(--border-hover);
            color: var(--text-dark);
        }

        .btn-success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #ffffff;
            border: none;
            padding: 9px 18px;
            border-radius: var(--radius-sm);
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            box-shadow: 0 4px 14px rgba(16, 185, 129, 0.3);
            transition: var(--transition);
        }

        .btn-success:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(16, 185, 129, 0.4);
        }

        .btn-danger {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: #ffffff;
            border: none;
            padding: 9px 18px;
            border-radius: var(--radius-sm);
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            box-shadow: 0 4px 14px rgba(239, 68, 68, 0.3);
            transition: var(--transition);
        }

        .btn-danger:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(239, 68, 68, 0.4);
        }

        /* Status Pills (Glowing dot style - Real SaaS standard) */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.2px;
        }

        .status-badge::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
            box-shadow: 0 0 6px currentColor;
        }

        .status-menunggu {
            background: var(--warning-light);
            color: #b45309;
            border: 1px solid #fde68a;
        }

        .status-diproses {
            background: var(--info-light);
            color: #0369a1;
            border: 1px solid #bae6fd;
        }

        .status-selesai {
            background: var(--success-light);
            color: #047857;
            border: 1px solid #a7f3d0;
        }

        .status-ditolak {
            background: var(--danger-light);
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        /* ========================================================
           Enterprise Web Pagination (Clean & Modern SaaS Standard)
        ======================================================== */
        .pagination-bar {
            padding: 14px 22px;
            background: #ffffff;
            border-top: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            font-size: 13px;
            color: var(--text-muted);
            border-bottom-left-radius: inherit;
            border-bottom-right-radius: inherit;
        }

        .pagination-info {
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 13px;
            color: #64748b;
            font-weight: 500;
        }

        .pagination-info-badge {
            width: 26px;
            height: 26px;
            border-radius: 6px;
            background: #fff1f2;
            color: var(--primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            flex-shrink: 0;
            border: 1px solid #fecdd3;
        }

        .pagination-info strong {
            color: #0f172a;
            font-weight: 700;
        }

        .pagination-controls {
            display: flex;
            align-items: center;
        }

        .custom-pagination {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .page-numbers-group {
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .page-link-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-width: 36px;
            height: 36px;
            padding: 0 12px;
            font-size: 13px;
            font-weight: 600;
            color: #475569;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.15s ease-in-out;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
            user-select: none;
        }

        .page-link-btn:hover:not(.disabled):not(.dots):not(.active) {
            background: #fff1f2;
            color: #881337;
            border-color: #fecdd3;
            box-shadow: 0 2px 6px rgba(136, 19, 55, 0.12);
            transform: translateY(-1px);
        }

        .page-link-btn.active {
            background: linear-gradient(135deg, #881337 0%, #700c2a 100%) !important;
            color: #ffffff !important;
            border-color: #881337 !important;
            font-weight: 700;
            box-shadow: 0 2px 8px rgba(136, 19, 55, 0.28);
            cursor: default;
            pointer-events: none;
        }

        .page-link-btn.disabled {
            color: #94a3b8;
            background: #f8fafc;
            border-color: #e2e8f0;
            cursor: not-allowed;
            opacity: 0.55;
            box-shadow: none;
            pointer-events: none;
        }

        .page-link-btn.dots {
            background: transparent;
            border: none;
            color: #94a3b8;
            cursor: default;
            min-width: 26px;
            padding: 0 4px;
            box-shadow: none;
            font-weight: 700;
        }

        .page-link-btn i {
            font-size: 11px;
            line-height: 1;
        }

        /* Safety override for standard unstyled SVG pagination icons */
        nav[role="navigation"] svg {
            width: 14px !important;
            height: 14px !important;
            max-width: 14px !important;
            max-height: 14px !important;
            display: inline-block !important;
            vertical-align: middle;
        }

        @media (max-width: 640px) {
            .pagination-bar {
                flex-direction: column;
                align-items: center;
                text-align: center;
                gap: 12px;
            }
            .page-link-btn .btn-text {
                display: none;
            }
            .page-link-btn {
                padding: 0 10px;
                min-width: 32px;
                height: 32px;
            }
        }

        /* Responsive Breakpoints */
        .mobile-menu-btn,
        .mobile-sidebar-close,
        .mobile-sidebar-backdrop,
        .mobile-bottom-nav,
        .mobile-search-bar,
        .mobile-topbar-logout-form {
            display: none;
        }

        .main-workspace {
            min-width: 0;
        }

        @media (max-width: 1250px) {
            .topbar-datetime {
                display: none;
            }
        }

        @media (max-width: 900px) {
            .mobile-topbar-logout-form,
            body.is-mobile .mobile-topbar-logout-form {
                display: inline-flex;
                margin: 0;
                flex-shrink: 0;
            }
            .mobile-topbar-logout-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 5px;
                height: 36px;
                padding: 0 10px;
                border-radius: 10px;
                border: 1.5px solid #fecaca;
                background: #fef2f2;
                color: #dc2626;
                font-size: 12px;
                font-weight: 700;
                cursor: pointer;
                white-space: nowrap;
            }
            .mobile-topbar-logout-btn:active {
                background: #fee2e2;
            }
            .mobile-menu-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 38px;
                height: 38px;
                border-radius: 10px;
                border: 1.5px solid #e2e8f0;
                background: #ffffff;
                color: var(--text-dark);
                font-size: 16px;
                cursor: pointer;
                flex-shrink: 0;
                transition: var(--transition);
            }
            .mobile-menu-btn:hover {
                border-color: var(--primary);
                color: var(--primary);
                background: #fff5f6;
            }
            .mobile-sidebar-close {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 32px;
                height: 32px;
                border-radius: 8px;
                border: 1px solid #f1e2e4;
                background: #fff5f6;
                color: var(--primary);
                font-size: 14px;
                cursor: pointer;
                position: absolute;
                right: 12px;
                top: 16px;
            }
            .mobile-sidebar-backdrop {
                position: fixed;
                inset: 0;
                background: rgba(15, 23, 42, 0.45);
                backdrop-filter: blur(2px);
                z-index: 990;
            }
            .mobile-sidebar-backdrop.active {
                display: block;
            }
            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                bottom: 0;
                width: 275px;
                max-width: 84vw;
                z-index: 1000;
                transform: translateX(-100%);
                transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1);
                box-shadow: 0 20px 45px rgba(15, 23, 42, 0.22);
            }
            .sidebar.mobile-open {
                transform: translateX(0);
            }
            .sidebar-brand-wrapper {
                position: relative;
                padding-right: 48px;
            }
            .content-body {
                padding: 18px 16px;
            }
            .topbar {
                padding: 0 16px;
                gap: 10px;
            }
        }

        @media (max-width: 768px) {
            .topbar-search-wrapper {
                display: none;
            }
            .mobile-search-bar {
                display: block;
                margin-bottom: 14px;
            }
            .mobile-search-form {
                display: flex;
                align-items: center;
                gap: 8px;
                background: #ffffff;
                border: 1.5px solid #e2e8f0;
                border-radius: 12px;
                padding: 4px 8px 4px 12px;
                box-shadow: var(--shadow-xs);
            }
            .mobile-search-form i {
                color: #94a3b8;
                font-size: 13px;
            }
            .mobile-search-form input {
                flex: 1;
                min-width: 0;
                border: none;
                outline: none;
                background: transparent;
                font-size: 13px;
                color: var(--text-dark);
                height: 34px;
            }
            .mobile-search-form button {
                background: var(--primary);
                color: #ffffff;
                border: none;
                border-radius: 8px;
                padding: 7px 12px;
                font-size: 12px;
                font-weight: 700;
                cursor: pointer;
                flex-shrink: 0;
            }
            .status-tabs-nav {
                display: flex;
                flex-wrap: nowrap !important;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
                gap: 8px;
                padding-bottom: 6px;
                scrollbar-width: none;
            }
            .status-tabs-nav::-webkit-scrollbar {
                display: none;
            }
            .status-tab-item {
                flex-shrink: 0;
                white-space: nowrap;
            }
            .page-header-block {
                flex-direction: column;
                align-items: flex-start !important;
                gap: 12px;
            }
            .main-workspace {
                width: 100%;
                overflow-x: hidden;
            }
            .content-body {
                padding: 16px 12px 88px 12px;
            }
            .table-wrapper,
            .table-responsive {
                width: 100%;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
            .mobile-bottom-nav {
                display: grid;
                grid-template-columns: repeat(5, 1fr);
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                height: 64px;
                background: rgba(255, 255, 255, 0.96);
                backdrop-filter: blur(12px);
                border-top: 1px solid #e2e8f0;
                box-shadow: 0 -4px 20px rgba(15, 23, 42, 0.06);
                z-index: 900;
                padding: 4px 4px env(safe-area-inset-bottom, 4px);
            }
            .mobile-bottom-item {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 3px;
                text-decoration: none;
                color: #64748b;
                font-size: 10px;
                font-weight: 600;
                border-radius: 10px;
                transition: var(--transition);
                padding: 4px 2px;
                background: transparent;
                border: none;
                width: 100%;
                cursor: pointer;
                font-family: inherit;
            }
            .mobile-bottom-item.logout-item {
                color: #dc2626;
            }
            .mobile-bottom-item.logout-item:active {
                background: #fef2f2;
            }
            .mobile-bottom-item i {
                font-size: 16px;
            }
            .mobile-bottom-item.active {
                color: var(--primary);
                background: #fff1f2;
                font-weight: 700;
            }
        }

        @media (max-width: 640px) {
            .topbar {
                height: 60px;
                padding: 0 12px;
            }
            .breadcrumb-org-text,
            .breadcrumb-sep {
                display: none;
            }
            .breadcrumb-org-logo {
                height: 26px;
            }
            .breadcrumb-active {
                font-size: 12px;
                padding: 4px 8px;
                max-width: 145px;
                overflow: hidden;
                text-overflow: ellipsis;
            }
            .topbar-btn-quick span,
            .topbar-profile-info,
            .topbar-profile-chip i {
                display: none;
            }
            .topbar-btn-quick {
                padding: 0 10px;
                height: 36px;
            }
            .topbar-profile-chip {
                padding: 3px;
                border-radius: 999px;
            }
            .mobile-topbar-logout-btn span {
                display: none;
            }
            .mobile-topbar-logout-btn {
                width: 36px;
                padding: 0;
            }
            .card-header {
                flex-direction: column;
                align-items: stretch;
                gap: 10px;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="app-container">
        <div class="mobile-sidebar-backdrop" id="mobileSidebarBackdrop"></div>
        <!-- ================= SIDEBAR NAVIGATION ================= -->
        <aside class="sidebar" id="appSidebar">
            <!-- Brand Logo Header -->
            <div class="sidebar-brand-wrapper">
                <a href="{{ route('dashboard') }}" class="sidebar-brand" title="PT Universal Furniture Industries">
                    <img src="{{ asset('images/logo.png') }}" alt="PT Universal Furniture Industries" class="sidebar-brand-logo">
                </a>
                <button type="button" class="mobile-sidebar-close" id="mobileSidebarClose" aria-label="Tutup Menu">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- User Mini Profile -->
            <div class="sidebar-user">
                <div class="user-avatar-wrap">
                    <div class="user-avatar">
                        {{ strtoupper(substr(Auth::user()->nama ?? 'U', 0, 1)) }}
                    </div>
                    <span class="user-status-online" title="Online"></span>
                </div>
                <div class="user-meta">
                    <span class="user-display-name" title="{{ Auth::user()->nama }}">{{ Auth::user()->nama }}</span>
                    <div class="user-role-badge-row">
                        <span class="user-role-text">{{ strtoupper(Auth::user()->role) }}</span>
                        @if(Auth::user()->isAdmin())
                            <span class="user-dept-text">• Finance</span>
                        @else
                            <span class="user-dept-text">• Procurement</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="sidebar-nav">
                <div class="nav-section-label">Main Menu</div>
                
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-gauge-high"></i>
                    <span>Dashboard</span>
                </a>

                @if(Auth::user()->isStaff())
                    <a href="{{ route('pengajuan.create') }}" class="nav-link {{ request()->routeIs('pengajuan.create') ? 'active' : '' }}">
                        <i class="fa-solid fa-file-circle-plus"></i>
                        <span>Pengajuan Pembayaran</span>
                    </a>
                @endif

                <a href="{{ route('pengajuan.index') }}" class="nav-link {{ (request()->routeIs('pengajuan.index', 'pengajuan.show') && !in_array(request('status'), ['Diproses', 'Proses'])) ? 'active' : '' }}">
                    <i class="fa-solid fa-folder-open"></i>
                    <span>Data Pengajuan</span>
                </a>

                <a href="{{ route('pengajuan.index', ['status' => 'Diproses']) }}" class="nav-link {{ (request()->routeIs('pengajuan.index') && in_array(request('status'), ['Diproses', 'Proses'])) ? 'active' : '' }}" title="Proses Pembayaran Kasir & Bank">
                    <i class="fa-solid fa-money-bill-transfer"></i>
                    <span>Proses Pembayaran</span>
                    @php
                        $badgeDiproses = Auth::user()->isAdmin() 
                            ? \App\Models\Pengajuan::whereIn('status', ['Diproses', 'Proses'])->count() 
                            : \App\Models\Pengajuan::where('user_id', Auth::id())->whereIn('status', ['Diproses', 'Proses'])->count();
                    @endphp
                    @if($badgeDiproses > 0)
                        <span class="nav-link-badge">{{ $badgeDiproses }}</span>
                    @endif
                </a>

                @if(Auth::user()->isStaff())
                    <a href="{{ route('laporan.index', ['mode' => 'cetak']) }}" class="nav-link {{ (request()->routeIs('laporan.*') && request('mode') === 'cetak') ? 'active' : '' }}">
                        <i class="fa-solid fa-print"></i>
                        <span>Cetak Laporan</span>
                    </a>
                @endif

                @if(Auth::user()->isAdmin())
                    <div class="nav-section-label">Master Data</div>
                    <a href="{{ route('master.bank') }}" class="nav-link {{ request()->routeIs('master.bank*') ? 'active' : '' }}">
                        <i class="fa-solid fa-building-columns"></i>
                        <span>Data Bank</span>
                    </a>
                    <a href="{{ route('master.jenis-transaksi') }}" class="nav-link {{ request()->routeIs('master.jenis-transaksi*') ? 'active' : '' }}">
                        <i class="fa-solid fa-receipt"></i>
                        <span>Kode Jenis Transaksi</span>
                    </a>
                @endif

                <div class="nav-section-label">Laporan & Pengaturan</div>
                
                <a href="{{ route('laporan.index') }}" class="nav-link {{ (request()->routeIs('laporan.*') && request('mode') !== 'cetak') ? 'active' : '' }}">
                    <i class="fa-solid fa-chart-line"></i>
                    <span>Laporan Rekapitulasi</span>
                </a>

                <a href="{{ route('profile.index') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                    <i class="fa-regular fa-user"></i>
                    <span>Profil Pengguna</span>
                </a>
            </nav>

            <!-- Sidebar Footer -->
            <div class="sidebar-footer">
                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn-logout-sidebar" title="Keluar dari sistem">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- ================= MAIN WORKSPACE AREA ================= -->
        <div class="main-workspace">
            <!-- Premium Frosted Topbar -->
            <header class="topbar">
                <div class="topbar-left">
                    <button type="button" class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Buka Menu Navigasi">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <div class="topbar-breadcrumbs">
                        <span class="breadcrumb-org">
                            <img src="{{ asset('images/logo-icon.png') }}" alt="Logo UFI" class="breadcrumb-org-logo">
                            <span class="breadcrumb-org-text">
                                <span>UNIVERSAL</span>
                                <span>FURNITURE</span>
                                <span>INDUSTRIES</span>
                            </span>
                        </span>
                        <i class="fa-solid fa-chevron-right breadcrumb-sep"></i>
                        <span class="breadcrumb-active">@yield('title', 'Dashboard')</span>
                    </div>

                    <div class="topbar-search-wrapper">
                        <form action="{{ route('pengajuan.index') }}" method="GET" class="topbar-search-box" id="topbarSearchForm" autocomplete="off">
                            <button type="submit" style="background: transparent; border: none; cursor: pointer; padding: 0; display: flex; align-items: center; color: #94a3b8;" title="Cari Data">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </button>
                            <input type="text" name="search" placeholder="Cari pengajuan / no. PO..." class="topbar-search-input" id="topbarSearchInput" value="{{ request('search') }}" autocomplete="off">
                            <button type="button" class="search-clear-btn" id="topbarSearchClear" title="Hapus Pencarian">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </form>
                        <!-- Live Search Dropdown Popup -->
                        <div class="search-dropdown-popup" id="searchDropdownPopup"></div>
                    </div>
                </div>

                <div class="topbar-right">
                    <!-- Realtime Clock -->
                    <div class="topbar-datetime" id="realtimeClock" title="Waktu Server">
                        <i class="fa-regular fa-calendar-days"></i>
                        <span id="currentDateStr">{{ \Carbon\Carbon::now()->isoFormat('D MMMM Y') }}</span>
                        <span>•</span>
                        <span id="currentTimeStr" style="font-weight: 700; color: var(--text-dark);">{{ \Carbon\Carbon::now()->format('H:i') }}</span>
                    </div>

                    @if(Auth::user()->isStaff())
                        <a href="{{ route('laporan.index', ['mode' => 'cetak']) }}" class="topbar-btn-quick" style="background: #ffffff; color: var(--primary); border: 1.5px solid var(--border-color); box-shadow: var(--shadow-xs);" title="Cetak / Rekapitulasi Laporan">
                            <i class="fa-solid fa-print" style="color: var(--primary);"></i>
                            <span>Cetak Laporan</span>
                        </a>
                        <a href="{{ route('pengajuan.create') }}" class="topbar-btn-quick">
                            <i class="fa-solid fa-plus"></i>
                            <span>Pengajuan Baru</span>
                        </a>
                    @else
                        <a href="{{ route('laporan.index') }}" class="topbar-btn-quick">
                            <i class="fa-solid fa-print"></i>
                            <span>Rekap Laporan</span>
                        </a>
                    @endif

                    <!-- User Profile Pill -->
                    <a href="{{ route('profile.index') }}" class="topbar-profile-chip" title="Lihat Profil">
                        <div class="topbar-profile-avatar">
                            {{ strtoupper(substr(Auth::user()->nama ?? 'U', 0, 1)) }}
                        </div>
                        <div class="topbar-profile-info">
                            <span class="topbar-profile-name">{{ Auth::user()->nama }}</span>
                            <span class="topbar-profile-role">{{ ucfirst(Auth::user()->role) }}</span>
                        </div>
                        <i class="fa-solid fa-chevron-down" style="font-size: 10px; color: #94a3b8; margin-left: 2px;"></i>
                    </a>

                    <!-- Mobile Quick Logout Button (HP / Tablet <= 900px) -->
                    <form action="{{ route('logout') }}" method="POST" class="mobile-topbar-logout-form" onsubmit="return confirm('Apakah Anda yakin ingin keluar dari sistem?')">
                        @csrf
                        <button type="submit" class="mobile-topbar-logout-btn" title="Keluar dari sistem" aria-label="Logout">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </header>

            <!-- Page Main Body -->
            <main class="content-body">
                <!-- Mobile Search Bar (Hanya tampil di HP <= 768px) -->
                <div class="mobile-search-bar">
                    <form action="{{ route('pengajuan.index') }}" method="GET" class="mobile-search-form">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" name="search" placeholder="Cari no. pengajuan / no. PO..." value="{{ request('search') }}">
                        <button type="submit">Cari</button>
                    </form>
                </div>

                @if (session('success'))
                    <div class="alert-box success">
                        <i class="fa-solid fa-circle-check" style="font-size: 17px;"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert-box error">
                        <i class="fa-solid fa-circle-exclamation" style="font-size: 17px;"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Clock Script & Interactive Search -->
    <script>
        function updateClock() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const timeEl = document.getElementById('currentTimeStr');
            if (timeEl) {
                timeEl.innerText = `${hours}:${minutes}`;
            }
        }
        setInterval(updateClock, 1000);

        // ================= INTERACTIVE LIVE SEARCH =================
        const searchInput = document.getElementById('topbarSearchInput');
        const searchDropdown = document.getElementById('searchDropdownPopup');
        const clearBtn = document.getElementById('topbarSearchClear');
        let searchDebounce = null;

        if (searchInput && searchDropdown) {
            function updateClearBtnVisibility() {
                if (clearBtn) {
                    clearBtn.style.display = searchInput.value.trim().length > 0 ? 'inline-flex' : 'none';
                }
            }
            updateClearBtnVisibility();

            function escapeHtml(text) {
                if (!text) return '';
                const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
                return String(text).replace(/[&<>"']/g, function(m) { return map[m]; });
            }

            searchInput.addEventListener('input', function () {
                const query = this.value.trim();
                updateClearBtnVisibility();
                clearTimeout(searchDebounce);

                if (query.length < 2) {
                    searchDropdown.style.display = 'none';
                    searchDropdown.innerHTML = '';
                    return;
                }

                // Tampilkan loading spinner state
                searchDropdown.style.display = 'block';
                searchDropdown.innerHTML = `
                    <div class="search-empty-state">
                        <div class="search-spinner" style="margin-bottom: 8px;"></div>
                        <div>Mencari transaksi pengajuan...</div>
                    </div>
                `;

                searchDebounce = setTimeout(function () {
                    fetch(`{{ route('pengajuan.index') }}?live=1&search=${encodeURIComponent(query)}`, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (!data || !data.data || data.data.length === 0) {
                            searchDropdown.innerHTML = `
                                <div class="search-dropdown-header">
                                    <span>Hasil Pencarian</span>
                                    <span>0 Data</span>
                                </div>
                                <div class="search-empty-state">
                                    <i class="fa-regular fa-folder-open" style="font-size: 22px; color: #94a3b8; margin-bottom: 8px; display: block;"></i>
                                    Tidak ditemukan pengajuan dengan kata kunci "<strong>${escapeHtml(query)}</strong>"
                                </div>
                            `;
                        } else {
                            let itemsHtml = '';
                            data.data.forEach(item => {
                                let statusClass = 'status-menunggu';
                                if (item.status === 'Diproses') statusClass = 'status-diproses';
                                else if (item.status === 'Selesai') statusClass = 'status-selesai';
                                else if (item.status === 'Ditolak') statusClass = 'status-ditolak';

                                itemsHtml += `
                                    <a href="${item.url}" class="search-dropdown-item">
                                        <div class="search-item-info">
                                            <div class="search-item-title">
                                                <i class="fa-regular fa-file-lines" style="color: var(--primary);"></i>
                                                <span>#${item.no_pengajuan}</span>
                                                <span style="font-size: 10px; font-weight: 700; padding: 1px 6px; border-radius: 4px; background: #f1f5f9; color: #475569;">${item.jenis}</span>
                                            </div>
                                            <div class="search-item-sub">
                                                PO: <strong>${escapeHtml(item.no_po)}</strong> • Pemohon: ${escapeHtml(item.pemohon)}
                                            </div>
                                        </div>
                                        <div class="search-item-right">
                                            <span class="search-item-nominal">${item.nominal}</span>
                                            <span class="status-badge ${statusClass}" style="font-size: 10px; padding: 2px 7px;">${item.status}</span>
                                        </div>
                                    </a>
                                `;
                            });

                            searchDropdown.innerHTML = `
                                <div class="search-dropdown-header">
                                    <span>Hasil Pencarian (${data.count})</span>
                                    <span style="font-size: 10.5px; color: var(--text-muted);">${escapeHtml(query)}</span>
                                </div>
                                <div class="search-dropdown-list">
                                    ${itemsHtml}
                                </div>
                                <div class="search-dropdown-footer">
                                    <a href="{{ route('pengajuan.index') }}?search=${encodeURIComponent(query)}">
                                        <span>Lihat semua hasil di tabel pengajuan</span>
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            `;
                        }
                    })
                    .catch(function (err) {
                        searchDropdown.innerHTML = `
                            <div class="search-empty-state" style="color: var(--danger);">
                                Gagal memuat data pencarian. Tekan Enter untuk cari langsung di tabel.
                            </div>
                        `;
                    });
                }, 200);
            });

            if (clearBtn) {
                clearBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    searchInput.value = '';
                    updateClearBtnVisibility();
                    searchDropdown.style.display = 'none';
                    searchDropdown.innerHTML = '';
                    searchInput.focus();
                });
            }

            // Sembunyikan dropdown jika user mengklik di luar area search
            document.addEventListener('click', function (e) {
                if (!searchInput.contains(e.target) && !searchDropdown.contains(e.target)) {
                    searchDropdown.style.display = 'none';
                }
            });
        }

        // Deteksi Mode Perangkat (Laptop/Desktop vs HP/Mobile) & Mobile Drawer Toggle
        (function () {
            function syncDeviceMode() {
                const isMobile = window.innerWidth <= 768 || (window.matchMedia('(pointer: coarse)').matches && window.innerWidth <= 900);
                document.body.classList.toggle('is-mobile', isMobile);
                document.body.classList.toggle('is-desktop', !isMobile);
            }
            syncDeviceMode();
            window.addEventListener('resize', syncDeviceMode);

            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            const mobileSidebarClose = document.getElementById('mobileSidebarClose');
            const mobileSidebarBackdrop = document.getElementById('mobileSidebarBackdrop');
            const appSidebar = document.getElementById('appSidebar');

            function openMobileSidebar() {
                if (!appSidebar) return;
                appSidebar.classList.add('mobile-open');
                if (mobileSidebarBackdrop) mobileSidebarBackdrop.classList.add('active');
                document.body.style.overflow = 'hidden';
            }

            function closeMobileSidebar() {
                if (!appSidebar) return;
                appSidebar.classList.remove('mobile-open');
                if (mobileSidebarBackdrop) mobileSidebarBackdrop.classList.remove('active');
                document.body.style.overflow = '';
            }

            if (mobileMenuBtn) mobileMenuBtn.addEventListener('click', openMobileSidebar);
            if (mobileSidebarClose) mobileSidebarClose.addEventListener('click', closeMobileSidebar);
            if (mobileSidebarBackdrop) mobileSidebarBackdrop.addEventListener('click', closeMobileSidebar);
        })();
    </script>

    <!-- Mobile Bottom Quick Navigation (HP <= 768px) -->
    <nav class="mobile-bottom-nav" aria-label="Navigasi Cepat Mobile">
        <a href="{{ route('dashboard') }}" class="mobile-bottom-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-gauge-high"></i>
            <span>Beranda</span>
        </a>
        <a href="{{ route('pengajuan.index') }}" class="mobile-bottom-item {{ (request()->routeIs('pengajuan.index', 'pengajuan.show') && !in_array(request('status'), ['Diproses', 'Proses'])) ? 'active' : '' }}">
            <i class="fa-solid fa-folder-open"></i>
            <span>Pengajuan</span>
        </a>
        @if(Auth::user()->isStaff())
            <a href="{{ route('pengajuan.create') }}" class="mobile-bottom-item {{ request()->routeIs('pengajuan.create') ? 'active' : '' }}">
                <i class="fa-solid fa-circle-plus"></i>
                <span>Buat Baru</span>
            </a>
        @else
            <a href="{{ route('pengajuan.index', ['status' => 'Diproses']) }}" class="mobile-bottom-item {{ (request()->routeIs('pengajuan.index') && in_array(request('status'), ['Diproses', 'Proses'])) ? 'active' : '' }}">
                <i class="fa-solid fa-money-bill-transfer"></i>
                <span>Proses</span>
            </a>
        @endif
        <a href="{{ route('laporan.index') }}" class="mobile-bottom-item {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
            <i class="fa-solid fa-chart-line"></i>
            <span>Laporan</span>
        </a>
        <form action="{{ route('logout') }}" method="POST" style="margin: 0; display: flex;" onsubmit="return confirm('Apakah Anda yakin ingin keluar dari sistem?')">
            @csrf
            <button type="submit" class="mobile-bottom-item logout-item" aria-label="Logout">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Logout</span>
            </button>
        </form>
    </nav>
    @stack('scripts')
</body>
</html>
