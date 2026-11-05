<?php

namespace controllers_admin\web;

use services\StatisticsService;

class StatistiekenPageController
{
    private StatisticsService $statisticsService;

    public function __construct($router)
    {
        $this->statisticsService = new StatisticsService();

        $router->get('/admin/statistieken', [$this, 'index']);
        $router->get('/admin/api/statistics', [$this, 'apiData']);
        $router->post('/admin/api/statistics/reset', [$this, 'resetSubmissions']);
    }

    public function index(): void
    {
        if (($_SESSION['user']['role'] ?? null) !== 'super_admin') {
            header('Location: ' . BASE_PATH . '/login');
            exit;
        }

        $data = $this->statisticsService->getFullDashboardData();

        $overview = $data['overview'];
        $radar = $data['radar'];
        $statements = $data['statements'];
        $voterPoints = $data['voter_points'];
        $partyPoints = $data['party_points'];

        include __DIR__ . '/../../admin/statistieken.php';
    }

    public function apiData(): void
    {
        if (($_SESSION['user']['role'] ?? null) !== 'super_admin') {
            http_response_code(403);
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }

        header('Content-Type: application/json');
        $data = $this->statisticsService->getFullDashboardData();
        echo json_encode([
            'success' => true,
            'data' => $data,
        ]);
        exit;
    }

    public function resetSubmissions(): void
    {
        if (($_SESSION['user']['role'] ?? null) !== 'super_admin') {
            http_response_code(403);
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }

        $this->statisticsService->resetSubmissions();

        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'message' => 'Alle testinzendingen zijn succesvol gewist.',
        ]);
        exit;
    }
}
