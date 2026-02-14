@extends('layouts.app')

@section('content')
  <h2>Servidores de Contenedores</h2>

  <section class="mb-3">
    <h4>Descripción</h4>
    <p>Los contenedores (Docker, containerd) y orquestadores (Kubernetes) permiten empaquetar aplicaciones con sus dependencias. Comparados con VM, ofrecen menor overhead y rápida escalabilidad.</p>
  </section>

  <section class="mb-3">
    <h4>Administración de memoria</h4>
    <p>Los contenedores usan cgroups para límites de memoria. Recomendaciones:</p>
    <ul>
      <li>Especificar requests/limits en Kubernetes para evitar OOMKill.</li>
      <li>Monitorear usage y latencias; ajustar GC en runtimes internos.</li>
      <li>Evitar compartir demasiada memoria en nodos saturados.</li>
    </ul>
  </section>

  <figure class="my-3">
    <img src="https://via.placeholder.com/1200x400?text=Contenedores+%7C+Kubernetes" class="img-fluid" alt="Contenedores">
  </figure>

  <div class="mb-4">
    <button type="button" class="btn btn-outline-primary open-video-modal" data-query="docker kubernetes tutorial" data-title="Videos: Contenedores">Ver videos sobre contenedores</button>
  </div>

@endsection

