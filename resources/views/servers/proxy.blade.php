@extends('layouts.app')

@section('content')
  <h2>Servidor Proxy</h2>

  <section class="mb-3">
    <h4>Descripción</h4>
    <p>Un proxy actúa como intermediario entre clientes y servidores. Puede ser <strong>forward</strong> (cliente a internet) o <strong>reverse</strong> (internet a servidores internos). Implementaciones: <strong>Squid</strong>, <strong>Nginx</strong> como proxy reverso.</p>
  </section>

  <section class="mb-3">
    <h4>Administración de memoria</h4>
    <p>Los proxies usan memoria para caches y conexiones concurrentes. Recomendaciones:</p>
    <ul>
      <li>Configurar cache size y políticas de expiración.</li>
      <li>Monitorear conexiones y establecer límites para evitar OOM.</li>
      <li>Usar swap y ulimit con precaución en sistemas con alta concurrencia.</li>
    </ul>
  </section>

  <figure class="my-3">
    <img src="https://via.placeholder.com/1200x400?text=Servidor+Proxy" class="img-fluid" alt="Proxy">
  </figure>

  <div class="mb-4">
    <button type="button" class="btn btn-outline-primary open-video-modal" data-query="proxy server tutorial" data-title="Videos: Servidor Proxy">Ver videos sobre servidores proxy</button>
  </div>

@endsection

