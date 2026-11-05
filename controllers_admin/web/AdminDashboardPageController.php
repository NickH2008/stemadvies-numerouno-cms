<?php
namespace controllers_admin\web;

use repositories_admin\AdminDashboardRepository;
use services\CategoriesService;
use services\PartiesService;
use services\StatementsService;
use services\StatisticsService;

class AdminDashboardPageController
{



    public function __construct($router)
    {

        $router->get('/admin/admin-dashboard', [$this, 'index']);


    }

    public function index(): void
    {
        $parties = (new PartiesService())->getAllParties();
        $statements = (new StatementsService())->getAllStatements();
        $categories = (new CategoriesService())->getAllCategories();

        $parties = is_array($parties) ? $parties : [];
        $statements = is_array($statements) ? $statements : [];
        $categories = is_array($categories) ? $categories : [];

        usort($statements, static fn (array $left, array $right): int =>
            (int) ($left['sort_order'] ?? 0) <=> (int) ($right['sort_order'] ?? 0)
        );

        $categoryNames = [];
        foreach ($categories as $category) {
            $categoryNames[(int) ($category['id'] ?? 0)] = (string) ($category['name'] ?? '');
        }

        $partyCount = count($parties);
        $statementCount = count($statements);
        $positionCount = (new AdminDashboardRepository())->getPositionCount();
        $submissionCount = ((new StatisticsService())->getAverageCoordinates())['total'] ?? 0;
        $recentStatements = array_slice($statements, 0, 5);

        include __DIR__ . '/../../admin/admin-dashboard.php';
    }


}