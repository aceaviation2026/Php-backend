<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}



// error_reporting(E_ALL);
// ini_set('display_errors', 1);

// header("Access-Control-Allow-Origin: *");
// header("Access-Control-Allow-Headers: Content-Type");
// header("Access-Control-Allow-Methods: POST, OPTIONS");
// header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require_once 'connection.php';

try {

    $rawData = file_get_contents("php://input");

    if(empty($rawData)){
        throw new Exception("No data received");
    }

    $data = json_decode($rawData, true);

    file_put_contents(
    'debug.txt',
    print_r($data, true)
);
    if(json_last_error() !== JSON_ERROR_NONE){
        throw new Exception("Invalid JSON received");
    }
function cleanValue($value)
{
    if (is_array($value)) {
        return implode(', ', $value);
    }

    return trim((string)$value);
}

$name = cleanValue($data['name'] ?? '');
$email = cleanValue($data['email'] ?? '');
$phone = cleanValue($data['phone'] ?? '');
$education = cleanValue($data['education'] ?? '');
$message = cleanValue($data['message'] ?? '');
$interest = cleanValue($data['interest'] ?? '');

    $interest = '';

    if(isset($data['interest'])){

        if(is_array($data['interest'])){
            $interest = implode(', ', $data['interest']);
        }else{
            $interest = trim($data['interest']);
        }
    }

if (empty($name) || empty($email) || empty($phone) || empty($education)) {

    echo json_encode([
        "success" => false,
        "message" => "Required fields missing",
        "name" => $name,
        "email" => $email,
        "phone" => $phone,
        "education" => $education,
        "interest" => $interest
    ]);

    exit;
}
{
        throw new Exception("Required fields missing");
    }

    $stmt = $conn->prepare("
        INSERT INTO enquiries
        (
            name,
            email,
            phone,
            education,
            interest,
            message
        )
        VALUES
        (?, ?, ?, ?, ?, ?)
    ");

    if(!$stmt){
        throw new Exception($conn->error);
    }

    $stmt->bind_param(
        "ssssss",
        $name,
        $email,
        $phone,
        $education,
        $interest,
        $message
    );

    if(!$stmt->execute()){
        throw new Exception($stmt->error);
    }

    /*
    ===========================
    EMAIL SECTION
    ===========================
    */

    $to = "admin@theaceaviator.com";

    $subject = "New Contact Form Submission";

    $body = "
    New enquiry received

    Name: $name
    Email: $email
    Phone: $phone
    Education: $education
    Interest: $interest

    Message:
    $message
    ";

    $headers  = "From: noreply@theaceaviator.com\r\n";
    $headers .= "Reply-To: $email\r\n";

    @mail($to, $subject, $body, $headers);

    echo json_encode([
        "success" => true,
        "message" => "Form submitted successfully"
    ]);

    $stmt->close();
    $conn->close();

}
catch(Throwable $e){

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
}