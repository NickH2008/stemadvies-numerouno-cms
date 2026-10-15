<?php
namespace controllers\api;

use services\StatementsService;

class AnswerPageApi
{

    private $statementsService;

    public function __construct($router)
    {

        $this->statementsService = new StatementsService();

        $router->get('/api/statements', [$this, 'getAllStatements']);


    }

    public function getAllStatements()
    {
        $statements = $this->statementsService->getActiveStatementsWithCategory();
        header('Content-Type: application/json');
        echo json_encode([
            "success" => true,
            "message" => "statements retrieved successfully",
            "data" => $statements
        ]);

    }


}
