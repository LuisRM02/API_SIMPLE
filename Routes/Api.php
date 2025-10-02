<?php
    require __DIR__ . "/Router.php";
    require PROJECT_ROOT_PATH . "/Controller/Api/ProductController.php";

    $objRouter = new Router;

    //read User
    $objRouter->addRoute('GET', '/API_SIMPLE/testhello', 'ProductController', 'helloAction');
    //URL REQUEST: http://localhost/API_SIMPLE/testhello
    //URL REQUEST: http://localhost/API_SIMPLE/product?limit=2
    $objRouter->addRoute('GET', '/API_SIMPLE/product', 'ProductController', 'index');
    //URL REQUEST: http://localhost/API_SIMPLE/product
    $objRouter->addRoute('GET', '/API_SIMPLE/product/detail', 'ProductController', 'productById');
    //URL REQUEST: http://localhost/API_SIMPLE/product/detail?id=<ID PRODUCTO>
    $objRouter->addRoute('POST', '/API_SIMPLE/product', 'ProductController', 'store');
    //URL REQUEST: http://localhost/API_SIMPLE/product/detail?id=<ID PRODUCTO>
    $objRouter->addRoute('PUT', '/API_SIMPLE/product', 'ProductController', 'update');
    //URL REQUEST: http://localhost/API_SIMPLE/product/detail?id=<ID PRODUCTO>
    $objRouter->addRoute('DELETE', '/API_SIMPLE/product', 'ProductController', 'delete');
    

    $objRouter->createRoute();
?>