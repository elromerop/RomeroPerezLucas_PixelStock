{{-- PLANTILLA DE FORMULARI: crear o editar --}}
{{-- Per editar: canvia l'action i posa el valor actual a old('camp', $element->camp) --}}
@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-3">Nou element</h1>

    <form method="POST" action="{{ route('productes.update', $producte) }}" class="card card-body">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nom</label>
            <input type="text" name="nom" class="form-control" value="{{ old('nom', $producte->nom) }}">
        </div>

        {{-- Camp numèric --}}
        <div class="mb-3">
            <label class="form-label">Preu</label>
            <input type="number" name="preu_venda" class="form-control" value="{{ old('preu_venda', $producte->preu_venda) }}">
        </div>

        {{-- Desplegable a partir d'un enum: el controlador passa $opcions = NomEnum::cases() --}}
        <div class="mb-3">
            <label class="form-label">Plataforma</label>
            <select name="plataforma" class="form-select">
                @foreach ($plataformes as $plat)
                    <option value="{{ $plat->value }}" @selected(old('plataforma', $producte->plataforma) == $plat->value)>
                        {{ $plat->value }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Desplegable a partir d'un altre model: el controlador passa $categories = Categoria::all() --}}
        <div class="mb-3">
            <label class="form-label">Categoria</label>
            <select name="categoria_id" class="form-select">
                @foreach ($categories as $categoria)
                    <option value="{{ $categoria->id }}" @selected(old('categoria_id', $producte->categoria_id) == $categoria->id)>
                        {{ $categoria->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <button type="submit" class="btn btn-success">Desar</button>
            <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">Cancel·lar</a>
        </div>
    </form>
@endsection
