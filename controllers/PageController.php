<?php
namespace controllers;
class PageController
{


    public function __construct($router)
    {

        $router->get('/', [$this, 'index']);
        $router->get('/home', [$this, 'index']);

    }

    public function index()
    {
        $partiesController = new PartiesController();
        $parties = $partiesController->getAllParties();
        $StatementController = new StatementController();
        $Statements = $StatementController->getAllStatements();
        $CategoriesController = new CategoriesController();
        $Categories = $CategoriesController->getAllCategories();
        include __DIR__ . '/../public/home.php';
    }


}