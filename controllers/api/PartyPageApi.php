<?php
namespace controllers\api;

use services\PartiesService;

class PartyPageApi
{

    private $partiesService;

    public function __construct($router)
    {

        $this->partiesService = new PartiesService();

        $router->get('/api/parties/{id}/positions', [$this, 'getPartyPositions']);


    }

    public function getPartyPositions($id)
    {
        header('Content-Type: application/json');

        if (!ctype_digit((string)$id)) {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "message" => "Invalid party id"
            ]);
            return;
        }

        $positions = $this->partiesService->getPositionsByParty((int)$id);
        echo json_encode([
            "success" => true,
            "message" => "positions retrieved successfully",
            "data" => $positions
        ]);

    }


}
