@extends('layouts.app')

@section('content')
  <h2>Hipervisor / Virtualización</h2>

  <section class="mb-3">
    <h4>Descripción</h4>
    <p>Hipervisores permiten ejecutar múltiples máquinas virtuales en un único host físico. Tipos: <strong>Type 1</strong> (bare-metal, p.ej. ESXi) y <strong>Type 2</strong> (hosted). Tecnologías: <strong>KVM</strong>, <strong>VMware ESXi</strong>, <strong>Hyper-V</strong>.</p>
  </section>

  <section class="mb-3">
    <h4>Administración de memoria</h4>
    <p>Memoria en virtualización incluye asignación estática, <em>ballooning</em>, y técnicas de deduplicación/overcommit. Consideraciones:</p>
    <ul>
      <li>Evitar overcommit excesivo que cause swapping en el host.</li>
      <li>Usar balloon drivers para ajustar memoria dinámicamente.</li>
      <li>Monitorear usage por VM y por host para balanceo de carga.</li>
    </ul>
  </section>

  <figure class="my-3">
    <img src="https://via.placeholder.com/1200x400?text=Hipervisor+%7C+Virtualizaci%C3%B3n" class="img-fluid" alt="Virtualizacion">
  </figure>

  <div class="mb-4">
    <button type="button" class="btn btn-outline-primary open-video-modal" data-query="virtualization tutorial" data-title="Videos: Virtualización">Ver videos sobre virtualización</button>
  </div>

@endsection

