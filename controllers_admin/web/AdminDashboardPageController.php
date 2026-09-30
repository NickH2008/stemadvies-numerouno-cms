<?php
namespace controllers_admin\web;


class AdminDashboardPageController
{



    public function __construct($router)
    {

        $router->get('/admin/admin-dashboard', [$this, 'index']);


    }

    public function index()
    {
        include __DIR__ . '/../../admin/admin-dashboard.php';
    }


}