<?php
namespace controllers\web;
use controllers\CategoriesController;
use controllers\PartiesController;
use controllers\StatementController;

class PartyPageController
{


    public function __construct($router)
    {


        $router->get('/Partij_Match', [$this, 'index']);

    }

    public function index()
    {
        include __DIR__ . '/../../public/home.php';
    }


}