<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");

include_once 'config.php';
require "vendor/autoload.php";
use \Firebase\JWT\JWT;
use \Firebase\JWT\Key;

// Get the authorization header
$headers = apache_request_headers();
$authHeader = isset($headers['Authorization']) ? $headers['Authorization'] : '';

if ($authHeader) {
    // Extract the token from the "Bearer <token>" string
    $arr = explode(" ", $authHeader);
    $jwt = isset($arr[1]) ? $arr[1] : '';

    if ($jwt) {
        try {
            $decoded = JWT::decode($jwt, new Key($secret_key, 'HS256'));
            http_response_code(200);
            echo json_encode([
                "message" => "Access granted.",
                "user_data" => $decoded->data
            ]);
        } catch (Exception $e) {
            http_response_code(401);
            echo json_encode([
                "message" => "Access denied.",
                "error" => $e->getMessage()
            ]);
        }
    }
} else {
    http_response_code(401);
    echo json_encode(["message" => "Access denied. No token provided."]);
}
?>