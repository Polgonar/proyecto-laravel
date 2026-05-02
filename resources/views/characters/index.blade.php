@extends('layouts.app')

@section('content')
    <h2>Lista de Personajes</h2>

    <a href="{{ route('characters.create') }}">Crear personaje</a>
    <br><br>

    <table border="1" cellpadding="5">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Level</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($characters as $character)
                <tr>
                    <td>{{ $character->id }}</td>
                    <td>{{ $character->name }}</td>
                    <td>{{ $character->level ?? 1 }}</td>
                    <td>
                        <a href="{{ route('characters.show', $character) }}">Ver Detalles</a>
                        
                        @can('update', $character)
                            | <a href="{{ route('characters.edit', $character) }}">Editar</a>
                        @endcan
                        
                        @can('delete', $character)
                            <form action="{{ route('characters.destroy', $character) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('¿Seguro que quieres borrar este personaje?')">Eliminar</button>
                            </form>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">No tienes personajes todavía.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection