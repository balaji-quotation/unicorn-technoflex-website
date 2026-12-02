<?php
header('Content-Type: text/plain; charset=UTF-8');
header('X-Robots-Tag: noindex');
function stopRequest(int $status, string $message): never {
    http_response_code($status);
    exit($message);
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') stopRequest(405, 'Please use the quotation form.');
$chat = ($_POST['channel'] ?? '') === 'chat';
$recipient = $chat ? 'kishan@unicorntechnoflex.com' : (require __DIR__ . '/common/mail-settings.php');
if (!filter_var($recipient, FILTER_VALIDATE_EMAIL)) stopRequest(503, 'Please return to the form and choose WhatsApp.');
$email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
if (!$email || preg_match('/[\r\n]/', $email)) stopRequest(422, 'Enter a valid work email.');
$lines = [];
$required = $chat ? ['name','part','material','production_qty','conversation'] : ['name','company','country'];
$fields = $chat ? ['name','email','part','production_qty','material','conversation'] : ['name','company','email','country','part','material','process','sample_qty','production_qty','destination','target_date','nda','message'];
foreach ($fields as $key) {
    $value = $_POST[$key] ?? '';
    if ($key === 'process' && is_array($value)) $value = implode(', ', array_filter($value, 'is_string'));
    if (!is_string($value) || strlen($value) > ($key === 'conversation' ? 64000 : 6000)) stopRequest(422, 'Please shorten the form entry.');
    if (in_array($key, $required, true) && trim($value) === '') stopRequest(422, 'Complete the required fields.');
    if ($value !== '') $lines[] = ucfirst(str_replace('_', ' ', $key)) . ': ' . $value;
}
$boundary = bin2hex(random_bytes(16));
$body = "--$boundary\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n" . chunk_split(base64_encode(implode("\n", $lines)));
$file = $_FILES['drawing'] ?? null;
if ($file && $file['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 5242880 || !is_uploaded_file($file['tmp_name'])) stopRequest(422, 'Attach a PDF drawing up to 5 MB.');
    $bytes = file_get_contents($file['tmp_name']);
    if (!str_starts_with($bytes, '%PDF-')) stopRequest(422, 'Please upload a PDF drawing.');
    $body .= "--$boundary\r\nContent-Type: application/pdf\r\nContent-Disposition: attachment; filename=\"drawing.pdf\"\r\nContent-Transfer-Encoding: base64\r\n\r\n" . chunk_split(base64_encode($bytes));
}
$body .= "--$boundary--\r\n";
$headers = ['MIME-Version'=>'1.0','Content-Type'=>'multipart/mixed; boundary="'.$boundary.'"','Reply-To'=>$email];
$subject = $chat ? 'Website chat enquiry | Unicorn Technoflex' : 'Component quotation enquiry';
if (!function_exists('mail') || !@mail($recipient, $subject, $body, $headers)) stopRequest(503, 'Email submission failed. Please use WhatsApp or try again later.');
if ($chat) {
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode(['accepted' => true]);
    exit;
}
echo 'Your enquiry has been accepted for email delivery.';
