<!-- FOOTER -->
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
                <li><a href="{{ url('/') }}#inicio"><i class="fa-solid fa-angle-right"></i> Inicio</a></li>
                <li><a href="{{ url('/') }}#servicios"><i class="fa-solid fa-angle-right"></i> Servicios</a></li>
                <li><a href="{{ url('/') }}#nosotros"><i class="fa-solid fa-angle-right"></i> Trabajos</a></li>
                <li><a href="{{ url('/') }}#contacto"><i class="fa-solid fa-angle-right"></i> Contacto</a></li>
                <li><a href="{{ route('login') }}"><i class="fa-solid fa-angle-right"></i> Acceso Admin</a></li>
            </ul>
        </div>
        
        <div class="footer-col links-col">
            <h3>Servicios</h3>
            <ul>
                <li><a href="{{ route('bodas') }}"><i class="fa-solid fa-angle-right"></i> Bodas</a></li>
                <li><a href="{{ route('eventos') }}"><i class="fa-solid fa-angle-right"></i> Eventos Sociales</a></li>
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
