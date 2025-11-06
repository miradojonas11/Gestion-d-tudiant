<?php
// Initialisation
require_once __DIR__ . '/../config/bootstrap.php';

// Démarrer la session
session_name(SESSION_NAME);
session_start();

// Fonction de redirection
function redirect($url) {
    header('Location: ' . URL_ROOT . '/' . $url);
    exit;
}

// Autoloader pour les modèles
spl_autoload_register(function($className) {
    $file = APP_ROOT . '/app/models/' . $className . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// Gestion des routes
$url = $_GET['url'] ?? 'auth/login';
$url = rtrim($url, '/');
$urlParts = explode('/', $url);

$controllerName = ucfirst($urlParts[0] ?? 'auth') . 'Controller';
$methodName = $urlParts[1] ?? 'login';
$params = array_slice($urlParts, 2);

// Charger le contrôleur
$controllerFile = APP_ROOT . '/app/controllers/' . $controllerName . '.php';
if (file_exists($controllerFile)) {
    require_once $controllerFile;
    if (class_exists($controllerName)) {
        $controller = new $controllerName();
        if (method_exists($controller, $methodName)) {
            call_user_func_array([$controller, $methodName], $params);
        } else {
            die('Méthode non trouvée');
        }
    } else {
        die('Classe contrôleur non trouvée');
    }
} else {
    die('Contrôleur non trouvé');
}