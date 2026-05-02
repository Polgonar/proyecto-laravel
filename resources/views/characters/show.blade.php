@extends('layouts.app')

@section('content')
    <h2>Detalles del Personaje</h2>

    <ul>
        <li><strong>ID:</strong> {{ $character->id }}</li>
        <li><strong>Nombre:</strong> {{ $character->name }}</li>
        <li><strong>Nivel:</strong> {{ $character->level ?? 1 }}</li>
        <li><strong>Dueño:</strong> {{ $character->user->name ?? 'Desconocido' }}</li>
        <li><strong>Fecha de creación:</strong> {{ $character->created_at }}</li>
    </ul>

    <br>
    <a href="{{ route('characters.index') }}">
        <button type="button">Volver al listado</button>
    </a>
@endsection
