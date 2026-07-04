<?php
// core/Controller.php

class Controller {
    // Model Yükle
    public function model($model) {
        require_once 'models/' . $model . '.php';
        return new $model();
    }

    // View Yükle
    public function view($view, $data = []) {
        if (file_exists('views/' . $view . '.php')) {
            // Layout yapısı için değişkenleri aktar
            extract($data);
            
            // Eğer AJAX isteği ise veya auth/login ise layout kullanma, direkt view yükle
            $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
            
            if ($isAjax || $view == 'auth/login') {
                require_once 'views/' . $view . '.php';
            } else {
                // Layout ile yükle
                require_once 'views/layout/header.php';
                require_once 'views/' . $view . '.php';
                require_once 'views/layout/footer.php';
            }
        } else {
            die("Görünüm dosyası bulunamadı: " . $view);
        }
    }
    
    // JSON response döndür (API/AJAX için)
    public function jsonResponse($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
