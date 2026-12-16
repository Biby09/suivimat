<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/config/init.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["success" => false]);
    exit;
}

$name = trim($_POST['name']);
$email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
$subject = trim($_POST['subject']);
$message = trim($_POST['message']);

if (!$email || empty($subject) || empty($message)) {
    echo json_encode(["success" => false]);
    exit;
}

$success = sendMail('webmaster@florianlovis.ch', $subject, [ // config/init.php
    'title' => 'Nouveau message de contact',
    'intro' => 'Un message a été envoyé depuis la page Contact :',
    'message' => $message,
    'details' => ['Nom' => $name, 'E-mail' => $email, 'Sujet' => $subject],
    'outro' => 'Répondez directement à cet e-mail pour lui écrire.',
], $email);

echo json_encode(["success" => $success]);