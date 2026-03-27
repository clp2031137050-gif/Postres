<?php
class Router
{
    public function __construct()
    {
        $url = $this->getUrl();
        $ruta = empty($url) ? 'login' : strtolower($url[0]);

        switch ($ruta) {

            case 'login':
                require_once 'app/controllers/AuthController.php';
                $controller = new AuthController();
                $controller->login();
                break;

            case 'register':
                require_once 'app/controllers/AuthController.php';
                $controller = new AuthController();
                $controller->register();
                break;

            case 'process_login':
                require_once 'app/controllers/AuthController.php';
                $controller = new AuthController();
                $controller->processLogin();
                break;

            case 'process_register':
                require_once 'app/controllers/AuthController.php';
                $controller = new AuthController();
                $controller->processRegister();
                break;

            case 'logout':
                require_once 'app/controllers/AuthController.php';
                $controller = new AuthController();
                $controller->logout();
                break;

            case 'profile':
                require_once 'app/controllers/ProfileController.php';
                $controller = new ProfileController();
                $controller->edit();
                break;

            case 'update_profile':
                require_once 'app/controllers/ProfileController.php';
                $controller = new ProfileController();
                $controller->update();
                break;

            case 'home':
                require_once 'app/controllers/HomeController.php';
                $controller = new HomeController();
                $controller->index();
                break;

            default:
                require_once 'app/controllers/AuthController.php';
                $controller = new AuthController();
                $controller->login();
                break;
        }
    }

    private function getUrl()
    {
        if (isset($_GET['url'])) {
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            return explode('/', $url);
        }
        return []; 
    }
}