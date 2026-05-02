@extends('layouts.app')

@section('content')
    <h2>Crear Nuevo Personaje</h2>

    <form action="{{ route('characters.store') }}" method="POST">
        @csrf

        <div>
            <label>Name:</label>
            <input type="text" name="name" value="{{ old('name') }}" required>
            @error('name') <span style="color:red;">{{ $message }}</span> @enderror
        </div>
        <br>
        <div>
            <label>Level:</label>
            <input type="number" name="level" value="{{ old('level', 1) }}" min="1">
            @error('level') <span style="color:red;">{{ $message }}</span> @enderror
        </div>
        <br>
        
        <button type="submit">Crear Personaje</button>
        <a href="{{ route('characters.index') }}">
            <button type="button">Cancelar</button>
        </a>
    </form>
@endsection