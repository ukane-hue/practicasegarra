@extends('admin.layout')

@section('titol', $pantalla ? 'Editar Pantalla' : 'Nova Pantalla')

@section('contingut')
    <div class="page-header">
        <div>
            <h2>{{ $pantalla ? '✏️ Editar Pantalla' : '➕ Nova Pantalla' }}</h2>
            <p class="breadcrumb">
                <a href="{{ route('admin.pantalles.index') }}" style="color: #3b82f6; text-decoration: none;">Pantalles</a>
                → {{ $pantalla ? $pantalla->nom : 'Crear nova' }}
            </p>
        </div>
    </div>

    <div class="card">
        <form method="POST" 
              action="{{ $pantalla ? route('admin.pantalles.update', $pantalla->id) : route('admin.pantalles.store') }}">
            @csrf
            @if($pantalla) @method('PUT') @endif

            <div class="form-group">
                <label for="nom">Nom de la Pantalla *</label>
                <input type="text" id="nom" name="nom" class="form-control" 
                       value="{{ old('nom', $pantalla->nom ?? '') }}" required
                       placeholder="Ex: Vestíbul Principal">
            </div>

            <div class="form-group">
                <label for="ubicacio">Ubicació *</label>
                <input type="text" id="ubicacio" name="ubicacio" class="form-control"
                       value="{{ old('ubicacio', $pantalla->ubicacio ?? '') }}" required
                       placeholder="Ex: Planta Baixa - Entrada">
            </div>

            <div class="form-group">
                <label for="descripcio">Descripció</label>
                <textarea id="descripcio" name="descripcio" class="form-control"
                          placeholder="Descripció opcional de la pantalla...">{{ old('descripcio', $pantalla->descripcio ?? '') }}</textarea>
            </div>

            <div class="form-group">
                <label for="ordre_contingut">Ordre del contingut *</label>
                <select id="ordre_contingut" name="ordre_contingut" class="form-control">
                    <option value="web_primer" {{ old('ordre_contingut', $pantalla->ordre_contingut ?? 'web_primer') == 'web_primer' ? 'selected' : '' }}>
                        🌐 Notícies web primer, després les manuals
                    </option>
                    <option value="manual_primer" {{ old('ordre_contingut', $pantalla->ordre_contingut ?? '') == 'manual_primer' ? 'selected' : '' }}>
                        📝 Entrades manuals primer, després les notícies web
                    </option>
                </select>
                <small style="color: #64748b;">Determina l'ordre en què es mostren els continguts al visor.</small>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <div class="form-check">
                        <input type="checkbox" id="activa" name="activa" 
                               {{ old('activa', $pantalla->activa ?? true) ? 'checked' : '' }}>
                        <label for="activa" style="margin-bottom: 0;">Pantalla activa</label>
                    </div>
                </div>

                <div class="form-group">
                    <div class="form-check">
                        <input type="checkbox" id="bloquejada" name="bloquejada"
                               {{ old('bloquejada', $pantalla->bloquejada ?? false) ? 'checked' : '' }}>
                        <label for="bloquejada" style="margin-bottom: 0;">Pantalla bloquejada</label>
                    </div>
                </div>
            </div>

            <div class="btn-group" style="margin-top: 16px;">
                <button type="submit" class="btn btn-primary">
                    {{ $pantalla ? '💾 Actualitzar' : '➕ Crear Pantalla' }}
                </button>
                <a href="{{ route('admin.pantalles.index') }}" class="btn btn-danger">Cancel·lar</a>
            </div>
        </form>
    </div>
@endsection
