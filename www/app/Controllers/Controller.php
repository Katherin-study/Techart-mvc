<?php
namespace App\Controllers;

use PDO;

class Controller 
{

    public function render($template, $data = []) 
    {
        ob_start();
        extract($data);
        include "templates/{$template}.php";
        $content = ob_get_clean();
        include "templates/layout.php";
    }

    public function home()
    {
        $style = "/assets/style/style more.css";
        $title = "Galaxy";
        return $this->render('home', [
            'title' => $title, 
            'style' => $style
        ]);
    }
    public function error()
    {
        http_response_code(404);
        $style = "/assets/style/style more.css";
        $title = "Galaxy";
        return $this->render('error', [
            'title' => $title, 
            'style' => $style
        ]);
    }
}