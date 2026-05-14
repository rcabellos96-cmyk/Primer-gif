<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - Studio Film</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Nunito:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Vite Assets -->
    @vite(['resources/css/styles.css', 'resources/js/script.js'])
</head>
<body class="login-page">
    <!-- HEADER / NAVBAR -->
    <header id="header">
        <div class="container header-container">
            <div class="logo">
                <i class="fa-solid fa-clapperboard text-primary"></i>
                <span>STUDIO <span class="text-primary">FILM</span></span>
            </div>
            
            <nav class="navbar">
                <ul class="nav-links">
                    <li><a href="{{ url('/') }}">Volver al Inicio</a></li>
                </ul>
            </nav>

            <div class="menu-toggle">
                <i class="fa-solid fa-bars"></i>
            </div>
        </div>
    </header>

    <div class="login-wrapper">
        <div class="login-top-bar">
            <a href="{{ url('/') }}" class="login-close"><i class="fa-solid fa-xmark"></i></a>
        </div>
        
        <!-- Contenido del Formulario -->
        <div class="login-content">
            <div class="login-logo-container">
                <img src="{{ asset('images/logo-studio.jpg') }}" alt="Studio Film Logo" class="login-logo">
            </div>

            <!-- Session Status -->
            @if (session('status'))
                <div class="mb-4 font-medium text-sm text-green-600">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="mb-4 text-sm text-red-600">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <!-- Input Email -->
                <div class="login-input-group">
                    <div class="input-icon-box">
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                    <input type="email" name="email" placeholder="Correo Electrónico" value="{{ old('email') }}" required autofocus autocomplete="username">
                </div>
                
                <!-- Input Contraseña -->
                <div class="login-input-group">
                    <div class="input-icon-box">
                        <i class="fa-solid fa-lock"></i>
                    </div>
                    <input type="password" id="loginPassword" name="password" placeholder="*************" required autocomplete="current-password">
                    <i class="fa-regular fa-eye toggle-pwd" id="togglePwdBtn" style="cursor: pointer;"></i>
                </div>
                
                <!-- Opciones (Recordarme, Olvidó) -->
                <div class="login-extras">
                    <label class="remember-me">
                        <input type="checkbox" name="remember"> Recordarme
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="forgot-pwd">¿Olvidaste tu contraseña?</a>
                    @endif
                </div>
                
                <!-- Botón -->
                <button type="submit" class="login-submit-btn">INICIAR SESIÓN <i class="fa-solid fa-arrow-right"></i></button>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Lógica para mostrar/ocultar contraseña
            const togglePwdBtn = document.getElementById('togglePwdBtn');
            const loginPassword = document.getElementById('loginPassword');

            if (togglePwdBtn && loginPassword) {
                togglePwdBtn.addEventListener('click', function() {
                    // Cambiar tipo de input
                    const type = loginPassword.getAttribute('type') === 'password' ? 'text' : 'password';
                    loginPassword.setAttribute('type', type);
                    
                    // Cambiar el icono (ojo)
                    this.classList.toggle('fa-eye');
                    this.classList.toggle('fa-eye-slash');
                });
            }
        });
    </script>
</body>
</html>
