<?php

use Illuminate\Http\Request;

// Lokal: aplikasi ada satu tingkat di atas public/. Hosting: ada di htdocs/core/.
$base = is_dir(__DIR__.'/core') ? __DIR__.'/core' : dirname(__DIR__);

require $base.'/vendor/autoload.php';
$app = require_once $base.'/bootstrap/app.php';
$app->usePublicPath(__DIR__);
$app->handleRequest(Request::capture());
