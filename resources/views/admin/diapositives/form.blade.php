@extends('admin.layout')

@section('titol', $diapositiva ? 'Editar Diapositiva' : 'Nova Diapositiva')

@section('contingut')
    <div class="page-header">
        <div>
            <h2>{{ $diapositiva ? '✏️ Editar Diapositiva' : '➕ Nova Diapositiva' }}</h2>
            <p class="breadcrumb">
                <a href="{{ route('admin.pantalles.index') }}" style="color: #3b82f6; text-decoration: none;">Pantalles</a>
                → <a href="{{ route('admin.pantalles.diapositives.index', $pantalla->id) }}" style="color: #3b82f6; text-decoration: none;">{{ $pantalla->nom }}</a>
                → {{ $diapositiva ? $diapositiva->titol : 'Crear nova' }}
            </p>
        </div>
    </div>

    <div class="card">
        <form method="POST" 
              action="{{ $diapositiva 
                  ? route('admin.pantalles.diapositives.update', [$pantalla->id, $diapositiva->id]) 
                  : route('admin.pantalles.diapositives.store', $pantalla->id) }}">
            @csrf
            @if($diapositiva) @method('PUT') @endif

            <div class="form-group">
                <label for="titol">Títol de la Diapositiva *</label>
                <input type="text" id="titol" name="titol" class="form-control"
                       value="{{ old('titol', $diapositiva->titol ?? '') }}" required
                       placeholder="Ex: Benvinguts a l'Edifici H">
            </div>

            <div class="form-group">
                <label for="contingut">Contingut (HTML permès)</label>
                <textarea id="contingut" name="contingut" class="form-control" style="min-height: 180px;"
                          placeholder="<h2>Títol</h2><p>Contingut de la diapositiva...</p>">{{ old('contingut', $diapositiva->contingut ?? '') }}</textarea>
                <small style="color: #64748b;">Pots usar HTML: &lt;h2&gt;, &lt;p&gt;, &lt;ul&gt;, &lt;li&gt;, &lt;strong&gt;, etc.</small>
            </div>

            <div class="form-group">
                <label for="imatge_url">URL de la Imatge</label>
                <input type="url" id="imatge_url" name="imatge_url" class="form-control"
                       value="{{ old('imatge_url', $diapositiva->imatge_url ?? '') }}"
                       placeholder="https://exemple.com/imatge.jpg">
            </div>

            @if(old('imatge_url', $diapositiva->imatge_url ?? ''))
                <div class="form-group">
                    <label>Previsualització:</label>
                    <img src="{{ old('imatge_url', $diapositiva->imatge_url ?? '') }}" 
                         alt="Preview" style="max-width: 300px; border-radius: 8px; margin-top: 4px;">
                </div>
            @endif

            <div class="form-row">
                <div class="form-group">
                    <label for="tipus">Tipus de Contingut *</label>
                    <select id="tipus" name="tipus" class="form-control">
                        <option value="manual" {{ old('tipus', $diapositiva->tipus ?? 'manual') == 'manual' ? 'selected' : '' }}>
                            📝 Manual
                        </option>
                        <option value="rss" {{ old('tipus', $diapositiva->tipus ?? '') == 'rss' ? 'selected' : '' }}>
                            📡 RSS Feed
                        </option>
                        <option value="api" {{ old('tipus', $diapositiva->tipus ?? '') == 'api' ? 'selected' : '' }}>
                            🔗 API Externa
                        </option>
                    </select>
                </div>

                <div class="form-group" id="fontUrlGroup">
                    <label for="font_url">URL de la Font (RSS/API)</label>
                    <input type="url" id="font_url" name="font_url" class="form-control"
                           value="{{ old('font_url', $diapositiva->font_url ?? '') }}"
                           placeholder="https://feeds.example.com/rss.xml">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="ordre">Ordre de visualització *</label>
                    <input type="number" id="ordre" name="ordre" class="form-control"
                           value="{{ old('ordre', $diapositiva->ordre ?? 0) }}" min="0" required>
                </div>

                <div class="form-group">
                    <label for="duracio">Duració (segons) *</label>
                    <input type="number" id="duracio" name="duracio" class="form-control"
                           value="{{ old('duracio', $diapositiva->duracio ?? 10) }}" min="1" max="120" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <div class="form-check">
                        <input type="checkbox" id="activa" name="activa"
                               {{ old('activa', $diapositiva->activa ?? true) ? 'checked' : '' }}>
                        <label for="activa" style="margin-bottom: 0;">Diapositiva activa</label>
                    </div>
                </div>

                <div class="form-group">
                    <div class="form-check">
                        <input type="checkbox" id="fixada" name="fixada"
                               {{ old('fixada', $diapositiva->fixada ?? false) ? 'checked' : '' }}>
                        <label for="fixada" style="margin-bottom: 0;">📌 Fixar (pin) — Només es mostrarà aquesta</label>
                    </div>
                    <small style="color: #f59e0b; font-size: 11px; margin-left: 26px;">
                        Quan una diapositiva està fixada, el visor NOMÉS mostra les entrades fixades.
                    </small>
                </div>
            </div>

            <div class="btn-group" style="margin-top: 16px;">
                <button type="submit" class="btn btn-primary">
                    {{ $diapositiva ? '💾 Actualitzar' : '➕ Crear Diapositiva' }}
                </button>
                <a href="{{ route('admin.pantalles.diapositives.index', $pantalla->id) }}" class="btn btn-danger">Cancel·lar</a>
            </div>
        </form>
    </div>

    <script>
        // Mostrar/amagar el camp font_url segons el tipus
        document.getElementById('tipus').addEventListener('change', function() {
            const fontGroup = document.getElementById('fontUrlGroup');
            fontGroup.style.display = this.value === 'manual' ? 'none' : 'block';
        });
        // Trigger inicial
        document.getElementById('tipus').dispatchEvent(new Event('change'));
    </script>
@endsection
