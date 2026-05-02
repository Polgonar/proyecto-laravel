@extends('layouts.app')

@section('content')

<h2>Crear Item</h2>

<form action="{{ route('items.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div>
        <label>Name:</label>
        <input type="text" name="name">
    </div>

    <div>
        <label>Type:</label>
        <select name="type">
            <option value="">--Seleccionar --</option>
            <option value="weapons">Weapons</option>
            <option value="armor">Armor</option>
            <option value="consumable">Consumable</option>
        </select>
    </div>

    <div>
        <label>Slot:</label>
        <select name="slot">
            <option value="">Nullable</option>
            <option value="head">Head</option>
            <option value="body">Body</option>
            <option value="weapon">Weapon</option>
        </select>
    </div>

    <div>
        <label>Power:</label>
        <input type="number" name="power" min="1" max="100">
    </div>

    <br>

    <div>
        <label>Imagen:</label>
        <input type="file" name="image" accept="image/*">
        @error('image') <span style="color:red;">{{ $message }}</span> @enderror
    </div>

    <br>

    <button type="submit">Crear</button>

    <a href="{{ route('items.index') }}">
        <button type="button">Cancelar</button>
    </a>

</form>

@endsection