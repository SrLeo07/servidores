@extends('layouts.app')

@section('content')
  <h2>Clases de Servidores</h2>
  <div class="list-group">
    @foreach($servers as $slug => $label)
      <a class="list-group-item list-group-item-action" href="/servidores/{{ $slug }}">{{ $label }}</a>
    @endforeach
  </div>
@endsection
