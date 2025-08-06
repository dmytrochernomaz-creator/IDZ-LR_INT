<?php
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if ($input) {
        $request_time = date('Y-m-d H:i:s', strtotime($input['request_time']));
        $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $latitude = isset($input['latitude']) ? floatval($input['latitude']) : null;
        $longitude = isset($input['longitude']) ? floatval($input['longitude']) : null;
        $request_type = $input['request_type'] ?? '';
        $request_parameter = $input['request_parameter'] ?? '';
        $ip_address = $_SERVER['REMOTE_ADDR'] ?? '';
        
        try {
            $stmt = $pdo->prepare("INSERT INTO request_logs 
                (request_time, user_agent, latitude, longitude, request_type, request_parameter, ip_address) 
                VALUES (:request_time, :user_agent, :latitude, :longitude, :request_type, :request_parameter, :ip_address)");
            
            $stmt->bindValue(':request_time', $request_time);
            $stmt->bindValue(':user_agent', $user_agent);
            $stmt->bindValue(':latitude', $latitude);
            $stmt->bindValue(':longitude', $longitude);
            $stmt->bindValue(':request_type', $request_type);
            $stmt->bindValue(':request_parameter', $request_parameter);
            $stmt->bindValue(':ip_address', $ip_address);
            
            $stmt->execute();
            
            http_response_code(200);
            echo json_encode(['status' => 'success', 'message' => 'Запит записано в лог']);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Помилка запису в БД: ' . $e->getMessage()]);
        }
    } else {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Некоректні дані']);
    }
} else {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Метод не дозволений']);
}
?>