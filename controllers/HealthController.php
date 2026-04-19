<?php

class HealthController {
    
    public static function check() {
        header("Content-Type: application/json");
        http_response_code(200);

        echo json_encode([
            "status" => "online",
            "version" => "1.0.0",
            "enviroment" => "local"
        ]);
    }
}


