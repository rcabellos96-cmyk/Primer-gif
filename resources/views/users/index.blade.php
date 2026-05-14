<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Gestión de Usuarios - Studio Film</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Nunito:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Vite Assets -->
    @vite(['resources/css/styles.css', 'resources/js/script.js'])
    <style>
        .pagination-container {
            display: flex;
            justify-content: center;
            padding: 20px 0;
        }
        
        .pagination-list {
            display: inline-flex;
            list-style: none;
            padding: 0;
            margin: 0;
            background: #111;
            border: 1px solid #333;
            border-radius: 6px;
            overflow: hidden;
        }
        
        .pagination-item a, 
        .pagination-item span {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 42px;
            height: 42px;
            padding: 0 15px;
            color: #aaa;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.2s ease;
        }
        
        .pagination-item.active span {
            background: var(--primary);
            color: white;
        }
    </style>
</head>
<body class="dashboard-body">

    <div class="dash-layout">
        <div class="dash-overlay" id="dashOverlay"></div>

        <!-- SIDEBAR -->
        <aside class="dash-sidebar" id="dashSidebar">
            <div class="dash-logo">
                <i class="fa-solid fa-clapperboard"></i>
                <span>STUDIO FILM</span>
            </div>
            
            <ul class="dash-nav">
                <li><a href="{{ route('dashboard') }}"><i class="fa-solid fa-pen-to-square"></i> Panel Principal</a></li>
                <li class="active"><a href="{{ route('users.index') }}"><i class="fa-solid fa-users"></i> Usuarios</a></li>
                <li><a href="{{ route('bodas') }}" target="_blank"><i class="fa-solid fa-video"></i> Bodas</a></li>
                <li><a href="{{ route('eventos') }}" target="_blank"><i class="fa-solid fa-camera"></i> Eventos Sociales</a></li>
            </ul>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="dash-main">
            <!-- TOP BAR -->
            <div class="dash-topbar">
                <div class="dash-menu-toggle" id="dashMenuToggle">
                    <i class="fa-solid fa-bars"></i>
                </div>
                <div></div>
                <div class="dash-user">
                    <div class="user-profile dropdown">
                        <img src="{{ asset('images/logo-studio.jpg') }}" alt="User">
                        <span>{{ Auth::user()->name }} <i class="fa-solid fa-chevron-down"></i></span>
                        <div class="dropdown-menu">
                            <a href="#" id="openChangePwdModal">
                                <i class="fa-solid fa-key"></i> Cambiar contraseña
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();">
                                    <i class="fa-solid fa-arrow-right-from-bracket"></i> Cerrar sesión
                                </a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="dash-content-wrapper">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                    <h2 class="dash-title" style="margin: 0;">Gestión de Usuarios</h2>
                    <button id="openCreateAdminModal" class="btn btn-primary" style="background: var(--primary); font-family: var(--font-body); text-transform: none; font-size: 0.9rem; padding: 10px 20px; display: flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-user-plus"></i> Agregar Administrador
                    </button>
                </div>

                @if(session('status') === 'password-updated')
                    <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
                        Contraseña actualizada correctamente.
                    </div>
                @endif

                @if(session('success'))
                    <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="creator-form box-panel">
                    <div style="background: #0a0a0a; border-radius: 8px; border: 1px solid #222; overflow: hidden;">
                        <table style="width: 100%; border-collapse: collapse; color: white;">
                            <thead style="background: #111;">
                                <tr style="border-bottom: 2px solid #333; text-align: left;">
                                    <th style="padding: 15px;">Nombre</th>
                                    <th style="padding: 15px;">Email</th>
                                    <th style="padding: 15px;">Rol</th>
                                    <th style="padding: 15px; text-align: center;">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $user)
                                    <tr style="border-bottom: 1px solid #222;">
                                        <td style="padding: 15px;">{{ $user->name }}</td>
                                        <td style="padding: 15px;">{{ $user->email }}</td>
                                        <td style="padding: 15px;">
                                            @if($user->is_admin)
                                                <span style="background: #e74c3c22; color: #e74c3c; border: 1px solid #e74c3c44; padding: 2px 10px; border-radius: 12px; font-size: 11px; text-transform: uppercase;">Administrador</span>
                                            @else
                                                <span style="background: #2ecc7122; color: #2ecc71; border: 1px solid #2ecc7144; padding: 2px 10px; border-radius: 12px; font-size: 11px; text-transform: uppercase;">Usuario</span>
                                            @endif
                                        </td>
                                        <td style="padding: 15px; text-align: center;">
                                            <div style="display: flex; justify-content: center; gap: 10px;">
                                                <form action="{{ route('users.toggle-admin', $user) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="action-btn" title="{{ $user->is_admin ? 'Quitar Admin' : 'Hacer Admin' }}" style="background: #3498db22; border: none; color: #3498db; width: 35px; height: 35px; border-radius: 50%; cursor: pointer;">
                                                        <i class="fa-solid fa-user-shield"></i>
                                                    </button>
                                                </form>
                                                <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este usuario?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="action-btn" title="Eliminar" style="background: #e74c3c22; border: none; color: #e74c3c; width: 35px; height: 35px; border-radius: 50%; cursor: pointer;">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="pagination-container">
                        {{ $users->links() }}
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const dashMenuToggle = document.getElementById('dashMenuToggle');
            const dashSidebar = document.getElementById('dashSidebar');
            const dashOverlay = document.getElementById('dashOverlay');

            if (dashMenuToggle) {
                dashMenuToggle.addEventListener('click', function() {
                    dashSidebar.classList.toggle('active');
                    dashOverlay.classList.toggle('active');
                });
            }

            if (dashOverlay) {
                dashOverlay.addEventListener('click', function() {
                    dashSidebar.classList.remove('active');
                    dashOverlay.classList.remove('active');
                });
            }
        });
    </script>
    @include('components.change-password-modal')
    @include('components.create-admin-modal')
</body>
</html>
