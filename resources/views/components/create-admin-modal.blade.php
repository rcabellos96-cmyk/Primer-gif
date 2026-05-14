<div id="createAdminModal" class="dash-modal" style="display: none; position: fixed; z-index: 1001; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.8); overflow-y: auto;">
    <div class="dash-modal-content box-panel" style="background: var(--dark-gray); margin: 5% auto; padding: 25px; width: 90%; max-width: 500px; border-radius: 12px; color: white; border: 1px solid #333; box-shadow: 0 10px 25px rgba(0,0,0,0.5);">
        <div class="modal-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #333; padding-bottom: 15px;">
            <h2 class="dash-title" style="margin: 0; font-size: 1.5rem;">Agregar Administrador</h2>
            <span class="close-create-admin-modal" style="cursor: pointer; font-size: 28px; color: #888;">&times;</span>
        </div>

        <form method="POST" action="{{ route('users.store') }}">
            @csrf
            
            <div class="form-section" style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-size: 0.9rem; font-weight: 600;">Nombre Completo *</label>
                <input type="text" name="name" class="dash-input" value="{{ old('name') }}" style="width: 100%; padding: 10px; border-radius: 6px; background: #1a1a1a; border: 1px solid #333; color: white;" required>
                @error('name') <span style="color: var(--primary); font-size: 0.8rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-section" style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-size: 0.9rem; font-weight: 600;">Email *</label>
                <input type="email" name="email" class="dash-input" value="{{ old('email') }}" style="width: 100%; padding: 10px; border-radius: 6px; background: #1a1a1a; border: 1px solid #333; color: white;" required>
                @error('email') <span style="color: var(--primary); font-size: 0.8rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-section" style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-size: 0.9rem; font-weight: 600;">Rol *</label>
                <select name="is_admin" class="dash-select" style="width: 100%; padding: 10px; border-radius: 6px; background: #1a1a1a; border: 1px solid #333; color: white;" required>
                    <option value="1">Administrador</option>
                    <option value="0">Usuario Estándar</option>
                </select>
            </div>

            <div class="form-section" style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-size: 0.9rem; font-weight: 600;">Nueva Contraseña *</label>
                <input type="password" name="password" class="dash-input" style="width: 100%; padding: 10px; border-radius: 6px; background: #1a1a1a; border: 1px solid #333; color: white;" required>
                @error('password') <span style="color: var(--primary); font-size: 0.8rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-section" style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 5px; font-size: 0.9rem; font-weight: 600;">Confirmar Nueva Contraseña *</label>
                <input type="password" name="password_confirmation" class="dash-input" style="width: 100%; padding: 10px; border-radius: 6px; background: #1a1a1a; border: 1px solid #333; color: white;" required>
            </div>

            <div class="modal-footer" style="display: flex; justify-content: flex-end; gap: 10px; border-top: 1px solid #333; padding-top: 20px;">
                <button type="button" class="btn-ghost close-create-admin-modal">Cancelar</button>
                <button type="submit" class="btn-primary" style="background: var(--primary); font-weight: bold; padding: 10px 30px;">ACEPTAR</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('createAdminModal');
        const openBtn = document.getElementById('openCreateAdminModal');
        const closeBtns = document.querySelectorAll('.close-create-admin-modal');

        if (openBtn) {
            openBtn.addEventListener('click', (e) => {
                e.preventDefault();
                modal.style.display = 'block';
            });
        }

        closeBtns.forEach(btn => {
            btn.addEventListener('click', () => modal.style.display = 'none');
        });

        window.addEventListener('click', (e) => {
            if (e.target == modal) modal.style.display = 'none';
        });

        @if($errors->any() && !session('status') && !request()->has('current_password'))
            modal.style.display = 'block';
        @endif
    });
</script>
