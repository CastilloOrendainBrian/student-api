<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('docs');
});

Route::get('/openapi.json', function () {
    $baseSpec = [
        'openapi' => '3.0.3',
        'info' => [
            'title' => 'Laravel API Documentation',
            'description' => 'Documentación modular de endpoints de la API de Laravel usando Scalar.',
            'version' => '1.0.0',
        ],
        'servers' => [
            [
                'url' => url('/api'),
                'description' => 'Servidor Principal',
            ],
        ],
        'paths' => [],
        'components' => [
            'schemas' => [],
        ],
    ];

    $files = glob(resource_path('docs/openapi/*.json'));

    foreach ($files as $file) {
        $content = json_decode(file_get_contents($file), true);

        if (isset($content['paths'])) {
            $baseSpec['paths'] = array_merge($baseSpec['paths'], $content['paths']);
        }

        if (isset($content['components']['schemas'])) {
            $baseSpec['components']['schemas'] = array_merge(
                $baseSpec['components']['schemas'],
                $content['components']['schemas']
            );
        }
    }

    return response()->json($baseSpec);
});
