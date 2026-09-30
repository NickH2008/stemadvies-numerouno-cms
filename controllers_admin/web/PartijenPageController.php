<?php
namespace controllers_admin\web;


class PartijenPageController
{



    public function __construct($router)
    {

        $router->get('/admin/partijen', [$this, 'index']);


    }

    public function index()
    {
        include __DIR__ . '/../../admin/partijen.php';
    }


}