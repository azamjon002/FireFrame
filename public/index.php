<?php
declare(strict_types = 1);

use FireFrame\Http\Request;

require __DIR__ . '/../vendor/autoload.php';


$request = Request::capture();

//echo $request->method() . '<br>';
//echo $request->isMethod('GET') .PHP_EOL.   '<br>';
//echo $request->uri() .PHP_EOL . '<br>';
//echo $request->path() .PHP_EOL . '<br>';
//echo $request->query('test', 100);
//echo $request->input('name');
//print_r($request->all());
//echo $request->header('X-Request-Id');