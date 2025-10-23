<?php
session_start();

// Configuración básica
define('ROOT_PATH', dirname(__FILE__));
define('APP_PATH', ROOT_PATH . '/app');
define('PUBLIC_PATH', ROOT_PATH . '/public');

// Incluir archivos de configuración
require_once APP_PATH . '/core/Router.php';
require_once APP_PATH . '/core/Auth.php';
require_once APP_PATH . '/core/Session.php';
require_once APP_PATH . '/core/Helper.php';

// Inicializar componentes
$router = new Router();
$auth = new Auth();
$session = new Session();

// Configurar rutas
$router->add('', 'DashboardController@executive');
$router->add('login', 'AuthController@login');
$router->add('logout', 'AuthController@logout');
$router->add('register', 'AuthController@register');
$router->add('dashboard', 'DashboardController@executive');
$router->add('projects', 'ProjectController@index');
$router->add('projects/create', 'ProjectController@create');
$router->add('projects/view/{id}', 'ProjectController@view');
$router->add('sprints', 'SprintController@index');
$router->add('backlog', 'BacklogController@index');
$router->add('risks', 'RiskController@index');
$router->add('stakeholders', 'StakeholderController@index');
$router->add('documents', 'DocumentController@index');
$router->add('impediments', 'ImpedimentController@index');

// Manejar la ruta actual
$router->dispatch($_SERVER['REQUEST_URI']);
?>