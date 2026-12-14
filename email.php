<?php
header('Content-Type: text/plain; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'failed';
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$messageBody = trim($_POST['message'] ?? '');

if ($name === '' || $email === '' || $phone === '' || $messageBody === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo 'failed';
    exit;
}

$to = 'gauriwakchaure1122@gmail.com';
$subject = 'Portfolio website enquiry';
$body = "Name: {$name}\n"
    . "Email: {$email}\n"
    . "Phone: {$phone}\n\n"
    . "Message:\n{$messageBody}";

$headers = [
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'From: Portfolio Contact <noreply@localhost>',
    'Reply-To: ' . $email,
];

if (@mail($to, $subject, $body, implode("\r\n", $headers))) {
    echo 'sent';
} else {
    http_response_code(500);
    echo 'failed';
}