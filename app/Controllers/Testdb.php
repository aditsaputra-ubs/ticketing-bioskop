<?php

namespace App\Controllers;

class Testdb extends AppController
{
    public function index()
    {
        try {
            $db = db_connect();
            $db->query('SELECT 1');

            return $this->response->setBody(
                '<h2>Koneksi Database Berhasil</h2>'
                . '<p>Database <strong>' . esc($db->getDatabase()) . '</strong> berhasil terhubung.</p>'
                . '<p><a href="' . base_url('/') . '">Buka Website CinemaTix</a></p>'
            );
        } catch (\Throwable $e) {
            return $this->response->setStatusCode(500)->setBody(
                '<h2>Koneksi Database Gagal</h2>'
                . '<p>Periksa konfigurasi database pada file <strong>.env</strong>.</p>'
                . '<pre>' . esc($e->getMessage()) . '</pre>'
            );
        }
    }
}
