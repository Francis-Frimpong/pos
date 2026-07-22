<?php
return [
    'GET /categories' => ['CategoriesController', 'index'],
    'POST /categories' => ['CategoriesController', 'store'],
    'POST /categories/delete' => ['CategoriesController', 'destroy'],
    
];