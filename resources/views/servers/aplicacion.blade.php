@extends('layouts.app')

@section('content')
  <h2>Servidor de Aplicación</h2>

  <section class="mb-3">
    <h4>Descripción</h4>
    <p>Un servidor de aplicación ejecuta la lógica de negocio de aplicaciones: contenedores de servlets, runtimes y frameworks. Ejemplos: <strong>Tomcat</strong>, <strong>WildFly</strong>, plataformas Java EE, y runtimes como <strong>Node.js</strong> para aplicaciones JavaScript.</p>
  </section>

  <section class="mb-3">
    <h4>Arquitectura</h4>
    <p>Normalmente se colocan detrás de un servidor web/reverse proxy y pueden escalar horizontalmente mediante balanceadores. Suelen integrar pools de conexiones a BD, sistemas de caché y colas.</p>
  </section>

  <section class="mb-3">
    <h4>Administración de memoria</h4>
    <ul>
      <li>En JVM: ajustar heap, metaspace y parámetros GC (<code>-Xmx</code>, <code>-Xms</code>).</li>
      <li>En Node.js: manejar <code>--max-old-space-size</code> y usar herramientas como <code>clinic</code>.</li>
      <li>Monitorear uso con APMs y métricas (heap, GC pauses, memory leaks).</li>
    </ul>
  </section>

  <figure class="my-3">
    <img src="https://via.placeholder.com/1200x400?text=Servidor+de+Aplicaci%C3%B3n" class="img-fluid" alt="Servidor de Aplicacion">
  </figure>

  <div class="mb-4">
    <button type="button" class="btn btn-outline-primary open-video-modal" data-query="application server tutorial" data-title="Videos: Servidor de Aplicación">Ver videos sobre servidores de aplicación</button>
  </div>

@endsection

