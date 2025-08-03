<?php
// ================================
// DB Configuration (Inline)
// ================================
define('DB_HOST', 'localhost');
define('DB_USER', 'u609444707_admin');
define('DB_PASSWORD', '6Jn!tQH*4*9Vbyn');
define('DB_NAME', 'u609444707_xethio');
define('DB_TABLE_PREFIX', 'osxw_');

header('Content-Type: application/json');

// ================================
// DB Connection
// ================================
$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

if ($mysqli->connect_error) {
    echo json_encode([
        'email' => '',
        'error' => 'DB connection failed: ' . $mysqli->connect_error
    ]);
    exit;
}

// ================================
// Fetch email by phone using raw SQL
// ================================
if (isset($_POST['phone'])) {
    $phone = trim($_POST['phone']);
    $phone = str_replace(' ', '', trim($_POST['phone']));


    $query = "SELECT s_email FROM osxw_t_user WHERE s_phone_mobile = '$phone' LIMIT 1";

    $result = $mysqli->query($query);

    if ($result && $row = $result->fetch_assoc()) {
        echo json_encode([
            'email' => $row['s_email'],
            'phone_received' => $phone,
            'status' => 'found'
        ]);
    } else {
        echo json_encode([
            'email' => '',
            'phone_received' => $phone,
            'status' => 'not found'
        ]);
    }
}

$mysqli->close();
?>
