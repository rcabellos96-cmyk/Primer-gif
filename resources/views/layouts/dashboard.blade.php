<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard - Studio Film')</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Nunito:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    @vite(['resources/css/app.css', 'resources/css/styles.css', 'resources/js/app.js'])
    
    @stack('styles')
</head>
<body class="dashboard-body">

    <div class="dash-layout">
        
        <!-- OVERLAY PARA MENÚ MÓVIL -->
        <div class="dash-overlay" id="dashOverlay"></div>

        <!-- SIDEBAR -->
        <aside class="dash-sidebar" id="dashSidebar">
            <div class="dash-logo">
                <i class="fa-solid fa-clapperboard"></i>
                <span>STUDIO FILM</span>
            </div>
            
            <ul class="dash-nav">
                <li class="{{ Request::is('dashboard') ? 'active' : '' }}">
                    <a href="{{ route('dashboard') }}"><i class="fa-solid fa-pen-to-square"></i> Crear Publicación</a>
                </li>
                <li class="{{ Request::is('contenido') ? 'active' : '' }}">
                    <a href="{{ route('contenido') }}"><i class="fa-solid fa-list"></i> Contenido</a>
                </li>
                <li><a href="#"><i class="fa-solid fa-chart-pie"></i> Resumen</a></li>
                <li><a href="#"><i class="fa-solid fa-images"></i> Galerías</a></li>
                <li><a href="#"><i class="fa-solid fa-gear"></i> Ajustes</a></li>
                <li style="margin-top: auto;">
                    <a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> Volver al sitio</a>
                </li>
            </ul>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="dash-main">
            <!-- TOP BAR -->
            <div class="dash-topbar">
                <div class="dash-menu-toggle" id="dashMenuToggle">
                    <i class="fa-solid fa-bars"></i>
                </div>
                <div class="dash-search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" placeholder="Buscar...">
                </div>
                <div class="dash-user">
                    <div class="notification">
                        <i class="fa-regular fa-bell"></i>
                        <span class="badge">3</span>
                    </div>
                    <div class="user-profile dropdown">
                        <img src="{{ asset('images/logo-studio.jpg') }}" alt="User" onerror="this.src='https://via.placeholder.com/40'">
                        <span>Admin <i class="fa-solid fa-chevron-down"></i></span>
                        
                        <div class="dropdown-menu">
                            <a href="{{ route('login') }}"><i class="fa-solid fa-arrow-right-from-bracket"></i> Cerrar sesión</a>
                        </div>
                    </div>
                </div>
            </div>

            @yield('content')
        </main>
    </div>

    <!-- Script para Menú Responsivo -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const dashMenuToggle = document.getElementById('dashMenuToggle');
            const dashSidebar = document.getElementById('dashSidebar');
            const dashOverlay = document.getElementById('dashOverlay');

            if (dashMenuToggle && dashSidebar && dashOverlay) {
                function toggleMenu() {
                    dashSidebar.classList.toggle('active');
                    dashOverlay.classList.toggle('active');
                }

                dashMenuToggle.addEventListener('click', toggleMenu);
                dashOverlay.addEventListener('click', toggleMenu);
            }
        });
    </script>
    
    @stack('scripts')
</body>
</html>
