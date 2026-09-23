<?php
namespace controllers;
class HomeController
{


    public function __construct($router)
    {

        $router->get('/', [$this, 'index']);

    }

    public function index()
    {
        include __DIR__ . '/../public/home.php';
    }


}