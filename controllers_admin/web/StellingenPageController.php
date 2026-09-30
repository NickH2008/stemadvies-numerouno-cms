<?php
namespace controllers_admin\web;


class StellingenPageController
{



    public function __construct($router)
    {

        $router->get('/stellingen', [$this, 'index']);


    }

    public function index()
    {
        include __DIR__ . '/../../admin/stellingen.php';
    }


}