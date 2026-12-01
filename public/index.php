<?php
use App\Controllers\HomeController;

require __DIR__ . '/../bootstrap/autoload.php';

$controller = new HomeController();
$controller->index();