<?php
header("Content-Type: application/json");
require_once "Bisection.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "API is running"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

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
