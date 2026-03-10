<?php

namespace App\Http\Controllers\Api\ToadMobile;

use App\Http\Controllers\Controller;

class DocsController extends Controller
{
    /**
     * Serve a static HTML documentation page.
     *
     * Functionality:
     * - Reads public/docs/index.html from the public directory.
     * - Returns it directly as an HTML file response.
     * - Disables browser caching so docs changes are visible immediately.
     *
     * This is useful for exposing API docs at a friendly URL without building
     * a separate documentation app.
     */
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
