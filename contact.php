<?php

declare(strict_types=1);

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$token = $_POST['token'] ?? '';
$honeypot = trim((string) ($_POST['company_site'] ?? ''));

if (
    empty($_SESSION['form_token']) ||
    !hash_equals($_SESSION['form_token'], (string) $token) ||
    $honeypot !== ''
) {
    header('Location: index.php?error=validation');
    exit;
}

$name = trim((string) ($_POST['name'] ?? ''));
$company = trim((string) ($_POST['company'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$phone = trim((string) ($_POST['phone'] ?? ''));
$service = trim((string) ($_POST['service'] ?? ''));
$message = trim((string) ($_POST['message'] ?? ''));
$privacy = $_POST['privacy'] ?? null;

if (
    $name === '' ||
    $company === '' ||
    $service === '' ||
    $message === '' ||
    $privacy !== '1' ||
    !filter_var($email, FILTER_VALIDATE_EMAIL)
) {
    header('Location: index.php?error=required');
    exit;
}

$storageDir = __DIR__ . '/storage/leads';

if (!is_dir($storageDir)) {
    mkdir($storageDir, 0775, true);
}

$lead = [
    'created_at' => date(DATE_ATOM),
    'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
    'name' => $name,
    'company' => $company,
    'email' => $email,
    'phone' => $phone,
    'service' => $service,
    'message' => $message,
];

$filename = sprintf('%s/leads-%s.jsonl', $storageDir, date('Y-m'));
$result = file_put_contents($filename, json_encode($lead, JSON_UNESCAPED_UNICODE) . PHP_EOL, FILE_APPEND | LOCK_EX);

if ($result === false) {
    header('Location: index.php?error=storage');
    exit;
}

$_SESSION['form_token'] = bin2hex(random_bytes(32));

header('Location: index.php?status=sent#contacto');
exit;
