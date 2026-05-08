@extends('admin.layout')

@section('titol', 'Dashboard')

@section('contingut')
    <div class="page-header">
        <div>
            <h2>📊 Dashboard</h2>
            <p class="breadcrumb">Resum general del sistema</p>
        </div>
    </div>

    <!-- Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">🖥️</div>
            <div class="stat-value">{{ $totalPantalles }}</div>
            <div class="stat-label">Pantalles Totals</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">✅</div>
            <div class="stat-value">{{ $pantallesActives }}</div>
            <div class="stat-label">Pantalles Actives</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">🔒</div>
            <div class="stat-value">{{ $pantallesBloquejades }}</div>
            <div class="stat-label">Pantalles Bloquejades</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">🎞️</div>
            <div class="stat-value">{{ $totalDiapositives }}</div>
            <div class="stat-label">Diapositives Totals</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">▶️</div>
            <div class="stat-value">{{ $diapositivesActives }}</div>
            <div class="stat-label">Diapositives Actives</div>
        </div>
    </div>

    <!-- Pantalles Overview -->
    <div class="card">
        <div class="card-header">
            <h3>🖥️ Resum de Pantalles</h3>
            <a href="{{ route('admin.pantalles.create') }}" class="btn btn-primary btn-sm">+ Nova Pantalla</a>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Ubicació</th>
                        <th>Diapositives</th>
                        <th>Estat</th>
                        <th>Accions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pantalles as $pantalla)
                        <tr>
                            <td><strong>{{ $pantalla->nom }}</strong></td>
                            <td>{{ $pantalla->ubicacio }}</td>
                            <td>
                                <span class="badge badge-info">{{ $pantalla->diapositives_count }} slides</span>
                            </td>
                            <td>
                                @if($pantalla->bloquejada)
                                    <span class="badge badge-danger">🔒 Bloquejada</span>
                                @elseif($pantalla->activa)
                                    <span class="badge badge-success">✅ Activa</span>
                                @else
                                    <span class="badge badge-warning">⏸️ Inactiva</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('admin.pantalles.diapositives.index', $pantalla->id) }}" 
                                       class="btn btn-primary btn-sm">📋 Slides</a>
                                    <a href="/visor/?pantalla={{ $pantalla->id }}" target="_blank"
                                       class="btn btn-success btn-sm">👁️ Visor</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">
                                <p>No hi ha pantalles creades encara.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
