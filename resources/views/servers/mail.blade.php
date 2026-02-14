@extends('layouts.app')

@section('content')
  <h2>Servidor de Correo</h2>

  <section class="mb-3">
    <h4>Descripción</h4>
    <p>Servidores MTA (Mail Transfer Agents) como <strong>Postfix</strong>, <strong>Exim</strong>, y soluciones comerciales como <strong>Exchange</strong> gestionan envío/recepción de correo. Incluyen colas, filtros anti-spam y autenticación (DKIM, SPF, DMARC).</p>
  </section>

  <section class="mb-3">
    <h4>Administración de memoria</h4>
    <p>Los procesos MTA pueden consumir memoria por colas y filtros. Buenas prácticas:</p>
    <ul>
      <li>Dimensionar colas y límites de procesos concurrentes.</li>
      <li>Monitorear uso de memoria por procesos y limpiar colas estancadas.</li>
      <li>Separar servicios (MTA, MDA, filtros) en hosts distintos en entornos de alta carga.</li>
    </ul>
  </section>

  <figure class="my-3">
    <img src="https://via.placeholder.com/1200x400?text=Servidor+de+Correo" class="img-fluid" alt="Servidor de Correo">
  </figure>

  <div class="mb-4">
    <button type="button" class="btn btn-outline-primary open-video-modal" data-query="postfix tutorial" data-title="Videos: Servidor de Correo">Ver videos sobre servidores de correo</button>
  </div>

@endsection

