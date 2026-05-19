<?php

include 'lib/bootstrap.php';
include 'lib/session_init.php';
include 'lib/base_controller.php';

$routes = array(
    'sessions'   => array('new', 'create', 'destroy', 'admin_new', 'admin_create'),
    'users'      => array('index', 'new', 'create', 'show', 'edit', 'update', 'destroy'),
    'categories' => array('index', 'new', 'create', 'destroy'),
    'topics'     => array('index', 'new', 'create', 'show', 'destroy'),
    'posts'      => array('new', 'create', 'edit', 'update', 'destroy'),
    'messages'   => array('index', 'new', 'create', 'show', 'destroy'),
    'settings'   => array('theme', 'avatar', 'theme_update', 'avatar_update'),
    'pages'      => array('manual'),
);

$controller_name = isset($_GET['controller']) ? $_GET['controller'] : 'categories';
$action_name     = isset($_GET['action'])     ? $_GET['action']     : 'index';

if (!isset($routes[$controller_name]) || !in_array($action_name, $routes[$controller_name])) {
    $controller_name = 'categories';
    $action_name     = 'index';
}

$controller_class = ucfirst($controller_name) . 'Controller';
require "controllers/{$controller_name}_controller.php";

// PHP 4-ben a 'new' foglalt szó, ezért a 'new' action neve a metódusban 'new_action'.
$method = $action_name == 'new' ? 'new_action' : $action_name;

$controller = new $controller_class();
$controller->$method();

?>
