<?php
return [
    'GET /sales' => ['PosController', 'index'],
    'POST /sales' => ['PosController', 'store'],

    // cart route
    'POST /sales/add-item'=> ['PosController', 'addItem']

    
];