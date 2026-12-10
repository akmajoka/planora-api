<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// The Bluehost subdomain serves public_html/api-swgwork-in while the full
// application repository stays outside public_html at ~/planora-api.
$projectRoot = dirname(__DIR__, 2).'/planora-api';
if (!is_file($projectRoot.'/vendor/autoload.php')) {
    $projectRoot = dirname(__DIR__);
}

if (file_exists($maintenance = $projectRoot.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

require $projectRoot.'/vendor/autoload.php';

/** @var Application $app */
$app = require $projectRoot.'/bootstrap/app.php';
$app->usePublicPath(__DIR__);

$app->handleRequest(Request::capture());
