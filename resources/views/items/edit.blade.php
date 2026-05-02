@extends('layouts.app')

@section('content')

<h2>Editar Item</h2>

<form action="{{ route('items.update', $item) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')

    <div>
        <label>Name:</label>
        <input type="text" name="name" value="{{ $item->name }}">
    </div>

    <div>
        <label>Type:</label>
        <select name="type" value="{{ $item->type }}">
            <option value="">--Seleccionar --</option>
            <option value="weapons">Weapons</option>
            <option value="armor">Armor</option>
            <option value="consumable">Consumable</option>
        </select>
    </div>

    <div>
        <label>Slot:</label>
        <select name="slot" value="{{ $item->slot }}">
            <option value="">Nullable</option>
            <option value="head">Head</option>
            <option value="body">Body</option>
            <option value="weapon">Weapon</option>
        </select>
    </div>

    <div>
        <label>Power:</label>
        <input type="number" name="power" min="1" max="100" value="{{ $item->power }}">
    </div>

    <br>

    <div>
        <label>Imagen Actual:</label><br>
        @if($item->image)
            <img src="{{ asset('storage/' . $item->image) }}" alt="Imagen de {{ $item->name }}" width="100">
        @else
            <span>Sin imagen</span>
        @endif
    </div>
    <br>
    <div>
        <label>Subir nueva Imagen:</label>
        <input type="file" name="image" accept="image/*">
        @error('image') <span style="color:red;">{{ $message }}</span> @enderror
    </div>

    <br>

    <button type="submit">Guardar</button>

    <a href="{{ route('items.index') }}">
        <button type="button">Cancelar</button>
    </a>

</form>

@endsection