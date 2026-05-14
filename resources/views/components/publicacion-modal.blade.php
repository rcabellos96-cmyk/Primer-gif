<div id="createPublicacionModal" class="dash-modal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.8); overflow-y: auto;">
    <div class="dash-modal-content box-panel" style="background: var(--dark-gray); margin: 2% auto; padding: 25px; width: 90%; max-width: 900px; max-height: 90vh; display: flex; flex-direction: column; border-radius: 12px; color: white; border: 1px solid #333; box-shadow: 0 10px 25px rgba(0,0,0,0.5);">
        <div class="modal-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #333; padding-bottom: 15px; flex-shrink: 0;">
            <h2 class="dash-title" style="margin: 0; font-size: 1.5rem;">Nueva Publicación</h2>
            <span class="close-modal" style="cursor: pointer; font-size: 28px; color: #888; line-height: 1;">&times;</span>
        </div>

        <form action="{{ route('publicaciones.store') }}" method="POST" enctype="multipart/form-data" style="display: flex; flex-direction: column; flex-grow: 1; overflow: hidden;">
            @csrf
            <div class="modal-body-scroll" style="overflow-y: auto; padding-right: 10px; flex-grow: 1;">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
                    
                    <!-- Columna Izquierda: Información Principal -->
                    <div class="col-left">
                        <div class="form-section" style="margin-bottom: 15px;">
                            <label style="display: block; margin-bottom: 5px; font-size: 0.9rem; font-weight: 600;">Título de la Publicación *</label>
                            <input type="text" name="titulo" placeholder="Ej: Boda Cinematográfica" class="dash-input" style="width: 100%; padding: 10px; border-radius: 6px; background: #1a1a1a; border: 1px solid #333; color: white;" required>
                        </div>

                        <div class="form-section" style="margin-bottom: 15px;">
                            <label style="display: block; margin-bottom: 5px; font-size: 0.9rem; font-weight: 600;">Descripción / Detalles</label>
                            <textarea name="descripcion" rows="5" placeholder="Detalles del trabajo..." class="dash-input" style="width: 100%; padding: 10px; border-radius: 6px; background: #1a1a1a; border: 1px solid #333; color: white; resize: vertical;"></textarea>
                        </div>
                    </div>

                    <!-- Columna Derecha: Configuración y Archivo -->
                    <div class="col-right">
                        <div class="form-section" style="margin-bottom: 15px;">
                            <label style="display: block; margin-bottom: 5px; font-size: 0.9rem; font-weight: 600;">Categoría *</label>
                            <select name="categoria_id" class="dash-select" style="width: 100%; padding: 10px; border-radius: 6px; background: #1a1a1a; border: 1px solid #333; color: white;" required>
                                <option value="">-- Seleccionar --</option>
                                @foreach($categorias as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->nombre }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-section" style="margin-bottom: 15px;">
                            <label style="display: block; margin-bottom: 5px; font-size: 0.9rem; font-weight: 600;">Tipo de Contenido *</label>
                            <select id="pub_tipo" name="tipo" class="dash-select" style="width: 100%; padding: 10px; border-radius: 6px; background: #1a1a1a; border: 1px solid #333; color: white;" required>
                                <option value="imagen">Imagen (Foto)</option>
                                <option value="video">Video (Highlight)</option>
                                <option value="pdf">Documento PDF</option>
                                <option value="otro">Otro</option>
                            </select>
                        </div>

                        <div class="form-section" style="margin-bottom: 15px; background: #111; padding: 15px; border-radius: 8px; border: 2px dashed #333; text-align: center;">
                            <label style="display: block; margin-bottom: 10px; font-size: 0.9rem; font-weight: 600;">Subir Archivo *</label>
                            <input type="file" name="archivo" style="width: 100%; font-size: 0.8rem;" required>
                        </div>

                        <div class="form-section">
                            <label style="display: block; margin-bottom: 5px; font-size: 0.9rem; font-weight: 600;">Visibilidad</label>
                            <select name="estado" class="dash-select" style="width: 100%; padding: 10px; border-radius: 6px; background: #1a1a1a; border: 1px solid #333; color: white;">
                                <option value="1">Público</option>
                                <option value="0">Borrador</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer" style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px; border-top: 1px solid #333; padding-top: 20px; flex-shrink: 0;">
                <button type="button" class="btn-ghost close-modal">Cancelar</button>
                <button type="submit" class="btn-primary" style="background: var(--primary); font-weight: bold;">GUARDAR</button>
            </div>
        </form>
    </div>
</div>

<style>
    .dash-input, .dash-select { margin-top: 5px; }
    .btn-ghost { background: transparent; color: white; border: 1px solid #444; padding: 8px 15px; border-radius: 4px; cursor: pointer; }
    .btn-primary { background: var(--primary); color: white; border: none; padding: 8px 15px; border-radius: 4px; cursor: pointer; }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('createPublicacionModal');
        const openBtn = document.getElementById('openCreateModal');
        const addPhotoBtn = document.getElementById('addPhotoBtn');
        const addVideoBtn = document.getElementById('addVideoBtn');
        const typeSelect = document.getElementById('pub_tipo');
        const closeBtns = document.querySelectorAll('.close-modal');

        if (openBtn) {
            openBtn.addEventListener('click', () => {
                modal.style.display = 'block';
            });
        }

        if (addPhotoBtn) {
            addPhotoBtn.addEventListener('click', () => {
                typeSelect.value = 'imagen';
                modal.style.display = 'block';
            });
        }

        if (addVideoBtn) {
            addVideoBtn.addEventListener('click', () => {
                typeSelect.value = 'video';
                modal.style.display = 'block';
            });
        }

        closeBtns.forEach(btn => {
            btn.addEventListener('click', () => modal.style.display = 'none');
        });

        window.addEventListener('click', (e) => {
            if (e.target == modal) modal.style.display = 'none';
        });
    });
</script>
