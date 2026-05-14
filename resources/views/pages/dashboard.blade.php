@extends('layouts.dashboard')

@section('title', 'Admin Dashboard - Studio Film')

@section('content')
    <!-- POST CREATOR -->
    <div class="dash-content-wrapper">
        <h2 class="dash-title">Crear publicación</h2>
        
        <div class="creator-grid">
            
            <!-- FORMULARIO IZQUIERDO -->
            <div class="creator-form box-panel">
                <div class="form-section">
                    <label>Publicar en</label>
                    <select class="dash-select">
                        <option>Facebook e Instagram - Studio Film Oficial</option>
                        <option>Solo Facebook</option>
                        <option>Solo Instagram</option>
                    </select>
                </div>

                <div class="form-section">
                    <label>Contenido multimedia</label>
                    <p class="helper-text">Comparte fotos o un video de tus últimos trabajos cinematográficos.</p>
                    <div class="media-buttons">
                        <button type="button" class="btn btn-outline"><i class="fa-regular fa-image"></i> Agregar foto</button>
                        <button type="button" class="btn btn-outline"><i class="fa-solid fa-video"></i> Agregar video</button>
                    </div>
                </div>

                <div class="form-section">
                    <label>Detalles de la publicación</label>
                    <div class="textarea-wrapper">
                        <textarea rows="6" placeholder="¿Qué vas a compartir hoy con tu audiencia?"></textarea>
                        <div class="textarea-tools">
                            <i class="fa-solid fa-font" title="Formato"></i>
                            <i class="fa-regular fa-face-smile" title="Emojis"></i>
                            <i class="fa-solid fa-hashtag" title="Hashtags"></i>
                        </div>
                    </div>
                </div>

                <div class="creator-footer">
                    <div class="toggle-switch">
                        <input type="checkbox" id="promo">
                        <label for="promo">Promocionar publicación</label>
                    </div>
                    <div class="action-buttons">
                        <button type="button" class="btn btn-ghost">Cancelar</button>
                        <button type="button" class="btn btn-outline">Programar</button>
                        <button type="button" class="btn btn-primary">Publicar</button>
                    </div>
                </div>
            </div>

            <!-- VISTA PREVIA DERECHA -->
            <div class="creator-preview box-panel">
                <div class="preview-header">
                    <label>Vista previa del feed</label>
                    <div class="preview-toggles">
                        <i class="fa-brands fa-facebook active" title="Vista Facebook"></i>
                        <i class="fa-brands fa-instagram" title="Vista Instagram"></i>
                    </div>
                </div>

                <div class="preview-card">
                    <div class="post-header">
                        <img src="{{ asset('images/logo-studio.jpg') }}" alt="Logo" onerror="this.src='https://via.placeholder.com/40'">
                        <div class="post-info">
                            <h4>Studio Film Oficial</h4>
                            <span>Hace un momento <i class="fa-solid fa-earth-americas"></i></span>
                        </div>
                    </div>
                    
                    <div class="post-text">
                        <div class="placeholder-line width-80"></div>
                        <div class="placeholder-line width-50"></div>
                    </div>

                    <div class="post-image-placeholder">
                        <i class="fa-regular fa-image"></i>
                    </div>

                    <div class="post-actions">
                        <span><i class="fa-regular fa-thumbs-up"></i> Me gusta</span>
                        <span><i class="fa-regular fa-comment"></i> Comentar</span>
                        <span><i class="fa-solid fa-share"></i> Compartir</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
