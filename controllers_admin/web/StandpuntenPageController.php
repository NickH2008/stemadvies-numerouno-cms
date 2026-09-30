<?php
namespace controllers_admin\web;


class StandpuntenPageController
{



    public function __construct($router)
    {

        $router->get('/admin/standpunten', [$this, 'index']);


    }

    public function index()
    {
        include __DIR__ . '/../../admin/standpunten.php';
    }


}