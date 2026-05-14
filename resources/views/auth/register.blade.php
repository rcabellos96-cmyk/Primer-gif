<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Registro - Studio Film</title>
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

            <h2 style="color: white; text-align: center; margin-bottom: 20px; font-family: var(--font-heading); font-size: 1.5rem;">CREAR CUENTA</h2>

            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="mb-4 text-sm text-red-600">
                    <ul style="list-style: none; padding: 0;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf
                
                <!-- Input Nombre -->
                <div class="login-input-group">
                    <div class="input-icon-box">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <input type="text" name="name" placeholder="Nombre Completo" value="{{ old('name') }}" required autofocus autocomplete="name">
                </div>

                <!-- Input Email -->
                <div class="login-input-group">
                    <div class="input-icon-box">
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                    <input type="email" name="email" placeholder="Correo Electrónico" value="{{ old('email') }}" required autocomplete="username">
                </div>
                
                <!-- Input Contraseña -->
                <div class="login-input-group">
                    <div class="input-icon-box">
                        <i class="fa-solid fa-lock"></i>
                    </div>
                    <input type="password" name="password" placeholder="Contraseña" required autocomplete="new-password">
                </div>

                <!-- Confirmar Contraseña -->
                <div class="login-input-group">
                    <div class="input-icon-box">
                        <i class="fa-solid fa-shield"></i>
                    </div>
                    <input type="password" name="password_confirmation" placeholder="Confirmar Contraseña" required autocomplete="new-password">
                </div>
                
                <div class="login-extras" style="justify-content: center;">
                    <a href="{{ route('login') }}" class="forgot-pwd">¿Ya tienes una cuenta? Inicia sesión</a>
                </div>
                
                <!-- Botón -->
                <button type="submit" class="login-submit-btn">REGISTRARSE <i class="fa-solid fa-user-plus"></i></button>
            </form>
        </div>
    </div>
</body>
</html>
