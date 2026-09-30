<?php

namespace controllers\web;

use controllers\CategoriesController;
use controllers\PartiesController;
use controllers\StatementController;

class PartyPageController
{


    public function __construct($router)
    {


        $router->get('/Partijen', [$this, 'partijen']);
    }

    public function partijen()
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $parties = (new \services\PartiesService())->getAllParties();
        $parties = is_array($parties) ? $parties : [];
        include __DIR__ . '/../../admin/partijen.php';
    }
}
    