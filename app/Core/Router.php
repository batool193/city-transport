<?php
namespace App\Core;

/**
 * كلاس التوجيه (Router)
 * يوزع الطلبات على Controllers المناسبة
 */
class Router
{
    private array $routes = [];
    private array $middlewares = [];

    /**
     * تسجيل مسار GET
     */
    public function get(string $path, string $handler, array $middlewares = []): void
    {
        $this->addRoute('GET', $path, $handler, $middlewares);
    }

    /**
     * تسجيل مسار POST
     */
    public function post(string $path, string $handler, array $middlewares = []): void
    {
        $this->addRoute('POST', $path, $handler, $middlewares);
    }

    /**
     * تسجيل مسار مزدوج GET+POST
     */
    public function any(string $path, string $handler, array $middlewares = []): void
    {
        $this->addRoute('GET',  $path, $handler, $middlewares);
        $this->addRoute('POST', $path, $handler, $middlewares);
    }

    private function addRoute(string $method, string $path, string $handler, array $middlewares): void
    {
        // تحويل المسار إلى regex مع دعم المعاملات {param}
        $pattern = preg_replace('/\{([a-zA-Z_]+)\}/', '([^/]+)', $path);
        $pattern = '#^' . $pattern . '$#';

        // استخراج أسماء المعاملات
        preg_match_all('/\{([a-zA-Z_]+)\}/', $path, $matches);
        $paramNames = $matches[1];

        $this->routes[] = [
            'method'      => $method,
            'path'        => $path,
            'pattern'     => $pattern,
            'handler'     => $handler,
            'paramNames'  => $paramNames,
            'middlewares' => $middlewares,
        ];
    }

    /**
     * تنفيذ التوجيه
     */
    public function dispatch(): void
    {
        $method  = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $uri     = $_SERVER['REQUEST_URI'] ?? '/';

        // إزالة base path
        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
        $uri = substr($uri, strlen($basePath));
        $uri = strtok($uri, '?'); // إزالة query string
        $uri = '/' . ltrim($uri, '/');

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            if (preg_match($route['pattern'], $uri, $matches)) {
                array_shift($matches); // إزالة المطابقة الكاملة

                // بناء مصفوفة المعاملات
                $params = [];
                foreach ($route['paramNames'] as $index => $name) {
                    $params[$name] = $matches[$index] ?? null;
                }

                // تنفيذ Middlewares
                foreach ($route['middlewares'] as $middleware) {
                    $mw = new $middleware();
                    if (!$mw->handle()) {
                        return;
                    }
                }

                // تنفيذ Handler: "ControllerName@method"
                [$controllerName, $action] = explode('@', $route['handler']);

                // تحديد namespace
                if (str_starts_with($controllerName, 'Admin\\')) {
                    $class = 'App\\Controllers\\Admin\\' . substr($controllerName, 6);
                } else {
                    $class = 'App\\Controllers\\' . $controllerName;
                }

                if (!class_exists($class)) {
                    $this->notFound();
                    return;
                }

                $controller = new $class();

                if (!method_exists($controller, $action)) {
                    $this->notFound();
                    return;
                }

                $controller->$action($params);
                return;
            }
        }

        $this->notFound();
    }

    /**
     * صفحة 404
     */
    private function notFound(): void
    {
        http_response_code(404);
        require APP_PATH . '/Views/pages/404.php';
    }
}
