@extends('layouts.app')

@section('content')
  <h2>Servidor DHCP</h2>

  <section class="mb-3">
    <h4>Descripción</h4>
    <p>DHCP asigna direcciones IP y parámetros de red a clientes automáticamente. Implementaciones comunes: <strong>ISC DHCP</strong>, <strong>dnsmasq</strong>, y servicios integrados en routers empresariales.</p>
  </section>

  <section class="mb-3">
    <h4>Administración de memoria</h4>
    <p>Los servidores DHCP manejan tablas de leases; en entornos muy grandes es importante:</p>
    <ul>
      <li>Monitorear tamaño de la tabla de leases y su consumo de memoria.</li>
      <li>Usar almacenamiento persistente eficiente y limpieza periódica de leases expirados.</li>
      <li>Horizontal scale mediante subredes/relays en grandes despliegues.</li>
    </ul>
  </section>

  <figure class="my-3">
    <img src="https://via.placeholder.com/1200x400?text=Servidor+DHCP" class="img-fluid" alt="DHCP">
  </figure>

  <div class="mb-4">
    <button type="button" class="btn btn-outline-primary open-video-modal" data-query="dhcp tutorial" data-title="Videos: DHCP">Ver videos sobre DHCP</button>
  </div>

@endsection

