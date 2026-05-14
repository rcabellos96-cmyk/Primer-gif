<div id="changePasswordModal" class="dash-modal" style="display: none; position: fixed; z-index: 1001; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.8); overflow-y: auto;">
    <div class="dash-modal-content box-panel" style="background: var(--dark-gray); margin: 5% auto; padding: 25px; width: 90%; max-width: 500px; border-radius: 12px; color: white; border: 1px solid #333; box-shadow: 0 10px 25px rgba(0,0,0,0.5);">
        <div class="modal-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #333; padding-bottom: 15px;">
            <h2 class="dash-title" style="margin: 0; font-size: 1.5rem;">Cambiar Contraseña</h2>
            <span class="close-pwd-modal" style="cursor: pointer; font-size: 28px; color: #888;">&times;</span>
        </div>

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            @method('PUT')
            
            <div class="form-section" style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-size: 0.9rem; font-weight: 600;">Contraseña Actual</label>
                <div style="position: relative;">
                    <input type="password" name="current_password" class="dash-input" style="width: 100%; padding: 10px; border-radius: 6px; background: #1a1a1a; border: 1px solid #333; color: white;" required>
                </div>
                @if($errors->updatePassword->has('current_password'))
                    <span style="color: var(--primary); font-size: 0.8rem;">{{ $errors->updatePassword->first('current_password') }}</span>
                @endif
            </div>

            <div class="form-section" style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-size: 0.9rem; font-weight: 600;">Nueva Contraseña</label>
                <input type="password" name="password" class="dash-input" style="width: 100%; padding: 10px; border-radius: 6px; background: #1a1a1a; border: 1px solid #333; color: white;" required>
                @if($errors->updatePassword->has('password'))
                    <span style="color: var(--primary); font-size: 0.8rem;">{{ $errors->updatePassword->first('password') }}</span>
                @endif
            </div>

            <div class="form-section" style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 5px; font-size: 0.9rem; font-weight: 600;">Confirmar Nueva Contraseña</label>
                <input type="password" name="password_confirmation" class="dash-input" style="width: 100%; padding: 10px; border-radius: 6px; background: #1a1a1a; border: 1px solid #333; color: white;" required>
            </div>

            <div class="modal-footer" style="display: flex; justify-content: flex-end; gap: 10px; border-top: 1px solid #333; padding-top: 20px;">
                <button type="button" class="btn-ghost close-pwd-modal">Cancelar</button>
                <button type="submit" class="btn-primary" style="background: var(--primary); font-weight: bold;">ACTUALIZAR CONTRASEÑA</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('changePasswordModal');
        const openBtn = document.getElementById('openChangePwdModal');
        const closeBtns = document.querySelectorAll('.close-pwd-modal');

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

        // Abrir si hay errores de validación de contraseña
        @if($errors->updatePassword->any())
            modal.style.display = 'block';
        @endif
    });
</script>
