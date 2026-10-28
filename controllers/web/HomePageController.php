<?php
namespace controllers\web;

use services\PartiesService;
use services\StatementsService;
use services\CategoriesService;
class HomePageController
{

    private $partiesService;
    private $statementsService;
    private $categoriesService;

    public function __construct($router)
    {

        $this->partiesService = new PartiesService();
        $this->statementsService = new StatementsService();
        $this->categoriesService = new CategoriesService();

        $router->get('/', [$this, 'redirectToLogin']);
        $router->get('/home', [$this, 'index']);

    }

    public function redirectToLogin(): void
    {
        header('Location: ' . BASE_PATH . '/login');
        exit;
    }

    public function index()
    {
        $parties = $this->partiesService->getAllParties();
        $statements = $this->statementsService->getAllStatements();
        $categories = $this->categoriesService->getAllCategories();
        include __DIR__ . '/../../admin/admin-dashboard.php';
    }


}