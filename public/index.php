<?php
use App\Controllers\HomeController;

require __DIR__ . '/../vendor/autoload.php';

$controller = new HomeController();
$controller->index();