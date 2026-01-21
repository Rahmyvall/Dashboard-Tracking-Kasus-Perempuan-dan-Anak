<!doctype html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Login Sikap</title>

        <!-- TinyDash CSS -->
        <link rel="stylesheet" href="{{ asset('tinydash/dark/css/simplebar.css') }}">
        <link rel="stylesheet" href="{{ asset('tinydash/dark/css/feather.css') }}">
        <link rel="stylesheet" href="{{ asset('tinydash/dark/css/app-dark.css') }}">

        <!-- Font -->
        <link href="https://fonts.googleapis.com/css2?family=Overpass:wght@300;400;600;700&display=swap"
            rel="stylesheet">

        <style>
            /* =====================
           RESET & GLOBAL
        ===================== */
            html,
            body {
                height: 100%;
                margin: 0;
            }

            body.dark {
                font-family: 'Overpass', sans-serif;
                background: radial-gradient(circle at top, #23265d, #0b0d1a);
                color: #e6e8ff;
                overflow-x: hidden;
            }

            .full-height {
                height: 100vh;
            }

            /* =====================
           LEFT BACKGROUND
        ===================== */
            .login-image {
                background: url("{{ asset('images/login-bg.jpg') }}") center / cover no-repeat;
                height: 100vh;
                position: relative;
            }

            .login-image::after {
                content: "";
                position: absolute;
                inset: 0;
                background: linear-gradient(to bottom right,
                        rgba(20, 24, 60, .45),
                        rgba(8, 10, 30, .9));
            }

            .login-image-content {
                position: relative;
                z-index: 2;
                padding: 80px;
                color: #ffffff;
            }

            .login-image-content h2 {
                font-size: 38px;
                font-weight: 700;
            }

            /* =====================
   THEME TOGGLE BUTTON
===================== */
            .theme-toggle {
                position: absolute;
                top: 18px;
                right: 18px;
                background: transparent;
                border: none;
                font-size: 22px;
                cursor: pointer;
                color: #fff;
                z-index: 10;
                transition: transform .2s ease;
            }


            .theme-toggle:hover {
                transform: scale(1.2);
            }

            /* =====================
   LIGHT MODE
===================== */
            body.light {
                background: #f4f6fb;
                color: #1a1a1a;
            }


            body.light .login-3d {
                transform: rotateX(0deg) rotateY(0deg);
                background: #ffffff;
                box-shadow: 0 25px 60px rgba(0, 0, 0, .15);
            }

            body.light h1,
            body.light h2 {
                color: #111 !important;
            }

            body.light .form-control {
                background: #f1f3f8;
                color: #1a1a1a;
            }

            body.light .form-control::placeholder {
                color: #6c6f8a;
            }

            body.light .btn-3d {
                background: linear-gradient(135deg, #111, #333);
                color: #fff;
            }

            body.light .theme-toggle {
                color: #111;
            }


            /* =====================
           WELCOME TEXT
        ===================== */
            .welcome-animate {
                margin: 20px 0 25px;
                position: relative;
            }

            .typing {
                animation: none;
                font-size: 18px;
                color: #c7ccff;
                animation: fadeSlide 3s infinite;
            }

            .underline-glow {
                width: 140px;
                height: 3px;
                margin-top: 10px;
                background: linear-gradient(90deg, #6c8cff, #9f7bff);
                box-shadow: 0 0 12px rgba(159, 123, 255, .6);
                border-radius: 4px;
            }

            .particles span {
                position: absolute;
                width: 6px;
                height: 6px;
                background: #6c8cff;
                border-radius: 50%;
                opacity: .6;
                animation: floatParticle 6s infinite;
            }

            .particles span:nth-child(1) {
                left: 20%;
            }

            .particles span:nth-child(2) {
                left: 55%;
                animation-delay: 2s;
            }

            .particles span:nth-child(3) {
                left: 80%;
                animation-delay: 4s;
            }

            /* =====================
           WELCOME IMAGE
        ===================== */
            .welcome-image {
                margin-top: 120px;
                text-align: center;
                animation: imageFloat 6s ease-in-out infinite;
            }

            .welcome-image img {
                width: 100%;
                filter: drop-shadow(0 35px 55px rgba(0, 0, 0, .8));
            }

            /* =====================
           LOGIN CARD
        ===================== */
            .login-wrapper {
                max-width: 420px;
                width: 100%;
                padding: 20px;
            }

            .login-error {
                background-color: rgba(255, 80, 80, 0.15);
                color: #ffb3b3;
                border-radius: 12px;
                padding: 10px;
                margin-top: -10px;
                margin-bottom: 10px;
                font-size: 0.9rem;
                text-align: left;
            }


            .perspective {
                perspective: 1200px;
            }

            .login-3d {
                background: linear-gradient(160deg, #171b3f, #0f122b);
                border-radius: 24px;
                padding: 45px;
                box-shadow: 0 30px 70px rgba(0, 0, 0, .65);
                transform: rotateX(0deg) rotateY(0deg);
                transition: none;
                /* hentikan animasi transform */
            }

            /* =====================
           INPUT
        ===================== */
            .form-control {
                background: #0f122b;
                border: none;
                border-radius: 14px;
                color: #e6e8ff;
            }

            .form-control::placeholder {
                color: #9aa0ff;
            }

            .form-control:focus {
                background: #11143a;
                box-shadow: 0 0 0 2px rgba(108, 140, 255, .6);
            }

            /* =====================
           BUTTON
        ===================== */
            .btn-3d {
                background: linear-gradient(135deg, #6c8cff, #9f7bff);
                border-radius: 16px;
                font-weight: 600;
                color: #fff;
                padding: 14px;
                box-shadow: 0 12px 25px rgba(0, 0, 0, .6);
            }

            .btn-3d:hover {
                filter: brightness(1.1);
                transform: translateY(-2px);
            }

            /* =====================
           ALERT
        ===================== */
            .alert-danger {
                background: rgba(255, 80, 80, .15);
                color: #ffb3b3;
                border: none;
                border-radius: 12px;
            }

            /* =====================
           ANIMATION
        ===================== */
            @keyframes fadeSlide {
                0% {
                    opacity: 0;
                    transform: translateY(10px);
                }

                50% {
                    opacity: 1;
                }

                100% {
                    opacity: 0;
                    transform: translateY(-10px);
                }
            }

            @keyframes floatParticle {
                0% {
                    transform: translateY(20px);
                    opacity: 0;
                }

                100% {
                    transform: translateY(-30px);
                    opacity: 0;
                }
            }

            @keyframes imageFloat {

                0%,
                100% {
                    transform: translateY(0);
                }

                50% {
                    transform: translateY(-18px);
                }
            }

            /* =====================
           RESPONSIVE
        ===================== */
            @media (max-width: 768px) {
                .login-3d {
                    transform: none !important;
                }
            }

            @media (prefers-reduced-motion: reduce) {

                .login-3d,
                .welcome-image,
                .typing {
                    animation: none !important;
                    transition: none !important;
                }
            }
        </style>
    </head>

    <body class="dark">

        <div class="container-fluid p-0 full-height">
            <div class="row g-0 h-100">
                <!-- LEFT -->
                <div class="col-lg-6 d-none d-lg-block">
                    <div class="login-image">
                        <div class="login-image-content">
                            <h2>Selamat Datang</h2>
                            <div class="welcome-animate">
                                <span class="typing">Dashboard Tracking Kasus Perempuan dan Anak</span>
                                <div class="underline-glow"></div>
                                <div class="particles"><span></span><span></span><span></span></div>
                            </div>
                            <div class="welcome-image">
                                <img src="{{ asset('tinydash/dark/assets/images/kekerasan.jpg') }}">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT -->
                <div class="col-lg-6 d-flex align-items-center justify-content-center">
                    <div class="login-wrapper">
                        <div class="perspective">
                            <form class="login-3d text-center" id="loginCard" method="POST"
                                action="{{ route('loginProses') }}">
                                @csrf

                                <button type="button" class="theme-toggle" id="themeToggle">🌙</button>

                                <img src="{{ asset('tinydash/dark/assets/images/logo.png') }}" width="120"
                                    class="mb-4">

                                <h1 class="h5 mb-4 text-white">Sign in to Dashboard</h1>

                                <input type="email" name="email" class="form-control form-control-lg mb-1"
                                    placeholder="Email" value="{{ old('email') }}">
                                @if ($errors->has('email'))
                                    <div class="login-error">{{ $errors->first('email') }}</div>
                                @endif

                                <input type="password" name="password" class="form-control form-control-lg mb-1"
                                    placeholder="Password">
                                @if ($errors->has('password'))
                                    <div class="login-error">{{ $errors->first('password') }}</div>
                                @endif


                                <button class="btn btn-3d btn-lg w-100 mt-2">Login</button>

                                @if (session('error'))
                                    <div class="login-error">
                                        {{ session('error') }}
                                    </div>
                                @endif
                            </form>

                        </div>
                    </div>
                </div>

            </div>
        </div>

        <script src="{{ asset('tinydash/dark/js/jquery.min.js') }}"></script>
        <script src="{{ asset('tinydash/dark/js/bootstrap.min.js') }}"></script>
        <script src="{{ asset('sweetalert2/dist/sweetalert2.all.min.js') }}"></script>
        @session('success')
            <script>
                swal({
                    title: "Berhasil!",
                    text: "{{ session('success') }}",
                    icon: "success",
                    button: "OK",
                });
            </script>
        @endsession
        @session('error')
            <script>
                swal({
                    title: "Login Gagal!",
                    text: "{{ session('error') }}",
                    icon: "error",
                    button: "Coba Lagi",
                });
            </script>
        @endsession
        <script>
            const card = document.getElementById("loginCard");
            const wrapper = document.querySelector(".perspective");

            wrapper.addEventListener("mousemove", (e) => {
                const rect = wrapper.getBoundingClientRect();
                const x = e.clientX - rect.left - rect.width / 2;
                const y = e.clientY - rect.top - rect.height / 2;

                const rotateX = (-y / 20);
                const rotateY = (x / 20);

                card.style.transform = `
                    rotateX(${rotateX}deg)
                    rotateY(${rotateY}deg)
                `;
            });

            wrapper.addEventListener("mouseleave", () => {
                card.style.transform = "rotateX(0deg) rotateY(0deg)";
            });
        </script>

        <script>
            const toggleBtn = document.getElementById("themeToggle");
            const body = document.body;

            const savedTheme = localStorage.getItem("theme");
            if (savedTheme) {
                body.classList.remove("dark", "light");
                body.classList.add(savedTheme);
                toggleBtn.textContent = savedTheme === "light" ? "☀️" : "🌙";
            }

            toggleBtn.addEventListener("click", () => {
                const newTheme = body.classList.contains("dark") ? "light" : "dark";
                body.classList.remove("dark", "light");
                body.classList.add(newTheme);
                localStorage.setItem("theme", newTheme);
                toggleBtn.textContent = newTheme === "light" ? "☀️" : "🌙";
            });
        </script>

    </body>

</html>
