<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eventos Sociales - Studio Film</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Nunito:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Vite Assets -->
    @vite(['resources/css/styles.css', 'resources/css/facebook-style.css', 'resources/js/script.js'])
</head>
<body class="bg-dark-gray fb-body">
    <!-- HEADER -->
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
                <a href="#"><i class="fa-brands fa-youtube"></i></a>
                <a href="#"><i class="fa-brands fa-instagram"></i></a>
                <a href="#"><i class="fa-brands fa-facebook-f" style="color: #1877F2;"></i></a>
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

    <main class="fb-container" style="margin-top: 80px;">
        <div class="fb-header-section">
            <div class="fb-banner">
                <img src="{{ asset('images/fotoportada_sharp.png') }}" alt="Cover" onerror="this.src='https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&q=80&w=2000'">
            </div>
            
            <div class="fb-profile-container">
                <div class="fb-profile-pic">
                    <img src="{{ asset('images/logo-studio.jpg') }}" alt="Profile" onerror="this.src='https://via.placeholder.com/200/cc0000/ffffff?text=SF'">
                </div>
                <div class="fb-profile-info">
                    <h1>Eventos Sociales - Studio Film <i class="fa-solid fa-circle-check" style="color: #1877F2; font-size: 1.2rem;" title="Página Verificada"></i></h1>
                </div>
                
            </div>

            <div class="fb-tabs">
                <a href="#" class="active">Publicaciones</a>
                <a href="#">Información</a>
                <a href="#">Fotos</a>
                <a href="#">Más <i class="fa-solid fa-caret-down"></i></a>
            </div>
        </div>

        <div class="fb-main-layout container">
            <!-- Left Column -->
            <div class="fb-left-col">
                <div class="fb-box">
                    <h3>Detalles</h3>
                    <p style="margin-bottom: 15px;"><i class="fa-solid fa-circle-info" style="color: #888; margin-right: 10px;"></i> Capturamos la esencia de tus fiestas y celebraciones más importantes. La mejor productora audiovisual en Bolivia.</p>
                    <ul class="fb-details-list">
                        <li><i class="fa-solid fa-briefcase"></i> Página • Producción Audiovisual</li>
                        <li><i class="fa-solid fa-phone"></i> +591 65684556</li>
                    </ul>
                </div>

                <div class="fb-box">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                        <h3>Fotos</h3>
                        <a href="#" style="color: var(--primary); font-weight: 600;">Ver todas las fotos</a>
                    </div>
                    <div class="fb-photos-grid">
                        @foreach($publicaciones->where('tipo', 'imagen')->take(9) as $photo)
                            <img src="{{ asset('storage/' . $photo->archivo) }}" alt="{{ $photo->titulo }}" style="aspect-ratio: 1/1; object-fit: cover; border-radius: 4px;">
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="fb-right-col">
                <div class="fb-box" style="margin-bottom: 20px; padding: 20px;">
                    <h2 style="margin: 0; font-size: 1.8rem; color: white;">Publicaciones</h2>
                </div>

                @forelse($publicaciones as $pub)
                    <!-- Dynamic Post -->
                    <div class="fb-box fb-post" style="padding: 25px; margin-bottom: 25px;">
                        <div class="fb-post-header">
                            <img src="{{ asset('images/logo-studio.jpg') }}" alt="Profile" onerror="this.src='https://via.placeholder.com/60'" style="width: 60px; height: 60px;">
                            <div class="fb-post-info">
                                <h4 style="font-size: 1.2rem;">Eventos Sociales - Studio Film <i class="fa-solid fa-circle-check" style="color: #1877F2;"></i></h4>
                                <span style="font-size: 0.95rem;">{{ $pub->created_at->diffForHumans() }} • <i class="fa-solid fa-earth-americas"></i></span>
                            </div>
                            <i class="fa-solid fa-ellipsis" style="margin-left: auto; color: #888; cursor: pointer; font-size: 1.2rem;"></i>
                        </div>
                        <div class="fb-post-content" style="margin-top: 20px;">
                            <p style="font-size: 1.3rem; margin-bottom: 10px;"><strong>{{ $pub->titulo }}</strong></p>
                            <p style="font-size: 1.1rem; line-height: 1.5;">{{ $pub->descripcion }}</p>
                            @if($pub->tipo === 'imagen')
                                <div class="fb-post-gallery" style="margin-top: 20px;">
                                    <img src="{{ asset('storage/' . $pub->archivo) }}" style="width: 100%; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.3);" alt="{{ $pub->titulo }}">
                                </div>
                            @elseif($pub->tipo === 'pdf')
                                <div style="margin-top: 20px; border-radius: 8px; overflow: hidden; border: 1px solid #333; background: #000;">
                                    <div style="background: #1a1a1a; padding: 10px 20px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #333;">
                                        <span style="font-size: 0.9rem; color: #ccc;"><i class="fa-solid fa-file-pdf" style="color: #ff0000; margin-right: 8px;"></i> Documento PDF</span>
                                        <a href="{{ asset('storage/' . $pub->archivo) }}" target="_blank" style="font-size: 0.8rem; color: #1877F2; text-decoration: none; font-weight: 600;">Ver en pantalla completa <i class="fa-solid fa-up-right-from-square"></i></a>
                                    </div>
                                    <iframe src="{{ asset('storage/' . $pub->archivo) }}#toolbar=0&navpanes=0&scrollbar=0" width="100%" height="500px" style="border: none;"></iframe>
                                </div>
                            @endif
                        </div>
                        <div class="fb-post-stats" style="margin-top: 20px; padding-top: 15px; border-top: 1px solid #333;">
                            <span style="font-size: 1rem;"><i class="fa-solid fa-thumbs-up" style="color: #1877F2;"></i> {{ $pub->vistas }}</span>
                            <span style="font-size: 1rem;">0 comentarios • 0 compartidos</span>
                        </div>
                        <div class="fb-post-actions" style="margin-top: 15px; padding-top: 10px;">
                            <button style="font-size: 1rem; padding: 10px;"><i class="fa-regular fa-thumbs-up"></i> Me gusta</button>
                            <button style="font-size: 1rem; padding: 10px;"><i class="fa-regular fa-message"></i> Comentar</button>
                            <button style="font-size: 1rem; padding: 10px;"><i class="fa-brands fa-whatsapp"></i> Enviar</button>
                            <button style="font-size: 1rem; padding: 10px;"><i class="fa-solid fa-share"></i> Compartir</button>
                        </div>
                    </div>
                @empty
                    <div class="fb-box" style="text-align: center; padding: 20px; color: white;">
                        No hay publicaciones disponibles.
                    </div>
                @endforelse
            </div>
        </div>
    </main>
</body>
</html>
