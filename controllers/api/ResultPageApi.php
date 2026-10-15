<?php
namespace controllers\api;
use Exception;
use InvalidArgumentException;
use services\AnswerService;
class ResultPageApi
{

    private $answerService;
    private const MIN_ANSWERS = 10;
    public function __construct($router)
    {

        $this->answerService = new AnswerService();

        $router->post('/api/result', [$this, 'getResult']);


    }

    public function getResult()
    {

        header('Content-Type: application/json');

        $input   = json_decode(file_get_contents('php://input'), true);
        $answers = $input['answers'] ?? null;



        if (!is_array($answers) || empty($answers)) {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "message" => "No answers provided"
            ]);
            return;
        }

        if (count($answers) < self::MIN_ANSWERS) {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "message" => "At least " . self::MIN_ANSWERS . " answers required"
            ]);
            return;
        }

        try {
            $result = $this->answerService->getResult($answers);

            echo json_encode([
                "success" => true,
                "message" => "Result calculated",
                "data"    => $result
            ]);
        } catch (InvalidArgumentException $e) {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "message" => $e->getMessage()
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "message" => "Could not calculate result"
            ]);
        }
    }


}