@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Créer une Classe</h1>

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('classes.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="nombre_eleves" class="form-label">Nombre d'élèves</label>
            <input type="number" name="nombre_eleves" id="nombre_eleves" value="{{ old('nombre_eleves') }}" class="form-control" required min="0">
        </div>

        <div class="mb-3">
            <label for="programme" class="form-label">Programme</label>
            <textarea name="programme" id="programme" class="form-control" rows="3">{{ old('programme') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="year_id" class="form-label">Année scolaire</label>
            <select name="year_id" id="year_id" class="form-select" required>
                <option value="">-- Sélectionner --</option>
                @foreach ($years as $year)
                <option value="{{ $year->id }}" {{ old('year_id') == $year->id ? 'selected' : '' }}>
                    {{ $year->annee }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Modules</label><br>
            @foreach ($modules as $module)
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="modules[]" value="{{ $module->id }}" id="module{{ $module->id }}" 
                {{ (is_array(old('modules')) && in_array($module->id, old('modules'))) ? 'checked' : '' }}>
                <label class="form-check-label" for="module{{ $module->id }}">{{ $module->nom }}</label>
            </div>
            @endforeach
        </div>

        <div class="mb-3">
            <label class="form-label">Enseignants</label><br>
            @foreach ($enseignants as $enseignant)
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="enseignants[]" value="{{ $enseignant->id }}" id="enseignant{{ $enseignant->id }}" 
                {{ (is_array(old('enseignants')) && in_array($enseignant->id, old('enseignants'))) ? 'checked' : '' }}>
                <label class="form-check-label" for="enseignant{{ $enseignant->id }}">{{ $enseignant->nom }}</label>
            </div>
            @endforeach
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>
</div>
@endsection
