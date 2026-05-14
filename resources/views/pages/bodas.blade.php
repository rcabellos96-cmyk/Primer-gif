@extends('layouts.app')

@section('title', 'Filmación de Bodas - Studio Film')

@section('body-class', 'bg-dark-gray')

@push('styles')
    @vite(['resources/css/youtube-style.css'])
@endpush

@section('content')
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
                <!-- Video 1 -->
                <div class="yt-video-card">
                    <div class="yt-thumb-container">
                        <img src="{{ asset('images/foto1.jpg') }}" alt="Video" class="yt-thumb" onerror="this.src='https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&fit=crop&q=80&w=600'">
                        <span class="yt-duration">15:24</span>
                    </div>
                    <div class="yt-video-details">
                        <h3 class="yt-video-title">La Boda de María y Juan | Highlights Cinematicos 4K</h3>
                        <div class="yt-video-meta">
                            <span>15 K visualizaciones</span>
                            <span>•</span>
                            <span>hace 2 días</span>
                        </div>
                    </div>
                </div>

                <!-- Video 2 -->
                <div class="yt-video-card">
                    <div class="yt-thumb-container">
                        <img src="{{ asset('images/foto2.jpg') }}" alt="Video" class="yt-thumb" onerror="this.src='https://images.unsplash.com/photo-1520854221256-17451cc331bf?auto=format&fit=crop&q=80&w=600'">
                        <span class="yt-duration">08:45</span>
                    </div>
                    <div class="yt-video-details">
                        <h3 class="yt-video-title">Sesión Pre-Boda en la Montaña | Ana y Carlos</h3>
                        <div class="yt-video-meta">
                            <span>42 K visualizaciones</span>
                            <span>•</span>
                            <span>hace 1 semana</span>
                        </div>
                    </div>
                </div>

                <!-- Video 3 -->
                <div class="yt-video-card">
                    <div class="yt-thumb-container">
                        <img src="{{ asset('images/foto3.jpg') }}" alt="Video" class="yt-thumb" onerror="this.src='https://images.unsplash.com/photo-1469334031218-e382a71b716b?auto=format&fit=crop&q=80&w=600'">
                        <span class="yt-duration">22:10</span>
                    </div>
                    <div class="yt-video-details">
                        <h3 class="yt-video-title">Detalles y Preparativos | Boda Vintage en el Campo</h3>
                        <div class="yt-video-meta">
                            <span>8.5 K visualizaciones</span>
                            <span>•</span>
                            <span>hace 2 semanas</span>
                        </div>
                    </div>
                </div>

                <!-- Video 4 -->
                <div class="yt-video-card">
                    <div class="yt-thumb-container">
                        <img src="https://images.unsplash.com/photo-1519225421980-715cb0215aed?auto=format&fit=crop&q=80&w=600" alt="Video" class="yt-thumb">
                        <span class="yt-duration">12:30</span>
                    </div>
                    <div class="yt-video-details">
                        <h3 class="yt-video-title">El Primer Baile | Emocionante momento de la noche</h3>
                        <div class="yt-video-meta">
                            <span>112 K visualizaciones</span>
                            <span>•</span>
                            <span>hace 1 mes</span>
                        </div>
                    </div>
                </div>
                
                 <!-- Video 5 -->
                 <div class="yt-video-card">
                    <div class="yt-thumb-container">
                        <img src="https://images.unsplash.com/photo-1606800052052-a08af7148866?auto=format&fit=crop&q=80&w=600" alt="Video" class="yt-thumb">
                        <span class="yt-duration">05:15</span>
                    </div>
                    <div class="yt-video-details">
                        <h3 class="yt-video-title">Making Of: Detrás de cámaras de una Boda</h3>
                        <div class="yt-video-meta">
                            <span>50 K visualizaciones</span>
                            <span>•</span>
                            <span>hace 2 meses</span>
                        </div>
                    </div>
                </div>

                 <!-- Video 6 -->
                 <div class="yt-video-card">
                    <div class="yt-thumb-container">
                        <img src="https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&fit=crop&q=80&w=600" alt="Video" class="yt-thumb">
                        <span class="yt-duration">18:00</span>
                    </div>
                    <div class="yt-video-details">
                        <h3 class="yt-video-title">Boda de Ensueño en la Playa | Andrea y Luis</h3>
                        <div class="yt-video-meta">
                            <span>300 K visualizaciones</span>
                            <span>•</span>
                            <span>hace 5 meses</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
