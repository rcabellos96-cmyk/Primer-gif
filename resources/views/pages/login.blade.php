@extends('layouts.app')

@section('title', 'Login - Studio Film')

@section('body-class', 'login-page')

@push('styles')
    <style>
        .login-logo-container {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 25px;
        }
        .login-logo {
            display: block;
            margin: 0 auto;
        }
        .login-submit-btn {
            display: flex !important;
            justify-content: center;
            align-items: center;
            margin: 20px auto 0 auto !important;
            width: fit-content;
        }
    </style>
@endpush

@section('content')
    <div class="login-wrapper">
        <!-- Contenido del Formulario -->
        <div class="login-content">
            <div class="login-logo-container">
                <a href="{{ route('home') }}">
                    <img src="{{ asset('images/logo-studio.jpg') }}" alt="Studio Film Logo" class="login-logo">
                </a>
            </div>

            
            <form action="{{ route('dashboard') }}">
                <!-- Input Usuario -->
                <div class="login-input-group">
                    <div class="input-icon-box">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <input type="text" placeholder="Usuario" required>
                </div>
                
                <!-- Input Contraseña -->
                <div class="login-input-group">
                    <div class="input-icon-box">
                        <i class="fa-solid fa-lock"></i>
                    </div>
                    <input type="password" id="loginPassword" placeholder="*************" required>
                    <i class="fa-regular fa-eye toggle-pwd" id="togglePwdBtn"></i>
                </div>
                
                <!-- Opciones (Recordarme, Olvidó) -->
                <div class="login-extras">
                    <label class="remember-me">
                        <input type="checkbox"> Recordarme
                    </label>
                    <a href="#" class="forgot-pwd">¿Olvidaste tu contraseña?</a>
                </div>
                
                <!-- Botón -->
                <button type="submit" class="login-submit-btn">INICIAR SESIÓN <i class="fa-solid fa-arrow-right"></i></button>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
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
@endpush
