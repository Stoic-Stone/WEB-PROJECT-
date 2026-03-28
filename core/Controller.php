<?php

namespace Core;

abstract class Controller {
    public function view($name, $data = []) {
        extract($data);
        // Avoid double-loading layouts if they are called manually or if we are already in one
        if (!str_starts_with($name, 'layouts/')) {
            require_once "../src/Views/layouts/header.php";
            require_once "../src/Views/{$name}.php";
            require_once "../src/Views/layouts/footer.php";
        } else {
            require_once "../src/Views/{$name}.php";
        }
    }

    public function redirect($url) {
        if (str_starts_with($url, '/')) {
            header("Location: " . BASE_URL . $url);
        } else {
            header("Location: " . $url);
        }
        exit();
    }
}
