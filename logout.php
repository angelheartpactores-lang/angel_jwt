<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

// In a stateless JWT architecture, logout is done on the client side 
// by simply discarding the token.
http_response_code(200);
echo json_encode([
    "message" => "Logged out successfully. Please remove the JWT token from your client storage."
]);
?>