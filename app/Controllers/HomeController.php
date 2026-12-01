<?php

namespace App\Controllers;
use FireFrame\Foundation\Hello;
class HomeController
{
    public function index(){
        $hello = new Hello();
        $hello->hello();
    }

}