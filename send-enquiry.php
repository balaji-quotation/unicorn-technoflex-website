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
if ($chat) {
    $password = getenv('UNICORN_SMTP_PASSWORD');
    $localSecret = '/Applications/MAMP/conf/unicorn-chat-smtp.secret';
    if (!$password && is_readable($localSecret)) {
        $password = rtrim((string) file_get_contents($localSecret), "\r\n");
    }
    if (!$password || !function_exists('curl_init')) {
        stopRequest(503, 'Email service is not configured.');
    }

    $message = fopen('php://temp', 'w+b');
    fwrite($message, "From: Unicorn Technoflex <$recipient>\r\nTo: <$recipient>\r\nSubject: $subject\r\n");
    fwrite($message, 'Date: ' . date(DATE_RFC2822) . "\r\n");
    foreach ($headers as $key => $value) {
        fwrite($message, "$key: $value\r\n");
    }
    fwrite($message, "\r\n" . $body);
    rewind($message);

    $smtp = curl_init('smtps://mail.unicorntechnoflex.com:465');
    curl_setopt_array($smtp, [
        CURLOPT_USERNAME => $recipient,
        CURLOPT_PASSWORD => $password,
        CURLOPT_MAIL_FROM => '<' . $recipient . '>',
        CURLOPT_MAIL_RCPT => ['<' . $recipient . '>'],
        CURLOPT_UPLOAD => true,
        CURLOPT_INFILE => $message,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT => 30,
    ]);
    $sent = curl_exec($smtp);
    $reply = curl_getinfo($smtp, CURLINFO_RESPONSE_CODE);
    if ($sent === false || $reply !== 250) {
        error_log(sprintf('Chat SMTP failed (curl %d, SMTP %d)', curl_errno($smtp), $reply));
        stopRequest(503, 'Email submission failed. Please retry or contact us on WhatsApp.');
    }
    fclose($message);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode(['accepted' => true]);
    exit;
}
if (!function_exists('mail') || !@mail($recipient, $subject, $body, $headers)) stopRequest(503, 'Email submission failed. Please use WhatsApp or try again later.');
echo 'Your enquiry has been accepted for email delivery.';
