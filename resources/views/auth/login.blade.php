<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Register - SIMUD</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --navy: #0A2342;
            --navy-light: #1E3A5F;
            --cream: #FFF8E1;
            --cream-dark: #F5E9C8;
            --navy-accent: #1E5A8C;
            --navy-accent-light: #2A75B5;
            --text: #2C3E50;
            --text-light: #7F8C8D;
            --white: #ffffff;
            --gradient: linear-gradient(135deg, var(--navy) 0%, var(--navy-light) 100%);
            --gradient-navy: linear-gradient(135deg, var(--navy-accent) 0%, var(--navy-accent-light) 100%);
            --shadow: 0 10px 30px rgba(10, 35, 66, 0.15);
            --radius: 16px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--white);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }

        .login-container {
            width: 100%;
            max-width: 1100px;
            min-height: 650px;
            display: flex;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: var(--shadow);
            background: var(--white);
            transition: var(--transition);
        }

        /* Left Panel - Branding */
        .branding-panel {
            flex: 1;
            background: var(--gradient);
            color: var(--white);
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .branding-panel::before {
            content: '';
            position: absolute;
            top: -30%;
            right: -15%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(255, 248, 225, 0.1) 0%, transparent 70%);
            border-radius: 50%;
            animation: pulse 8s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.1); opacity: 0.8; }
        }

        .logo-wrapper {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 40px;
        }

        .logo {
            width: 80px;
            height: 80px;
            background: var(--white);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        }

        .logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .brand-text h1 {
            font-size: 32px;
            font-weight: 900;
            margin-bottom: 8px;
        }

        .brand-text p {
            font-size: 16px;
            opacity: 0.95;
            font-weight: 500;
        }

        .system-info {
            margin-top: 40px;
        }

        .system-title {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 20px;
            line-height: 1.3;
        }

        .features-list {
            list-style: none;
            margin-top: 30px;
        }

        .features-list li {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 20px;
            font-size: 15px;
            opacity: 0.95;
        }

        .features-list i {
            font-size: 20px;
            background: rgba(255, 248, 225, 0.2);
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255, 248, 225, 0.3);
        }

        /* Right Panel - Form */
        .form-panel {
            flex: 1;
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: var(--white);
        }

        /* Tab Toggle */
        .tab-toggle {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            background: rgba(10, 35, 66, 0.05);
            padding: 6px;
            border-radius: 12px;
        }

        .tab-btn {
            flex: 1;
            padding: 12px;
            border: none;
            background: transparent;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 700;
            color: var(--text-light);
            cursor: pointer;
            transition: var(--transition);
        }

        .tab-btn.active {
            background: var(--gradient-navy);
            color: white;
            box-shadow: 0 4px 12px rgba(30, 90, 140, 0.3);
        }

        .form-header {
            margin-bottom: 30px;
        }

        .form-title h2 {
            font-size: 36px;
            font-weight: 900;
            color: var(--navy);
            margin-bottom: 10px;
        }

        .form-title p {
            color: var(--text-light);
            font-size: 16px;
            font-weight: 500;
        }

        .domain-notice {
            background: rgba(30, 90, 140, 0.08);
            border-left: 4px solid var(--navy-accent);
            border-radius: 14px;
            padding: 18px 22px;
            margin-bottom: 25px;
            display: flex;
            align-items: flex-start;
            gap: 15px;
            border: 1px solid rgba(30, 90, 140, 0.15);
        }

        .domain-notice i {
            color: var(--navy-accent);
            font-size: 22px;
            margin-top: 2px;
        }

        .domain-notice p {
            color: var(--text);
            font-size: 14px;
            font-weight: 500;
            line-height: 1.6;
        }

        .domain-notice strong {
            color: var(--navy-accent);
            font-weight: 700;
        }

        /* Forms Container */
        .forms-container {
            position: relative;
        }

        .auth-form {
            display: none;
        }

        .auth-form.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Form Elements */
        .form-group {
            margin-bottom: 22px;
        }

        .form-label {
            display: block;
            margin-bottom: 10px;
            color: var(--navy);
            font-weight: 700;
            font-size: 15px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-light);
            font-size: 18px;
            z-index: 1;
        }

        .form-input {
            width: 100%;
            padding: 16px 22px 16px 56px;
            border: 2px solid #E5E7EB;
            border-radius: 12px;
            font-size: 15px;
            font-family: 'Inter', sans-serif;
            color: var(--text);
            background: var(--white);
            transition: var(--transition);
        }

        .form-input:focus {
            outline: none;
            border-color: var(--navy-accent);
            box-shadow: 0 0 0 4px rgba(30, 90, 140, 0.1);
        }

        .password-toggle {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-light);
            cursor: pointer;
            font-size: 18px;
            padding: 8px;
            border-radius: 8px;
            z-index: 1;
        }

        .password-toggle:hover {
            color: var(--navy-accent);
            background: rgba(30, 90, 140, 0.08);
        }

        .form-hint {
            font-size: 13px;
            color: var(--text-light);
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .form-hint i {
            color: var(--navy-accent);
            font-size: 12px;
        }

        /* Submit Button */
        .btn-submit {
            width: 100%;
            padding: 16px;
            background: var(--gradient-navy);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 800;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 10px;
            box-shadow: 0 8px 25px rgba(30, 90, 140, 0.3);
        }

        .btn-submit:hover {
            background: var(--gradient);
            transform: translateY(-2px);
            box-shadow: 0 12px 35px rgba(30, 90, 140, 0.4);
        }

        .btn-submit:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        /* Alert */
        .alert {
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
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

        .alert i {
            font-size: 18px;
        }

        /* Footer */
        .form-footer {
            margin-top: 25px;
            padding-top: 20px;
            border-top: 2px solid #F1F5F9;
            text-align: center;
        }

        .footer-text {
            font-size: 13px;
            color: var(--text-light);
            line-height: 1.6;
        }

        .footer-highlight {
            color: var(--navy);
            font-weight: 700;
        }

        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding: 20px;
            }

            .login-container {
                flex-direction: column;
            }

            .branding-panel,
            .form-panel {
                padding: 40px 30px;
            }

            .features-list {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .branding-panel,
            .form-panel {
                padding: 30px 20px;
            }

            .form-title h2 {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Left Panel - Branding -->
        <div class="branding-panel">
            <div>
                <div class="logo-wrapper">
                    <div class="logo">
                        <img src="{{ asset('images/logo-simud.png') }}" alt="FILKOM UB">
                    </div>
                    <div class="brand-text">
                        <h1>FILKOM UB</h1>
                        <p>Sistem Undangan Dosen</p>
                    </div>
                </div>

                <div class="system-info">
                    <h2 class="system-title">SIMUD Platform</h2>
                    <p>Platform terintegrasi untuk pengiriman undangan akademik</p>
                    
                    <ul class="features-list">
                        <li><i class="fas fa-bolt"></i>Kirim undangan ke banyak dosen sekaligus</li>
                        <li><i class="fas fa-tasks"></i>Kelola template undangan resmi</li>
                        <li><i class="fas fa-shield-alt"></i>Sistem aman dan terenkripsi</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Right Panel - Form -->
        <div class="form-panel">
            <!-- Tab Toggle -->
            <div class="tab-toggle">
                <button type="button" class="tab-btn active" onclick="switchTab('login')">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
                <button type="button" class="tab-btn" onclick="switchTab('register')">
                    <i class="fas fa-user-plus"></i> Register
                </button>
            </div>

            <div class="form-header">
                <div class="form-title">
                    <h2 id="form-main-title">Masuk ke Dashboard</h2>
                    <p id="form-subtitle">Manajemen sistem undangan akademik</p>
                </div>
            </div>

            <div class="domain-notice">
                <i class="fas fa-exclamation-circle"></i>
                <p><strong>Perhatian:</strong> Gunakan email <strong>@student.ub.ac.id</strong></p>
            </div>

            <!-- Display Errors -->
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

            <div class="forms-container">
                <!-- Login Form -->
                <form method="POST" action="{{ route('login') }}" class="auth-form active" id="login-form">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <div class="input-wrapper">
                            <i class="fas fa-envelope input-icon"></i>
                            <input type="email" 
                                   name="email" 
                                   class="form-input" 
                                   placeholder="contoh@student.ub.ac.id"
                                   value="{{ old('email') }}"
                                   required>
                        </div>
                        <div class="form-hint">
                            <i class="fas fa-info-circle"></i>
                            Gunakan email resmi Universitas Brawijaya
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <div class="input-wrapper">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" 
                                   name="password" 
                                   id="login-password"
                                   class="form-input" 
                                   placeholder="Masukkan password"
                                   required>
                            <button type="button" class="password-toggle" onclick="togglePassword('login-password', this)">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit">
                        <i class="fas fa-sign-in-alt"></i>
                        <span>Login ke Dashboard</span>
                    </button>
                </form>

                <!-- Register Form -->
                <form method="POST" action="{{ route('register') }}" class="auth-form" id="register-form">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap</label>
                        <div class="input-wrapper">
                            <i class="fas fa-user input-icon"></i>
                            <input type="text" 
                                   name="name" 
                                   class="form-input" 
                                   placeholder="Nama lengkap Anda"
                                   value="{{ old('name') }}"
                                   required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">NIM</label>
                        <div class="input-wrapper">
                            <i class="fas fa-id-card input-icon"></i>
                            <input type="text" 
                                   name="nim" 
                                   class="form-input" 
                                   placeholder="Nomor Induk Mahasiswa"
                                   value="{{ old('nim') }}"
                                   required>
                        </div>
                        <div class="form-hint">
                            <i class="fas fa-info-circle"></i>
                            Masukkan NIM lengkap Anda
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <div class="input-wrapper">
                            <i class="fas fa-envelope input-icon"></i>
                            <input type="email" 
                                   name="email" 
                                   class="form-input" 
                                   placeholder="contoh@student.ub.ac.id"
                                   value="{{ old('email') }}"
                                   required>
                        </div>
                        <div class="form-hint">
                            <i class="fas fa-info-circle"></i>
                            Wajib email @student.ub.ac.id
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <div class="input-wrapper">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" 
                                   name="password" 
                                   id="register-password"
                                   class="form-input" 
                                   placeholder="Minimal 8 karakter"
                                   required>
                            <button type="button" class="password-toggle" onclick="togglePassword('register-password', this)">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Konfirmasi Password</label>
                        <div class="input-wrapper">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" 
                                   name="password_confirmation" 
                                   id="register-password-confirm"
                                   class="form-input" 
                                   placeholder="Ketik ulang password"
                                   required>
                            <button type="button" class="password-toggle" onclick="togglePassword('register-password-confirm', this)">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit">
                        <i class="fas fa-user-plus"></i>
                        <span>Daftar Sekarang</span>
                    </button>
                </form>
            </div>

            <!-- Footer -->
            <div class="form-footer">
                <p class="footer-text">
                    <span class="footer-highlight">Sistem Internal Universitas Brawijaya</span><br>
                    © 2025 - SIMUD FILKOM
                </p>
            </div>
        </div>
    </div>

    <script>
        function switchTab(tab) {
            // Toggle tab buttons
            const tabBtns = document.querySelectorAll('.tab-btn');
            tabBtns.forEach(btn => btn.classList.remove('active'));
            event.target.closest('.tab-btn').classList.add('active');

            // Toggle forms
            const loginForm = document.getElementById('login-form');
            const registerForm = document.getElementById('register-form');
            
            if (tab === 'login') {
                loginForm.classList.add('active');
                registerForm.classList.remove('active');
                document.getElementById('form-main-title').textContent = 'Masuk ke Dashboard';
                document.getElementById('form-subtitle').textContent = 'Manajemen sistem undangan akademik';
            } else {
                registerForm.classList.add('active');
                loginForm.classList.remove('active');
                document.getElementById('form-main-title').textContent = 'Daftar Akun Baru';
                document.getElementById('form-subtitle').textContent = 'Buat akun untuk menggunakan SIMUD';
            }
        }

        function togglePassword(inputId, button) {
            const input = document.getElementById(inputId);
            const icon = button.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'fas fa-eye-slash';
            } else {
                input.type = 'password';
                icon.className = 'fas fa-eye';
            }
        }
    </script>
</body>
</html>