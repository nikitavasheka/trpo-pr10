<?php
session_start();
require_once __DIR__ . '/../src/autoload.php';
require_once __DIR__ . '/../src/Core/Router.php';
require_once __DIR__ . '/../src/Core/View.php';
use App\Model\Page;
use App\Repository\ProductRepository;
use App\Controller\HomeController;
use App\Controller\CatalogController;
use App\Controller\ErrorController;
$page = new Page(__DIR__ . '/../data/pages.json');
$router = new Router(__DIR__ . '/../data/routes.csv');
$repository = new ProductRepository(__DIR__ . '/../data');
$cart = new App\Service\CartService($repository, $_SESSION['cart']);
View::$cartCount = $cart->count();
$orders = new App\Repository\OrderRepository(__DIR__ . '/../data/orders.json', __DIR__ . '/../data/orders_seed.json');
$controllers = [
    'CheckoutController' => new App\Controller\CheckoutController($page, $cart, new App\Service\OrderValidator(), new App\Service\OrderService($orders), __DIR__ . '/../data/delivery_methods.json'),
    'CartController' => new App\Controller\CartController($page, $cart),
    'HomeController' => new HomeController($page),
    'CatalogController' => new CatalogController($page, $repository),
    'ErrorController' => new ErrorController($page)
];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
[$controller, $action] = $route = $router->match($_SERVER['REQUEST_METHOD'], $path);
$controllers[$controller]->$action(...array_slice($route, 2));
