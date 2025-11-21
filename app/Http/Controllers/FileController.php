<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{
    public function show($email, $filename)
    {
        // Security: cegah directory traversal
        if (
            str_contains($email, '/') || str_contains($email, '..') ||
            str_contains($filename, '/') || str_contains($filename, '..')
        ) {
            abort(400, 'Invalid request');
        }

        // Path EXACT sesuai dengan storeAs kamu
        $path = "public/dapur/{$email}/{$filename}";

        if (!Storage::exists($path)) {
            abort(404, 'File tidak ditemukan');
        }

        $file = Storage::get($path);
        $mime = Storage::mimeType($path);

        return response($file, 200)
            ->header('Content-Type', $mime)
            ->header('Cache-Control', 'public, max-age=31536000, immutable');
    }
}
