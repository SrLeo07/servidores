<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Mi Sitio') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
      <div class="container">
        <a class="navbar-brand" href="/">{{ config('app.name', 'Mi Sitio') }}</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="/servidores">Servidores</a></li>
            @guest
              <li class="nav-item"><a class="nav-link" href="/login">Login</a></li>
            @else
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="userMenu" role="button" data-bs-toggle="dropdown">{{ auth()->user()->name }}</a>
                <ul class="dropdown-menu dropdown-menu-end">
                  <li><form method="POST" action="{{ route('logout') }}">@csrf<button class="dropdown-item">Salir</button></form></li>
                </ul>
              </li>
            @endguest
          </ul>
        </div>
      </div>
    </nav>

    <main class="container my-4">
      @yield('content')
    </main>

    <footer class="bg-light py-3 mt-auto">
      <div class="container text-center">Nombre: Bryan Armando Martinez De Leon</div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <div class="modal fade" id="videoModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="videoModalLabel">Videos relacionados</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
          </div>
          <div class="modal-body">
            <p id="videoModalDescription">Se mostrarán enlaces para ver tutoriales en YouTube.</p>
            <div class="d-flex gap-2">
              <a id="videoModalLink" class="btn btn-primary" href="#" target="_blank" rel="noopener">Abrir búsqueda en YouTube</a>
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script>
      document.addEventListener('click', function(e){
        var target = e.target.closest('.open-video-modal');
        if(!target) return;
        var query = target.getAttribute('data-query') || '';
        var title = target.getAttribute('data-title') || 'Videos relacionados';
        var modalTitle = document.getElementById('videoModalLabel');
        var modalDesc = document.getElementById('videoModalDescription');
        var modalLink = document.getElementById('videoModalLink');
        modalTitle.textContent = title;
        modalDesc.textContent = 'Se abrirá la búsqueda en YouTube en una nueva pestaña. También puedes copiar el enlace para compartir.';
        modalLink.href = 'https://www.youtube.com/results?search_query=' + encodeURIComponent(query);
        var myModal = new bootstrap.Modal(document.getElementById('videoModal'));
        myModal.show();
      });
    </script>
  </body>
  </html>
