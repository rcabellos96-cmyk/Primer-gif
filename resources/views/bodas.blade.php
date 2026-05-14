<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Filmación de Bodas - Studio Film</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Nunito:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Vite Assets -->
    @vite(['resources/css/styles.css', 'resources/css/youtube-style.css', 'resources/js/script.js'])
</head>
<body class="bg-dark-gray">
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

            <div class="social-icons" style="display: flex; align-items: center;">
                <a href="#"><i class="fa-brands fa-youtube" style="color: #FF0000;"></i></a>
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

    <main class="yt-container" style="margin-top: 80px;">
        <!-- YT Banner -->
        <div class="yt-banner">
            <img src="{{ asset('images/fotoportada_sharp.png') }}" alt="Banner Bodas" onerror="this.src='https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&q=80&w=2000'">
        </div>

        <!-- YT Profile Section -->
        <div class="container">
            <div class="yt-profile-section">
                <img src="{{ asset('images/logo-studio.jpg') }}" alt="Logo" class="yt-avatar" onerror="this.src='https://via.placeholder.com/150/cc0000/ffffff?text=SF'">
                <div class="yt-channel-info">
                    <h1>Filmación de Bodas - Studio Film <i class="fa-solid fa-circle-check" style="font-size: 1.1rem; color: #aaaaaa; margin-left: 5px;" title="Canal Verificado"></i></h1>
                    <div class="yt-stats">
                        <span>@StudioFilmBodas</span>
                        <span>•</span>
                        <span>125 K suscriptores</span>
                        <span>•</span>
                        <span>45 vídeos</span>
                    </div>
                    <p class="yt-desc">Capturando el mejor día de tu vida con estilo cinematográfico. Recuerdos inolvidables y edición profesional de la más alta calidad. 💍✨ <a href="#">...más</a></p>
                    <div class="yt-subscribe-btn">
                    </div>
                </div>
            </div>

            <!-- YT Tabs -->
            <div class="yt-tabs">
                <a href="#" class="active">Vídeos</a>
                <a href="#">Shorts</a>
                <a href="#">En directo</a>
                <i class="fa-solid fa-magnifying-glass" style="margin-left: 20px; color: var(--text-sec); cursor: pointer; padding-top: 5px;"></i>
            </div>

            <!-- YT Filter Pills -->
            <div class="yt-filters">
                <button class="yt-pill active">Más recientes</button>
                <button class="yt-pill">Populares</button>
            </div>

            <!-- YT Videos Grid -->
            <div class="yt-videos-grid">
                @forelse($publicaciones as $pub)
                    <div class="yt-video-card" onmouseenter="playPreview(this)" onmouseleave="stopPreview(this)">
                        <div class="yt-thumb-container" style="position: relative; overflow: hidden; background: #000;">
                            @if($pub->tipo === 'video')
                                <!-- Video Preview Element -->
                                <video class="preview-video" muted preload="none" style="width: 100%; height: 180px; object-fit: cover; display: none;">
                                    <source src="{{ asset('storage/' . $pub->archivo) }}" type="video/mp4">
                                </video>
                                <!-- Static Thumbnail (Optional, using first frame or placeholder) -->
                                <div class="yt-thumb static-placeholder" style="background: #333; display: flex; align-items: center; justify-content: center; height: 180px;">
                                    <i class="fa-solid fa-play" style="font-size: 40px; color: rgba(255,255,255,0.5);"></i>
                                </div>
                            @elseif($pub->tipo === 'imagen')
                                <img src="{{ asset('storage/' . $pub->archivo) }}" alt="{{ $pub->titulo }}" class="yt-thumb">
                            @else
                                <div class="yt-thumb" style="background: #333; display: flex; align-items: center; justify-content: center; height: 180px;">
                                    <i class="fa-solid fa-file-pdf" style="font-size: 50px; color: #ff0000;"></i>
                                </div>
                            @endif
                            <span class="yt-duration">{{ $pub->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="yt-video-details">
                            <h3 class="yt-video-title">{{ $pub->titulo }}</h3>
                            <div class="yt-video-meta">
                                <span>{{ $pub->vistas }} visualizaciones</span>
                                <span>•</span>
                                <span>{{ $pub->created_at->format('d/m/Y') }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <p style="color: white; grid-column: 1/-1; text-align: center;">No hay videos disponibles en este momento.</p>
                @endforelse
            </div>
        </div>
    </main>

    <script>
        function playPreview(card) {
            const video = card.querySelector('.preview-video');
            const placeholder = card.querySelector('.static-placeholder');
            
            if (video) {
                video.style.display = 'block';
                if (placeholder) placeholder.style.display = 'none';
                
                video.currentTime = 0;
                video.play().catch(error => console.log("Auto-play blocked or error:", error));

                // Detener a los 4 segundos y volver a empezar (loop de 4s)
                video.ontimeupdate = function() {
                    if (video.currentTime >= 4) {
                        video.currentTime = 0;
                    }
                };
            }
        }

        function stopPreview(card) {
            const video = card.querySelector('.preview-video');
            const placeholder = card.querySelector('.static-placeholder');
            
            if (video) {
                video.pause();
                video.currentTime = 0;
                video.style.display = 'none';
                if (placeholder) placeholder.style.display = 'flex';
            }
        }
    </script>
</body>
</html>
