<?php

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Ongeldige aanvraagmethode.'
    ]);
    exit;
}

$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true);

if (!is_array($data)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Ongeldige gegevens ontvangen.'
    ]);
    exit;
}

$name = str_replace(["\r", "\n"], '', trim($data['name'] ?? ''));
$email = str_replace(["\r", "\n"], '', trim($data['email'] ?? ''));
$subject = trim($data['subject'] ?? '');
$vehicleType = trim($data['vehicleType'] ?? '');
$message = trim($data['message'] ?? '');

if ($name === '' || $email === '' || $message === '') {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Vul alle verplichte velden in.'
    ]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Vul een geldig e-mailadres in.'
    ]);
    exit;
}

$allowedSubjects = [
    'stalling' => 'Stalling',
    'statiegeld' => 'Statiegeld',
    'anders' => 'Anders'
];

if (!array_key_exists($subject, $allowedSubjects)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Ongeldig onderwerp geselecteerd.'
    ]);
    exit;
}

$allowedVehicles = [
    'oldtimer' => 'Oldtimer',
    'camper' => 'Camper',
    'caravan' => 'Caravan'
];

if ($subject === 'stalling' && !array_key_exists($vehicleType, $allowedVehicles)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Ongeldig type voertuig geselecteerd.'
    ]);
    exit;
}

$to = 'info@voorbeeld.nl';
$subjectLabel = $allowedSubjects[$subject];
$emailSubject = "Nieuw contactbericht: {$subjectLabel}";

$bodyLines = [
    "Naam: {$name}",
    "E-mailadres: {$email}",
    "Onderwerp: {$subjectLabel}"
];

if ($subject === 'stalling') {
    $vehicleLabel = $allowedVehicles[$vehicleType];
    $bodyLines[] = "Type voertuig: {$vehicleLabel}";
}

$bodyLines[] = '';
$bodyLines[] = 'Bericht:';
$bodyLines[] = $message;

$emailBody = implode("\r\n", $bodyLines);

$headers = [
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=utf-8',
    "From: Website Contact <{$to}>",
    "Reply-To: {$name} <{$email}>"
];

if (mail($to, $emailSubject, $emailBody, implode("\r\n", $headers))) {
    echo json_encode([
        'success' => true
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Het bericht kon niet worden verzonden. Probeer het later opnieuw.'
    ]);
}