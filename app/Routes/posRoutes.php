<?php
return [
    'GET /sales' => ['PosController', 'index'],

    // cart route
    'POST /sales/add-item'=> ['PosController', 'addItem']
    
];