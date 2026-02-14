@extends('layouts.app')

@section('content')
  <h2>Servidor de Base de Datos</h2>

  <section class="mb-3">
    <h4>Descripción</h4>
    <p>Los servidores de base de datos (DBMS) gestionan almacenamiento, consultas y transacciones. Ejemplos: <strong>MySQL</strong>, <strong>PostgreSQL</strong>, <strong>MariaDB</strong>, <strong>SQL Server</strong>.</p>
  </section>

  <section class="mb-3">
    <h4>Administración de memoria</h4>
    <p>La memoria se utiliza para buffers, caches y procesos. Pautas por SGBD:</p>
    <ul>
      <li><strong>MySQL/MariaDB:</strong> ajustar <code>innodb_buffer_pool_size</code>, query_cache (si aplica).</li>
      <li><strong>PostgreSQL:</strong> configurar <code>shared_buffers</code>, <code>work_mem</code>, <code>effective_cache_size</code>.</li>
      <li>Monitoreo: <code>pg_stat_activity</code>, <code>INFORMATION_SCHEMA</code>, y herramientas externas.</li>
    </ul>
  </section>

  <section class="mb-3">
    <h4>Buenas prácticas</h4>
    <ul>
      <li>Asignar al buffer pool el 50-80% de la RAM en servidores dedicados.</li>
      <li>Evitar swap prolongado; ajustar OOM killer si es necesario.</li>
      <li>Realizar pruebas de carga y ajustar parámetros según patrones de consultas.</li>
    </ul>
  </section>

  <figure class="my-3">
    <img src="https://via.placeholder.com/1200x400?text=Servidor+de+Base+de+Datos" class="img-fluid" alt="Servidor BD">
  </figure>

  <div class="mb-4">
    <button type="button" class="btn btn-outline-primary open-video-modal" data-query="database server tutorial" data-title="Videos: Servidor de Base de Datos">Ver videos sobre servidores de base de datos</button>
  </div>

@endsection

