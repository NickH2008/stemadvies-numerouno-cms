<?php
namespace controllers_admin\web;

class PartijenPageController
{


    public function __construct($router)
    {


        $router->get('/admin/partijen', [$this, 'partijen']);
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
    