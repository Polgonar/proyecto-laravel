@extends('layouts.app') 

@section('content') 
    <h2>Bienvenido a RPG Inventory</h2>
    <p>Sistema de gestión de personajes e ítems.</p>
    <br>

    @guest
        <p>Para acceder al sistema, debes iniciar sesión.</p>
        <br>
        <a href="{{ url('/login') }}">
            <button type="button">Ir al Login</button>
        </a>
    @endguest

    @auth
        <h3>Menú Principal</h3>
        <p>Selecciona el módulo que deseas gestionar, {{ auth()->user()->name }}:</p>
        <br>

        <div>
            <a href="{{ route('characters.index') }}">
                <button type="button">Gestionar Personajes</button>
            </a>
        </div>
        <br>
        
        <div>
            <a href="{{ route('items.index') }}">
                <button type="button">Gestionar Ítems</button>
            </a>
        </div>
    @endauth
@endsection