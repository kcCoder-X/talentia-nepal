<?php
return [
    'app_name' => 'Talentia',
    'app_url'  => 'http://localhost:8000',
    'env'      => 'production', // 'development' shows errors

    'db' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'name' => 'talentia',
        'user' => 'root',
        'pass' => '',
        'charset' => 'utf8mb4',
    ],

    'uploads' => [
        // Stored inside public/ so /uploads/* is served directly by the
        // web server (Apache/Nginx) and the PHP built-in server.
        'dir'         => __DIR__ . '/../public/uploads',
        'public_path' => '/uploads',
        'max_bytes'   => 100 * 1024 * 1024, // 100 MB
        'allowed_video_mimes' => ['video/mp4'],
        'allowed_image_mimes' => ['image/jpeg','image/png','image/webp'],
    ],

    'session' => [
        'name'     => 'TALENTIA_SID',
        'lifetime' => 60 * 60 * 24 * 7,
        'secure'   => false,   // set true behind HTTPS
        'samesite' => 'Lax',
    ],
];
