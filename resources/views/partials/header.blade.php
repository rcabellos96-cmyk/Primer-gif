<!-- HEADER / NAVBAR -->
<header id="header">
    <div class="container header-container">
        <div class="logo">
            <i class="fa-solid fa-clapperboard text-primary"></i>
            <span>STUDIO <span class="text-primary">FILM</span></span>
        </div>
        
        <nav class="navbar">
            <ul class="nav-links">
                <li><a href="{{ url('/') }}#inicio" class="{{ Request::is('/') ? 'active' : '' }}">Inicio</a></li>
                <li><a href="{{ url('/') }}#servicios">Servicios</a></li>
                <li><a href="{{ url('/') }}#nosotros">Trabajos</a></li>
                <li><a href="{{ url('/') }}#contacto">Contacto</a></li>
            </ul>
        </nav>

        <div class="social-icons" style="display: flex; align-items: center;">
            <a href="#"><i class="fa-brands fa-youtube"></i></a>
            <a href="#"><i class="fa-brands fa-instagram"></i></a>
            <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="https://wa.me/65684556" target="_blank"><i class="fa-brands fa-whatsapp"></i></a>
            <button class="theme-toggle" title="Cambiar Tema">
                <i class="fa-solid fa-sun"></i>
            </button>
        </div>

        <div class="menu-toggle">
            <i class="fa-solid fa-bars"></i>
        </div>
    </div>
</header>
