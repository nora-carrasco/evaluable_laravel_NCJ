@extends('layouts.app')  <!-- Hereda de la plantilla base -->

@section('title', 'Lista de Productos')  <!-- Título dinámico -->

@section('content')
    <h2>Lista de Productos</h2>
    <ul>
        @foreach($productos as $producto)  <!-- Bucle dinámico con datos del controlador -->
            <li>
                {{ $producto->nombre }} - Precio: €{{ $producto->precio }}
                <a href="{{ route('productos.show', $producto->id) }}">Ver Detalle</a>
            </li>
        @endforeach
    </ul>
@endsection