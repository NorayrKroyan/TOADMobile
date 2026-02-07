<?php

namespace App\Http\Controllers\Api\ToadMobile;

use App\Http\Controllers\Controller;

class DocsController extends Controller
{
    public function index()
    {
        $path = public_path('docs/index.html');

        abort_unless(file_exists($path), 404, 'Docs HTML not found: public/docs/index.html');

        return response()->file($path, [
            'Content-Type'  => 'text/html; charset=UTF-8',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
        ]);
    }
}
