<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Login Pengguna - SMP Djojoredjo</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html, body {
            width: 100%;
            min-height: 100dvh;
            overflow-x: hidden;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(120deg, #137a64 0%, #1c8e75 48%, #34a289 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            width: 660px;
            height: 660px;
            border-radius: 50%;
            border: 56px solid rgba(255, 255, 255, 0.08);
            left: -240px;
            bottom: -260px;
            pointer-events: none;
        }

        body::after {
            content: '';
            position: fixed;
            width: 520px;
            height: 520px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.12);
            right: -130px;
            top: -150px;
            filter: blur(8px);
            pointer-events: none;
        }

        .login-shell {
            width: 100%;
            max-width: 1180px;
            min-height: 620px;
            background: #7fd1c3;
            border: 4px solid #dce9e6;
            border-radius: 56px;
            box-shadow:
                inset 0 2px 0 rgba(17, 24, 39, 0.35),
                0 28px 70px rgba(4, 38, 31, 0.35);
            display: flex;
            flex-direction: row;
            overflow: hidden;
            position: relative;
            z-index: 2;
        }

        .left-panel-shadow {
            width: 46%;
            position: relative;
            display: flex;
            flex-shrink: 0;
            filter: drop-shadow(10px 0 18px rgba(5, 46, 37, 0.32));
        }

        .left-panel {
            width: 100%;
            background: #177862;
            color: #ffffff;
            padding: 38px 46px 36px 36px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            text-align: center;
            clip-path: url(#panelCurveClip);
            -webkit-clip-path: url(#panelCurveClip);
        }

        .school-top {
            font-size: 44px;
            font-weight: 800;
            letter-spacing: 6px;
            line-height: 1.05;
        }

        .logo-box {
            width: 220px;
            height: 220px;
            margin: 6px 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-box img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            filter: drop-shadow(0 8px 14px rgba(0, 0, 0, 0.22));
        }

        .school-bottom {
            width: 100%;
            max-width: 340px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .school-name {
            font-size: 40px;
            font-weight: 800;
            letter-spacing: 2.5px;
            line-height: 1.1;
            word-break: break-word;
        }

        .divider-book {
            width: 100%;
            max-width: 310px;
            display: flex;
            align-items: center;
            gap: 14px;
            margin-top: 12px;
            color: #ffffff;
            font-size: 18px;
        }

        .divider-book span {
            height: 1.5px;
            flex: 1;
            background: rgba(255, 255, 255, 0.85);
        }

        .right-panel {
            width: 54%;
            min-width: 0;
            padding: 44px 64px 44px 44px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-header {
            display: flex;
            align-items: center;
            gap: 18px;
            margin-bottom: 22px;
        }

        .header-icon {
            font-size: 44px;
            color: #5b6d69;
            flex-shrink: 0;
        }

        .form-title {
            font-size: 40px;
            font-weight: 700;
            color: #5b6d69;
            line-height: 1.08;
        }

        .form-subtitle {
            font-size: 15px;
            font-weight: 600;
            color: #5b6d69;
            margin-top: 4px;
        }

        .alert-box {
            background: #fff1f2;
            border: 1.5px solid #fda4af;
            color: #9f1239;
            border-radius: 16px;
            padding: 11px 15px;
            margin-bottom: 16px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 13px;
            line-height: 1.4;
        }

        .alert-box strong {
            display: block;
            font-size: 13px;
            margin-bottom: 2px;
        }

        .lock-box {
            background: #fffbeb;
            border: 1.5px solid #fcd34d;
            color: #92400e;
            border-radius: 16px;
            padding: 11px 15px;
            margin-bottom: 16px;
            display: none;
            align-items: flex-start;
            gap: 10px;
            font-size: 13px;
            line-height: 1.4;
        }

        .lock-box.is-active {
            display: flex;
        }

        .status-box {
            background: #ecfdf5;
            border: 1.5px solid #6ee7b7;
            color: #065f46;
            border-radius: 16px;
            padding: 10px 14px;
            margin-bottom: 16px;
            font-size: 13px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            color: #ffffff;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 7px;
            padding-left: 4px;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon-left {
            position: absolute;
            left: 20px;
            color: #4b5563;
            font-size: 17px;
            pointer-events: none;
        }

        .form-control {
            width: 100%;
            height: 52px;
            padding: 0 48px 0 50px;
            background: #edf8f6;
            color: #1f2937;
            border: 2px solid #111827;
            border-radius: 999px;
            font-size: 15px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s, opacity 0.2s;
        }

        .form-control::placeholder {
            color: #8c9b98;
        }

        .form-control:focus {
            border-color: #0e5848;
            box-shadow: 0 0 0 3px rgba(23, 120, 98, 0.22);
        }

        .form-control:disabled {
            opacity: 0.65;
            cursor: not-allowed;
        }

        .form-control.is-invalid {
            border-color: #e11d48;
        }

        .toggle-btn {
            position: absolute;
            right: 12px;
            width: 36px;
            height: 36px;
            background: none;
            border: none;
            color: #111827;
            font-size: 17px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .form-options {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 10px;
            font-size: 13px;
            color: #465854;
            padding: 0 4px;
            margin-bottom: 22px;
        }

        .form-options label {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            min-height: 28px;
        }

        .btn-submit {
            width: 100%;
            height: 54px;
            background: #187761;
            color: #ffffff;
            border: none;
            border-radius: 999px;
            font-size: 16px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 8px 18px rgba(10, 62, 50, 0.25);
            transition: background 0.2s, transform 0.15s, opacity 0.2s;
        }

        .btn-submit:hover:not(:disabled) {
            background: #115c4b;
        }

        .btn-submit:active:not(:disabled) {
            transform: scale(0.99);
        }

        .btn-submit:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            background: #4b6b63;
        }

        @media (max-width: 900px) {
            body {
                align-items: flex-start;
                padding: 14px 12px 24px;
            }

            .login-shell {
                flex-direction: column;
                max-width: 520px;
                min-height: auto;
                border-width: 3px;
                border-radius: 30px;
            }

            .left-panel-shadow {
                width: 100%;
                filter: none;
            }

            .left-panel {
                width: 100%;
                clip-path: none;
                -webkit-clip-path: none;
                border-radius: 0 0 48px 48px;
                padding: 24px 20px 22px;
                gap: 8px;
                box-shadow: 0 6px 18px rgba(6, 52, 42, 0.18);
            }

            .school-top {
                font-size: 26px;
                letter-spacing: 4px;
            }

            .logo-box {
                width: 120px;
                height: 120px;
                margin: 2px 0;
            }

            .school-name {
                font-size: 24px;
                letter-spacing: 2px;
            }

            .divider-book {
                max-width: 220px;
                margin-top: 8px;
                font-size: 15px;
            }

            .right-panel {
                width: 100%;
                padding: 24px 20px 28px;
            }

            .form-header {
                gap: 12px;
                margin-bottom: 18px;
            }

            .header-icon {
                font-size: 28px;
            }

            .form-title {
                font-size: 24px;
            }

            .form-subtitle {
                font-size: 13px;
            }

            .form-group {
                margin-bottom: 14px;
            }

            .form-group label {
                font-size: 14px;
            }

            .form-control {
                height: 48px;
                font-size: 16px;
                padding: 0 46px 0 44px;
            }

            .input-icon-left {
                left: 16px;
                font-size: 15px;
            }

            .form-options {
                margin-bottom: 16px;
                font-size: 12.5px;
            }

            .btn-submit {
                height: 48px;
                font-size: 15px;
            }
        }

        @media (max-width: 380px) {
            body {
                padding: 10px 8px 18px;
            }

            .right-panel {
                padding: 20px 14px 24px;
            }

            .form-title {
                font-size: 21px;
            }

            .school-name {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>
    <svg width="0" height="0" style="position:absolute;pointer-events:none;" aria-hidden="true">
        <defs>
            <clipPath id="panelCurveClip" clipPathUnits="objectBoundingBox">
                <path d="M 0,0.08
                         Q 0,0 0.12,0
                         L 0.42,0
                         C 0.78,0 0.98,0.22 0.99,0.52
                         C 1.00,0.78 0.92,0.98 0.74,1.00
                         L 0.12,1.00
                         Q 0,1.00 0,0.92
                         Z" />
            </clipPath>
        </defs>
    </svg>

    <div class="login-shell">
        <div class="left-panel-shadow">
            <div class="left-panel">
                <div class="school-top">SMP</div>

                <div class="logo-box">
                    <img src="{{ asset('images/logo_smp_djojoredjo.jpeg') }}" alt="Logo SMP Djojoredjo">
                </div>

                <div class="school-bottom">
                    <div class="school-name">DJOJOREDJO</div>
                    <div class="divider-book">
                        <span></span>
                        <i class="fa-solid fa-book-open"></i>
                        <span></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="right-panel">
            <div class="form-header">
                <i class="fa-solid fa-user-group header-icon"></i>
                <div>
                    <h1 class="form-title">Login Pengguna</h1>
                    <p class="form-subtitle">Silahkan masuk untuk melanjutkan</p>
                </div>
            </div>

            @if (session('status'))
                <div class="status-box">
                    {{ session('status') }}
                </div>
            @endif

            @php
                $serverLockSeconds = (int) session('login_lock_seconds', 0);
            @endphp

            <div id="lockBox" class="lock-box" role="status" aria-live="polite" data-server-lock-seconds="{{ $serverLockSeconds }}">
                <i class="fa-solid fa-clock" style="margin-top: 2px;"></i>
                <div>
                    <strong>Terlalu Banyak Percobaan Login Gagal</strong>
                    <span id="lockMessage">Percobaan login gagal 5 kali berturut-turut. Silakan tunggu 60 detik sebelum mencoba lagi.</span>
                </div>
            </div>

            @if ($errors->any())
                @php
                    $errText = strtolower($errors->first());
                    $simpleMessage = (str_contains($errText, 'credential') || str_contains($errText, 'match') || str_contains($errText, 'password') || str_contains($errText, 'email'))
                        ? 'Wrong email or password. Please check and try again.'
                        : $errors->first();
                @endphp
                <div class="alert-box" role="alert" data-login-failed="1">
                    <i class="fa-solid fa-circle-exclamation" style="margin-top: 2px;"></i>
                    <div>
                        <strong>Login Failed</strong>
                        <span>{{ $simpleMessage }}</span>
                    </div>
                </div>
            @endif

            <form id="loginForm" method="POST" action="{{ route('login') }}" novalidate>
                @csrf

                <div class="form-group">
                    <label for="email">Username</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-user-check input-icon-left"></i>
                        <input id="email"
                               type="email"
                               name="email"
                               value="{{ old('email') }}"
                               autocomplete="username"
                               required
                               autofocus
                               placeholder="masukan id"
                               class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}">
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-lock input-icon-left"></i>
                        <input id="password"
                               type="password"
                               name="password"
                               autocomplete="current-password"
                               required
                               placeholder="password"
                               class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}">
                        <button type="button" id="togglePassword" class="toggle-btn" aria-label="Show or hide password">
                            <i class="fa-regular fa-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="form-options">
                    <label for="remember_me">
                        <input id="remember_me" type="checkbox" name="remember">
                        <span>Ingat saya</span>
                    </label>
                </div>

                <button type="submit" id="btnSubmit" class="btn-submit">
                    <i class="fa-solid fa-right-to-bracket"></i>
                    <span id="btnSubmitText">MASUK</span>
                </button>
            </form>
        </div>
    </div>

    <script>
        const toggleBtn = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const emailInput = document.getElementById('email');
        const eyeIcon = document.getElementById('eyeIcon');
        const loginForm = document.getElementById('loginForm');
        const btnSubmit = document.getElementById('btnSubmit');
        const btnSubmitText = document.getElementById('btnSubmitText');
        const lockBox = document.getElementById('lockBox');
        const lockMessage = document.getElementById('lockMessage');

        if (toggleBtn && passwordInput && eyeIcon) {
            toggleBtn.addEventListener('click', function () {
                const isPwd = passwordInput.getAttribute('type') === 'password';
                passwordInput.setAttribute('type', isPwd ? 'text' : 'password');
                eyeIcon.classList.toggle('fa-eye', !isPwd);
                eyeIcon.classList.toggle('fa-eye-slash', isPwd);
            });
        }

        const MAX_FAILED_ATTEMPTS = 5;
        const COOLDOWN_SECONDS = 60;
        const STORAGE_FAIL_KEY = 'smp_djojoredjo_login_fails';
        const STORAGE_LOCK_UNTIL_KEY = 'smp_djojoredjo_login_lock_until';

        let countdownTimer = null;

        function getFailedCount() {
            const val = parseInt(sessionStorage.getItem(STORAGE_FAIL_KEY) || '0', 10);
            return Number.isNaN(val) ? 0 : val;
        }

        function setFailedCount(count) {
            sessionStorage.setItem(STORAGE_FAIL_KEY, String(Math.max(0, count)));
        }

        function getLockUntil() {
            const val = parseInt(sessionStorage.getItem(STORAGE_LOCK_UNTIL_KEY) || '0', 10);
            return Number.isNaN(val) ? 0 : val;
        }

        function setLockUntil(timestampMs) {
            if (timestampMs > 0) {
                sessionStorage.setItem(STORAGE_LOCK_UNTIL_KEY, String(timestampMs));
            } else {
                sessionStorage.removeItem(STORAGE_LOCK_UNTIL_KEY);
            }
        }

        function setFormLocked(locked, remainingSec = 0) {
            if (emailInput) emailInput.disabled = locked;
            if (passwordInput) passwordInput.disabled = locked;
            if (toggleBtn) toggleBtn.disabled = locked;
            if (btnSubmit) btnSubmit.disabled = locked;

            if (lockBox) {
                lockBox.classList.toggle('is-active', locked);
            }

            if (locked) {
                if (lockMessage) {
                    lockMessage.textContent = 'Percobaan login gagal ' + MAX_FAILED_ATTEMPTS + ' kali berturut-turut. Silakan tunggu ' + remainingSec + ' detik sebelum mencoba lagi.';
                }
                if (btnSubmitText) {
                    btnSubmitText.textContent = 'TUNGGU ' + remainingSec + 'D';
                }
            } else {
                if (btnSubmitText) {
                    btnSubmitText.textContent = 'MASUK';
                }
            }
        }

        function startCountdownIfLocked() {
            if (countdownTimer) {
                clearInterval(countdownTimer);
                countdownTimer = null;
            }

            const updateState = () => {
                const now = Date.now();
                const lockUntil = getLockUntil();
                const remainingMs = lockUntil - now;

                if (remainingMs > 0) {
                    const remainingSec = Math.ceil(remainingMs / 1000);
                    setFormLocked(true, remainingSec);
                } else {
                    setLockUntil(0);
                    setFailedCount(0);
                    setFormLocked(false, 0);
                    if (countdownTimer) {
                        clearInterval(countdownTimer);
                        countdownTimer = null;
                    }
                }
            };

            updateState();

            if (getLockUntil() > Date.now()) {
                countdownTimer = setInterval(updateState, 500);
            }
        }

        const serverLockSec = parseInt(lockBox?.dataset.serverLockSeconds || '0', 10) || 0;
        const currentLockUntil = getLockUntil();

        if (serverLockSec > 0) {
            const targetLockUntil = Date.now() + serverLockSec * 1000;
            if (targetLockUntil > currentLockUntil) {
                setLockUntil(targetLockUntil);
            }
            setFailedCount(0);
        } else if (currentLockUntil <= Date.now()) {
            const loginFailedAlert = document.querySelector('[data-login-failed="1"]');
            if (loginFailedAlert) {
                const nextFails = getFailedCount() + 1;
                if (nextFails >= MAX_FAILED_ATTEMPTS) {
                    setLockUntil(Date.now() + COOLDOWN_SECONDS * 1000);
                    setFailedCount(0);
                } else {
                    setFailedCount(nextFails);
                }
            }
        }

        if (loginForm) {
            loginForm.addEventListener('submit', function (e) {
                if (getLockUntil() > Date.now()) {
                    e.preventDefault();
                    startCountdownIfLocked();
                }
            });
        }

        startCountdownIfLocked();
    </script>
</body>
</html>