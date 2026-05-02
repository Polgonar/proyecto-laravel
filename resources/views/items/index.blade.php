@extends('layouts.app')

@section('content')

<h2>Lista de Items</h2>

@can('create', App\Models\Item::class)
    <a href="{{ route('items.create') }}">Crear item</a>
@endcan

<table border="1" cellpadding="5">
    <thead>
        <tr>
            <th>ID</th>
            <th>Imagen</th>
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
                <td>
                    @if($item->image)
                        <img src="{{ asset('storage/' . $item->image) }}" width="50" alt="img">
                    @else
                        N/A
                    @endif
                </td>
                <td>{{ $item->name }}</td>
                <td>{{ $item->type }}</td>
                <td>{{ $item->slot }}</td>
                <td>{{ $item->power }}</td>
                @can('update', $item)
                    <td>
                        <a href="{{ route('items.edit', $item) }}">Editar</a>
                    </td>
                @endcan
                @can('delete', $item)
                    <td>
                        <form action="{{ route('items.destroy', $item) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Eliminar</button>
                        </form>
                    </td>
                @endcan
            </tr>
        @empty
            <tr>
                <td colspan="5">No hay items</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection