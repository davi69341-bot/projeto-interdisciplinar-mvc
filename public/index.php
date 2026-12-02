<?php
declare(strict_types=1);
// Ponto de entrada MVC: calcula URLs, carrega classes e despacha a rota solicitada.
// Calcula o prefixo público para funcionar tanto em subpastas quanto em VirtualHost.
$base = dirname(dirname($_SERVER['SCRIPT_NAME']));
define('BASE_URL', rtrim(str_replace('\\', '/', $base), '/'));

// Carrega automaticamente classes App\... a partir da pasta app/.
spl_autoload_register(function (string $class) {
    $file = __DIR__ . '/../app/'
        . str_replace(['App\\', '\\'], ['', '/'], $class) . '.php';
    if (is_file($file))
        require $file;
});

require __DIR__ . '/../app/helpers.php';

// Interpreta controller, método e parâmetros da URL reescrita.
$url = explode('/', trim(($_GET['url'] ?? '') ?: 'home/index', '/'));
$controller = 'App\\Controllers\\' . ucfirst($url[0]) . 'Controller';
$method = $url[1] ?? 'index';
$params = array_slice($url, 2);

// Recusa rotas inexistentes antes de chamar o método do controller.
if (!class_exists($controller) || !method_exists($controller, $method)) {
    http_response_code(404);
    exit("Página não encontrada");
}

(new $controller())->$method(...$params);