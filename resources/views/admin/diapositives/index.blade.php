@extends('admin.layout')

@section('titol', 'Diapositives - ' . $pantalla->nom)

@section('contingut')
    <div class="page-header">
        <div>
            <h2>🎞️ Diapositives</h2>
            <p class="breadcrumb">
                <a href="{{ route('admin.pantalles.index') }}" style="color: #3b82f6; text-decoration: none;">Pantalles</a>
                → {{ $pantalla->nom }} ({{ $pantalla->ubicacio }})
            </p>
        </div>
        <div class="btn-group">
            <a href="{{ route('admin.pantalles.diapositives.create', $pantalla->id) }}" class="btn btn-primary">+ Nova Diapositiva</a>
            <a href="/visor/?pantalla={{ $pantalla->id }}" target="_blank" class="btn btn-success">👁️ Veure Visor</a>
        </div>
    </div>

    <!-- Pantalla info -->
    <div class="card" style="margin-bottom: 24px;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <strong style="font-size: 16px;">🖥️ {{ $pantalla->nom }}</strong>
                <p style="color: #94a3b8; font-size: 13px; margin-top: 4px;">{{ $pantalla->descripcio ?? 'Sense descripció' }}</p>
                <p style="color: #64748b; font-size: 12px; margin-top: 4px;">
                    Ordre: {{ $pantalla->ordre_contingut === 'manual_primer' ? '📝 Manual primer' : '🌐 Web primer' }}
                </p>
            </div>
            <div style="display: flex; gap: 8px;">
                @if($pantalla->activa)
                    <span class="badge badge-success">✅ Activa</span>
                @else
                    <span class="badge badge-warning">⏸️ Inactiva</span>
                @endif
                @if($pantalla->bloquejada)
                    <span class="badge badge-danger">🔒 Bloquejada</span>
                @endif
            </div>
        </div>
    </div>

    @php
        $hiHaFixades = $diapositives->where('fixada', true)->count() > 0;
    @endphp

    @if($hiHaFixades)
        <div class="alert alert-warning" style="background: rgba(245, 158, 11, 0.1); border: 1px solid rgba(245, 158, 11, 0.3); color: #f59e0b;">
            📌 <strong>Hi ha diapositives fixades!</strong> El visor només mostrarà les entrades fixades. La resta de contingut (manual i web) quedarà ocult.
        </div>
    @endif

    <!-- Diapositives table -->
    <div class="card">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Ordre</th>
                        <th>Títol</th>
                        <th>Tipus</th>
                        <th>Duració</th>
                        <th>Imatge</th>
                        <th>Estat</th>
                        <th>Fixada</th>
                        <th>Accions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($diapositives as $diapositiva)
                        <tr style="{{ $diapositiva->fixada ? 'background: rgba(245, 158, 11, 0.05);' : '' }}">
                            <td>
                                <span class="badge badge-info">#{{ $diapositiva->ordre }}</span>
                            </td>
                            <td>
                                <strong>{{ $diapositiva->titol }}</strong>
                                @if($diapositiva->fixada)
                                    <span style="color: #f59e0b; font-size: 14px;" title="Fixada">📌</span>
                                @endif
                            </td>
                            <td>
                                @switch($diapositiva->tipus)
                                    @case('manual')
                                        <span class="badge badge-info">📝 Manual</span>
                                        @break
                                    @case('rss')
                                        <span class="badge badge-warning">📡 RSS</span>
                                        @break
                                    @case('api')
                                        <span class="badge badge-success">🔗 API</span>
                                        @break
                                @endswitch
                            </td>
                            <td>{{ $diapositiva->duracio }}s</td>
                            <td>
                                @if($diapositiva->imatge_url)
                                    <img src="{{ $diapositiva->imatge_url }}" alt="{{ $diapositiva->titol }}" 
                                         style="width: 80px; height: 45px; object-fit: cover; border-radius: 6px;">
                                @else
                                    <span style="color: #475569; font-size: 12px;">—</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('admin.pantalles.diapositives.toggleActiva', [$pantalla->id, $diapositiva->id]) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="badge {{ $diapositiva->activa ? 'badge-success' : 'badge-warning' }}" 
                                            style="border:none; cursor:pointer;">
                                        {{ $diapositiva->activa ? '✅ Activa' : '⏸️ Inactiva' }}
                                    </button>
                                </form>
                            </td>
                            <td>
                                <form action="{{ route('admin.pantalles.diapositives.toggleFixada', [$pantalla->id, $diapositiva->id]) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="badge {{ $diapositiva->fixada ? 'badge-warning' : 'badge-info' }}" 
                                            style="border:none; cursor:pointer;" title="{{ $diapositiva->fixada ? 'Desfixar' : 'Fixar (pin)' }}">
                                        {{ $diapositiva->fixada ? '📌 Fixada' : '📎 No fixada' }}
                                    </button>
                                </form>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('admin.pantalles.diapositives.edit', [$pantalla->id, $diapositiva->id]) }}" 
                                       class="btn btn-warning btn-sm">✏️</a>
                                    <form action="{{ route('admin.pantalles.diapositives.destroy', [$pantalla->id, $diapositiva->id]) }}" 
                                          method="POST" onsubmit="return confirm('Segur que vols eliminar aquesta diapositiva?')">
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
                                    <div class="icon">🎞️</div>
                                    <p>No hi ha diapositives per a aquesta pantalla.</p>
                                    <a href="{{ route('admin.pantalles.diapositives.create', $pantalla->id) }}" 
                                       class="btn btn-primary">Crear Primera Diapositiva</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
