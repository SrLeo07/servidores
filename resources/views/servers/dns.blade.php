@extends('layouts.app')

@section('content')
  <h2>Servidor DNS</h2>

  <section class="mb-3">
    <h4>Descripción</h4>
    <p>El DNS traduce nombres de dominio a direcciones IP. Software habitual: <strong>BIND</strong>, <strong>Unbound</strong>, <strong>PowerDNS</strong>. Existen servidores autoritativos y recursivos.</p>
  </section>

  <section class="mb-3">
    <h4>Administración de memoria</h4>
    <p>El caching impulsa el rendimiento del DNS. Consejos:</p>
    <ul>
      <li>Ajustar tamaño de cache en servidores recursivos.</li>
      <li>Monitorizar tasa de consultas por segundo y uso de memoria.</li>
      <li>Planificar escalado regional y redundancia para baja latencia.</li>
    </ul>
  </section>

  <figure class="my-3">
    <img src="https://via.placeholder.com/1200x400?text=Servidor+DNS" class="img-fluid" alt="DNS">
  </figure>

  <div class="mb-4">
    <button type="button" class="btn btn-outline-primary open-video-modal" data-query="bind tutorial" data-title="Videos: Servidor DNS">Ver videos sobre servidores DNS</button>
  </div>

@endsection

