@extends('layouts.app')

@section('content')
  <h2>Servidor de Juegos</h2>

  <section class="mb-3">
    <h4>Descripción</h4>
    <p>Servidores diseñados para juegos multijugador en tiempo real (p.ej. servidores de Minecraft, Counter-Strike, Valorant) optimizan latencia, concurrencia y sincronización de estado entre clientes.</p>
  </section>

  <section class="mb-3">
    <h4>Administración de memoria</h4>
    <p>Los servidores de juego requieren memoria para el estado del mundo, entidades y colas de red. Buenas prácticas:</p>
    <ul>
      <li>Reservar memoria para estructuras de juego y evitar GC/Pausas largas (en runtimes con GC).</li>
      <li>Optimizar estructuras de datos y serialización para reducir overhead.</li>
      <li>Monitorear latencia, jitter y uso de CPU/RAM en tiempo real.</li>
    </ul>
  </section>

  <figure class="my-3">
    <img src="https://via.placeholder.com/1200x400?text=Servidor+de+Juegos" class="img-fluid" alt="Servidor de Juegos">
  </figure>

  <div class="mb-4">
    <button type="button" class="btn btn-outline-primary open-video-modal" data-query="game server tutorial" data-title="Videos: Servidor de Juegos">Ver videos sobre servidores de juegos</button>
  </div>

@endsection
@extends('layouts.app')

@section('content')
  <h2>Servidor de Juegos</h2>
  <p>Descripción: características de servidores de juego, latencia y recursos.</p>
  <h4>Administración de memoria</h4>
  <p>Manejo de memoria para procesos de juego y optimizaciones en tiempo real.</p>
  <img src="https://via.placeholder.com/800x300?text=Servidor+de+Juegos" class="img-fluid my-3">
  <div class="ratio ratio-16x9">
    <iframe src="https://www.youtube.com/embed/VIDEO_ID" title="Video" allowfullscreen></iframe>
  </div>
@endsection
