<?php
    require __DIR__ . "/Router.php";
    require PROJECT_ROOT_PATH . "/core/ConnectionController.php";
    
    require PROJECT_ROOT_PATH . "/Controller/Product/ProductController.php";
    

    $objRouter = new Router;

    //read User
    $objRouter->addRoute('GET', '/testhello', 'ProductController', 'helloAction');
    //URL REQUEST: http://localhost/API_SIMPLE/testhello
    $objRouter->addRoute('GET', '/test/database', 'ConnectionController', 'testDbConnection');
    //URL REQUEST: http://localhost/API_SIMPLE/test/database
    //URL REQUEST: http://localhost/API_SIMPLE/product?limit=2
    $objRouter->addRoute('GET', '/product', 'ProductController', 'index');
    //URL REQUEST: http://localhost/API_SIMPLE/product
    $objRouter->addRoute('GET', '/product/detail', 'ProductController', 'productById');
    //URL REQUEST: http://localhost/API_SIMPLE/product/detail?id=<ID PRODUCTO>
    $objRouter->addRoute('POST', '/product', 'ProductController', 'store');
    //URL REQUEST: http://localhost/API_SIMPLE/product/detail?id=<ID PRODUCTO>
    $objRouter->addRoute('PUT', '/product', 'ProductController', 'update');
    //URL REQUEST: http://localhost/API_SIMPLE/product/detail?id=<ID PRODUCTO>
    $objRouter->addRoute('DELETE', '/product', 'ProductController', 'delete');
    

    $objRouter->createRoute();
?>