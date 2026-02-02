<?php

    abstract class AbstractController {
        protected function render(string $view, array $params = []) {

        if (isset($params['active'])) {
            $active = $params['active']; 
        }
            include_once __DIR__ . '/../app/views/partials/header.html.php"'; 
            extract($params);
            require_once __DIR__ . "/../app/views/{$view}.php";
            include_once __DIR__ . '/../app/views/partials/footer.html.php"'; 
 
        }

        protected function redirect(string $url) {
            header("Location: $url");  
            exit();  
        }
    }
?>