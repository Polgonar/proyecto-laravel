@extends('layouts.app')

@section('content')

<h2>Lista de Items</h2>

<form action="{{ route('items.create') }}" method="POST">
    @csrf
    <button type="submit">Crear item</button>
</form>

<table border="1" cellpadding="5">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Type</th>
            <th>Slot</th>
            <th>Power</th>
        </tr>
    </thead>
    <tbody>
        @forelse($items as $item)
            <tr>
                <td>{{ $item->id }}</td>
                <td>{{ $item->name }}</td>
                <td>{{ $item->type }}</td>
                <td>{{ $item->slot ?? '-' }}</td>
                <td>{{ $item->power }}</td>
                <td><button>Editar</button></td>
                <td><button>Eliminar</button></td>
            </tr>
        @empty
            <tr>
                <td colspan="5">No hay items</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection