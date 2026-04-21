@extends('layouts.app')

@section('content')

<h2>Crear Item</h2>

<form action="{{ route('items.store') }}" method="POST">
    @csrf

    <div>
        <label>Name:</label>
        <input type="text" name="name" required>
    </div>

    <div>
        <label>Type:</label>
        <select name="type" required>
            <option value="">-- Selecciona --</option>
            <option value="weapons">Weapons</option>
            <option value="armor">Armor</option>
            <option value="consumable">Consumable</option>
        </select>
    </div>

    <div>
        <label>Slot:</label>
        <select name="slot">
            <option value="">-- Selecciona --</option>
            <option value="head">Head</option>
            <option value="body">Body</option>
            <option value="weapon">Weapon</option>
            <option value="nullable">Nullable</option>
        </select>
    </div>

    <div>
        <label>Power:</label>
        <input type="number" name="power" min="1" max="100" required>
    </div>

    <br>

    <button type="submit">Guardar</button>

    <a href="{{ route('items.index') }}">
        <button type="button">Cancelar</button>
    </a>

</form>

@endsection