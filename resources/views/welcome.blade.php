<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Studio Film | Producción Audiovisual</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Nunito:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome para íconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Vite Assets -->
    @vite(['resources/css/styles.css', 'resources/js/script.js'])
</head>
<body>

    <!-- 1. HEADER / NAVBAR -->
    <header id="header">
        <div class="container header-container">
            <div class="logo">
                <i class="fa-solid fa-clapperboard text-primary"></i>
                <span>STUDIO <span class="text-primary">FILM</span></span>
            </div>
            
            <nav class="navbar">
                <ul class="nav-links">
                    <li><a href="#inicio" class="active">Inicio</a></li>
                    <li><a href="#servicios">Servicios</a></li>
                    <li><a href="#nosotros">Trabajos</a></li>
                    <li><a href="#contacto">Contacto</a></li>
                    @if (Route::has('login'))
                        @auth
                            <li><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                        @else
                            <li><a href="{{ route('login') }}">Acceso</a></li>
                        @endauth
                    @endif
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

    <!-- 2. HERO / BANNER PRINCIPAL -->
    <section id="inicio" class="hero">
        <div class="hero-pattern"></div>
        <div class="hero-diagonal-cut"></div>
        
        <div class="carousel-container">
            <!-- Slide 1 -->
            <div class="slide active">
                <div class="container hero-content">
                    <div class="hero-text fade-in-left">
                        <h1>Atesoramos tus<br><span class="text-primary">momentos más felices</span></h1>
                        <p>Capturamos emociones que durarán para toda la vida con la más alta calidad cinematográfica.</p>
                        <a href="#contacto" class="btn btn-primary">Reserva Ahora</a>
                    </div>
                </div>
            </div>
            
            <!-- Slide 2 -->
            <div class="slide">
                <div class="container hero-content">
                    <div class="hero-text">
                        <h1>Producción<br><span class="text-primary">Audiovisual Profesional</span></h1>
                        <p>Equipos de última generación y un equipo experto para llevar tu proyecto al siguiente nivel.</p>
                    </div>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="slide">
                <div class="container hero-content">
                    <div class="hero-text">
                        <h1>Tu historia<br><span class="text-primary">merece ser contada</span></h1>
                        <p>Desde la conceptualización hasta la postproducción, cuidamos cada detalle de tu visión.</p>
                        <a href="#servicios" class="btn btn-primary">Nuestros Servicios</a>
                    </div>
                </div>
            </div>

            <!-- Controles del carrusel -->
            <button class="carousel-btn prev-btn"><i class="fa-solid fa-chevron-left"></i></button>
            <button class="carousel-btn next-btn"><i class="fa-solid fa-chevron-right"></i></button>

            <div class="carousel-dots">
                <span class="dot active" data-slide="0"></span>
                <span class="dot" data-slide="1"></span>
                <span class="dot" data-slide="2"></span>
            </div>
        </div>

        <div class="hero-image slide-in-right">
            <div class="hero-img-slider">
                <img src="{{ asset('images/boda-pareja.jpg') }}" alt="Boda Pareja 1" class="hero-real-img active">
                <img src="{{ asset('images/foto1.jpg') }}" alt="Boda Pareja 2" class="hero-real-img">
                <img src="{{ asset('images/foto2.jpg') }}" alt="Boda Pareja 3" class="hero-real-img">
                <img src="{{ asset('images/foto3.jpg') }}" alt="Boda Pareja 4" class="hero-real-img">
            </div>
        </div>
    </section>

    <!-- 3. SECCIÓN DE SERVICIOS -->
    <section id="servicios" class="servicios section-padding">
        <div class="container">
            <div class="section-title text-center animate-on-scroll">
                <h2>Nuestros <span class="text-primary">Servicios</span></h2>
                <div class="line-decor"></div>
                <p>Ofrecemos soluciones audiovisuales completas adaptadas a tus necesidades.</p>
            </div>

            <div class="services-grid">
                <div class="service-card animate-on-scroll delay-1" style="padding: 0;">
                    <a href="{{ route('bodas') }}" style="display: block; padding: 40px 30px; height: 100%; text-decoration: none; color: inherit;">
                        <div class="icon-box"><i class="fa-solid fa-video"></i></div>
                        <h3>Filmación de Bodas</h3>
                        <p>Cobertura cinematográfica completa de tu día especial.</p>
                        <span class="btn btn-outline" style="margin-top: 20px; border: 1px solid white; display: inline-block; padding: 6px 15px; border-radius: 20px; font-size: 0.8rem;"><i class="fa-brands fa-youtube" style="color: white; margin-right: 5px;"></i> Ver Videos</span>
                    </a>
                </div>
                <div class="service-card animate-on-scroll delay-2" style="padding: 0;">
                    <a href="{{ route('eventos') }}" style="display: block; padding: 40px 30px; height: 100%; text-decoration: none; color: inherit;">
                        <div class="icon-box"><i class="fa-solid fa-cake-candles"></i></div>
                        <h3>Eventos Sociales</h3>
                        <p>Capturamos la esencia de tus fiestas y celebraciones.</p>
                        <span class="btn btn-outline" style="margin-top: 20px; border: 1px solid white; display: inline-block; padding: 6px 15px; border-radius: 20px; font-size: 0.8rem;"><i class="fa-brands fa-facebook" style="color: white; margin-right: 5px;"></i> Ver Página</span>
                    </a>
                </div>
            </div>
        </div>
    </section>



    <!-- 6. SECCIÓN "NOSOTROS" -->
    <section id="nosotros" class="nosotros section-padding bg-dark-gray pattern-bg">
        <div class="container">
            <div class="nosotros-content">
                <div class="nosotros-text animate-on-scroll">
                    <div class="section-title">
                        <h2>Nuestros <span class="text-primary">Trabajos</span></h2>
                        <div class="line-decor left"></div>
                    </div>
                    <p>En Studio Film, somos apasionados por contar historias. Con más de una década de experiencia, nos hemos consolidado como una productora audiovisual líder, combinando arte y tecnología para crear piezas únicas.</p>
                    <p>Nuestro equipo está formado por cineastas, editores y creativos dedicados a superar tus expectativas en cada fotograma.</p>
                    
                    <div class="stats-container">
                        <div class="stat-box">
                            <h3 class="counter" data-target="15">0</h3>
                            <p>Años Exp.</p>
                        </div>
                        <div class="stat-box">
                            <h3 class="counter" data-target="500">0</h3><span>+</span>
                            <p>Proyectos</p>
                        </div>
                        <div class="stat-box">
                            <h3 class="counter" data-target="300">0</h3><span>+</span>
                            <p>Clientes</p>
                        </div>
                    </div>
                </div>
                
                <div class="nosotros-image animate-on-scroll delay-2">
                    <div class="image-wrapper">
                        <img src="{{ asset('images/nosotros.jpg') }}" alt="Nuestro Equipo" class="nosotros-real-img">
                        <div class="experience-badge">
                            <span class="years">15</span>
                            <span class="text">Años de<br>Excelencia</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. TESTIMONIOS -->
    <section class="testimonios section-padding">
        <div class="container">
            <div class="section-title text-center animate-on-scroll">
                <h2>Lo que dicen <span class="text-primary">nuestros clientes</span></h2>
                <div class="line-decor"></div>
            </div>

            <div class="testimonials-slider animate-on-scroll">
                <div class="testimonial-card">
                    <i class="fa-solid fa-quote-left quote-icon"></i>
                    <p>"El equipo de Studio Film hizo magia en nuestra boda. El video parece una película de Hollywood. 100% recomendados."</p>
                    <div class="client-info">
                        <div class="client-avatar">M</div>
                        <div>
                            <h4>María y José</h4>
                            <span>Bodas</span>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <i class="fa-solid fa-quote-left quote-icon"></i>
                    <p>"Excelente profesionalismo en nuestro video corporativo. Entendieron exactamente la imagen que queríamos proyectar."</p>
                    <div class="client-info">
                        <div class="client-avatar">T</div>
                        <div>
                            <h4>TechNova S.A.</h4>
                            <span>Corporativo</span>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <i class="fa-solid fa-quote-left quote-icon"></i>
                    <p>"Increíble cobertura de nuestro evento anual. Captaron todos los momentos importantes con una calidad excepcional."</p>
                    <div class="client-info">
                        <div class="client-avatar">E</div>
                        <div>
                            <h4>Evento Planner Hub</h4>
                            <span>Eventos Sociales</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 8. CONTACTO -->
    <section id="contacto" class="contacto section-padding bg-dark-gray diagonal-top">
        <div class="container">
            <div class="section-title text-center animate-on-scroll">
                <h2>Ponte en <span class="text-primary">Contacto</span></h2>
                <div class="line-decor"></div>
                <p>¿Listo para empezar tu proyecto? Escríbenos y hagamos magia.</p>
            </div>

            <div class="contacto-grid">
                <div class="contacto-info animate-on-scroll">
                    <div class="info-item">
                        <div class="icon"><i class="fa-solid fa-location-dot"></i></div>
                        <div>
                            <h4>Ubicación</h4>
                            <p>Av. Principal #123, Ciudad Audiovisual</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="icon"><i class="fa-solid fa-envelope"></i></div>
                        <div>
                            <h4>Correo Electrónico</h4>
                            <p>info@studiofilm.com</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="icon"><i class="fa-solid fa-phone"></i></div>
                        <div>
                            <h4>Teléfono / WhatsApp</h4>
                            <p>+591 65684556</p>
                        </div>
                    </div>

                </div>

                <div class="contacto-form animate-on-scroll delay-2">
                    <form id="contactForm">
                        <div class="form-group">
                            <input type="text" placeholder="Tu Nombre" required>
                        </div>
                        <div class="form-group">
                            <input type="email" placeholder="Tu Correo" required>
                        </div>
                        <div class="form-group">
                            <input type="tel" placeholder="Tu Teléfono (ej: 65684556)" required>
                        </div>
                        <div class="form-group">
                            <select required>
                                <option value="" disabled selected>Tipo de Servicio...</option>
                                <option value="boda">Boda</option>
                                <option value="corporativo">Corporativo</option>
                                <option value="evento">Evento Social</option>
                                <option value="otro">Otro</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <textarea placeholder="Cuéntanos sobre tu proyecto..." rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Enviar Mensaje</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- 9. FOOTER -->
    <footer>
        <div class="container footer-container">
            <div class="footer-col brand-col">
                <div class="logo">
                    <i class="fa-solid fa-clapperboard text-primary"></i>
                    <span>STUDIO <span class="text-primary">FILM</span></span>
                </div>
                <p>Productora audiovisual especializada en contar historias memorables con calidad cinematográfica. Tu visión, nuestro lente.</p>
                <div class="social-icons">
                    <a href="#" title="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" title="Instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a href="https://wa.me/65684556" target="_blank" title="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
                    <a href="#" title="YouTube"><i class="fa-brands fa-youtube"></i></a>
                </div>
            </div>
            
            <div class="footer-col links-col">
                <h3>Enlaces Rápidos</h3>
                <ul>
                    <li><a href="#inicio"><i class="fa-solid fa-angle-right"></i> Inicio</a></li>
                    <li><a href="#servicios"><i class="fa-solid fa-angle-right"></i> Servicios</a></li>
                    <li><a href="#nosotros"><i class="fa-solid fa-angle-right"></i> Trabajos</a></li>
                    <li><a href="#contacto"><i class="fa-solid fa-angle-right"></i> Contacto</a></li>
                    @if (Route::has('login'))
                        <li><a href="{{ route('login') }}"><i class="fa-solid fa-angle-right"></i> Acceso Admin</a></li>
                    @endif
                </ul>
            </div>
            
            <div class="footer-col links-col">
                <h3>Servicios</h3>
                <ul>
                    <li><a href="#"><i class="fa-solid fa-angle-right"></i> Bodas</a></li>
                    <li><a href="#"><i class="fa-solid fa-angle-right"></i> Eventos Sociales</a></li>
                </ul>
            </div>
            
            <div class="footer-col contact-col">
                <h3>Contacto</h3>
                <p><i class="fa-solid fa-location-dot"></i> Av. Principal #123</p>
                <p><i class="fa-solid fa-phone"></i> +591 65684556</p>
                <p><i class="fa-solid fa-envelope"></i> info@studiofilm.com</p>
            </div>
        </div>
        
        <div class="footer-bottom">
            <div class="container">
                <p>&copy; {{ date('Y') }} Studio Film. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <!-- Botón flotante WhatsApp -->
    <a href="https://wa.me/65684556" target="_blank" class="whatsapp-float">
        <i class="fa-brands fa-whatsapp"></i>
    </a>

</body>
</html>
 Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <!-- Botón flotante WhatsApp -->
    <a href="https://wa.me/65684556" target="_blank" class="whatsapp-float">
        <i class="fa-brands fa-whatsapp"></i>
    </a>

</body>
</html>
