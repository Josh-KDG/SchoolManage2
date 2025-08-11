<!-- resources/views/intendants/create.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Créer un Surveillant</h1>

    <!-- Affichage des erreurs -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Formulaire -->
    <form action="{{ route('surveillants.store') }}" method="POST">
        @csrf

        <!-- Informations de l'utilisateur -->
        <h3>Informations Utilisateur</h3>
        <div class="mb-3">
            <label for="name">Nom</label>
            <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="prenom">Prenom</label>
            <input type="text" name="prenom" value="{{ old('prenom') }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="email">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="password">Mot de passe</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <!-- Informations spécifiques à Intendant -->
        <h3>Informations Surveillant</h3>
        <div class="mb-3">
            <label for="Bureau">Bureau</label>
            <select name="Bureau" class="form-control" required>
                <option value="">-- Sélectionner --</option>
                <option value="1" {{ old('Bureau') == '1' ? 'selected' : '' }}>Bureau 1</option>
                <option value="2" {{ old('Bureau') == '2' ? 'selected' : '' }}>Bureau 2</option>
                <option value="3" {{ old('Bureau') == '3' ? 'selected' : '' }}>Bureau 3</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>
</div>
@endsection
