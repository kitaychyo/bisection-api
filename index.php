<?php
header("Content-Type: application/json");
require_once "Bisection.php";
require_once "Logger.php";

$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Обработка эндпоинта /logs
if ($requestUri === '/logs' || $requestUri === '/logs/') {
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $logs = Logger::getLogs();
        
        // Группировка по устройствам (IP + User-Agent)
        $devices = [];
        foreach ($logs as $log) {
            $deviceKey = $log['ip'] . '|' . $log['user_agent'];
            if (!isset($devices[$deviceKey])) {
                $devices[$deviceKey] = [
                    'ip' => $log['ip'],
                    'user_agent' => $log['user_agent'],
                    'requests' => []
                ];
            }
            $devices[$deviceKey]['requests'][] = [
                'timestamp' => $log['timestamp'],
                'request' => $log['request']
            ];
        }
        
        // Преобразуем в массив для JSON
        $devicesList = array_values($devices);
        
        echo json_encode([
            'devices' => $devicesList,
            'total_requests' => count($logs)
        ], JSON_PRETTY_PRINT);
        exit;
    } else {
        http_response_code(405);
        echo json_encode(["error" => "Method not allowed"]);
        exit;
    }
}

// Обработка основного API
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "API is running"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

// Логируем запрос
Logger::log($data);

$required = ["a0","a1","a2","left","right","eps","maxIter","fValue"];
foreach ($required as $r) {
    if (!isset($data[$r])) {
        http_response_code(400);
        echo json_encode(["error" => "Missing parameter: $r"]);
        exit;
    }
}

$result = Bisection::solve(
    $data["a0"], $data["a1"], $data["a2"],
    $data["left"], $data["right"],
    $data["eps"], $data["maxIter"], $data["fValue"]
);

echo json_encode($result);
