<?php

namespace controllers;
use services\CategoriesService;

class CategoriesController
{

    private $CategoriesService;

    public function __construct()
    {
        $this->CategoriesService = new CategoriesService();
    }

    public function getAllCategories()
    {

        return $this->CategoriesService->getAllCategories();

    }

}