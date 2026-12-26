<?php
header('Content-Type: text/plain; charset=UTF-8');
header('X-Robots-Tag: noindex');
function stopRequest(int $status, string $message): never {
    http_response_code($status);
    exit($message);
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') stopRequest(405, 'Please use the quotation form.');

// Public enquiry endpoint: keep the checks independent of sessions/page caching.
header('Cache-Control: no-store');
if (($_SERVER['HTTP_SEC_FETCH_SITE'] ?? '') === 'cross-site') {
    stopRequest(403, 'Please submit the enquiry from our website.');
}
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if ($origin !== '' && !in_array($origin, ['https://unicorntechnoflex.com', 'https://www.unicorntechnoflex.com'], true)) {
    stopRequest(403, 'Please submit the enquiry from our website.');
}
$trap = $_POST['website_url'] ?? '';
if (!is_string($trap) || trim($trap) !== '') {
    stopRequest(422, 'Unable to submit the enquiry. Please review the form.');
}
$channel = $_POST['channel'] ?? 'email';
if (!in_array($channel, ['email', 'chat'], true)) {
    stopRequest(422, 'Please choose a valid submission method.');
}


// Mandatory server-side Turnstile check. The secret lives outside public_html.
function verifyEnquiryTurnstile(bool $chat): void {
    $token = $_POST['cf-turnstile-response'] ?? '';
    if (!is_string($token) || trim($token) === '' || strlen($token) > 2048) {
        stopRequest(422, 'Please complete the security check on the website and submit again.');
    }
    $secretPath = dirname(__DIR__) . '/unicorn-turnstile.secret';
    $secret = is_readable($secretPath) ? @file_get_contents($secretPath, false, null, 0, 512) : false;
    $secret = is_string($secret) ? trim($secret) : '';
    if ($secret === '' || strlen($secret) > 256 || !function_exists('curl_init')) {
        error_log('Turnstile: private secret or cURL is unavailable.');
        stopRequest(503, 'Email verification is temporarily unavailable. Please contact us on WhatsApp.');
    }
    $curl = curl_init('https://challenges.cloudflare.com/turnstile/v0/siteverify');
    if ($curl === false) {
        stopRequest(503, 'Email verification is temporarily unavailable. Please use WhatsApp.');
    }
    curl_setopt_array($curl, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query(['secret' => $secret, 'response' => $token]),
        CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded', 'Accept: application/json'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT => 12,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
        CURLOPT_FOLLOWLOCATION => false,
    ]);
    $raw = curl_exec($curl);
    $status = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
    curl_close($curl);
    if (!is_string($raw) || $status !== 200) {
        error_log('Turnstile: verification endpoint unavailable (HTTP ' . $status . ').');
        stopRequest(503, 'Email verification is temporarily unavailable. Please retry or use WhatsApp.');
    }
    $result = json_decode($raw, true);
    if (!is_array($result)) {
        error_log('Turnstile: invalid verification response.');
        stopRequest(503, 'Email verification is temporarily unavailable. Please retry or use WhatsApp.');
    }
    $errors = $result['error-codes'] ?? [];
    if (is_array($errors) && (in_array('invalid-input-secret', $errors, true) ||
        in_array('missing-input-secret', $errors, true) || in_array('internal-error', $errors, true))) {
        error_log('Turnstile: verification configuration or service error.');
        stopRequest(503, 'Email verification is temporarily unavailable. Please contact us on WhatsApp.');
    }
    $expectedAction = $chat ? 'enquiry_chat' : 'rfq_email';
    if (($result['success'] ?? false) !== true
        || !in_array($result['hostname'] ?? '', ['unicorntechnoflex.com', 'www.unicorntechnoflex.com'], true)
        || ($result['action'] ?? '') !== $expectedAction) {
        stopRequest(422, 'Security verification failed or expired. Please retry the enquiry.');
    }
}

// Bound email delivery attempts using a short rolling window and a private
// temporary directory. Never trust client-supplied forwarding headers.
function reserveEnquiryQuota(string $email): void {
    $directory = rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR
        . 'utf-enquiry-' . substr(hash('sha256', __DIR__), 0, 32);
    if (!is_dir($directory)) {
        @mkdir($directory, 0700);
    }
    clearstatcache(true, $directory);
    $permissions = @fileperms($directory);
    if (is_link($directory) || !is_dir($directory) || $permissions === false ||
        ($permissions & 0077) !== 0 ||
        (function_exists('posix_geteuid') && @fileowner($directory) !== posix_geteuid())) {
        error_log('Enquiry rate limit: private storage unavailable.');
        return; // Do not lose customer enquiries if hosting storage is unavailable.
    }
    $path = $directory . DIRECTORY_SEPARATOR . 'quota.json';
    if (is_link($path)) {
        error_log('Enquiry rate limit: invalid storage path.');
        return;
    }
    $oldMask = umask(0077);
    $handle = @fopen($path, 'c+b');
    umask($oldMask);
    if ($handle === false) {
        error_log('Enquiry rate limit: unable to open storage.');
        return;
    }
    if (!flock($handle, LOCK_EX)) {
        fclose($handle);
        error_log('Enquiry rate limit: unable to lock storage.');
        return;
    }
    try {
        $raw = stream_get_contents($handle, 131072);
        $events = is_string($raw) && $raw !== '' ? json_decode($raw, true) : [];
        if (!is_array($events)) $events = [];
        $now = time();
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $ipKey = hash('sha256', $ip);
        $emailKey = hash('sha256', strtolower($email));
        $events = array_values(array_filter($events, static function ($event) use ($now) {
            return is_array($event) && isset($event['t'], $event['i'], $event['e'])
                && is_int($event['t']) && $event['t'] > $now - 600 && $event['t'] <= $now;
        }));
        $ipCount = 0;
        $emailCount = 0;
        foreach ($events as $event) {
            if ($event['i'] === $ipKey) $ipCount++;
            if ($event['e'] === $emailKey) $emailCount++;
        }
        if ($ipCount >= 8 || $emailCount >= 4 || count($events) >= 120) {
            header('Retry-After: 600');
            stopRequest(429, 'Too many enquiries. Please wait 10 minutes or contact us on WhatsApp.');
        }
        $events[] = ['t' => $now, 'i' => $ipKey, 'e' => $emailKey];
        $json = json_encode($events);
        if ($json === false || !rewind($handle) || !ftruncate($handle, 0)
            || fwrite($handle, $json) !== strlen($json) || !fflush($handle)) {
            error_log('Enquiry rate limit: unable to save storage.');
        }
    } finally {
        flock($handle, LOCK_UN);
        fclose($handle);
    }
}

$chat = $channel === 'chat';
$recipient = $chat ? 'kishan@unicorntechnoflex.com' : (require __DIR__ . '/common/mail-settings.php');
if (!filter_var($recipient, FILTER_VALIDATE_EMAIL)) stopRequest(503, 'Please return to the form and choose WhatsApp.');
$emailInput = $_POST['email'] ?? '';
$email = is_string($emailInput) && strlen($emailInput) <= 254 ? filter_var(trim($emailInput), FILTER_VALIDATE_EMAIL) : false;
if (!$email || preg_match('/[\r\n]/', $email)) stopRequest(422, 'Enter a valid work email.');
$lines = [];
$required = $chat ? ['name','part','material','production_qty','conversation'] : ['name','company','country'];
$fields = $chat ? ['name','email','part','production_qty','material','conversation'] : ['name','company','email','country','part','material','process','sample_qty','production_qty','destination','target_date','nda','message'];
foreach ($fields as $key) {
    $value = $_POST[$key] ?? '';
    if ($key === 'process') {
        $allowed = ['Investment casting', 'Shell moulding casting', 'No-bake casting', 'Sand casting', 'Forging', 'Machining', 'Laboratory and quality inspection'];
        if ($value !== '') {
            if (!is_array($value) || count($value) > count($allowed)) stopRequest(422, 'Select valid manufacturing processes.');
            foreach ($value as $process) {
                if (!is_string($process) || !in_array($process, $allowed, true)) stopRequest(422, 'Select valid manufacturing processes.');
            }
            $value = implode(', ', array_unique($value));
        }
    }
    $limits = ['name'=>120, 'company'=>200, 'email'=>254, 'country'=>120, 'part'=>250, 'material'=>250, 'sample_qty'=>120, 'production_qty'=>250, 'destination'=>250, 'target_date'=>10, 'nda'=>10, 'conversation'=>64000];
    if (!is_string($value) || strlen($value) > 4 * ($limits[$key] ?? 6000)
        || preg_match('//u', $value) !== 1 || preg_match_all('/./us', $value) > ($limits[$key] ?? 6000)
        || preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', $value)) {
        stopRequest(422, 'Please check or shorten the form entry.');
    }
    $value = trim($value);
    if (!$chat && in_array($key, ['sample_qty', 'production_qty'], true) && $value !== ''
        && !preg_match('/[0-9]/', $value)
        && !preg_match('/^(?:tbd|tbc|not sure|not decided|not known|unknown|n\/a|na|to be confirmed|to be decided|to be determined|on request|prototype|sample)$/i', $value)) {
        stopRequest(422, 'Enter an estimated quantity (for example 500 pcs), or TBD.');
    }
    if ($key === 'target_date' && $value !== '') {
        $zone = new DateTimeZone('Asia/Kolkata');
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value, $zone);
        if (!$date || $date->format('Y-m-d') !== $value || $date < new DateTimeImmutable('today', $zone)) {
            stopRequest(422, 'Select today or a future delivery date.');
        }
    }
    if ($key === 'nda' && $value !== '' && $value !== 'on') {
        stopRequest(422, 'Please review the NDA selection.');
    }
    if (in_array($key, $required, true) && trim($value) === '') stopRequest(422, 'Complete the required fields.');
    if ($value !== '') $lines[] = ucfirst(str_replace('_', ' ', $key)) . ': ' . $value;
}
$boundary = bin2hex(random_bytes(16));
$body = "--$boundary\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n" . chunk_split(base64_encode(implode("\n", $lines)));
$file = $_FILES['drawing'] ?? null;
if ($file !== null && (!is_array($file) || !isset($file['error'], $file['size'], $file['tmp_name'])
    || !is_int($file['error']) || !is_int($file['size']) || !is_string($file['tmp_name']))) {
    stopRequest(422, 'Attach a valid PDF drawing.');
}
if ($file && $file['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 5242880 || !is_uploaded_file($file['tmp_name'])) stopRequest(422, 'Attach a PDF drawing up to 5 MB.');
    $bytes = file_get_contents($file['tmp_name']);
    if (!is_string($bytes) || !str_starts_with($bytes, '%PDF-')) stopRequest(422, 'Please upload a PDF drawing.');
    $body .= "--$boundary\r\nContent-Type: application/pdf\r\nContent-Disposition: attachment; filename=\"drawing.pdf\"\r\nContent-Transfer-Encoding: base64\r\n\r\n" . chunk_split(base64_encode($bytes));
}
$body .= "--$boundary--\r\n";
verifyEnquiryTurnstile($chat);
reserveEnquiryQuota($email);
$headers = ['MIME-Version'=>'1.0','Content-Type'=>'multipart/mixed; boundary="'.$boundary.'"','Reply-To'=>$email];
$subject = $chat ? 'Website chat enquiry | Unicorn Technoflex' : 'Component quotation enquiry';
if ($chat) {
    $password = getenv('UNICORN_SMTP_PASSWORD');
    $localSecret = '/Applications/MAMP/conf/unicorn-chat-smtp.secret';
    if (!$password && is_readable($localSecret)) {
        $password = rtrim((string) file_get_contents($localSecret), "\r\n");
    }
    if (!$password || !function_exists('curl_init')) {
        // cPanel has a local mail transport, so no separate SMTP password is
        // needed when the host's PHP mail service is available.
        $chatHeaders = $headers;
        $chatHeaders['From'] = 'Unicorn Technoflex <' . $recipient . '>';
        if (!function_exists('mail') || !@mail($recipient, $subject, $body, $chatHeaders)) {
            error_log('Chat enquiry: local mail transport rejected the message.');
            stopRequest(503, 'Email submission failed. Please retry or contact us on WhatsApp.');
        }
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(['accepted' => true]);
        exit;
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
