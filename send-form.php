<?php
/* Emails the "Send request" forms (index.html and contact-us.html). */

// ---- Settings ----
$TO      = 'support@acrepairfortlauderalefl.com';   // who receives enquiries
$FROM    = 'noreply@acrepairfortlauderalefl.com';   // must be on this website's own domain
$PHONE   = '954-606-5434';
// ------------------

ini_set('display_errors', '0');   // keep PHP warnings out of the reply to visitors

function finish($code, $ok, $message) {
    http_response_code($code);
    if (strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => $ok, 'message' => $message]);
    } else {
        header('Content-Type: text/html; charset=utf-8');
        echo '<!DOCTYPE html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title>AC Repair Fort Lauderdale</title><p>'
            . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</p><p><a href="index.html">Back to the website</a></p></html>';
    }
    exit;
}

function field($name, $max, $multiline = false) {
    $v = $_POST[$name] ?? '';
    if (!is_string($v)) return '';
    // Line breaks are removed from single-line fields so nobody can inject mail headers.
    $v = $multiline ? str_replace(["\r\n", "\r"], "\n", $v) : preg_replace('/[\x00-\x1F\x7F]+/', ' ', $v);
    $v = trim($v);
    return function_exists('mb_substr') ? mb_substr($v, 0, $max, 'UTF-8') : substr($v, 0, $max);
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    finish(405, false, 'Please use the form on the website.');
}

$thanks = "Thank you. Your request has been sent and we will contact you soon. For emergencies call $PHONE.";

// Hidden field that people never see; only spam bots fill it in.
if (field('website', 200) !== '') finish(200, true, $thanks);

$name    = field('name', 100);
$phone   = field('phone', 40);
$email   = field('email', 150);
$service = field('service', 80);
$message = field('message', 5000, true);

if ($name === '' || $phone === '') finish(422, false, 'Please enter your name and phone number.');
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) finish(422, false, 'Please check your email address.');

$body = "New request from the website\n\n"
      . "Name: $name\n"
      . "Phone: $phone\n"
      . 'Email: ' . ($email !== '' ? $email : 'not given') . "\n"
      . "Service needed: $service\n\n"
      . "Message:\n" . ($message !== '' ? $message : 'none') . "\n";

$headers = ['From: AC Repair Fort Lauderdale <' . $FROM . '>', 'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8', 'Content-Transfer-Encoding: base64'];
if ($email !== '') $headers[] = 'Reply-To: ' . $email;

$sent = mail($TO, '=?UTF-8?B?' . base64_encode('Website estimate request') . '?=',
             chunk_split(base64_encode($body)), implode("\r\n", $headers));

if (!$sent) {
    error_log('send-form.php: mail() failed');
    finish(500, false, "Sorry, your request could not be sent. Please call $PHONE.");
}
finish(200, true, $thanks);
