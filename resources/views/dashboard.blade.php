<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Dashboard - Studio Film</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Nunito:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Vite Assets -->
    @vite(['resources/css/styles.css', 'resources/js/script.js'])
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        /* ESTILO BOOTSTRAP 101 REAL */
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
            box-shadow: 0 4px 10px rgba(0,0,0,0.5);
        }
        
        .pagination-item {
            border-right: 1px solid #333;
        }
        
        .pagination-item:last-child {
            border-right: none;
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
            font-weight: 600;
            transition: all 0.2s ease;
        }
        
        .pagination-item a:hover {
            background: #1a1a1a;
            color: var(--primary);
        }
        
        .pagination-item.active span {
            background: var(--primary) !important;
            color: white !important;
        }
        
        .pagination-item.disabled span {
            background: #080808;
            color: #333;
            cursor: not-allowed;
        }
    </style>
</head>
<body class="dashboard-body">

    <div class="dash-layout">
        
        <!-- OVERLAY PARA MENÚ MÓVIL -->
        <div class="dash-overlay" id="dashOverlay"></div>

        <!-- SIDEBAR -->
        <aside class="dash-sidebar" id="dashSidebar">
            <div class="dash-logo">
                <i class="fa-solid fa-clapperboard"></i>
                <span>STUDIO FILM</span>
            </div>
            
            <ul class="dash-nav">
                <li class="active"><a href="{{ route('dashboard') }}"><i class="fa-solid fa-pen-to-square"></i> Panel Principal</a></li>
                <li><a href="{{ route('users.index') }}"><i class="fa-solid fa-users"></i> Usuarios</a></li>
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
                <form action="{{ route('dashboard') }}" method="GET" class="dash-search">
                    @if(request('tipo'))
                        <input type="hidden" name="tipo" value="{{ request('tipo') }}">
                    @endif
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="search" placeholder="Buscar por título..." value="{{ request('search') }}">
                    @if(request('search'))
                        <a href="{{ route('dashboard') }}" style="color: #888; margin-left: 10px; text-decoration: none;"><i class="fa-solid fa-xmark"></i></a>
                    @endif
                </form>
                <div class="dash-user">
                    <div class="notification">
                        <i class="fa-regular fa-bell"></i>
                        <span class="badge">3</span>
                    </div>
                    <div class="user-profile dropdown">
                        <img src="{{ asset('images/logo-studio.jpg') }}" alt="User" onerror="this.src='https://via.placeholder.com/40'">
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

            <!-- POST CREATOR -->
            <div class="dash-content-wrapper">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h2 class="dash-title">Panel de Control</h2>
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

                @if($errors->any())
                    <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
                        <ul style="margin: 0;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- SECCIÓN DE KPIS (TARJETAS DE RESUMEN) -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 25px;">
                    <div class="box-panel" style="background: linear-gradient(135deg, #1a1a1a 0%, #0a0a0a 100%); padding: 20px; border-radius: 12px; border-left: 4px solid var(--primary); display: flex; align-items: center; gap: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.4);">
                        <div style="background: rgba(204,0,0,0.1); width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: var(--primary); font-size: 1.5rem;">
                            <i class="fa-solid fa-clapperboard"></i>
                        </div>
                        <div>
                            <span style="display: block; color: #888; font-size: 0.8rem; text-transform: uppercase; font-weight: 700;">Publicaciones</span>
                            <span style="font-size: 1.8rem; font-weight: 800; color: white;">{{ $stats['total_pubs'] }}</span>
                        </div>
                    </div>
                    <div class="box-panel" style="background: linear-gradient(135deg, #1a1a1a 0%, #0a0a0a 100%); padding: 20px; border-radius: 12px; border-left: 4px solid #2ecc71; display: flex; align-items: center; gap: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.4);">
                        <div style="background: rgba(46,204,113,0.1); width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #2ecc71; font-size: 1.5rem;">
                            <i class="fa-solid fa-eye"></i>
                        </div>
                        <div>
                            <span style="display: block; color: #888; font-size: 0.8rem; text-transform: uppercase; font-weight: 700;">Vistas Totales</span>
                            <span style="font-size: 1.8rem; font-weight: 800; color: white;">{{ number_format($stats['total_vistas']) }}</span>
                        </div>
                    </div>
                    <div class="box-panel" style="background: linear-gradient(135deg, #1a1a1a 0%, #0a0a0a 100%); padding: 20px; border-radius: 12px; border-left: 4px solid #3498db; display: flex; align-items: center; gap: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.4);">
                        <div style="background: rgba(52,152,219,0.1); width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #3498db; font-size: 1.5rem;">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <div>
                            <span style="display: block; color: #888; font-size: 0.8rem; text-transform: uppercase; font-weight: 700;">Usuarios</span>
                            <span style="font-size: 1.8rem; font-weight: 800; color: white;">{{ $stats['total_users'] }}</span>
                        </div>
                    </div>
                    <div class="box-panel" style="background: linear-gradient(135deg, #1a1a1a 0%, #0a0a0a 100%); padding: 20px; border-radius: 12px; border-left: 4px solid #f1c40f; display: flex; align-items: center; gap: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.4);">
                        <div style="background: rgba(241,196,15,0.1); width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #f1c40f; font-size: 1.5rem;">
                            <i class="fa-solid fa-folder-open"></i>
                        </div>
                        <div>
                            <span style="display: block; color: #888; font-size: 0.8rem; text-transform: uppercase; font-weight: 700;">Proyectos</span>
                            <span style="font-size: 1.8rem; font-weight: 800; color: white;">{{ $stats['total_proyectos'] }}</span>
                        </div>
                    </div>
                </div>

                <!-- SECCIÓN DE GRÁFICOS MODERNOS (SIMPLIFICADA) -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 25px;">
                    <!-- Gráfico: Mix de Contenido -->
                    <div class="box-panel" style="background: #0a0a0a; padding: 25px; border-radius: 12px; border: 1px solid #222; box-shadow: 0 10px 30px rgba(0,0,0,0.5); display: flex; align-items: center; gap: 30px;">
                        <div style="flex: 1; text-align: center;">
                            <h3 style="color: white; margin-bottom: 20px; font-family: var(--font-heading); text-transform: uppercase; letter-spacing: 1px; font-size: 1.1rem;">Estructura del Portafolio</h3>
                            <div style="position: relative; height: 180px; width: 100%;">
                                <canvas id="contentDonutChart"></canvas>
                            </div>
                        </div>
                        <div style="flex: 1; display: grid; grid-template-columns: 1fr; gap: 10px;">
                            <span style="font-size: 0.75rem; color: #555; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px; display: block;">Distribución por tipo:</span>
                            @foreach($chartData['tipos'] as $item)
                                <div style="padding: 12px; background: #111; border-radius: 8px; border-left: 3px solid {{ $loop->first ? 'var(--primary)' : '#333' }}; display: flex; justify-content: space-between; align-items: center;">
                                    <span style="font-size: 0.8rem; color: #ccc; text-transform: uppercase; font-weight: 600;">{{ $item->tipo }}</span>
                                    <span style="color: white; font-weight: 800;">{{ round(($item->total / $stats['total_pubs']) * 100) }}%</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Tarjeta: Actividad Reciente -->
                    <div class="box-panel" style="background: #0a0a0a; padding: 25px; border-radius: 12px; border: 1px solid #222; box-shadow: 0 10px 30px rgba(0,0,0,0.5); display: flex; flex-direction: column;">
                        <h3 style="color: white; margin-bottom: 20px; font-family: var(--font-heading); text-transform: uppercase; letter-spacing: 1px; font-size: 1.1rem;"><i class="fa-solid fa-clock-rotate-left" style="color: var(--primary); margin-right: 10px;"></i> Actividad Reciente</h3>
                        <div style="display: flex; flex-direction: column; gap: 15px;">
                            @forelse($recentActivity as $activity)
                                <div style="display: flex; gap: 15px; align-items: flex-start; padding-bottom: 12px; border-bottom: 1px solid #111;">
                                    <div style="background: #111; width: 35px; height: 35px; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: {{ $activity['color'] }}; font-size: 0.9rem; flex-shrink: 0; border: 1px solid #222;">
                                        <i class="fa-solid {{ $activity['icon'] }}"></i>
                                    </div>
                                    <div style="flex-grow: 1; min-width: 0;">
                                        <p style="margin: 0; color: #eee; font-size: 0.85rem; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $activity['title'] }}">
                                            {{ $activity['title'] }}
                                        </p>
                                        <span style="color: #555; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">{{ $activity['time']->diffForHumans() }}</span>
                                    </div>
                                </div>
                            @empty
                                <p style="color: #444; font-size: 0.85rem; text-align: center; margin: 20px 0;">No hay actividad reciente registrada.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
                
                <div class="creator-grid" style="grid-template-columns: 1fr;">
                    
                    <!-- LISTADO DE CONTENIDO -->
                    <div class="creator-form box-panel">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 15px;">
                            <h3 style="margin: 0; font-size: 1.5rem;">Gestión de Contenido</h3>
                            
                            <!-- Buscador y Filtro Integrado -->
                            <div style="flex: 1; display: flex; flex-direction: column; gap: 15px; margin: 0 20px;">
                                <div style="display: flex; gap: 10px; align-items: center;">
                                    <form action="{{ route('dashboard') }}" method="GET" id="searchForm" style="position: relative; flex: 1;">
                                        @if(request('tipo'))
                                            <input type="hidden" name="tipo" value="{{ request('tipo') }}">
                                        @endif
                                        <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #666;"></i>
                                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por título..." style="width: 100%; background: #1a1a1a; border: 1px solid #333; color: white; padding: 10px 15px 10px 40px; border-radius: 25px; outline: none; transition: 0.3s; font-size: 0.9rem;" onfocus="this.style.borderColor='var(--primary)'; this.style.boxShadow='0 0 10px rgba(231, 76, 60, 0.2)';" onblur="this.style.borderColor='#333'; this.style.boxShadow='none';">
                                        @if(request('search') || request('tipo'))
                                            <a href="{{ route('dashboard') }}" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: #666; text-decoration: none;"><i class="fa-solid fa-circle-xmark"></i></a>
                                        @endif
                                    </form>
                                    
                                    <a href="{{ route('publicaciones.reporte', request()->query()) }}" target="_blank" class="report-btn" title="Generar Reporte PDF" style="background: var(--primary); color: white; border: none; padding: 10px 20px; border-radius: 25px; cursor: pointer; display: flex; align-items: center; gap: 8px; font-weight: 600; text-decoration: none; transition: 0.3s; box-shadow: 0 4px 10px rgba(204,0,0,0.3);">
                                        <i class="fa-solid fa-file-pdf"></i> Reporte
                                    </a>
                                </div>

                                <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 5px;">
                                    <span style="font-size: 0.75rem; color: #666; text-transform: uppercase; letter-spacing: 1px; width: 100%; margin-bottom: 5px;">Filtrar por Tipo</span>
                                    <a href="{{ route('dashboard', array_merge(request()->query(), ['tipo' => ''])) }}" 
                                       style="text-decoration: none; padding: 6px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; display: flex; align-items: center; gap: 6px; transition: 0.3s; 
                                       {{ !request('tipo') ? 'background: var(--primary); color: white; box-shadow: 0 4px 10px rgba(204,0,0,0.3);' : 'background: #1a1a1a; color: #888; border: 1px solid #333;' }}">
                                        <i class="fa-solid fa-layer-group"></i> Todos
                                    </a>
                                    <a href="{{ route('dashboard', array_merge(request()->query(), ['tipo' => 'imagen'])) }}" 
                                       style="text-decoration: none; padding: 6px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; display: flex; align-items: center; gap: 6px; transition: 0.3s; 
                                       {{ request('tipo') == 'imagen' ? 'background: var(--primary); color: white; box-shadow: 0 4px 10px rgba(204,0,0,0.3);' : 'background: #1a1a1a; color: #888; border: 1px solid #333;' }}">
                                        <i class="fa-regular fa-image"></i> Fotos
                                    </a>
                                    <a href="{{ route('dashboard', array_merge(request()->query(), ['tipo' => 'video'])) }}" 
                                       style="text-decoration: none; padding: 6px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; display: flex; align-items: center; gap: 6px; transition: 0.3s; 
                                       {{ request('tipo') == 'video' ? 'background: var(--primary); color: white; box-shadow: 0 4px 10px rgba(204,0,0,0.3);' : 'background: #1a1a1a; color: #888; border: 1px solid #333;' }}">
                                        <i class="fa-solid fa-video"></i> Videos
                                    </a>
                                    <a href="{{ route('dashboard', array_merge(request()->query(), ['tipo' => 'pdf'])) }}" 
                                       style="text-decoration: none; padding: 6px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; display: flex; align-items: center; gap: 6px; transition: 0.3s; 
                                       {{ request('tipo') == 'pdf' ? 'background: var(--primary); color: white; box-shadow: 0 4px 10px rgba(204,0,0,0.3);' : 'background: #1a1a1a; color: #888; border: 1px solid #333;' }}">
                                        <i class="fa-solid fa-file-pdf"></i> PDFs
                                    </a>
                                </div>

                                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                                    <span style="font-size: 0.75rem; color: #666; text-transform: uppercase; letter-spacing: 1px; width: 100%; margin-bottom: 5px;">Filtrar por Categoría</span>
                                    <a href="{{ route('dashboard', array_merge(request()->query(), ['categoria_id' => '', 'pubs_page' => 1, 'proys_page' => 1])) }}" 
                                       style="text-decoration: none; padding: 6px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; display: flex; align-items: center; gap: 6px; transition: 0.3s; 
                                       {{ !request('categoria_id') ? 'background: #2ecc71; color: white; box-shadow: 0 4px 10px rgba(46,204,113,0.3);' : 'background: #1a1a1a; color: #888; border: 1px solid #333;' }}">
                                        <i class="fa-solid fa-tags"></i> Todas
                                    </a>
                                    @foreach($categorias as $cat)
                                        <a href="{{ route('dashboard', array_merge(request()->query(), ['categoria_id' => $cat->id, 'pubs_page' => 1, 'proys_page' => 1])) }}" 
                                           style="text-decoration: none; padding: 6px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; display: flex; align-items: center; gap: 6px; transition: 0.3s; 
                                           {{ request('categoria_id') == $cat->id ? 'background: #2ecc71; color: white; box-shadow: 0 4px 10px rgba(46,204,113,0.3);' : 'background: #1a1a1a; color: #888; border: 1px solid #333;' }}">
                                            <i class="fa-solid fa-tag"></i> {{ $cat->nombre }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>

                            <div class="media-buttons">
                                <button type="button" id="addPhotoBtn" class="btn btn-outline" style="padding: 10px 20px;"><i class="fa-regular fa-image"></i> Agregar foto</button>
                                <button type="button" id="addVideoBtn" class="btn btn-outline" style="padding: 10px 20px;"><i class="fa-solid fa-video"></i> Agregar video</button>
                            </div>
                        </div>

                        <div style="background: #0a0a0a; border-radius: 8px; border: 1px solid #222; overflow: hidden;">
                            <div style="max-height: 700px; overflow-y: auto;">
                                <table style="width: 100%; border-collapse: collapse; color: white; font-size: 0.95rem;">
                                    <thead style="position: sticky; top: 0; background: #111; z-index: 10;">
                                        <tr style="border-bottom: 2px solid #333; text-align: left;">
                                            <th style="padding: 15px;">Título</th>
                                            <th style="padding: 15px;">Categoría</th>
                                            <th style="padding: 15px;">Fecha</th>
                                            <th style="padding: 15px;">Estado</th>
                                            <th style="padding: 15px; text-align: center;">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($publicaciones as $pub)
                                            <tr style="border-bottom: 1px solid #222; transition: background 0.2s;" onmouseover="this.style.background='#1a1a1a'" onmouseout="this.style.background='transparent'">
                                                <td style="padding: 15px;">
                                                    <div style="display: flex; align-items: center; gap: 15px;">
                                                        <a href="{{ asset('storage/' . $pub->archivo) }}" target="_blank" style="text-decoration: none; display: flex; align-items: center; gap: 15px; color: inherit;">
                                                            <div style="width: 50px; height: 50px; border-radius: 4px; overflow: hidden; background: #222; flex-shrink: 0; display: flex; align-items: center; justify-content: center; border: 1px solid #333; transition: 0.3s;" onmouseover="this.style.borderColor='var(--primary)'; this.style.transform='scale(1.05)'" onmouseout="this.style.borderColor='#333'; this.style.transform='scale(1)'">
                                                                @if($pub->tipo === 'imagen')
                                                                    <img src="{{ asset('storage/' . $pub->archivo) }}" style="width: 100%; height: 100%; object-fit: cover;">
                                                                @elseif($pub->tipo === 'video')
                                                                    <i class="fa-solid fa-play" style="color: var(--primary); font-size: 14px;"></i>
                                                                @else
                                                                    <i class="fa-solid fa-file-pdf" style="color: #e74c3c; font-size: 14px;"></i>
                                                                @endif
                                                            </div>
                                                            <div style="display: flex; flex-direction: column;">
                                                                <span style="transition: 0.3s; font-weight: 600;" onmouseover="this.style.color='var(--primary)'" onmouseout="this.style.color='inherit'">{{ $pub->titulo }}</span>
                                                                <span style="font-size: 10px; color: #555; text-transform: uppercase;">{{ $pub->tipo }}</span>
                                                            </div>
                                                        </a>
                                                    </div>
                                                </td>
                                                <td style="padding: 15px;">
                                                    <span style="font-size: 11px; background: #3498db22; color: #3498db; border: 1px solid #3498db44; padding: 4px 10px; border-radius: 12px; text-transform: uppercase; font-weight: bold;">
                                                        {{ $pub->categoria->nombre ?? 'General' }}
                                                    </span>
                                                </td>
                                                <td style="padding: 15px;">
                                                    <div style="display: flex; flex-direction: column; font-size: 0.85rem; color: #ccc;">
                                                        <span>{{ $pub->created_at->format('d/m/Y') }}</span>
                                                        <span style="font-size: 10px; color: #555;">{{ $pub->created_at->format('H:i') }}</span>
                                                    </div>
                                                </td>
                                                <td style="padding: 15px;">
                                                    <form action="{{ route('publicaciones.toggle', $pub->id) }}" method="POST">
                                                        @csrf
                                                        @method('PATCH')
                                                        @if($pub->estado)
                                                            <button type="submit" title="Click para desactivar" style="background: #2ecc7122; color: #2ecc71; border: 1px solid #2ecc7144; padding: 4px 10px; border-radius: 6px; font-size: 11px; text-transform: uppercase; cursor: pointer; transition: 0.3s; font-weight: 700;">
                                                                <i class="fa-solid fa-check-circle" style="margin-right: 4px;"></i> Activo
                                                            </button>
                                                        @else
                                                            <button type="submit" title="Click para activar" style="background: #e74c3c22; color: #e74c3c; border: 1px solid #e74c3c44; padding: 4px 10px; border-radius: 6px; font-size: 11px; text-transform: uppercase; cursor: pointer; transition: 0.3s; font-weight: 700;">
                                                                <i class="fa-solid fa-times-circle" style="margin-right: 4px;"></i> Inactivo
                                                            </button>
                                                        @endif
                                                    </form>
                                                </td>
                                                <td style="padding: 15px; text-align: center;">
                                                    <div style="display: flex; justify-content: center; gap: 10px;">
                                                        <button onclick="openEditPublicacionModal({{ $pub->id }})" class="action-btn" title="Editar" style="background: #3498db22; border: none; color: #3498db; width: 35px; height: 35px; border-radius: 50%; cursor: pointer; transition: 0.3s;"><i class="fa-solid fa-pen"></i></button>
                                                        <form action="{{ route('publicaciones.destroy', $pub->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de desactivar esta publicación? Pasará a estado Inactivo.')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="action-btn" title="Desactivar" style="background: #e74c3c22; border: none; color: #e74c3c; width: 35px; height: 35px; border-radius: 50%; cursor: pointer; transition: 0.3s;"><i class="fa-solid fa-power-off"></i></button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                        @endforelse

                                        @forelse($proyectos as $proy)
                                            <tr style="border-bottom: 1px solid #222; transition: background 0.2s;" onmouseover="this.style.background='#1a1a1a'" onmouseout="this.style.background='transparent'">
                                                <td style="padding: 15px;">
                                                    <div style="display: flex; align-items: center; gap: 15px;">
                                                        <a href="{{ asset('storage/' . $proy->imagen) }}" target="_blank" style="text-decoration: none; display: flex; align-items: center; gap: 15px; color: inherit;">
                                                            <div style="width: 50px; height: 50px; border-radius: 4px; overflow: hidden; background: #222; flex-shrink: 0; display: flex; align-items: center; justify-content: center; border: 1px solid #333; transition: 0.3s;" onmouseover="this.style.borderColor='#2ecc71'; this.style.transform='scale(1.05)'" onmouseout="this.style.borderColor='#333'; this.style.transform='scale(1)'">
                                                                @if($proy->imagen)
                                                                    <img src="{{ asset('storage/' . $proy->imagen) }}" style="width: 100%; height: 100%; object-fit: cover;">
                                                                @else
                                                                    <i class="fa-solid fa-briefcase" style="color: #2ecc71; font-size: 14px;"></i>
                                                                @endif
                                                            </div>
                                                            <div style="display: flex; flex-direction: column;">
                                                                <span style="transition: 0.3s; font-weight: 600; font-size: 11px;" onmouseover="this.style.color='#2ecc71'" onmouseout="this.style.color='inherit'">{{ $proy->titulo }}</span>
                                                                <span style="font-size: 11px; color: #555; text-transform: uppercase;">Proyecto</span>
                                                            </div>
                                                        </a>
                                                    </div>
                                                </td>
                                                <td style="padding: 15px;">
                                                    <span style="font-size: 11px; background: #3498db22; color: #3498db; border: 1px solid #3498db44; padding: 4px 10px; border-radius: 12px; text-transform: uppercase; font-weight: bold;">
                                                        {{ $proy->categoria->nombre ?? 'General' }}
                                                    </span>
                                                </td>
                                                <td style="padding: 15px;">
                                                    <div style="display: flex; flex-direction: column; font-size: 11px; color: #ccc;">
                                                        <span>{{ $proy->created_at->format('d/m/Y') }}</span>
                                                        <span style="font-size: 11px; color: #555;">{{ $proy->created_at->format('H:i') }}</span>
                                                    </div>
                                                </td>
                                                <td style="padding: 15px;">
                                                    <form action="{{ route('proyectos.toggle', $proy->id) }}" method="POST">
                                                        @csrf
                                                        @method('PATCH')
                                                        @if($proy->estado)
                                                            <button type="submit" title="Click para desactivar" style="background: #2ecc7122; color: #2ecc71; border: 1px solid #2ecc7144; padding: 4px 10px; border-radius: 6px; font-size: 11px; text-transform: uppercase; cursor: pointer; transition: 0.3s; font-weight: 700;">
                                                                <i class="fa-solid fa-check-circle" style="margin-right: 4px;"></i> Activo
                                                            </button>
                                                        @else
                                                            <button type="submit" title="Click para activar" style="background: #e74c3c22; color: #e74c3c; border: 1px solid #e74c3c44; padding: 4px 10px; border-radius: 6px; font-size: 11px; text-transform: uppercase; cursor: pointer; transition: 0.3s; font-weight: 700;">
                                                                <i class="fa-solid fa-times-circle" style="margin-right: 4px;"></i> Inactivo
                                                            </button>
                                                        @endif
                                                    </form>
                                                </td>
                                                <td style="padding: 15px; text-align: center;">
                                                    <div style="display: flex; justify-content: center; gap: 10px;">
                                                        <button onclick="openEditProyectoModal({{ $proy->id }})" class="action-btn" title="Editar" style="background: #3498db22; border: none; color: #3498db; width: 35px; height: 35px; border-radius: 50%; cursor: pointer; transition: 0.3s;"><i class="fa-solid fa-pen"></i></button>
                                                        <form action="{{ route('proyectos.destroy', $proy->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de desactivar este proyecto? Pasará a estado Inactivo.')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="action-btn" title="Desactivar" style="background: #e74c3c22; border: none; color: #e74c3c; width: 35px; height: 35px; border-radius: 50%; cursor: pointer; transition: 0.3s;"><i class="fa-solid fa-power-off"></i></button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                        @endforelse

                                        @if($publicaciones->isEmpty() && $proyectos->isEmpty())
                                            <tr>
                                                <td colspan="3" style="padding: 30px; text-align: center; color: #888;">
                                                    No se encontraron resultados 
                                                    @if(request('search')) para "{{ request('search') }}" @endif
                                                    @if(request('tipo')) en la categoría "{{ request('tipo') }}" @endif
                                                </td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                            
                            <!-- Paginación -->
                            <div style="padding: 15px; background: #111; border-top: 1px solid #333;">
                                @if($publicaciones->hasPages() || $proyectos->hasPages())
                                    <div style="display: flex; flex-direction: column; gap: 15px;">
                                        @if($publicaciones->hasPages())
                                            <div>
                                                <span style="font-size: 11px; color: var(--primary); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px; display: block;">Páginas Publicaciones</span>
                                                <div class="pagination-wrapper">
                                                    {{ $publicaciones->links('vendor.pagination.bootstrap-custom') }}
                                                </div>
                                            </div>
                                        @endif
                                        @if($proyectos->hasPages())
                                            <div>
                                                <span style="font-size: 11px; color: #2ecc71; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px; display: block;">Páginas Proyectos</span>
                                                <div class="pagination-wrapper">
                                                    {{ $proyectos->links('vendor.pagination.bootstrap-custom') }}
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </main>
    </div>

    <!-- Script para Menú Responsivo -->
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
    @include('components.publicacion-modal')
    @include('components.publicacion-edit-modal')
    @include('components.proyecto-edit-modal')
    @include('components.change-password-modal')

    <!-- Inicialización de Gráficos con Chart.js -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const rawData = @json($chartData['tipos']);
            const labels = rawData.map(item => item.tipo.toUpperCase());
            const counts = rawData.map(item => item.total);

            Chart.defaults.color = '#555';
            Chart.defaults.font.family = "'Nunito', sans-serif";

            // DONUT CHART - MIX
            const ctxDonut = document.getElementById('contentDonutChart');
            if (ctxDonut) {
                new Chart(ctxDonut, {
                    type: 'doughnut',
                    data: {
                        labels: labels,
                        datasets: [{
                            data: counts,
                            backgroundColor: ['#CC0000', '#1a1a1a', '#333', '#8B0000'],
                            borderWidth: 0,
                            hoverOffset: 10
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '80%',
                        plugins: { legend: { display: false } }
                    }
                });
            }
        });
    </script>
</body>
</html>
