<?php
namespace controllers\api;

use services\PartiesService;
use services\StatisticsService;

class GraphicPageApi
{
    private $partiesService;
    private $statisticsService;

    public function __construct($router)
    {
        $this->partiesService = new PartiesService();
        $this->statisticsService = new StatisticsService();

        $router->get('/api/parties/coordinates', [$this, 'getPartyCoordinates']);
        $router->get('/api/coordinates/average', [$this, 'getAverageCoordinates']);
    }

    public function getPartyCoordinates()
    {
        header('Content-Type: application/json');

        $coordinates = $this->partiesService->getPartyCoordinates();
        echo json_encode([
            "success" => true,
            "message" => "coordinates retrieved successfully",
            "data" => $coordinates
        ]);
    }

    public function getAverageCoordinates()
    {
        header('Content-Type: application/json');

        $average = $this->statisticsService->getAverageCoordinates();
        echo json_encode([
            "success" => true,
            "message" => "average coordinates retrieved successfully",
            "data" => $average
        ]);
    }
}
