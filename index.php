<?php
// Iniciar sesion
session_start();

// Cargar condiguracion
require_once 'app/config/config.php';

// Cargar base MVC
require_once 'app/core/Database.php';
require_once 'app/core/Router.php';

//Iniciar aplicacion
$router = new Router();
