@extends('layouts.app')

@section('content')
  <div class="text-center">
    <h1>Bienvenido al sitio de investigación de servidores</h1>
    <p class="lead">Explora las distintas clases de servidores y su administración de memoria.</p>
    <a href="/login" class="btn btn-primary">Login</a>
    <a href="/servidores" class="btn btn-outline-secondary ms-2">Ver servidores</a>
  </div>
@endsection
