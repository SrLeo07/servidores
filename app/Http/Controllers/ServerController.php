<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ServerController extends Controller
{
    protected $servers = [
        'web' => 'Servidor Web',
        'aplicacion' => 'Servidor de Aplicación',
        'base-de-datos' => 'Servidor de Base de Datos',
        'archivo' => 'Servidor de Archivos',
        'mail' => 'Servidor de Correo',
        'proxy' => 'Servidor Proxy',
        'dns' => 'Servidor DNS',
        'dhcp' => 'Servidor DHCP',
        'ftp' => 'Servidor FTP',
        'juego' => 'Servidor de Juegos',
        'hipervisor' => 'Hipervisor / Virtualización',
        'contenedores' => 'Servidores de Contenedores',
    ];

    public function index()
    {
        return view('servers.index', ['servers' => $this->servers]);
    }

    public function show($slug)
    {
        if (!array_key_exists($slug, $this->servers)) {
            abort(404);
        }

        $title = $this->servers[$slug];
        return view('servers.' . str_replace('-', '_', $slug), ['title' => $title]);
    }
}
