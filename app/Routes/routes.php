<?php
return array_merge(
    require __DIR__ .'/dashboardRoutes.php',
    require __DIR__ .'/categoriesRoutes.php',
    require __DIR__ .'/editCategoryRoutes.php',
    require __DIR__ .'/productsRoutes.php',
    require __DIR__ .'/addProductRoutes.php',
    require __DIR__ .'/editProductRoutes.php',
    require __DIR__ .'/StockinRoutes.php',
    require __DIR__ .'/PosRoutes.php',
    require __DIR__ .'/receiptRoutes.php',
    require __DIR__ .'/saleshistoryRoutes.php',
    require __DIR__ .'/reportsRoutes.php',
    
);