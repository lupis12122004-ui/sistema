@extends('layouts.app')

@section('content')

<h1>Detalle de Usuario</h1>

<div class="card">

<div class="card-body">

<p><strong>ID:</strong> {{ $usuario->id }}</p>

<p><strong>Nombre:</strong> {{ $usuario->nombre }}</p>

<p><strong>Email:</strong> {{ $usuario->email }}</p>

<a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Volver</a>

</div>

</div>

@endsection
