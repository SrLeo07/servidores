@extends('layouts.app')

@section('content')
  <div class="card">
    <div class="card-body">
      <h3>Carátula de la actividad</h3>
      <p>Usuario: {{ auth()->user()->name }}</p>
      <p>Email: {{ auth()->user()->email }}</p>
      <p>Esta vista sirve como carátula de la actividad solicitada.</p>
    </div>
  </div>
@endsection
