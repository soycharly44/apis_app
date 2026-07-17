<?php

namespace Core;

use App\Config;

/**
 * View
 *
 * PHP version 7.0
 */
class View
{

    public static $twig = null;

    /**
     * Render a view file
     *
     * @param string $view  The view file
     * @param array $args  Associative array of data to display in the view (optional)
     *
     * @return void
     */
    public static function render($view, $args = [])
    {
        extract($args, EXTR_SKIP);

        $file = dirname(__DIR__) . "/App/Views/$view";  // relative to Core directory

        if (is_readable($file)) {
            require $file;
        } else {
            throw new \Exception("$file not found");
        }
    }

    /**
     * Render a view template using Twig
     *
     * @param string $template  The template file
     * @param array $args  Associative array of data to display in the view (optional)
     *
     * @return void
     */
    public static function renderTemplate($template, $args = [])
    {
        

        if (self::$twig == null) {
            $loader = new \Twig\Loader\Filesystemloader(dirname(__DIR__) . '/App/Views');
            self::$twig = new \Twig\Environment($loader);

            self::$twig->addGlobal('nameprogram', Config::NAMEPROGRAM);
            self::$twig->addGlobal('host', Config::HOST);
            self::$twig->addGlobal('directory', Config::DIRECTORY);
            self::$twig->addGlobal('assets', Config::ASSETS);
            if(isset($_SESSION['expedientes'])){
            self::$twig->addGlobal('nombre', $_SESSION['expedientes']['nombre']);
            self::$twig->addGlobal('email', $_SESSION['expedientes']['email']);
            }

        }

        echo self::$twig->render($template, $args);
    }
}
