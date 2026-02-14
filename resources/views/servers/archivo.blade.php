@extends('layouts.app')

@section('content')
  <h2>Servidor de Archivos</h2>

  <section class="mb-3">
    <h4>Descripción</h4>
    <p>Servidores que exponen almacenamiento a clientes: <strong>NFS</strong> para entornos Unix, <strong>Samba</strong> para interoperabilidad con Windows, y soluciones distribuidas como <strong>GlusterFS</strong> o <strong>Ceph</strong> en grandes infraestructuras.</p>
  </section>

  <section class="mb-3">
    <h4>Administración de memoria</h4>
    <p>El rendimiento de E/S depende de caches de sistema de archivos y buffers. Recomendaciones:</p>
    <ul>
      <li>Ajustar caches de sistema (page cache) y tunear I/O scheduler si es necesario.</li>
      <li>Evitar saturación de RAM por metadatos en sistemas con millones de ficheros.</li>
      <li>Monitorear con <code>iostat</code>, <code>vmstat</code> y métricas de disco.</li>
    </ul>
  </section>

  <figure class="my-3">
    <img src="https://via.placeholder.com/1200x400?text=Servidor+de+Archivos" class="img-fluid" alt="Servidor de Archivos">
  </figure>

  <div class="mb-4">
    <button type="button" class="btn btn-outline-primary open-video-modal" data-query="file server tutorial" data-title="Videos: Servidor de Archivos">Ver videos sobre servidores de archivos</button>
  </div>

@endsection

