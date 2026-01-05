<x-app-layouts title="Login Elearning">
    <style>
        /* --- Skema Warna Biru & Latar Belakang --- */
        :root {
            --primary-blue: #4e8cff;
            --secondary-blue: #3a7bd5;
            --light-gray-bg: #f3f4f6;
            --text-dark: #333e48;
            --text-muted: #8a94a6;
        }

        body {
            background: linear-gradient(135deg, #e0f2ff 0%, #cce0ff 100%);
            min-height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            overflow-x: hidden;
        }

        /* Wrapper utama untuk memaksa konten ke tengah layar */
        .main-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            position: relative;
        }

        /* Elemen dekoratif latar belakang */
        .bg-shape {
            position: absolute;
            background: rgba(78, 140, 255, 0.1);
            border-radius: 50%;
            z-index: 0;
        }
        .shape-1 { width: 100px; height: 100px; top: 10%; left: 5%; animation: float 6s ease-in-out infinite; }
        .shape-2 { width: 150px; height: 150px; bottom: 15%; right: 10%; animation: float 8s ease-in-out infinite reverse; }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(10deg); }
        }

        /* --- Styling Kartu Login --- */
        .login-card {
            border: none;
            border-radius: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            padding: 2.5rem 2rem;
            background: #fff;
            position: relative;
            z-index: 1;
            opacity: 0;
            animation: fadeInUp 0.8s ease-out forwards;
        }

        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        /* Styling Khusus Logo */
        .login-logo {
            max-width: 150px;
            height: auto;
            margin-bottom: 1.5rem;
            display: inline-block;
            filter: drop-shadow(0 4px 6px rgba(0,0,0,0.1));
        }

        .login-title {
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        .login-subtitle {
            color: var(--text-muted);
        }

        /* --- Styling Form Input --- */
        .custom-input-group {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .custom-input {
            background-color: var(--light-gray-bg);
            border: none;
            border-radius: 15px;
            padding: 15px 20px;
            height: auto;
            font-size: 1rem;
            color: var(--text-dark);
            width: 100%;
        }

        .custom-input:focus {
            background-color: #fff;
            box-shadow: 0 0 0 3px rgba(78, 140, 255, 0.2);
            outline: none;
        }

        .input-icon {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            pointer-events: none;
        }

        /* --- Link dan Checkbox --- */
        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        .btn-login-blue {
            background: linear-gradient(to right, var(--primary-blue), var(--secondary-blue));
            border: none;
            border-radius: 15px;
            padding: 15px;
            font-weight: 700;
            font-size: 1.1rem;
            width: 100%;
            color: white;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .btn-login-blue:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(78, 140, 255, 0.4);
            color: white;
        }

        .divider {
            text-align: center;
            margin: 1.5rem 0 0 0;
            position: relative;
        }
        .divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            border-top: 1px solid #eee;
            z-index: 0;
        }
        .divider-icon {
            background: #fff;
            position: relative;
            z-index: 1;
            padding: 0 10px;
            color: var(--text-muted);
        }

        .delay-1 { animation-delay: 0.2s; }
        .delay-2 { animation-delay: 0.4s; }
        .delay-3 { animation-delay: 0.6s; }
        .delay-4 { animation-delay: 0.8s; }
    </style>

    <div class="main-wrapper">

        <div class="bg-shape shape-1"></div>
        <div class="bg-shape shape-2"></div>

        <div class="container">
            <div class="row d-flex justify-content-center">
                <div class="col-12 col-md-8 col-lg-6 col-xl-5">

                    <div class="card login-card">
                        <div class="card-body p-0">

                            {{-- Header Section (LOGO & Title) --}}
                            <div class="login-header animate__animated animate__fadeInDown delay-1">
                                {{-- PERBAIKAN PATH: assets (pakai s) --}}
                                <img src="{{ asset('assets/images/logo/logo-elearning.png') }}"
                                     alt="Logo E-Learning"
                                     class="login-logo animate__animated animate__zoomIn">

                                <h3 class="login-title">E-Learning Space</h3>
                                <p class="login-subtitle">Masuk untuk melanjutkan pembelajaran Anda</p>
                            </div>

                            <x-alert />

                            <form method="POST" action="{{ route('login') }}" class="needs-validation mt-4" novalidate="">
                                @csrf

                                <div class="custom-input-group animate__animated animate__fadeInUp delay-2">
                                    <input id="email" type="email" class="form-control custom-input" name="email"
                                           value="{{ old('email') }}" placeholder="Alamat Email" tabindex="1" required autofocus>
                                    <span class="input-icon">
                                        <i class="fas fa-envelope"></i>
                                    </span>
                                    <div class="invalid-feedback">
                                        Email tidak boleh kosong.
                                    </div>
                                </div>

                                <div class="custom-input-group animate__animated animate__fadeInUp delay-3">
                                    <input id="password" type="password" class="form-control custom-input" name="password"
                                           placeholder="Password" tabindex="2" required>
                                    <span class="input-icon">
                                        <i class="fas fa-lock"></i>
                                    </span>
                                    <div class="invalid-feedback">
                                        Password tidak boleh kosong.
                                    </div>
                                </div>

                                <div class="form-options animate__animated animate__fadeInUp delay-3">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" name="remember" class="custom-control-input form-check-input"
                                               tabindex="3" id="remember-me">
                                        <label class="custom-control-label form-check-label" for="remember-me">Ingat Saya</label>
                                    </div>
                                </div>

                                <div class="form-group animate__animated animate__fadeInUp delay-4">
                                    <button type="submit" class="btn btn-primary btn-block btn-login-blue" tabindex="4">
                                        Masuk Sekarang
                                    </button>
                                </div>
                            </form>

                            <div class="divider animate__animated animate__fadeInUp delay-4">
                                <span class="divider-icon"><i class="fas fa-arrows-alt-h"></i></span>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layouts>
