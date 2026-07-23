<?php
/**
 * App (Front Controller / Router)
 * ----------------------------------------------------------------
 * Every request is funnelled through public/index.php into here.
 * URL shape:  /controller/method/param1/param2
 *   e.g.  /patient/edit/7   ->  PatientController->edit(7)
 * Missing segments fall back to sane defaults below.
 */
class App
{
    protected string $controller = 'AuthController';
    protected string $method = 'home';
    protected array $params = [];

    /** Top-level routes that don't map to a "resource" controller (auth actions live on AuthController). */
    private array $aliases = [
        ''               => ['AuthController', 'home'],
        'home'           => ['AuthController', 'home'],
        'login'          => ['AuthController', 'login'],
        'logout'         => ['AuthController', 'logout'],
        'registerPatient'=> ['AuthController', 'registerPatient'],
    ];

    public function __construct()
    {
        $url = $this->parseUrl();
        $first = $url[0] ?? '';

        if (array_key_exists($first, $this->aliases)) {
            [$this->controller, $this->method] = $this->aliases[$first];
            unset($url[0]);
        } elseif (!empty($url[0])) {
            $controllerName = ucfirst($this->camel($url[0])) . 'Controller';
            $controllerFile = ROOT_PATH . '/controllers/' . $controllerName . '.php';

            if (file_exists($controllerFile)) {
                $this->controller = $controllerName;
                $this->method = 'index'; // a controller was explicitly requested -> default to index(), not login()
                unset($url[0]);
            } else {
                http_response_code(404);
                require ROOT_PATH . '/views/errors/404.php';
                exit;
            }
        }

        require_once ROOT_PATH . '/controllers/' . $this->controller . '.php';
        $controllerInstance = new $this->controller();

        // ---- Method ----
        if (!empty($url[1])) {
            $methodName = $this->camel($url[1]);
            if (method_exists($controllerInstance, $methodName)) {
                $this->method = $methodName;
                unset($url[1]);
            }
        }

        if (!method_exists($controllerInstance, $this->method)) {
            http_response_code(404);
            require ROOT_PATH . '/views/errors/404.php';
            exit;
        }

        // ---- Params ----
        $this->params = $url ? array_values($url) : [];

        call_user_func_array([$controllerInstance, $this->method], $this->params);
    }

    private function parseUrl(): array
    {
        if (isset($_GET['url'])) {
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            return explode('/', $url);
        }
        return [];
    }

    private function camel(string $segment): string
    {
        return lcfirst(str_replace(' ', '', ucwords(str_replace(['-', '_'], ' ', $segment))));
    }
}
