@extends('layouts.app')

@section('content')
  <h2>Servidor Web</h2>

  <section class="mb-3">
    <h4>Descripción</h4>
    <p>Un servidor web entrega contenido HTTP/HTTPS a clientes (navegadores). Implementaciones comunes: <strong>Apache</strong>, <strong>Nginx</strong>, <strong>Caddy</strong>. Manejan peticiones, sirven ficheros estáticos, y actúan como reverse proxies para aplicaciones dinámicas.</p>
  </section>

  <section class="mb-3">
    <h4>Casos de uso</h4>
    <ul>
      <li>Sitios estáticos y dinámicos</li>
      <li>Balanceo y reverse proxy</li>
      <li>Caching de contenido estático y compresión</li>
    </ul>
  </section>

  <section class="mb-3">
    <h4>Administración de memoria</h4>
    <p>Los servidores web usan memoria para procesos, hilos y caches. Buenas prácticas:</p>
    <ul>
      <li>Configurar límites de procesos/workers (p.ej. <code>worker_processes</code> en Nginx).</li>
      <li>Dimensionar caches (opcache, fastcgi cache) según memoria disponible.</li>
      <li>Usar herramientas como <code>top</code>, <code>htop</code> y <code>ss</code> para monitoreo.</li>
    </ul>
  </section>

  <section class="mb-3">
    <h4>Ejemplos y enlaces</h4>
    <p>Documentación: <a href="https://nginx.org/">Nginx</a>, <a href="https://httpd.apache.org/">Apache HTTPD</a>.</p>
  </section>

  <figure class="my-3">
    <img src="https://via.placeholder.com/1200x400?text=Servidor+Web+(Apache+%7C+Nginx)" class="img-fluid" alt="Servidor Web">
    <figcaption class="small text-muted">Ejemplo ilustrativo de flujo HTTP</figcaption>
  </figure>

  <div class="mb-4">
    <button type="button" class="btn btn-outline-primary open-video-modal" data-query="web server tutorial" data-title="Videos: Servidor Web">Ver videos sobre servidores web</button>
  </div>

@endsection
