@extends('layouts.app')

@section('title', 'Eventos Sociales - Studio Film')

@section('body-class', 'bg-dark-gray fb-body')

@push('styles')
    @vite(['resources/css/facebook-style.css'])
@endpush

@section('content')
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
                    <p>848 mil seguidores • 48 seguidos</p>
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
                        <img src="{{ asset('images/foto1.jpg') }}" onerror="this.src='https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=300'">
                        <img src="{{ asset('images/foto2.jpg') }}" onerror="this.src='https://images.unsplash.com/photo-1530103862676-de8892ebe6bd?w=300'">
                        <img src="{{ asset('images/foto3.jpg') }}" onerror="this.src='https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?w=300'">
                        <img src="{{ asset('images/boda-pareja.jpg') }}" onerror="this.src='https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=300'">
                        <img src="https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?w=300">
                        <img src="https://images.unsplash.com/photo-1519671482749-fd09be7ccebf?w=300">
                        <img src="https://images.unsplash.com/photo-1505236858219-8359eb29e329?w=300">
                        <img src="https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?w=300">
                        <img src="https://images.unsplash.com/photo-1429962714451-bb934ecdc4ec?w=300">
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="fb-right-col">
                <div class="fb-box" style="margin-bottom: 20px;">
                    <h3>Publicaciones</h3>
                    <div class="fb-post-filters">
                        <button class="fb-filter-btn"><i class="fa-solid fa-sliders"></i> Filtros</button>
                    </div>
                </div>

                <!-- Post 1 -->
                <div class="fb-box fb-post">
                    <div class="fb-post-header">
                        <img src="{{ asset('images/logo-studio.jpg') }}" alt="Profile" onerror="this.src='https://via.placeholder.com/50'">
                        <div class="fb-post-info">
                            <h4>Eventos Sociales - Studio Film <i class="fa-solid fa-circle-check" style="color: #1877F2;"></i></h4>
                            <span>14 min • <i class="fa-solid fa-earth-americas"></i></span>
                        </div>
                        <i class="fa-solid fa-ellipsis" style="margin-left: auto; color: #888; cursor: pointer;"></i>
                    </div>
                    <div class="fb-post-content">
                        <p>¡LA FIESTA YA ESTÁ AQUÍ! 🎉✨ Revive los mejores momentos de la celebración de anoche. Un ambiente espectacular y recuerdos para toda la vida. 📸💙 ... <b>Ver más</b></p>
                        <div class="fb-post-gallery layout-3">
                            <img src="{{ asset('images/foto1.jpg') }}" onerror="this.src='https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=600'">
                            <img src="{{ asset('images/foto2.jpg') }}" onerror="this.src='https://images.unsplash.com/photo-1530103862676-de8892ebe6bd?w=600'">
                            <img src="{{ asset('images/foto3.jpg') }}" onerror="this.src='https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?w=600'">
                        </div>
                    </div>
                    <div class="fb-post-stats">
                        <span><i class="fa-solid fa-thumbs-up" style="color: #1877F2;"></i> <i class="fa-solid fa-heart" style="color: #ff3b3b;"></i> 114</span>
                        <span>2 comentarios • 2 compartidos</span>
                    </div>
                    <div class="fb-post-actions">
                        <button><i class="fa-regular fa-thumbs-up"></i> Me gusta</button>
                        <button><i class="fa-regular fa-message"></i> Comentar</button>
                        <button><i class="fa-brands fa-whatsapp"></i> Enviar</button>
                        <button><i class="fa-solid fa-share"></i> Compartir</button>
                    </div>
                </div>

                <!-- Post 2 -->
                <div class="fb-box fb-post">
                    <div class="fb-post-header">
                        <img src="{{ asset('images/logo-studio.jpg') }}" alt="Profile" onerror="this.src='https://via.placeholder.com/50'">
                        <div class="fb-post-info">
                            <h4>Eventos Sociales - Studio Film <i class="fa-solid fa-circle-check" style="color: #1877F2;"></i></h4>
                            <span>1 h • <i class="fa-solid fa-earth-americas"></i></span>
                        </div>
                        <i class="fa-solid fa-ellipsis" style="margin-left: auto; color: #888; cursor: pointer;"></i>
                    </div>
                    <div class="fb-post-content">
                        <p>¡LA CELEBRACIÓN YA ESTÁ AQUÍ! 🥳🥂 Compartimos la galería de este gran evento. Profesionalismo y calidad en cada toma. ... <b>Ver más</b></p>
                        <div class="fb-post-gallery layout-4">
                            <img src="https://images.unsplash.com/photo-1511578314322-379afb476865?w=600">
                            <img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=600">
                            <img src="https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?w=600">
                            <div class="img-more">
                                <img src="https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?w=600">
                                <span>+6</span>
                            </div>
                        </div>
                    </div>
                    <div class="fb-post-stats">
                        <span><i class="fa-solid fa-thumbs-up" style="color: #1877F2;"></i> 892</span>
                        <span>45 comentarios • 12 compartidos</span>
                    </div>
                    <div class="fb-post-actions">
                        <button><i class="fa-regular fa-thumbs-up"></i> Me gusta</button>
                        <button><i class="fa-regular fa-message"></i> Comentar</button>
                        <button><i class="fa-brands fa-whatsapp"></i> Enviar</button>
                        <button><i class="fa-solid fa-share"></i> Compartir</button>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
