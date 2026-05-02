@extends('layouts.app') 

@section('content') 
<h2>Editar Personaje</h2> 

<form action="{{ route('characters.update', $character) }}" method="POST"> 
    @csrf 
    @method('PUT')
    
    <div> 
        <label>Name:</label> 
        <input type="text" name="name" value="{{ old('name', $character->name) }}" required> 
        @error('name') <span style="color:red;">{{ $message }}</span> @enderror
    </div> 
    <br>
    <div> 
        <label>Level:</label> 
        <input type="number" name="level" value="{{ old('level', $character->level) }}" min="1" required> 
        @error('level') <span style="color:red;">{{ $message }}</span> @enderror
    </div> 
    
    <br> 
    <button type="submit">Guardar</button> 
    <a href="{{ route('characters.index') }}"> 
        <button type="button">Cancelar</button> 
    </a> 
</form> 
@endsection