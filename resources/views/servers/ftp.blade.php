@extends('layouts.app')

@section('content')
  <h2>Servidor FTP</h2>

  <section class="mb-3">
    <h4>Descripción</h4>
    <p>FTP es un protocolo clásico para transferencia de ficheros; SFTP (usando SSH) y FTPS (FTP sobre TLS) son opciones seguras. Implementaciones: <strong>vsftpd</strong>, <strong>ProFTPD</strong>, y servidores SFTP integrados en SSH.</p>
  </section>

  <section class="mb-3">
    <h4>Administración de memoria</h4>
    <p>Cada sesión puede consumir memoria y descriptors. Recomendaciones:</p>
    <ul>
      <li>Limitar número de conexiones simultáneas por usuario/IP.</li>
      <li>Configurar timeouts y límites de upload/download para liberar recursos.</li>
      <li>Monitorizar uso con <code>netstat</code> y métricas del servidor.</li>
    </ul>
  </section>

  <figure class="my-3">
    <img src="https://via.placeholder.com/1200x400?text=Servidor+FTP" class="img-fluid" alt="FTP">
  </figure>

  <div class="mb-4">
    <button type="button" class="btn btn-outline-primary open-video-modal" data-query="ftp tutorial" data-title="Videos: FTP">Ver videos sobre FTP</button>
  </div>

@endsection

