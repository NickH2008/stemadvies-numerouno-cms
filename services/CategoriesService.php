<?php

namespace services;
use repositories\CategoriesRepository;

class CategoriesService
{

    private $CategoriesRepository;

    public function __construct()
    {
        $this->CategoriesRepository = new CategoriesRepository();
    }
    public function getAllCategories()
    {
        return $this->CategoriesRepository->getAllCategories();
    }

}