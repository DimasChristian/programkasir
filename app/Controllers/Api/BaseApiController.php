<?php

namespace App\Controllers\Api;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * Base controller khusus untuk semua endpoint API.
 * Semua response dipaksa dalam format JSON yang konsisten,
 * jadi aplikasi mobile selalu tahu bentuk response-nya.
 */
abstract class BaseApiController extends Controller
{
    protected $request;
    protected $helpers = ['url'];

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
    }

    /**
     * Ambil data user yang sedang login (hasil decode JWT dari JwtAuthFilter).
     */
    protected function currentUser()
    {
        return $this->request->userData ?? null;
    }

    protected function success($data = [], string $message = 'OK', int $code = 200)
    {
        return $this->response->setStatusCode($code)->setJSON([
            'status'  => true,
            'message' => $message,
            'data'    => $data,
        ]);
    }

    protected function error(string $message = 'Terjadi kesalahan', int $code = 400, $errors = null)
    {
        return $this->response->setStatusCode($code)->setJSON([
            'status'  => false,
            'message' => $message,
            'errors'  => $errors,
        ]);
    }
}
