<div id="editProyectoModal" class="dash-modal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.8); overflow-y: auto;">
    <div class="dash-modal-content box-panel" style="background: var(--dark-gray); margin: 2% auto; padding: 25px; width: 90%; max-width: 900px; max-height: 90vh; display: flex; flex-direction: column; border-radius: 12px; color: white; border: 1px solid #333; box-shadow: 0 10px 25px rgba(0,0,0,0.5);">
        <div class="modal-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #333; padding-bottom: 15px; flex-shrink: 0;">
            <h2 class="dash-title" style="margin: 0; font-size: 1.5rem;">Editar Proyecto</h2>
            <span class="close-edit-proy-modal" style="cursor: pointer; font-size: 28px; color: #888; line-height: 1;">&times;</span>
        </div>

        <form id="editProyectoForm" method="POST" enctype="multipart/form-data" style="display: flex; flex-direction: column; flex-grow: 1; overflow: hidden;">
            @csrf
            @method('PATCH')
            <div class="modal-body-scroll" style="overflow-y: auto; padding-right: 10px; flex-grow: 1;">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
                
                    <div class="col-left">
                        <div class="form-section" style="margin-bottom: 15px;">
                            <label style="display: block; margin-bottom: 5px; font-size: 0.9rem; font-weight: 600;">Título del Proyecto *</label>
                            <input type="text" id="edit_proy_titulo" name="titulo" class="dash-input" style="width: 100%; padding: 10px; border-radius: 6px; background: #1a1a1a; border: 1px solid #333; color: white;" required>
                        </div>

                        <div class="form-section" style="margin-bottom: 15px;">
                            <label style="display: block; margin-bottom: 5px; font-size: 0.9rem; font-weight: 600;">Categoría *</label>
                            <select id="edit_proy_categoria" name="categoria_id" class="dash-select" style="width: 100%; padding: 10px; border-radius: 6px; background: #1a1a1a; border: 1px solid #333; color: white;" required>
                                <option value="">-- Seleccionar --</option>
                                @foreach($categorias as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->nombre }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-section" style="margin-bottom: 15px;">
                            <label style="display: block; margin-bottom: 5px; font-size: 0.9rem; font-weight: 600;">Descripción / Detalles</label>
                            <textarea id="edit_proy_descripcion" name="descripcion" rows="5" class="dash-input" style="width: 100%; padding: 10px; border-radius: 6px; background: #1a1a1a; border: 1px solid #333; color: white; resize: vertical;"></textarea>
                        </div>
                    </div>

                    <div class="col-right">
                        <div class="form-section" style="margin-bottom: 15px;">
                            <label style="display: block; margin-bottom: 5px; font-size: 0.9rem; font-weight: 600;">Tipo de Proyecto *</label>
                            <select id="edit_proy_tipo" name="tipo" class="dash-select" style="width: 100%; padding: 10px; border-radius: 6px; background: #1a1a1a; border: 1px solid #333; color: white;" required>
                                <option value="sitio_web">Sitio Web</option>
                                <option value="aplicacion">Aplicación</option>
                                <option value="dashboard">Dashboard</option>
                                <option value="tienda_online">Tienda Online</option>
                                <option value="otro">Otro</option>
                            </select>
                        </div>

                        <div class="form-section" style="margin-bottom: 15px;">
                            <label style="display: block; margin-bottom: 5px; font-size: 0.9rem; font-weight: 600;">Enlace del Proyecto (URL)</label>
                            <input type="url" id="edit_proy_enlace" name="enlace" placeholder="https://..." class="dash-input" style="width: 100%; padding: 10px; border-radius: 6px; background: #1a1a1a; border: 1px solid #333; color: white;">
                        </div>

                        <div class="form-section" style="margin-bottom: 15px; background: #111; padding: 15px; border-radius: 8px; border: 2px dashed #333; text-align: center;">
                            <label style="display: block; margin-bottom: 10px; font-size: 0.9rem; font-weight: 600;">Cambiar Imagen (Opcional)</label>
                            <input type="file" name="imagen" style="width: 100%; font-size: 0.8rem;">
                        </div>

                        <div class="form-section">
                            <label style="display: block; margin-bottom: 5px; font-size: 0.9rem; font-weight: 600;">Visibilidad</label>
                            <select id="edit_proy_estado" name="estado" class="dash-select" style="width: 100%; padding: 10px; border-radius: 6px; background: #1a1a1a; border: 1px solid #333; color: white;">
                                <option value="1">Público</option>
                                <option value="0">Borrador</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer" style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px; border-top: 1px solid #333; padding-top: 20px; flex-shrink: 0;">
                <button type="button" class="btn-ghost close-edit-proy-modal">Cancelar</button>
                <button type="submit" class="btn-primary" style="background: var(--primary); font-weight: bold;">ACTUALIZAR</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('editProyectoModal');
        const closeBtns = document.querySelectorAll('.close-edit-proy-modal');

        window.openEditProyectoModal = function(id) {
            fetch(`/proyectos/${id}/edit`)
                .then(response => response.json())
                .then(data => {
                    const proy = data.proyecto;

                    document.getElementById('editProyectoForm').action = `/proyectos/${id}`;
                    document.getElementById('edit_proy_titulo').value = proy.titulo;
                    document.getElementById('edit_proy_descripcion').value = proy.descripcion;
                    document.getElementById('edit_proy_categoria').value = proy.categoria_id;
                    document.getElementById('edit_proy_tipo').value = proy.tipo;
                    document.getElementById('edit_proy_enlace').value = proy.enlace;
                    document.getElementById('edit_proy_estado').value = proy.estado ? 1 : 0;

                    modal.style.display = 'block';
                });
        };

        closeBtns.forEach(btn => {
            btn.addEventListener('click', () => modal.style.display = 'none');
        });

        window.addEventListener('click', (e) => {
            if (e.target == modal) modal.style.display = 'none';
        });
    });
</script>
