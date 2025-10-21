@extends('layouts.app')  <!-- Hereda de la plantilla base -->

@section('title', 'Detalle de Producto')  <!-- Título dinámico -->

@section('content')
    <h2>Detalle del Producto: {{ $producto->nombre }}</h2>
    <p>Descripción: {{ $producto->descripcion }}</p>
    <p>Precio: ${{ $producto->precio }}</p>
    <p>Stock: {{ $producto->stock }}</p>
    <a href="{{ route('productos.index') }}">Volver a la lista</a>
@endsection