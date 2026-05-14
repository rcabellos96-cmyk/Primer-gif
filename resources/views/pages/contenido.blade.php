@extends('layouts.dashboard')

@section('title', 'Contenido - Studio Film')

@section('content')
    <!-- TABLA DE CONTENIDO -->
    <div class="dash-content-wrapper">
        <div class="content-header-bar">
            <h2 class="dash-title">Contenido</h2>
            <a href="{{ route('dashboard') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Nueva Publicación</a>
        </div>
        
        <div class="content-table-wrapper box-panel">
            
            <div class="table-filters">
                <div class="filter-tabs">
                    <button class="tab-btn active">Todas</button>
                    <button class="tab-btn">Publicadas</button>
                    <button class="tab-btn">Borradores</button>
                </div>
                <div class="filter-actions">
                    <select class="dash-select small-select">
                        <option>Tipo de publicación</option>
                        <option>Foto</option>
                        <option>Video</option>
                    </select>
                    <div class="dash-search table-search">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" placeholder="Buscar por ID o texto">
                    </div>
                </div>
            </div>

            <table class="content-table">
                <thead>
                    <tr>
                        <th width="5%"><input type="checkbox"></th>
                        <th width="40%">Publicación (Nombre)</th>
                        <th width="20%">Usuario</th>
                        <th width="15%">Estado</th>
                        <th width="20%">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Item 1 -->
                    <tr>
                        <td><input type="checkbox"></td>
                        <td>
                            <div class="post-cell">
                                <img src="{{ asset('images/boda-pareja.jpg') }}" alt="Post" onerror="this.src='https://via.placeholder.com/50'">
                                <div class="post-details">
                                    <strong>Boda de María y Juanito</strong>
                                    <span><i class="fa-brands fa-instagram"></i> Foto · Hace 2 días</span>
                                </div>
                            </div>
                        </td>
                        <td>Admin Rodrigo</td>
                        <td><span class="status-badge status-active">Activo</span></td>
                        <td>
                            <button class="action-btn" title="Editar"><i class="fa-solid fa-pen"></i></button>
                            <button class="action-btn" title="Ver"><i class="fa-solid fa-eye"></i></button>
                            <button class="action-btn text-danger" title="Eliminar"><i class="fa-solid fa-trash"></i></button>
                        </td>
                    </tr>
                    
                    <!-- Item 2 -->
                    <tr>
                        <td><input type="checkbox"></td>
                        <td>
                            <div class="post-cell">
                                <img src="{{ asset('images/foto1.jpg') }}" alt="Post" onerror="this.src='https://via.placeholder.com/50'">
                                <div class="post-details">
                                    <strong>Sesión pre-boda en el campo</strong>
                                    <span><i class="fa-brands fa-facebook"></i> Video · Hace 1 semana</span>
                                </div>
                            </div>
                        </td>
                        <td>Admin Rodrigo</td>
                        <td><span class="status-badge status-inactive">Desactivado</span></td>
                        <td>
                            <button class="action-btn" title="Editar"><i class="fa-solid fa-pen"></i></button>
                            <button class="action-btn" title="Ver"><i class="fa-solid fa-eye"></i></button>
                            <button class="action-btn text-danger" title="Eliminar"><i class="fa-solid fa-trash"></i></button>
                        </td>
                    </tr>

                    <!-- Item 3 -->
                    <tr>
                        <td><input type="checkbox"></td>
                        <td>
                            <div class="post-cell">
                                <img src="{{ asset('images/foto2.jpg') }}" alt="Post" onerror="this.src='https://via.placeholder.com/50'">
                                <div class="post-details">
                                    <strong>Detalles florales del evento</strong>
                                    <span><i class="fa-brands fa-instagram"></i> Foto · Hace 2 semanas</span>
                                </div>
                            </div>
                        </td>
                        <td>Editor Carlos</td>
                        <td><span class="status-badge status-active">Activo</span></td>
                        <td>
                            <button class="action-btn" title="Editar"><i class="fa-solid fa-pen"></i></button>
                            <button class="action-btn" title="Ver"><i class="fa-solid fa-eye"></i></button>
                            <button class="action-btn text-danger" title="Eliminar"><i class="fa-solid fa-trash"></i></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
