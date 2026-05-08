@extends('admin.layout')

@section('titol', 'Pantalles')

@section('contingut')
    <div class="page-header">
        <div>
            <h2>🖥️ Gestió de Pantalles</h2>
            <p class="breadcrumb">Administra les pantalles de Digital Signage</p>
        </div>
        <a href="{{ route('admin.pantalles.create') }}" class="btn btn-primary">+ Nova Pantalla</a>
    </div>

    <div class="card">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Ubicació</th>
                        <th>Ordre</th>
                        <th>Diapositives</th>
                        <th>Estat</th>
                        <th>Bloqueig</th>
                        <th>Accions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pantalles as $pantalla)
                        <tr>
                            <td>#{{ $pantalla->id }}</td>
                            <td><strong>{{ $pantalla->nom }}</strong></td>
                            <td>{{ $pantalla->ubicacio }}</td>
                            <td>
                                @if($pantalla->ordre_contingut === 'manual_primer')
                                    <span class="badge badge-info">📝 Manual 1r</span>
                                @else
                                    <span class="badge badge-warning">🌐 Web 1r</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.pantalles.diapositives.index', $pantalla->id) }}"
                                   class="badge badge-info">
                                    {{ $pantalla->diapositives_count }} slides →
                                </a>
                            </td>
                            <td>
                                <form action="{{ route('admin.pantalles.toggleActiva', $pantalla->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="badge {{ $pantalla->activa ? 'badge-success' : 'badge-warning' }}" 
                                            style="border:none; cursor:pointer;">
                                        {{ $pantalla->activa ? '✅ Activa' : '⏸️ Inactiva' }}
                                    </button>
                                </form>
                            </td>
                            <td>
                                <form action="{{ route('admin.pantalles.toggleBloqueig', $pantalla->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="badge {{ $pantalla->bloquejada ? 'badge-danger' : 'badge-success' }}" 
                                            style="border:none; cursor:pointer;">
                                        {{ $pantalla->bloquejada ? '🔒 Bloquejada' : '🔓 Lliure' }}
                                    </button>
                                </form>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('admin.pantalles.edit', $pantalla->id) }}" class="btn btn-warning btn-sm">✏️</a>
                                    <a href="/visor/?pantalla={{ $pantalla->id }}" target="_blank" class="btn btn-success btn-sm">👁️</a>
                                    <form action="{{ route('admin.pantalles.destroy', $pantalla->id) }}" method="POST" 
                                          onsubmit="return confirm('Segur que vols eliminar aquesta pantalla?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">🗑️</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="empty-state">
                                    <div class="icon">🖥️</div>
                                    <p>No hi ha pantalles creades.</p>
                                    <a href="{{ route('admin.pantalles.create') }}" class="btn btn-primary">Crear Primera Pantalla</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
