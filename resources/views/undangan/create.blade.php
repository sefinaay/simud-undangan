<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Undangan - SIMUD</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Root & Reset */
        :root {
            --navy: #0A2342;
            --navy-light: #1E3A5F;
            --navy-dark: #071A2F;
            --cream: #FFF8E1;
            --cream-light: #FFFDF6;
            --cream-dark: #F5E9C8;
            --navy-accent: #1E5A8C;
            --navy-accent-light: #2A75B5;
            --text: #2C3E50;
            --text-light: #7F8C8D;
            --light: #F8F9FA;
            --white: #ffffff;
            --gradient: linear-gradient(135deg, var(--navy) 0%, var(--navy-light) 100%);
            --gradient-navy: linear-gradient(135deg, var(--navy-accent) 0%, var(--navy-accent-light) 100%);
            --shadow: 0 10px 30px rgba(10, 35, 66, 0.15);
            --shadow-hover: 0 15px 40px rgba(10, 35, 66, 0.25);
            --radius: 16px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
            color: var(--text);
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 10% 20%, rgba(10, 35, 66, 0.05) 0%, transparent 20%),
                radial-gradient(circle at 90% 80%, rgba(255, 248, 225, 0.05) 0%, transparent 20%);
            z-index: -1;
        }

        /* ---------- Navbar ---------- */
        .navbar-wrapper {
            padding: 1rem 2rem;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            background: transparent;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            border-radius: 50px;
            padding: 1rem 2.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: var(--shadow);
            max-width: 1200px;
            margin: 0 auto;
            border: 1px solid rgba(10, 35, 66, 0.1);
            animation: slideDown 0.6s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Logo */
        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
            text-decoration: none;
            color: inherit;
            transition: transform 0.3s ease;
        }

        .logo:hover {
            transform: translateY(-5px);
        }

        .logo-icon {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            border-radius: 12px;
            padding: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .logo:hover .logo-icon {
            transform: scale(1.1);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
        }

        .logo-icon img {
            width: 80%;
            height: 80%;
            object-fit: contain;
            padding: 5px;
        }

        .logo-text h2 {
            color: var(--navy);
            font-size: 1.5rem;
            font-weight: 800;
            margin-bottom: 3px;
        }

        .logo-text p {
            color: var(--text-light);
            font-size: 0.8rem;
            font-weight: 500;
        }

        /* User Info Container */
        .user-info-container {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1.2rem;
            background: rgba(10, 35, 66, 0.05);
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .user-info::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 248, 225, 0.2), transparent);
            transition: left 0.5s;
        }

        .user-info:hover::before {
            left: 100%;
        }

        .user-info:hover {
            background: rgba(10, 35, 66, 0.1);
            transform: translateY(-2px);
        }

        .user-name {
            font-weight: 600;
            color: var(--navy);
            font-size: 1rem;
            position: relative;
        }

        .user-name::after {
            content: 'Administrator';
            position: absolute;
            top: 100%;
            left: 0;
            font-size: 0.7rem;
            color: var(--navy);
            font-weight: 500;
            opacity: 0;
            transform: translateY(-5px);
            transition: var(--transition);
        }

        .user-info:hover .user-name::after {
            opacity: 1;
            transform: translateY(2px);
        }

        .user-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--navy) 0%, var(--cream) 100%);
            color: var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.3rem;
            border: 3px solid var(--white);
            box-shadow: 0 4px 12px rgba(10, 35, 66, 0.15);
            transition: var(--transition);
        }

        .user-info:hover .user-avatar {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 6px 20px rgba(10, 35, 66, 0.25);
        }

        /* Logout Button */
        .btn-logout {
            background: rgba(10, 35, 66, 0.05);
            border: 2px solid rgba(10, 35, 66, 0.1);
            color: var(--navy);
            font-size: 1rem;
            cursor: pointer;
            transition: var(--transition);
            padding: 10px;
            border-radius: 50%;
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        .btn-logout:hover {
            background: rgba(239, 68, 68, 0.1);
            color: #EF4444;
            border-color: rgba(239, 68, 68, 0.3);
            transform: scale(1.1);
        }

        /* ---------- Main Content ---------- */
        .main-content {
            padding: 30px;
            max-width: 1400px;
            margin: 130px auto 0;
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 25px;
            position: relative;
        }

        .page-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, var(--navy), var(--cream), var(--navy-accent));
            border-radius: 3px;
        }

        .page-header h2 {
            color: var(--navy);
            font-size: 2.2rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--navy) 0%, var(--navy-light) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            position: relative;
        }

        .stats-container {
            display: flex;
            gap: 20px;
        }

        .stat-box {
            background-color: var(--white);
            padding: 20px 25px;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            border: 1px solid rgba(10, 35, 66, 0.1);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .stat-icon {
            width: 55px;
            height: 55px;
            border-radius: 12px;
            background: var(--gradient);
            color: var(--cream);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 20px;
            font-size: 22px;
            box-shadow: 0 6px 20px rgba(10, 35, 66, 0.2);
            transition: var(--transition);
        }

        .stat-content h3 {
            font-size: 28px;
            font-weight: 800;
            color: var(--navy);
            margin-bottom: 5px;
            position: relative;
        }

        .stat-content h3::after {
            content: '+';
            position: absolute;
            right: -20px;
            top: 0;
            color: var(--cream-dark);
            font-size: 2rem;
        }

        .stat-content p {
            font-size: 14px;
            color: var(--text-light);
            font-weight: 600;
            letter-spacing: 1px;
        }

        /* ---------- Form Section ---------- */
        .form-section {
            background: var(--white);
            border-radius: var(--radius);
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: var(--shadow);
            border: 1px solid rgba(10, 35, 66, 0.1);
            position: relative;
            overflow: hidden;
        }

        .form-section h3 {
            color: var(--navy);
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid rgba(10, 35, 66, 0.1);
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            position: relative;
            z-index: 1;
        }

        .form-section h3 i {
            margin-right: 15px;
            color: var(--cream);
            background: var(--gradient);
            width: 45px;
            height: 45px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(10, 35, 66, 0.2);
        }

        .form-row {
            display: flex;
            flex-wrap: wrap;
            gap: 25px;
        }

        .form-col {
            flex: 1;
            min-width: 280px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-weight: 700;
            color: var(--navy);
            font-size: 15px;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid rgba(10, 35, 66, 0.1);
            border-radius: 12px;
            font-size: 16px;
            transition: var(--transition);
            background: rgba(10, 35, 66, 0.03);
            color: var(--navy);
            font-weight: 500;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: var(--cream-dark);
            background: var(--white);
            box-shadow: 0 0 0 4px rgba(255, 248, 225, 0.3);
        }

        textarea {
            resize: vertical;
            min-height: 140px;
        }

        /* ---------- Department Selection ---------- */
        .dept-selection {
            margin-bottom: 25px;
        }

        .dept-select-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 15px 25px;
            background: var(--white);
            border: 2px solid rgba(10, 35, 66, 0.1);
            border-radius: var(--radius);
            color: var(--navy);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            font-size: 16px;
        }

        .dept-select-btn:hover {
            background: rgba(10, 35, 66, 0.05);
            border-color: var(--navy-accent);
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        .dept-select-btn i {
            font-size: 18px;
        }

        /* ---------- Department Tabs ---------- */
        .dept-tabs {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
            position: relative;
            z-index: 1;
            gap: 10px;
            flex-wrap: wrap;
        }

        .tab-btn {
            padding: 12px 25px;
            background: none;
            border: none;
            font-size: 15px;
            font-weight: 700;
            color: var(--text-light);
            cursor: pointer;
            transition: var(--transition);
            position: relative;
            border-radius: 12px 12px 0 0;
        }

        .tab-btn.active {
            color: var(--navy);
            background: rgba(10, 35, 66, 0.05);
        }

        .tab-btn.active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 100%;
            height: 3px;
            background: var(--gradient);
            border-radius: 3px;
        }

        .selected-count {
            background: var(--gradient);
            color: var(--cream);
            padding: 8px 20px;
            border-radius: 25px;
            font-size: 14px;
            margin-left: auto;
            font-weight: 700;
            box-shadow: 0 4px 15px rgba(10, 35, 66, 0.2);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .select-all-btn {
            padding: 10px 20px;
            background: rgba(10, 35, 66, 0.05);
            border: 2px solid rgba(10, 35, 66, 0.1);
            border-radius: var(--radius);
            color: var(--navy);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .select-all-btn:hover {
            background: rgba(10, 35, 66, 0.1);
            border-color: var(--navy-accent);
        }

        /* ---------- Search Container ---------- */
        .search-container {
            position: relative;
            margin-bottom: 20px;
        }

        .search-input {
            padding: 15px 50px 15px 20px;
            width: 100%;
            border: 2px solid rgba(10, 35, 66, 0.1);
            border-radius: var(--radius);
            font-size: 16px;
            transition: var(--transition);
        }

        .search-input:focus {
            outline: none;
            border-color: var(--navy-accent);
            box-shadow: 0 0 0 4px rgba(30, 90, 140, 0.1);
        }

        .clear-search {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-light);
            cursor: pointer;
            font-size: 18px;
            padding: 5px;
            border-radius: 50%;
            transition: var(--transition);
        }

        .clear-search:hover {
            color: var(--navy);
            background: rgba(10, 35, 66, 0.1);
        }

        /* ---------- Table ---------- */
        .table-container {
            overflow-x: auto;
            border-radius: var(--radius);
            border: 2px solid rgba(10, 35, 66, 0.1);
            margin-bottom: 25px;
            position: relative;
            z-index: 1;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        thead {
            background: var(--gradient);
            color: var(--cream);
        }

        th,
        td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid rgba(10, 35, 66, 0.1);
        }

        tbody tr:hover {
            background-color: rgba(10, 35, 66, 0.03);
        }

        /* ---------- No Results ---------- */
        .no-results {
            text-align: center;
            padding: 40px;
            color: var(--text-light);
            font-style: italic;
            display: none;
        }

        /* ---------- Result Count ---------- */
        .result-count {
            text-align: right;
            color: var(--text-light);
            font-size: 14px;
            margin-bottom: 20px;
        }

        .result-count span {
            font-weight: 700;
            color: var(--navy);
        }

        /* ---------- Action Buttons ---------- */
        .action-buttons {
            display: flex;
            justify-content: flex-end;
            gap: 20px;
            margin-top: 40px;
            position: relative;
            z-index: 1;
        }

        .btn {
            padding: 16px 35px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
            overflow: hidden;
        }

        .btn-cancel {
            background: rgba(10, 35, 66, 0.05);
            color: var(--navy);
            border: 2px solid rgba(10, 35, 66, 0.2);
        }

        .btn-cancel:hover {
            background: rgba(10, 35, 66, 0.1);
            transform: translateY(-2px);
        }

        .btn-preview {
            background: var(--white);
            color: var(--navy);
            border: 2px solid var(--navy-accent);
        }

        .btn-preview:hover {
            background: rgba(30, 90, 140, 0.1);
            transform: translateY(-2px);
        }

        .btn-send {
            background: var(--gradient);
            color: var(--cream);
            box-shadow: 0 6px 20px rgba(10, 35, 66, 0.2);
        }

        .btn-send:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(10, 35, 66, 0.3);
        }

        /* ---------- Footer ---------- */
        .footer {
            text-align: center;
            padding: 30px;
            color: var(--navy-light);
            font-size: 0.95rem;
            border-top: 2px solid rgba(10, 35, 66, 0.1);
            margin-top: 40px;
            border-radius: var(--radius);
        }

        .footer p:first-child {
            font-weight: 700;
            color: var(--navy);
            font-size: 1.1rem;
            margin-bottom: 10px;
        }

        /* ---------- Alert Messages ---------- */
        .alert {
            padding: 16px 20px;
            border-radius: 14px;
            margin-bottom: 25px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 15px;
            animation: slideDown 0.3s ease;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .alert-error {
            background: #FEF2F2;
            color: #DC2626;
            border: 2px solid #FEE2E2;
        }

        .alert-success {
            background: #D1FAE5;
            color: #065F46;
            border: 2px solid #A7F3D0;
        }

        .alert-error i,
        .alert-success i {
            font-size: 20px;
        }

        /* ---------- Notification ---------- */
        #notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 25px;
            border-radius: 12px;
            display: none;
            z-index: 9999;
            color: #fff;
            font-weight: 700;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        /* ---------- Preview Modal ---------- */
        .preview-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 10000;
            animation: fadeIn 0.3s ease;
        }

        .preview-content {
            position: relative;
            background: white;
            margin: 50px auto;
            padding: 0;
            width: 90%;
            max-width: 1000px;
            max-height: 90vh;
            border-radius: var(--radius);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .preview-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 30px;
            background: var(--gradient);
            color: white;
        }

        .preview-header h3 {
            margin: 0;
            font-size: 1.5rem;
        }

        .preview-close {
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            padding: 5px;
            border-radius: 50%;
            transition: var(--transition);
        }

        .preview-close:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .preview-body {
            padding: 30px;
            overflow-y: auto;
            flex: 1;
            background: #f8f9fa;
        }

        .preview-footer {
            padding: 20px 30px;
            background: var(--white);
            border-top: 2px solid rgba(10, 35, 66, 0.1);
            display: flex;
            justify-content: flex-end;
            gap: 15px;
        }

        /* Back Button Style */
        .btn-back {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 24px;
            background: rgba(10, 35, 66, 0.05);
            border: 2px solid rgba(10, 35, 66, 0.1);
            border-radius: 12px;
            color: var(--navy);
            font-weight: 600;
            text-decoration: none;
            transition: var(--transition);
            font-size: 15px;
        }

        .btn-back:hover {
            background: rgba(10, 35, 66, 0.1);
            border-color: var(--navy-accent);
            transform: translateX(-5px);
            box-shadow: 0 4px 15px rgba(10, 35, 66, 0.15);
        }

        .btn-back i {
            font-size: 16px;
            transition: var(--transition);
        }

        .btn-back:hover i {
            transform: translateX(-3px);
        }

        /* ---------- Responsive ---------- */
        @media (max-width: 992px) {
            .dept-tabs {
                flex-wrap: wrap;
            }

            .tab-btn {
                flex: 1;
                min-width: 120px;
            }

            .selected-count {
                margin-left: 0;
                width: 100%;
                justify-content: center;
                margin-top: 10px;
            }
        }

        @media (max-width: 768px) {
            .main-content {
                margin-top: 140px;
                padding: 15px;
            }

            .form-row {
                flex-direction: column;
                gap: 0;
            }

            .form-col {
                min-width: 100%;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 576px) {
            .page-header h2 {
                font-size: 1.8rem;
            }

            .footer {
                padding: 20px;
                margin-top: 30px;
            }

            .navbar {
                padding: 1rem;
            }

            .user-info {
                padding: 0.5rem 1rem;
            }
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <div class="navbar-wrapper">
        <nav class="navbar">
            <a href="{{ route('undangan.index') }}" class="logo">
                <div class="logo-icon">
                    <img src="{{ asset('images/logo-simud.png') }}" alt="FILKOM UB"
                        style="max-width: 100%; height: auto;">
                </div>
                <div class="logo-text">
                    <h2>SIMUD</h2>
                    <p>Sistem Pengelolaan Undangan Dosen</p>
                </div>
            </a>

            <!-- User Info dan Logout -->
            <div class="user-info-container">
                <div class="user-info">
                    <div class="user-name">{{ auth()->user()->name }}</div>
                    <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                </div>
                <!-- Logout Button -->
                <form action="{{ route('logout') }}" method="POST" style="margin: 0; padding: 0;">
                    @csrf
                    <button type="submit" class="btn-logout" title="Logout"
                        onclick="return confirm('Yakin ingin logout?')">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="page-header">
            <div>
                <h2>Buat Undangan Baru</h2>
            </div>
            <a href="{{ route('dashboard') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i>
                Kembali ke Dashboard
            </a>
        </div>


        <!-- Alert Messages -->
        @if ($errors->any())
            <div class="alert alert-error">
                <i class="fas fa-exclamation-triangle"></i>
                <div>
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        <!-- FORM DIMULAI DISINI -->
        <form method="POST" action="{{ route('undangan.store') }}" id="undanganForm">
            @csrf

            <!-- Hidden input untuk dosen_ids -->
            <input type="hidden" name="dosen_ids" id="formDosenIds" value="">

            <!-- Form Data Kegiatan -->
            <div class="form-section">
                <h3><i class="fas fa-info-circle"></i> Data Kegiatan</h3>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="judul_acara">Nama Kegiatan</label>
                            <input type="text" id="judul_acara" name="judul_acara" placeholder="Masukkan nama kegiatan"
                                value="{{ old('judul_acara') }}" required>
                        </div>

                        <div class="form-group">
                            <label for="tanggal_acara">Hari dan Tanggal</label>
                            <input type="date" id="tanggal_acara" name="tanggal_acara"
                                value="{{ old('tanggal_acara') }}" required>
                        </div>

                        <div class="form-group">
                            <label for="waktu_mulai">Waktu Mulai</label>
                            <input type="time" id="waktu_mulai" name="waktu_mulai" value="{{ old('waktu_mulai') }}"
                                required>
                        </div>
                    </div>

                    <div class="form-col">
                        <div class="form-group">
                            <label for="tempat">Tempat</label>
                            <input type="text" id="tempat" name="tempat" placeholder="Masukkan tempat kegiatan"
                                value="{{ old('tempat') }}" required>
                        </div>

                        <div class="form-group">
                            <label for="waktu_selesai">Waktu Selesai</label>
                            <input type="time" id="waktu_selesai" name="waktu_selesai"
                                value="{{ old('waktu_selesai') }}">
                        </div>

                        <div class="form-group">
                            <label for="jenis_kegiatan">Jenis Kegiatan</label>
                            <select id="jenis_kegiatan" name="jenis_kegiatan" required>
                                <option value="">Pilih Jenis Kegiatan</option>
                                <option value="seminar" {{ old('jenis_kegiatan') == 'seminar' ? 'selected' : '' }}>Seminar
                                </option>
                                <option value="rapat" {{ old('jenis_kegiatan') == 'rapat' ? 'selected' : '' }}>Rapat
                                </option>
                                <option value="sidang" {{ old('jenis_kegiatan') == 'sidang' ? 'selected' : '' }}>Sidang
                                </option>
                                <option value="workshop" {{ old('jenis_kegiatan') == 'workshop' ? 'selected' : '' }}>
                                    Workshop
                                </option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="deskripsi_acara">Detail Kegiatan</label>
                    <textarea id="deskripsi_acara" name="deskripsi_acara"
                        placeholder="Contoh : Dengan ini kami memohon ketersediaan untuk berkenan hadir dan memberikan materi Kebijakan dan Mekanisme Pelaksanaan Magang Mandiri & MBKM di FILKOM">{{ old('deskripsi_acara') }}</textarea>
                </div>

            </div>

            <!-- Form Data Penanggung Jawab -->
            <div class="form-section">
                <h3><i class="fas fa-user-tie"></i> Data Penanggung Jawab</h3>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="nama_penanggungjawab">Penanggung Jawab</label>
                            <input type="text" id="nama_penanggungjawab" name="nama_penanggungjawab"
                                placeholder="Masukkan nama ketua pelaksana"
                                value="{{ old('nama_penanggungjawab', auth()->user()->name) }}" required>
                        </div>
                    </div>

                    <div class="form-col">
                        <div class="form-group">
                            <label for="nim_penanggungjawab">NIM Penanggung Jawab</label>
                            <input type="text" id="nim_penanggungjawab" name="nim_penanggungjawab"
                                placeholder="Masukkan NIM ketua pelaksana"
                                value="{{ old('nim_penanggungjawab', auth()->user()->nim ?? '') }}" required>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Undang Dosen -->
            <div class="form-section">
                <h3><i class="fas fa-user-plus"></i> Undang Dosen</h3>

                <!-- Department Selection Buttons -->
                <div class="dept-selection">
                    <p style="margin-bottom: 15px; color: var(--navy); font-weight: 600;">Pilih Departemen:</p>
                    <div style="display: flex; gap: 15px;">
                        <button type="button" class="dept-select-btn" data-dept="DSI">
                            <i class="fas fa-graduation-cap"></i> DSI
                        </button>
                        <button type="button" class="dept-select-btn" data-dept="DTIF">
                            <i class="fas fa-graduation-cap"></i> DTIF
                        </button>
                    </div>
                </div>

                <!-- Dosen Content (Awalnya Disembunyikan) -->
                <div id="dosen-content" style="display: none;">
                    <div class="dept-tabs">
                        <div class="selected-count" id="selected-count">
                            <i class="fas fa-users"></i>
                            <span>0 dipilih</span>
                        </div>
                        <button type="button" class="select-all-btn" id="select-all-dept">
                            <i class="fas fa-check-double"></i> Pilih Semua
                        </button>
                    </div>

                    <!-- Search Bar -->
                    <div class="search-container">
                        <input type="text" id="search-dosen" class="search-input" placeholder="Cari nama dosen...">
                        <button type="button" class="clear-search" id="clear-search" title="Hapus pencarian">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>

                    <div class="table-container">
                        <table id="dosen-table">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>NIP</th>
                                    <th>Prodi</th>
                                    <th>Email</th>
                                    <th>No. HP</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="dosen-tbody">
                                <!-- Data dosen akan dimuat di sini -->
                            </tbody>
                        </table>
                        <div id="no-results" class="no-results">
                            Tidak ada dosen yang ditemukan untuk kata kunci tersebut.
                        </div>
                    </div>
                    <div class="result-count" id="result-count">
                        Menampilkan <span id="displayed-count">0</span> dari <span id="total-count">0</span> dosen
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="action-buttons">
                <button type="button" class="btn btn-cancel" id="btn-cancel">
                    <i class="fas fa-times"></i> Batalkan
                </button>
                <button type="button" class="btn btn-preview" id="btn-preview">
                    <i class="fas fa-eye"></i> Preview Undangan
                </button>
                <button type="submit" class="btn btn-send" id="btn-send">
                    <i class="fas fa-paper-plane"></i> Kirim Undangan
                </button>
            </div>

        </form>
        <!-- FORM BERAKHIR DISINI -->

        <!-- Footer -->
        <div class="footer">
            <p>Sistem Undangan Dosen &copy; {{ date('Y') }} - Universitas Brawijaya</p>
        </div>
    </div>

    <!-- Preview Modal -->
    <div class="preview-modal" id="previewModal">
        <div class="preview-content">
            <div class="preview-header">
                <h3>Preview Surat Undangan</h3>
                <button type="button" class="preview-close" id="previewClose">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="preview-body" id="previewBody">
                <!-- Preview surat akan dimuat di sini -->
                <div style="text-align: center; padding: 50px; color: var(--text-light);">
                    <i class="fas fa-spinner fa-spin fa-3x" style="margin-bottom: 20px;"></i>
                    <p>Memuat preview surat undangan...</p>
                </div>
            </div>
            <div class="preview-footer">
                <button type="button" class="btn btn-cancel" id="previewCancel">
                    <i class="fas fa-times"></i> Tutup
                </button>
                <button type="button" class="btn btn-send" id="previewSend">
                    <i class="fas fa-paper-plane"></i> Kirim Undangan
                </button>
            </div>
        </div>
    </div>

    <!-- Notification -->
    <div id="notification"></div>

    <!-- Scripts -->
    <script>
        // Data dosen dari Laravel
        const dosenData = {!! json_encode($dosens->map(function ($dosen) {
    return [
        'id' => $dosen->id,
        'nama' => $dosen->nama,
        'gelar_depan' => $dosen->gelar_depan ?? '',
        'gelar_belakang' => $dosen->gelar_belakang ?? '',
        'nip' => $dosen->nip ?? '',
        'email' => $dosen->email ?? '',
        'no_hp' => $dosen->no_hp ?? '',
        'fakultas' => $dosen->fakultas ?? '',
        'prodi' => $dosen->prodi ?? '',
    ];
})->toArray()) !!};

        // Variables
        let selectedDosen = new Set();
        let currentDept = null;
        let allDosen = dosenData;
        let filteredDosen = [];

        // DOM Elements
        const dosenContent = document.getElementById('dosen-content');
        const deptSelectBtns = document.querySelectorAll('.dept-select-btn');
        const selectAllBtn = document.getElementById('select-all-dept');
        const searchInput = document.getElementById('search-dosen');
        const clearSearchBtn = document.getElementById('clear-search');
        const dosenTbody = document.getElementById('dosen-tbody');
        const noResults = document.getElementById('no-results');
        const selectedCountSpan = document.querySelector('#selected-count span');
        const displayedCountSpan = document.getElementById('displayed-count');
        const totalCountSpan = document.getElementById('total-count');
        const formDosenIdsInput = document.getElementById('formDosenIds');
        const previewModal = document.getElementById('previewModal');
        const previewClose = document.getElementById('previewClose');
        const previewCancel = document.getElementById('previewCancel');
        const previewSend = document.getElementById('previewSend');
        const previewBody = document.getElementById('previewBody');
        const btnPreview = document.getElementById('btn-preview');
        const btnCancel = document.getElementById('btn-cancel');
        const btnSend = document.getElementById('btn-send');
        const undanganForm = document.getElementById('undanganForm');
        // GANTI BAGIAN JAVASCRIPT INI (mulai dari "Function to check if dosen belongs to...")

        // Function to check if dosen belongs to DSI department (Departemen Sistem Informasi)
        function isDSI(dosen) {
            const dsiProdi = [
                'sistem informasi',
                'teknologi informasi',
                'pendidikan teknologi informasi'
            ];
            const prodiLower = dosen.prodi ? dosen.prodi.toLowerCase() : '';
            return dsiProdi.some(prodi => prodiLower.includes(prodi));
        }

        // Function to check if dosen belongs to DTIF department (Departemen Teknik Informatika)
        function isDTIF(dosen) {
            const dtifProdi = [
                'teknik informatika',
                'teknik komputer'
            ];
            const prodiLower = dosen.prodi ? dosen.prodi.toLowerCase() : '';

            // PENTING: Pastikan bukan "Pendidikan Teknik Informatika" atau "Teknologi Informasi"
            // karena yang ada kata "informatika" bisa tercampur
            if (prodiLower.includes('pendidikan') || prodiLower.includes('teknologi informasi')) {
                return false;
            }

            return dtifProdi.some(prodi => prodiLower.includes(prodi));
        }

        // Function to get department based on prodi
        function getDepartment(dosen) {
            // Check DSI first (karena lebih spesifik dengan "sistem" dan "teknologi informasi")
            if (isDSI(dosen)) return 'DSI';

            // Then check DTIF
            if (isDTIF(dosen)) return 'DTIF';

            return '';
        }

        // Add department field to all dosen
        allDosen.forEach(dosen => {
            dosen.department = getDepartment(dosen);

            // DEBUG: Log untuk melihat mapping prodi ke department
            console.log(`Dosen: ${dosen.nama} | Prodi: ${dosen.prodi} | Department: ${dosen.department}`);
        });

        // Filter dosen yang memiliki department
        allDosen = allDosen.filter(dosen => dosen.department);

        console.log('Total dosen DSI:', allDosen.filter(d => d.department === 'DSI').length);
        console.log('Total dosen DTIF:', allDosen.filter(d => d.department === 'DTIF').length);
        // Filter dosen yang memiliki department
        allDosen = allDosen.filter(dosen => dosen.department);

        // Show notification
        function showNotification(message, type = 'success') {
            const notification = document.getElementById('notification');
            notification.innerText = message;
            notification.style.background = type === 'success' ? 'var(--gradient)' : '#e74c3c';
            notification.style.display = 'block';
            notification.style.opacity = '1';

            setTimeout(() => {
                notification.style.transition = 'opacity 0.5s ease';
                notification.style.opacity = '0';
                setTimeout(() => notification.style.display = 'none', 500);
            }, 3000);
        }

        // Update selected count
        function updateSelectedCount() {
            selectedCountSpan.textContent = selectedDosen.size + ' dipilih';
            formDosenIdsInput.value = JSON.stringify(Array.from(selectedDosen));
        }

        // Render dosen table
        function renderDosenTable() {
            if (!currentDept) return;

            const searchTerm = searchInput.value.toLowerCase();
            filteredDosen = allDosen.filter(dosen => {
                if (dosen.department !== currentDept) return false;
                if (!searchTerm) return true;

                const nama = dosen.nama.toLowerCase();
                const email = dosen.email.toLowerCase();
                const nip = dosen.nip ? dosen.nip.toLowerCase() : '';
                const prodi = dosen.prodi ? dosen.prodi.toLowerCase() : '';

                return nama.includes(searchTerm) ||
                    email.includes(searchTerm) ||
                    nip.includes(searchTerm) ||
                    prodi.includes(searchTerm);
            });

            // Update counts
            displayedCountSpan.textContent = filteredDosen.length;
            totalCountSpan.textContent = allDosen.filter(d => d.department === currentDept).length;

            // Show/hide no results
            noResults.style.display = filteredDosen.length === 0 ? 'block' : 'none';

            // Render table
            dosenTbody.innerHTML = filteredDosen.map(dosen => `
            <tr data-id="${dosen.id}">
                <td>
                    ${dosen.gelar_depan ? dosen.gelar_depan + ' ' : ''}
                    ${dosen.nama}
                    ${dosen.gelar_belakang ? ', ' + dosen.gelar_belakang : ''}
                </td>
                <td>${dosen.nip || '-'}</td>
                <td>${dosen.prodi || '-'}</td>
                <td>${dosen.email}</td>
                <td>${dosen.no_hp || '-'}</td>
                <td>
                    <button type="button" class="select-dosen-btn" 
                            data-id="${dosen.id}" 
                            style="background: ${selectedDosen.has(dosen.id.toString()) ? 'var(--navy-accent)' : 'rgba(10,35,66,0.1)'}; 
                                   color: ${selectedDosen.has(dosen.id.toString()) ? 'white' : 'var(--navy)'}; 
                                   border: none; 
                                   padding: 8px 16px; 
                                   border-radius: 8px; 
                                   cursor: pointer;
                                   transition: var(--transition);">
                        ${selectedDosen.has(dosen.id.toString()) ?
                    '<i class="fas fa-check"></i> Terpilih' :
                    '<i class="fas fa-user-plus"></i> Pilih'}
                    </button>
                </td>
            </tr>
        `).join('');
        }

        // Select department
        deptSelectBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                currentDept = btn.dataset.dept;
                dosenContent.style.display = 'block';
                renderDosenTable();
            });
        });

        // Select all dosen in current department
        selectAllBtn.addEventListener('click', () => {
            if (!currentDept) return;

            const currentDeptDosen = allDosen.filter(d => d.department === currentDept);
            const allSelected = currentDeptDosen.every(d => selectedDosen.has(d.id.toString()));

            currentDeptDosen.forEach(dosen => {
                if (allSelected) {
                    selectedDosen.delete(dosen.id.toString());
                } else {
                    selectedDosen.add(dosen.id.toString());
                }
            });

            updateSelectedCount();
            renderDosenTable();
        });

        // Select individual dosen
        dosenTbody.addEventListener('click', (e) => {
            if (e.target.closest('.select-dosen-btn')) {
                const btn = e.target.closest('.select-dosen-btn');
                const dosenId = btn.dataset.id;

                if (selectedDosen.has(dosenId)) {
                    selectedDosen.delete(dosenId);
                } else {
                    selectedDosen.add(dosenId);
                }

                updateSelectedCount();
                renderDosenTable();
            }
        });

        // Search functionality
        searchInput.addEventListener('input', renderDosenTable);
        clearSearchBtn.addEventListener('click', () => {
            searchInput.value = '';
            renderDosenTable();
        });

        // Cancel button
        btnCancel.addEventListener('click', () => {
            if (confirm('Apakah Anda yakin ingin membatalkan? Semua data yang sudah diisi akan hilang.')) {
                window.location.href = "{{ route('undangan.index') }}";
            }
        });

        // Preview button
        btnPreview.addEventListener('click', async () => {
            console.log('Preview button clicked');

            // Validate form
            const judulAcara = document.getElementById('judul_acara').value.trim();
            const tanggalAcara = document.getElementById('tanggal_acara').value;
            const waktuMulai = document.getElementById('waktu_mulai').value;
            const tempat = document.getElementById('tempat').value.trim();
            const jenisKegiatan = document.getElementById('jenis_kegiatan').value;
            const namaPenanggungjawab = document.getElementById('nama_penanggungjawab').value.trim();
            const nimPenanggungjawab = document.getElementById('nim_penanggungjawab').value.trim();
            const deskripsiAcara = document.getElementById('deskripsi_acara').value.trim();
            const waktuSelesai = document.getElementById('waktu_selesai').value;

            if (!judulAcara || !tanggalAcara || !waktuMulai || !tempat || !jenisKegiatan || !namaPenanggungjawab || !nimPenanggungjawab) {
                showNotification('Harap lengkapi semua data yang wajib diisi!', 'error');
                return;
            }

            if (selectedDosen.size === 0) {
                showNotification('Pilih minimal 1 dosen!', 'error');
                return;
            }

            // Show loading in preview
            previewBody.innerHTML = `
            <div style="text-align: center; padding: 50px; color: var(--text-light);">
                <i class="fas fa-spinner fa-spin fa-3x" style="margin-bottom: 20px;"></i>
                <p>Membuat preview surat undangan...</p>
            </div>
        `;

            previewModal.style.display = 'block';

            // Collect form data
            const formData = new FormData();
            formData.append('judul_acara', judulAcara);
            formData.append('deskripsi_acara', deskripsiAcara);
            formData.append('tanggal_acara', tanggalAcara);
            formData.append('waktu_mulai', waktuMulai);
            formData.append('waktu_selesai', waktuSelesai);
            formData.append('tempat', tempat);
            formData.append('dosen_ids', JSON.stringify(Array.from(selectedDosen)));
            formData.append('nama_penanggungjawab', namaPenanggungjawab);
            formData.append('nim_penanggungjawab', nimPenanggungjawab);
            formData.append('jenis_kegiatan', jenisKegiatan);
            formData.append('_token', '{{ csrf_token() }}');

            try {
                const response = await fetch('{{ route("undangan.preview") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: formData
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const data = await response.json();

                if (data.success) {
                    previewBody.innerHTML = data.preview;
                    previewSend.style.display = 'block';
                } else {
                    previewBody.innerHTML = `
                    <div style="text-align: center; padding: 50px; color: #dc2626;">
                        <i class="fas fa-exclamation-triangle fa-3x" style="margin-bottom: 20px;"></i>
                        <h3>Terjadi Kesalahan</h3>
                        <p>${data.message || 'Gagal membuat preview'}</p>
                    </div>
                `;
                    previewSend.style.display = 'none';
                }
            } catch (error) {
                console.error('Preview error:', error);
                previewBody.innerHTML = `
                <div style="text-align: center; padding: 50px; color: #dc2626;">
                    <i class="fas fa-exclamation-triangle fa-3x" style="margin-bottom: 20px;"></i>
                    <h3>Kesalahan Koneksi</h3>
                    <p>Gagal terhubung ke server. Silakan coba lagi.</p>
                    <p style="font-size: 12px; margin-top: 10px;">Error: ${error.message}</p>
                </div>
            `;
                previewSend.style.display = 'none';
            }
        });

        // Close preview modal
        previewClose.addEventListener('click', () => {
            previewModal.style.display = 'none';
        });

        previewCancel.addEventListener('click', () => {
            previewModal.style.display = 'none';
        });

        // Send from preview
        previewSend.addEventListener('click', () => {
            previewModal.style.display = 'none';
            undanganForm.submit();
        });

        // Submit form validation
        undanganForm.addEventListener('submit', (e) => {
            // Validate dosen selection
            if (selectedDosen.size === 0) {
                e.preventDefault();
                showNotification('Pilih minimal 1 dosen!', 'error');
                return false;
            }

            // Validate required fields
            const requiredFields = ['judul_acara', 'tanggal_acara', 'waktu_mulai', 'tempat', 'jenis_kegiatan', 'nama_penanggungjawab', 'nim_penanggungjawab'];
            let isValid = true;

            requiredFields.forEach(fieldId => {
                const field = document.getElementById(fieldId);
                if (!field.value.trim()) {
                    isValid = false;
                    field.style.borderColor = '#EF4444';
                    field.addEventListener('input', function () {
                        this.style.borderColor = '';
                    }, { once: true });
                }
            });

            if (!isValid) {
                e.preventDefault();
                showNotification('Harap lengkapi semua data yang wajib diisi!', 'error');
                return false;
            }

            // Show loading state
            const submitBtn = document.getElementById('btn-send');
            const originalHtml = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
            submitBtn.disabled = true;

            return true;
        });

        // Set minimum date to today
        document.addEventListener('DOMContentLoaded', function () {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('tanggal_acara').min = today;

            // Initialize with DSI department if any
            if (deptSelectBtns.length > 0) {
                deptSelectBtns[0].click();
            }
        });

        // Close modal when clicking outside
        window.addEventListener('click', (e) => {
            if (e.target === previewModal) {
                previewModal.style.display = 'none';
            }
        });
    </script>
</body>

</html>