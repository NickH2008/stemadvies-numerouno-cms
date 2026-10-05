<?php
namespace controllers\web;
use controllers\CategoriesController;
use controllers\PartiesController;
use controllers\StatementController;

class AnswerPageController
{


    public function __construct($router)
    {


        $router->get('/Antwoorden', [$this, 'index']);

    }

    public function index()
    {
        include __DIR__ . '/../../parties/home.php';
    }


}