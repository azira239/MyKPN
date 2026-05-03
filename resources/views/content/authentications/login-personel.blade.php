<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Sistem Personel</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
* { box-sizing: border-box; margin: 0; padding: 0; }

html, body {
    min-height: 100vh;
    font-family: 'Poppins', Arial, sans-serif;
    color: #1e293b;
    overflow-x: hidden;
    background: #f8fafc;
}

/* ANIMATED ABSTRACT BACKGROUND */
.bg-animation {
    position: fixed;
    inset: 0;
    overflow: hidden;
    z-index: 0;
    pointer-events: none;
}

.abstract {
    position: absolute;
    border-radius: 50%;
    opacity: 0.08;
}

.abstract-1 {
    width: 500px;
    height: 500px;
    background: linear-gradient(135deg, #2563eb, #7c3aed);
    top: -120px;
    right: -100px;
    animation: drift1 18s ease-in-out infinite alternate;
}

.abstract-2 {
    width: 400px;
    height: 400px;
    background: linear-gradient(135deg, #0ea5e9, #2563eb);
    bottom: -80px;
    left: -80px;
    animation: drift2 20s ease-in-out infinite alternate;
}

.abstract-3 {
    width: 250px;
    height: 250px;
    background: linear-gradient(135deg, #7c3aed, #ec4899);
    top: 40%;
    left: 55%;
    animation: drift3 15s ease-in-out infinite alternate;
}

/* FLOATING GEOMETRIC SHAPES */
.geo {
    position: absolute;
    opacity: 0.12;
    animation: float 12s ease-in-out infinite;
}

.geo-ring {
    width: 80px;
    height: 80px;
    border: 3px solid #2563eb;
    border-radius: 50%;
    top: 15%;
    left: 10%;
    animation-duration: 14s;
}

.geo-square {
    width: 50px;
    height: 50px;
    border: 3px solid #7c3aed;
    border-radius: 10px;
    top: 25%;
    right: 12%;
    animation-duration: 16s;
    animation-delay: 2s;
}

.geo-dot-1 {
    width: 14px;
    height: 14px;
    background: #2563eb;
    border-radius: 50%;
    top: 60%;
    left: 8%;
    animation-duration: 10s;
    animation-delay: 1s;
}

.geo-dot-2 {
    width: 10px;
    height: 10px;
    background: #7c3aed;
    border-radius: 50%;
    top: 18%;
    left: 42%;
    animation-duration: 11s;
    animation-delay: 3s;
}

.geo-dot-3 {
    width: 12px;
    height: 12px;
    background: #0ea5e9;
    border-radius: 50%;
    bottom: 22%;
    right: 15%;
    animation-duration: 13s;
    animation-delay: 5s;
}

.geo-triangle {
    width: 0;
    height: 0;
    border-left: 25px solid transparent;
    border-right: 25px solid transparent;
    border-bottom: 43px solid #0ea5e9;
    opacity: 0.08;
    bottom: 30%;
    left: 20%;
    animation-duration: 17s;
    animation-delay: 4s;
}

.geo-cross {
    width: 30px;
    height: 30px;
    position: absolute;
    top: 70%;
    right: 25%;
    animation-duration: 15s;
    animation-delay: 6s;
}

.geo-cross::before,
.geo-cross::after {
    content: '';
    position: absolute;
    background: #7c3aed;
    border-radius: 2px;
}

.geo-cross::before {
    width: 100%;
    height: 3px;
    top: 50%;
    transform: translateY(-50%);
}

.geo-cross::after {
    width: 3px;
    height: 100%;
    left: 50%;
    transform: translateX(-50%);
}

/* SUBTLE GRID PATTERN */
.bg-animation::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image:
        radial-gradient(circle, #cbd5e1 1px, transparent 1px);
    background-size: 40px 40px;
    opacity: 0.35;
}

@keyframes drift1 {
    0%   { transform: translate(0, 0) scale(1); }
    50%  { transform: translate(50px, 30px) scale(1.08); }
    100% { transform: translate(-30px, 60px) scale(0.95); }
}

@keyframes drift2 {
    0%   { transform: translate(0, 0) scale(1); }
    50%  { transform: translate(-40px, -30px) scale(1.1); }
    100% { transform: translate(50px, -20px) scale(0.92); }
}

@keyframes drift3 {
    0%   { transform: translate(0, 0) scale(1); }
    50%  { transform: translate(30px, -50px) scale(1.12); }
    100% { transform: translate(-50px, 30px) scale(0.9); }
}

@keyframes float {
    0%   { transform: translateY(0) rotate(0deg); }
    33%  { transform: translateY(-18px) rotate(8deg); }
    66%  { transform: translateY(10px) rotate(-5deg); }
    100% { transform: translateY(0) rotate(0deg); }
}

/* PAGE LAYOUT */
.page {
    position: relative;
    z-index: 2;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

.login-wrapper {
    flex: 1;
    width: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 40px 20px;
}

.login-area {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 1050px;
    max-width: 100%;
    gap: 10px;
}

/* CHARACTER IMAGE */
.character {
    width: 380px;
    max-width: 40%;
    margin-right: -60px;
    z-index: 3;
    animation: floatCharacter 4s ease-in-out infinite;
    filter: drop-shadow(0 20px 40px rgba(37, 99, 235, 0.18));
}

@keyframes floatCharacter {
    0%   { transform: translateY(0); }
    50%  { transform: translateY(-16px); }
    100% { transform: translateY(0); }
}

/* LOGIN CARD */
.login-box {
    width: 460px;
    z-index: 2;
    background: #ffffff;
    padding: 44px 38px 36px;
    border-radius: 24px;
    box-shadow:
        0 4px 6px rgba(0, 0, 0, 0.04),
        0 20px 50px rgba(37, 99, 235, 0.08);
    border: 1px solid #e2e8f0;
}

.login-header {
    text-align: center;
    margin-bottom: 28px;
}

.login-logo {
    width: 56px;
    height: 56px;
    margin: 0 auto 14px;
    background: linear-gradient(135deg, #2563eb, #7c3aed);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 8px 20px rgba(37, 99, 235, 0.25);
}

.login-logo svg {
    width: 28px;
    height: 28px;
    fill: #ffffff;
}

.login-box h1 {
    font-size: 26px;
    font-weight: 800;
    color: #0f172a;
    margin: 0 0 6px;
    letter-spacing: -0.5px;
}

.login-box .subtitle {
    font-size: 14px;
    color: #64748b;
    margin: 0;
    font-weight: 400;
}

/* TABS */
.tabs {
    display: flex;
    gap: 6px;
    margin-bottom: 24px;
    background: #f1f5f9;
    padding: 5px;
    border-radius: 14px;
}

.tab-btn {
    flex: 1;
    padding: 12px;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    font-weight: 600;
    font-size: 14px;
    font-family: 'Poppins', Arial, sans-serif;
    transition: all 0.25s ease;
    letter-spacing: -0.2px;
}

.tab-btn.active {
    background: #ffffff;
    color: #2563eb;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
}

.tab-btn:not(.active) {
    background: transparent;
    color: #64748b;
}

.tab-btn:hover:not(.active) {
    color: #334155;
    background: rgba(255, 255, 255, 0.5);
}

/* FORM */
.form-card { display: none; }

.form-card.active {
    display: block;
    animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to   { opacity: 1; transform: translateY(0); }
}

.input-group {
    position: relative;
    margin-bottom: 16px;
}

.input-group .input-icon {
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    width: 18px;
    height: 18px;
    color: #94a3b8;
    pointer-events: none;
}

.input-group input {
    width: 100%;
    padding: 15px 46px 15px 46px;
    border-radius: 12px;
    border: 1.5px solid #e2e8f0;
    outline: none;
    font-size: 14px;
    font-family: 'Poppins', Arial, sans-serif;
    background: #f8fafc;
    color: #1e293b;
    transition: all 0.2s ease;
}

.input-group input:focus {
    border-color: #2563eb;
    background: #ffffff;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

.input-group input::placeholder {
    color: #94a3b8;
}

.password-toggle {
    position: absolute;
    right: 14px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    cursor: pointer;
    color: #94a3b8;
    padding: 4px;
    display: flex;
    align-items: center;
    transition: color 0.2s;
}

.password-toggle:hover {
    color: #64748b;
}

.login-btn {
    width: 100%;
    padding: 15px;
    border: none;
    border-radius: 12px;
    background: linear-gradient(135deg, #2563eb, #4f46e5);
    color: #ffffff;
    font-weight: 700;
    font-size: 15px;
    font-family: 'Poppins', Arial, sans-serif;
    cursor: pointer;
    transition: all 0.3s ease;
    letter-spacing: -0.2px;
    margin-top: 4px;
    box-shadow: 0 4px 14px rgba(37, 99, 235, 0.3);
}

.login-btn:hover {
    background: linear-gradient(135deg, #1d4ed8, #4338ca);
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
}

.login-btn:active {
    transform: translateY(0);
    box-shadow: 0 2px 8px rgba(37, 99, 235, 0.3);
}

/* ERROR */
.error {
    background: #fef2f2;
    color: #dc2626;
    padding: 12px 16px;
    border-radius: 12px;
    margin-bottom: 20px;
    font-size: 13px;
    font-weight: 500;
    border: 1px solid #fecaca;
    display: flex;
    align-items: center;
    gap: 10px;
}

.error-icon {
    width: 18px;
    height: 18px;
    flex-shrink: 0;
}

/* FOOTER */
.footer {
    position: relative;
    z-index: 2;
    width: 100%;
    background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 40%, #1e40af 100%);
    color: #ffffff;
    text-align: center;
    padding: 18px 20px;
    font-size: 13px;
    line-height: 1.6;
}

.footer-inner {
    max-width: 800px;
    margin: 0 auto;
}

.footer strong {
    font-size: 14px;
    font-weight: 600;
    letter-spacing: 0.3px;
}

.footer .footer-note {
    color: rgba(255, 255, 255, 0.6);
    font-size: 12px;
    margin-top: 4px;
}

.footer .footer-note em {
    color: rgba(255, 255, 255, 0.8);
    font-style: normal;
    font-weight: 500;
}

/* RESPONSIVE */
@media (max-width: 900px) {
    .login-wrapper {
        padding: 30px 20px;
    }

    .login-area {
        width: 100%;
        justify-content: center;
    }

    .character {
        display: none;
    }

    .login-box {
        width: 100%;
        max-width: 440px;
        padding: 36px 28px 30px;
    }

    .login-box h1 {
        font-size: 24px;
    }

    .geo-ring,
    .geo-square,
    .geo-triangle,
    .geo-cross {
        display: none;
    }
}

@media (max-width: 480px) {
    .login-box {
        padding: 30px 22px 26px;
        border-radius: 20px;
    }

    .tabs {
        gap: 4px;
    }

    .footer {
        padding: 14px 16px;
        font-size: 12px;
    }
}
</style>
</head>

<body>

<!-- ANIMATED ABSTRACT BACKGROUND -->
<div class="bg-animation">
    <div class="abstract abstract-1"></div>
    <div class="abstract abstract-2"></div>
    <div class="abstract abstract-3"></div>
    <div class="geo geo-ring"></div>
    <div class="geo geo-square"></div>
    <div class="geo geo-dot-1"></div>
    <div class="geo geo-dot-2"></div>
    <div class="geo geo-dot-3"></div>
    <div class="geo geo-triangle"></div>
    <div class="geo geo-cross"></div>
</div>

<div class="page">

    <main class="login-wrapper">
        <div class="login-area">

            <img
                src="{{ asset('assets/img/illustrations/login_image_2.png') }}"
                class="character"
                alt="Login Sistem Personel"
            >

            <section class="login-box">
                <div class="login-header">
                    <div class="login-logo">
                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/>
                        </svg>
                    </div>
                    <h1>Sistem Personel</h1>
                    <p class="subtitle">Sila pilih jenis login untuk meneruskan</p>
                </div>

                @if ($errors->any())
                    <div class="error">
                        <svg class="error-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="15" y1="9" x2="9" y2="15"/>
                            <line x1="9" y1="9" x2="15" y2="15"/>
                        </svg>
                        {{ $errors->first() }}
                    </div>
                @endif

                <div class="tabs">
                    <button type="button" class="tab-btn active" onclick="showForm('staff', this)">
                        Pengguna
                    </button>
                    <button type="button" class="tab-btn" onclick="showForm('admin', this)">
                        Pentadbir
                    </button>
                </div>

                <!-- STAFF FORM -->
                <form method="POST" action="{{ route('login.process') }}" id="staff" class="form-card active">
                    @csrf
                    <input type="hidden" name="login_type" value="staff">

                    <div class="input-group">
                        <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="16" rx="2"/>
                            <line x1="7" y1="9" x2="17" y2="9"/>
                            <line x1="7" y1="13" x2="13" y2="13"/>
                        </svg>
                        <input
                            type="text"
                            name="mykad"
                            placeholder="No Kad Pengenalan"
                            maxlength="12"
                            pattern="[0-9]{12}"
                            inputmode="numeric"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                            required
                        >
                    </div>

                    <button type="submit" class="login-btn">
                        Log Masuk Pengguna
                    </button>
                </form>

                <!-- ADMIN FORM -->
                <form method="POST" action="{{ route('login.process') }}" id="admin" class="form-card">
                    @csrf
                    <input type="hidden" name="login_type" value="admin">

                    <div class="input-group">
                        <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="16" rx="2"/>
                            <line x1="7" y1="9" x2="17" y2="9"/>
                            <line x1="7" y1="13" x2="13" y2="13"/>
                        </svg>
                        <input
                            type="text"
                            name="nokp"
                            placeholder="No Kad Pengenalan"
                            maxlength="12"
                            pattern="[0-9]{12}"
                            inputmode="numeric"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                            required
                        >
                    </div>

                    <div class="input-group">
                        <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0110 0v4"/>
                        </svg>
                        <input
                            type="password"
                            name="password"
                            id="adminPassword"
                            placeholder="Kata Laluan"
                            required
                        >
                        <button type="button" class="password-toggle" onclick="togglePassword()">
                            <svg id="eyeIcon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>

                    <button type="submit" class="login-btn">
                        Log Masuk Pentadbir
                    </button>
                </form>

            </section>

        </div>
    </main>

    <footer class="footer">
        <div class="footer-inner">
            <strong>&copy; 2026 &mdash; Kementerian Perpaduan Negara</strong>
            <div class="footer-note">
                Paparan terbaik menggunakan <em>Google Chrome</em> atau <em>Mozilla Firefox</em> terkini &bull; 1024 &times; 768 px
            </div>
        </div>
    </footer>

</div>

<script>
function showForm(type, button) {
    document.querySelectorAll('.form-card').forEach(function(form) {
        form.classList.remove('active');
    });
    document.querySelectorAll('.tab-btn').forEach(function(btn) {
        btn.classList.remove('active');
    });
    document.getElementById(type).classList.add('active');
    button.classList.add('active');
}

function togglePassword() {
    var input = document.getElementById('adminPassword');
    var icon = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>';
    } else {
        input.type = 'password';
        icon.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
    }
}
</script>

</body>
</html>
