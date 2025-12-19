<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SIMUD</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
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
            --white: #ffffff;
            --gradient: linear-gradient(135deg, var(--navy) 0%, var(--navy-light) 100%);
            --gradient-cream: linear-gradient(135deg, var(--cream) 0%, var(--cream-light) 100%);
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
            background:
                radial-gradient(circle at 10% 20%, rgba(10, 35, 66, 0.05) 0%, transparent 20%),
                radial-gradient(circle at 90% 80%, rgba(255, 248, 225, 0.05) 0%, transparent 20%);
            z-index: -1;
        }

        /* Animations */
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

        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        @keyframes shimmer {
            0% {
                background-position: -1000px 0;
            }

            100% {
                background-position: 1000px 0;
            }
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.8;
            }
        }

        /* Navbar */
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
            position: relative;
            overflow: hidden;
        }

        .navbar::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 248, 225, 0.3), transparent);
            transition: left 0.7s;
        }

        .navbar:hover::before {
            left: 100%;
        }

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
            position: relative;
            overflow: hidden;
        }

        .logo-icon::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            transform: translateX(-100%);
            transition: transform 0.6s;
        }

        .logo:hover .logo-icon::after {
            transform: translateX(100%);
        }

        .logo:hover .logo-icon {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
        }

        .logo-icon img {
            width: 80%;
            height: 80%;
            object-fit: contain;
        }

        .logo-text h2 {
            color: var(--navy);
            font-size: 1.5rem;
            font-weight: 800;
            margin-bottom: 3px;
            background: linear-gradient(135deg, var(--navy) 0%, var(--navy-accent) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .logo-text p {
            color: var(--text-light);
            font-size: 0.8rem;
            font-weight: 500;
        }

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

        .btn-logout {
            background: rgba(10, 35, 66, 0.05);
            border: 2px solid rgba(10, 35, 66, 0.1);
            color: var(--navy);
            cursor: pointer;
            padding: 10px;
            border-radius: 50%;
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .btn-logout:hover {
            background: rgba(239, 68, 68, 0.1);
            color: #EF4444;
            border-color: rgba(239, 68, 68, 0.3);
            transform: scale(1.1);
        }

        /* Main Content */
        .main-content {
            max-width: 1400px;
            margin: 130px auto 0;
            padding: 30px;
            animation: fadeIn 0.8s ease-out;
        }

        .page-header {
            margin-bottom: 50px;
            position: relative;
            padding-bottom: 25px;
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

        .page-header h1 {
            color: var(--navy);
            font-size: 2.8rem;
            font-weight: 800;
            margin-bottom: 15px;
            position: relative;
            display: inline-block;
        }

        .page-header h1::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 60px;
            height: 4px;
            background: var(--gradient);
            border-radius: 2px;
            animation: pulse 2s infinite;
        }

        .page-header p {
            color: var(--text-light);
            font-size: 1.2rem;
            font-weight: 500;
            background: linear-gradient(135deg, var(--navy) 0%, var(--text-light) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Stats Cards */
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 50px;
        }

        .stat-card {
            background: var(--white);
            border-radius: var(--radius);
            padding: 30px;
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            border: 1px solid rgba(10, 35, 66, 0.1);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            animation: float 3s ease-in-out infinite;
            animation-delay: calc(var(--i) * 0.2s);
        }

        .stat-card:nth-child(1) {
            --i: 1;
        }

        .stat-card:nth-child(2) {
            --i: 2;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, transparent, rgba(255, 248, 225, 0.1), transparent);
            opacity: 0;
            transition: opacity 0.3s;
        }

        .stat-card:hover::before {
            opacity: 1;
        }

        .stat-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: var(--shadow-hover);
        }

        .stat-icon {
            width: 70px;
            height: 70px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 25px;
            font-size: 28px;
            color: var(--white);
            background: var(--gradient);
            box-shadow: 0 6px 20px rgba(10, 35, 66, 0.2);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover .stat-icon {
            transform: scale(1.1) rotate(10deg);
            box-shadow: 0 8px 25px rgba(10, 35, 66, 0.3);
        }

        .stat-icon::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transform: rotate(45deg);
            transition: transform 0.6s;
        }

        .stat-card:hover .stat-icon::after {
            transform: rotate(45deg) translate(100%, 100%);
        }

        .stat-info h3 {
            font-size: 2.8rem;
            color: var(--navy);
            font-weight: 800;
            margin-bottom: 5px;
            position: relative;
            display: inline-block;
        }

        .stat-info h3::after {
            content: '+';
            position: absolute;
            right: -20px;
            top: 0;
            color: var(--cream-dark);
            font-size: 2rem;
        }

        .stat-info p {
            color: var(--text-light);
            font-size: 1rem;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* Content Grid */
        .content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
            margin-bottom: 40px;
        }

        @media (max-width: 1024px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Section Card */
        .section-card {
            background: var(--white);
            border-radius: var(--radius);
            padding: 30px;
            box-shadow: var(--shadow);
            border: 1px solid rgba(10, 35, 66, 0.1);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .section-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--gradient);
        }

        .section-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 2px solid rgba(10, 35, 66, 0.1);
        }

        .section-title {
            color: var(--navy);
            font-size: 1.5rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .section-title i {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--gradient);
            color: var(--cream);
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(10, 35, 66, 0.2);
            transition: var(--transition);
        }

        .section-card:hover .section-title i {
            transform: rotate(15deg) scale(1.1);
        }

        .btn-view-all {
            padding: 10px 20px;
            background: rgba(10, 35, 66, 0.05);
            border: 2px solid rgba(10, 35, 66, 0.1);
            border-radius: 25px;
            color: var(--navy);
            font-weight: 600;
            text-decoration: none;
            font-size: 0.9rem;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-view-all:hover {
            background: var(--gradient);
            color: var(--cream);
            border-color: transparent;
            transform: translateX(5px);
        }

        /* Invitation Item */
        .invitation-item {
            background: linear-gradient(135deg, rgba(10, 35, 66, 0.02) 0%, rgba(255, 248, 225, 0.02) 100%);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            border: 2px solid transparent;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .invitation-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            width: 4px;
            height: 100%;
            background: var(--gradient);
            border-radius: 12px 0 0 12px;
        }

        .invitation-item:hover {
            background: var(--white);
            border-color: var(--cream-dark);
            transform: translateX(10px);
            box-shadow: 0 8px 20px rgba(10, 35, 66, 0.1);
        }

        .invitation-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 12px;
        }

        .invitation-title {
            font-weight: 700;
            font-size: 1.1rem;
            color: var(--navy);
            flex: 1;
            position: relative;
        }

        .badge {
            padding: 6px 14px;
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: 700;
            margin-left: 10px;
            transition: var(--transition);
        }

        .badge-new {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
            animation: pulse 1.5s infinite;
        }

        .invitation-meta {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--text-light);
            font-size: 0.9rem;
            margin-bottom: 12px;
        }

        .invitation-meta i {
            color: var(--navy-accent);
            width: 16px;
        }

        .invitation-details {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 15px;
        }

        .detail-tag {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            background: rgba(10, 35, 66, 0.05);
            border-radius: 8px;
            font-size: 0.85rem;
            color: var(--navy);
            transition: var(--transition);
            border: 1px solid transparent;
        }

        .invitation-item:hover .detail-tag {
            background: var(--white);
            border-color: var(--cream-dark);
            transform: translateY(-2px);
        }

        .detail-tag i {
            color: var(--navy-accent);
            font-size: 0.9rem;
        }

        /* Today Item */
        .today-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 18px;
            background: linear-gradient(135deg, rgba(10, 35, 66, 0.03) 0%, rgba(255, 248, 225, 0.03) 100%);
            border-radius: 12px;
            margin-bottom: 12px;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .today-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 248, 225, 0.2), transparent);
            transform: translateX(-100%);
            transition: transform 0.6s;
        }

        .today-item:hover::before {
            transform: translateX(100%);
        }

        .today-item:hover {
            background: var(--white);
            box-shadow: 0 8px 20px rgba(10, 35, 66, 0.1);
            transform: translateY(-5px);
        }

        .today-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--gradient);
            color: var(--cream);
            font-size: 1.2rem;
            box-shadow: 0 4px 12px rgba(10, 35, 66, 0.2);
            transition: var(--transition);
            flex-shrink: 0;
        }

        .today-item:hover .today-icon {
            transform: scale(1.1) rotate(10deg);
        }

        .today-details {
            flex: 1;
            min-width: 0;
        }

        .today-title {
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .today-meta {
            font-size: 0.85rem;
            color: var(--text-light);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .today-time {
            font-weight: 700;
            color: var(--navy);
            font-size: 1rem;
            padding: 8px 14px;
            background: rgba(10, 35, 66, 0.08);
            border-radius: 8px;
            transition: var(--transition);
            flex-shrink: 0;
        }

        .today-item:hover .today-time {
            background: var(--gradient);
            color: var(--cream);
            transform: scale(1.1);
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 25px;
        }

        .btn-primary {
            flex: 1;
            padding: 16px;
            background: var(--gradient);
            color: var(--cream);
            border: none;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-decoration: none;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(10, 35, 66, 0.2);
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.6s;
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-primary:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 10px 30px rgba(10, 35, 66, 0.3);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-light);
            position: relative;
        }

        .empty-state i {
            font-size: 64px;
            opacity: 0.3;
            margin-bottom: 20px;
            animation: float 3s ease-in-out infinite;
        }

        .empty-state h3 {
            color: var(--navy);
            margin-bottom: 10px;
            font-size: 1.5rem;
        }

        .empty-state p {
            font-size: 1.1rem;
            margin-bottom: 20px;
        }

        /* Filter Tabs */
        .filter-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .filter-tab {
            padding: 10px 20px;
            background: rgba(10, 35, 66, 0.05);
            border: 2px solid rgba(10, 35, 66, 0.1);
            border-radius: 25px;
            color: var(--navy);
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 8px;
            position: relative;
            overflow: hidden;
        }

        .filter-tab::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 248, 225, 0.3), transparent);
            transition: left 0.5s;
        }

        .filter-tab:hover::before {
            left: 100%;
        }

        .filter-tab:hover {
            background: rgba(10, 35, 66, 0.1);
            border-color: var(--navy-accent);
            transform: translateY(-2px);
        }

        .filter-tab.active {
            background: var(--gradient);
            color: var(--cream);
            border-color: transparent;
            box-shadow: 0 6px 20px rgba(10, 35, 66, 0.3);
        }

        .filter-tab i {
            font-size: 1rem;
        }

        .filter-count {
            background: rgba(255, 255, 255, 0.3);
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 0.75rem;
            font-weight: 800;
        }

        .filter-tab.active .filter-count {
            background: rgba(255, 248, 225, 0.3);
        }

        /* Hide/Show animation for invitation items */
        .invitation-item {
            animation: fadeInScale 0.3s ease;
        }

        @keyframes fadeInScale {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .invitation-item.hidden {
            display: none;
        }

        /* Result count */
        .result-info {
            text-align: right;
            color: var(--text-light);
            font-size: 0.9rem;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .result-info span {
            color: var(--navy);
            font-weight: 700;
        }

        /* No results message */
        .no-filter-results {
            text-align: center;
            padding: 40px 20px;
            color: var(--text-light);
        }

        .no-filter-results i {
            font-size: 48px;
            opacity: 0.3;
            margin-bottom: 15px;
        }

        .no-filter-results h3 {
            color: var(--navy);
            margin-bottom: 8px;
            font-size: 1.3rem;
        }

        .no-filter-results p {
            font-size: 1rem;
        }

        /* Alert */
        .alert {
            position: fixed;
            top: 100px;
            right: 20px;
            z-index: 9999;
            background: linear-gradient(135deg, #D1FAE5 0%, #A7F3D0 100%);
            color: #065F46;
            padding: 20px 25px;
            border-radius: var(--radius);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            border: none;
            display: flex;
            align-items: center;
            gap: 15px;
            animation: slideDown 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            max-width: 400px;
        }

        .alert i {
            font-size: 1.5rem;
        }

        .alert-content {
            flex: 1;
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 30px;
            color: var(--text-light);
            border-top: 2px solid rgba(10, 35, 66, 0.1);
            margin-top: 40px;
            border-radius: var(--radius);
            position: relative;
            overflow: hidden;
        }

        .footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, var(--navy), var(--cream), var(--navy-accent));
        }

        .footer p {
            font-weight: 600;
            color: var(--navy);
            font-size: 1.1rem;
            margin-bottom: 5px;
        }

        /* Loading Animation */
        .loading-shimmer {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 1000px 100%;
            animation: shimmer 2s infinite;
        }

        /* Scrollbar Styling */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(10, 35, 66, 0.05);
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, var(--navy) 0%, var(--navy-accent) 100%);
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, var(--navy-dark) 0%, var(--navy-accent-light) 100%);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-content {
                padding: 15px;
                margin-top: 100px;
            }

            .stats-cards {
                grid-template-columns: 1fr;
            }

            .invitation-details {
                flex-direction: column;
            }

            .page-header h1 {
                font-size: 2.2rem;
            }

            .section-title {
                font-size: 1.3rem;
            }
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <div class="navbar-wrapper">
        <nav class="navbar">
            <a href="{{ route('dashboard') }}" class="logo">
                <div class="logo-icon">
                    <img src="{{ asset('images/logo-simud.png') }}" alt="FILKOM UB">
                </div>
                <div class="logo-text">
                    <h2>SIMUD</h2>
                    <p>Sistem Pengelolaan Undangan Dosen</p>
                </div>
            </a>

            <div class="user-info-container">
                <div class="user-info">
                    <div class="user-name">{{ auth()->user()->name }}</div>
                    <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-logout" title="Logout"
                        onclick="return confirm('Yakin ingin logout?')">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </nav>
    </div>

    <!-- Success Alert -->
    @if (session('success'))
        <div class="alert">
            <i class="fas fa-check-circle"></i>
            <div class="alert-content">
                <strong>Berhasil!</strong>
                <span>{{ session('success') }}</span>
            </div>
        </div>
        <script>
            setTimeout(() => {
                const alert = document.querySelector('.alert');
                if (alert) {
                    alert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    alert.style.opacity = '0';
                    alert.style.transform = 'translateX(100%)';
                    setTimeout(() => alert.remove(), 500);
                }
            }, 5000);
        </script>
    @endif

    <!-- Main Content -->
    <div class="main-content">
        <!-- Page Header -->
        <div class="page-header">
            <h1>Dashboard</h1>
            <p>Selamat datang, {{ auth()->user()->name }}!</p>
        </div>

        <!-- Stats Cards -->
        <div class="stats-cards">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $totalDosen }}</h3>
                    <p>Total Dosen</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-paper-plane"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $totalUndanganTerkirim }}</h3>
                    <p>Undangan Terkirim</p>
                </div>
            </div>
        </div>

        <!-- Content Grid -->
        <div class="content-grid">
            <!-- Recent Invitations -->
            <div class="section-card">
                <div class="section-header">
                    <h2 class="section-title">
                        <i class="fas fa-bell"></i>
                        Undangan Terkini
                    </h2>
                </div>

                <!-- Filter Tabs -->
                <div class="filter-tabs">
                    <button class="filter-tab active" data-filter="all" onclick="filterInvitations('all')">
                        <i class="fas fa-list"></i>
                        Semua
                        <span class="filter-count" id="count-all">{{ $undanganTerkini->count() }}</span>
                    </button>
                    <button class="filter-tab" data-filter="seminar" onclick="filterInvitations('seminar')">
                        <i class="fas fa-chalkboard-teacher"></i>
                        Seminar
                        <span class="filter-count" id="count-seminar">0</span>
                    </button>
                    <button class="filter-tab" data-filter="workshop" onclick="filterInvitations('workshop')">
                        <i class="fas fa-users-cog"></i>
                        Workshop
                        <span class="filter-count" id="count-workshop">0</span>
                    </button>
                    <button class="filter-tab" data-filter="rapat" onclick="filterInvitations('rapat')">
                        <i class="fas fa-comments"></i>
                        Rapat
                        <span class="filter-count" id="count-rapat">0</span>
                    </button>
                    <button class="filter-tab" data-filter="sidang" onclick="filterInvitations('sidang')">
                        <i class="fas fa-gavel"></i>
                        Sidang
                        <span class="filter-count" id="count-sidang">0</span>
                    </button>
                </div>

                <!-- Result Info -->
                <div class="result-info" id="result-info">
                    Menampilkan <span id="displayed-count">{{ $undanganTerkini->count() }}</span> dari <span
                        id="total-count">{{ $undanganTerkini->count() }}</span> undangan
                </div>

                <!-- Invitations List -->
                <div id="invitations-list">
                    @forelse($undanganTerkini as $undangan)
                        <div class="invitation-item"
                            data-category="{{ strtolower($undangan->jenis_kegiatan ?? 'seminar') }}">
                            <div class="invitation-header">
                                <div class="invitation-title">{{ $undangan->judul }}</div>
                                @if($undangan->status == 'baru')
                                    <span class="badge badge-new">BARU</span>
                                @endif
                            </div>

                            <div class="invitation-meta">
                                <i class="fas fa-university"></i>
                                <span>{{ $undangan->dosen->fakultas }}</span>
                            </div>

                            <div class="invitation-details">
                                <div class="detail-tag">
                                    <i class="fas fa-tag"></i>
                                    {{ ucfirst($undangan->jenis_kegiatan ?? 'Seminar') }}
                                </div>
                                <div class="detail-tag">
                                    <i class="far fa-calendar"></i>
                                    {{ \Carbon\Carbon::parse($undangan->tanggal_acara)->translatedFormat('d M Y') }}
                                </div>
                                <div class="detail-tag">
                                    <i class="far fa-clock"></i>
                                    {{ $undangan->waktu_mulai }} - {{ $undangan->waktu_selesai }}
                                </div>
                                <div class="detail-tag">
                                    <i class="fas fa-map-marker-alt"></i>
                                    {{ $undangan->lokasi }}
                                </div>
                                <div class="detail-tag">
                                    <i class="fas fa-users"></i>
                                    {{ $undangan->jumlah_dosen }} Dosen
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state">
                            <i class="fas fa-inbox"></i>
                            <h3>Belum Ada Undangan</h3>
                            <p>Buat undangan pertama Anda dengan klik tombol di bawah</p>
                        </div>
                    @endforelse

                    <!-- No Filter Results Message (Hidden by default) -->
                    <div class="no-filter-results" id="no-filter-results" style="display: none;">
                        <i class="fas fa-search"></i>
                        <h3>Tidak Ada Undangan</h3>
                        <p>Tidak ada undangan dengan kategori ini</p>
                    </div>
                </div>
            </div>

            <!-- Today's Schedule -->
            <div class="section-card">
                <div class="section-header">
                    <h2 class="section-title">
                        <i class="fas fa-calendar-day"></i>
                        Hari Ini
                    </h2>
                </div>

                @forelse($undanganHariIni as $today)
                    <div class="today-item">
                        <div class="today-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="today-details">
                            <div class="today-title">{{ $today->judul }}</div>
                            <div class="today-meta">
                                {{ $today->dosen->fakultas }} • {{ $today->jumlah_dosen }} Dosen
                            </div>
                        </div>
                        <div class="today-time">{{ $today->waktu_mulai }}</div>
                    </div>
                @empty
                    <div class="empty-state">
                        <i class="fas fa-calendar-times"></i>
                        <p>Tidak ada undangan hari ini</p>
                    </div>
                @endforelse

                <div class="action-buttons">
                    <a href="{{ route('undangan.create') }}" class="btn-primary">
                        <i class="fas fa-plus-circle"></i>
                        Buat Undangan Baru
                    </a>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>&copy; {{ date('Y') }} SIMUD - Fakultas Ilmu Komputer Universitas Brawijaya</p>
        </div>
    </div>

    <!-- Script for animations -->
    <script>

        // Initialize category counts
document.addEventListener('DOMContentLoaded', function() {
    updateCategoryCounts();
});

function updateCategoryCounts() {
    const items = document.querySelectorAll('.invitation-item');
    const counts = {
        all: 0,
        seminar: 0,
        workshop: 0,
        rapat: 0,
        sidang: 0
    };

    items.forEach(item => {
        const category = item.getAttribute('data-category');
        counts.all++;
        if (counts.hasOwnProperty(category)) {
            counts[category]++;
        }
    });

    // Update count badges
    Object.keys(counts).forEach(key => {
        const badge = document.getElementById(`count-${key}`);
        if (badge) {
            badge.textContent = counts[key];
        }
    });

    // Update total count
    document.getElementById('total-count').textContent = counts.all;
}

function filterInvitations(category) {
    console.log('Filtering by:', category);
    
    const items = document.querySelectorAll('.invitation-item');
    const tabs = document.querySelectorAll('.filter-tab');
    const noResults = document.getElementById('no-filter-results');
    const emptyState = document.querySelector('.empty-state');
    let visibleCount = 0;

    // Update active tab
    tabs.forEach(tab => {
        if (tab.getAttribute('data-filter') === category) {
            tab.classList.add('active');
        } else {
            tab.classList.remove('active');
        }
    });

    // Filter items
    items.forEach(item => {
        const itemCategory = item.getAttribute('data-category');
        
        if (category === 'all' || itemCategory === category) {
            item.classList.remove('hidden');
            item.style.display = 'block';
            visibleCount++;
        } else {
            item.classList.add('hidden');
            item.style.display = 'none';
        }
    });

    // Update displayed count
    document.getElementById('displayed-count').textContent = visibleCount;

    // Show/hide no results message
    if (visibleCount === 0 && items.length > 0) {
        if (noResults) noResults.style.display = 'block';
        if (emptyState) emptyState.style.display = 'none';
    } else {
        if (noResults) noResults.style.display = 'none';
        if (emptyState && items.length === 0) {
            emptyState.style.display = 'block';
        }
    }

    // Add animation to visible items
    document.querySelectorAll('.invitation-item:not(.hidden)').forEach((item, index) => {
        item.style.animation = 'none';
        setTimeout(() => {
            item.style.animation = `fadeInScale 0.3s ease ${index * 0.05}s both`;
        }, 10);
    });
}

// Smooth scroll and highlight effect when hovering
document.querySelectorAll('.invitation-item').forEach(item => {
    item.addEventListener('mouseenter', function() {
        this.style.transform = 'translateX(10px) scale(1.02)';
    });
    
    item.addEventListener('mouseleave', function() {
        this.style.transform = 'translateX(0) scale(1)';
    });
});
        // Add hover effect to stat cards
        document.querySelectorAll('.stat-card').forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.style.animation = 'none';
            });

            card.addEventListener('mouseleave', () => {
                card.style.animation = 'float 3s ease-in-out infinite';
            });
        });

        // Add scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe elements for scroll animations
        document.querySelectorAll('.stat-card, .section-card').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(el);
        });

        // Add ripple effect to buttons
        document.querySelectorAll('.btn-primary').forEach(button => {
            button.addEventListener('click', function (e) {
                const ripple = document.createElement('span');
                const rect = this.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                const x = e.clientX - rect.left - size / 2;
                const y = e.clientY - rect.top - size / 2;

                ripple.style.cssText = `
                    position: absolute;
                    border-radius: 50%;
                    background: rgba(255, 255, 255, 0.4);
                    transform: scale(0);
                    animation: ripple 0.6s linear;
                    width: ${size}px;
                    height: ${size}px;
                    left: ${x}px;
                    top: ${y}px;
                `;

                this.appendChild(ripple);

                setTimeout(() => {
                    ripple.remove();
                }, 600);
            });
        });

        // Add keyframe for ripple animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes ripple {
                to {
                    transform: scale(4);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>

</html>