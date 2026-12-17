
<?php

header("Content-Type: application/json");

require_once "db.php";

$method = $_SERVER["REQUEST_METHOD"];

if ($method === "POST") {

    $data = json_decode(file_get_contents("php://input"), true);

    $name = trim($data["name"] ?? "");
    $email = trim($data["email"] ?? "");
    $phone = trim($data["phone"] ?? "");
    $department = trim($data["department"] ?? "");

    if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Enter a valid name and email."]);
        exit;
    }

    $stmt = $conn->prepare(
        "INSERT INTO employees (name, email, phone, department) VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param("ssss", $name, $email, $phone, $department);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Employee registered successfully!"]);
    } else {
        http_response_code(500);
        echo json_encode(["success" => false, "message" => "Registration failed."]);
    }

    $stmt->close();
    exit;
}

if ($method === "GET") {

    $result = $conn->query(
        "SELECT id, name, email, phone, department, created_at FROM employees ORDER BY id DESC"
    );

    $employees = [];

    while ($row = $result->fetch_assoc()) {
        $employees[] = $row;
    }

    echo json_encode(["success" => true, "employees" => $employees]);
    exit;
}

http_response_code(405);
echo json_encode(["success" => false, "message" => "Method not allowed."]);

?>
