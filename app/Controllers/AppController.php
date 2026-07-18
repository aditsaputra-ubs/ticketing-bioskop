<?php

namespace App\Controllers;

use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class AppController extends BaseController
{
    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);
        helper(['url', 'form', 'payment']);
    }

    protected function guard(?string $role = null)
    {
        if (! session()->get('user_id')) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if ($role !== null && session()->get('role') !== $role) {
            return redirect()->to('/')->with('error', 'Anda tidak mempunyai hak akses ke halaman tersebut.');
        }

        return null;
    }

    protected function render(string $view, array $data = [])
    {
        return view('layouts/header', $data)
            . view($view, $data)
            . view('layouts/footer', $data);
    }
}
