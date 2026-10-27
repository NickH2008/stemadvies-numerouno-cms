<?php
namespace controllers\api;

use services\PartiesService;

class GraphicPageApi
{

    private $partiesService;

    public function __construct($router)
    {

        $this->partiesService = new PartiesService();

        $router->get('/api/parties/coordinates', [$this, 'getPartyCoordinates']);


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


}
