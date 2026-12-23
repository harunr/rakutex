<?php
/**
 * RakuTex BD — Hardened Sourcing Inquiry Mailer & Lead Handler
 * Enterprise anti-bot, anti-spam, header injection & rate-limiting protection.
 */

header('Content-Type: application/json; charset=UTF-8');

// Configuration
$to_email = 'zakaria@rakutex.com';
$from_email = 'info@rakutex.com'; // Verified local cPanel mailbox
$email_subject_prefix = '[RakuTex Sourcing Lead] ';

// Check request method
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method Not Allowed. Please submit the form via POST.'
    ]);
    exit;
}

// -----------------------------------------------------------------------------
// 1. Double Honeypot Trap (Silent Bot Filter)
// -----------------------------------------------------------------------------
// Bots automatically fill in hidden fields; real human users leave them empty.
if (!empty($_POST['website_hp']) || !empty($_POST['contact_fax'])) {
    // Return fake success to deceive spam bots so they do not retry with another payload
    echo json_encode([
        'success' => true,
        'message' => 'Thank you! Your sourcing inquiry has been received.'
    ]);
    exit;
}

// -----------------------------------------------------------------------------
// 2. Time-Trap Bot Detection (Human vs. Automated Script)
// -----------------------------------------------------------------------------
// Humans take at least 3-4 seconds to fill out this form; bots submit in <1.5s
$form_render_time = isset($_POST['form_time']) ? (int)$_POST['form_time'] : 0;
$time_diff = time() - $form_render_time;
if ($form_render_time > 0 && $time_diff < 3) {
    // Silent drop for automated instant-fire scripts
    echo json_encode([
        'success' => true,
        'message' => 'Thank you! Your inquiry has been submitted.'
    ]);
    exit;
}

// -----------------------------------------------------------------------------
// 3. Client IP & Rate Limiting Protection (Anti-Flooding)
// -----------------------------------------------------------------------------
$client_ip = $_SERVER['HTTP_CF_CONNECTING_IP'] 
          ?? $_SERVER['HTTP_X_FORWARDED_FOR'] 
          ?? $_SERVER['REMOTE_ADDR'] 
          ?? '0.0.0.0';

// Sanitize IP
$client_ip = filter_var(explode(',', $client_ip)[0], FILTER_VALIDATE_IP) ?: '0.0.0.0';

$rate_limit_dir = __DIR__ . '/assets/data/rate_limit';
if (!is_dir($rate_limit_dir)) {
    @mkdir($rate_limit_dir, 0755, true);
}

$ip_hash = md5($client_ip);
$rate_file = $rate_limit_dir . '/' . $ip_hash . '.json';
$rate_data = ['count' => 0, 'first_seen' => time()];

if (file_exists($rate_file)) {
    $raw_rate = @file_get_contents($rate_file);
    $rate_data = json_decode($raw_rate, true) ?: $rate_data;
    
    // Reset window after 10 minutes (600 seconds)
    if (time() - $rate_data['first_seen'] > 600) {
        $rate_data = ['count' => 0, 'first_seen' => time()];
    }
}

// Max 4 submissions per 10 minutes per IP
if ($rate_data['count'] >= 4) {
    http_response_code(429);
    echo json_encode([
        'success' => false,
        'message' => 'Too many requests from this connection. Please wait a few minutes or reach out directly on WhatsApp (+880 1676 792044).'
    ]);
    exit;
}

// -----------------------------------------------------------------------------
// 4. Input Sanitization & Anti-Header-Injection Cleaners
// -----------------------------------------------------------------------------
function sanitize_single_line($value, $max_len = 150) {
    if (!isset($value)) return '';
    // Strip carriage returns, newlines, and email header keywords to stop header injection attacks
    $cleaned = preg_replace('/(\r|\n|%0a|%0d|content-type:|bcc:|to:|cc:)/i', '', (string)$value);
    $cleaned = trim($cleaned);
    $cleaned = mb_substr($cleaned, 0, $max_len, 'UTF-8');
    return htmlspecialchars($cleaned, ENT_QUOTES, 'UTF-8');
}

function sanitize_multi_line($value, $max_len = 3500) {
    if (!isset($value)) return '';
    $cleaned = trim((string)$value);
    $cleaned = mb_substr($cleaned, 0, $max_len, 'UTF-8');
    return htmlspecialchars($cleaned, ENT_QUOTES, 'UTF-8');
}

$name     = sanitize_single_line($_POST['name'] ?? '', 100);
$email    = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$phone    = sanitize_single_line($_POST['phone'] ?? '', 60);
$company  = sanitize_single_line($_POST['company'] ?? '', 120);
$country  = sanitize_single_line($_POST['country'] ?? '', 80);
$category = sanitize_single_line($_POST['category'] ?? '', 100);
$quantity = sanitize_single_line($_POST['quantity'] ?? '', 100);
$timeline = sanitize_single_line($_POST['timeline'] ?? '', 100);
$message  = sanitize_multi_line($_POST['message'] ?? '', 3500);

// Mandatory field check
if (empty($name) || !$email || empty($message)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Please provide your full name, a valid business email, and requirements description.'
    ]);
    exit;
}

// -----------------------------------------------------------------------------
// 5. Link-Spam & Payload Heuristic Filtering
// -----------------------------------------------------------------------------
// Check for URL links inside Name or Phone fields (telltale sign of spam bots)
if (preg_match('/(http|https|www\.|\.ru|\.xyz|\.top|\.cn)/i', $name . ' ' . $phone)) {
    echo json_encode([
        'success' => true,
        'message' => 'Inquiry received. We will contact you shortly.'
    ]);
    exit;
}

// Check for excessive links in the message (> 3 links is usually spam)
$url_count = preg_match_all('/(https?:\/\/|www\.)/i', $message);
if ($url_count > 3) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Too many links included in your message. Please share one primary tech pack or Google Drive link.'
    ]);
    exit;
}

// -----------------------------------------------------------------------------
// 6. Build Formatted HTML Email
// -----------------------------------------------------------------------------
$email_subject = $email_subject_prefix . ($category ? "$category - " : '') . ($company ? $company : $name);

$email_body = "
<!DOCTYPE html>
<html>
<head>
  <meta charset='utf-8'>
  <style>
    body { font-family: 'Helvetica Neue', Arial, sans-serif; background-color: #f6f8f4; color: #252b1e; margin: 0; padding: 25px; }
    .card { max-width: 620px; margin: 0 auto; background: #ffffff; border-radius: 10px; border: 1px solid #e3e7de; overflow: hidden; box-shadow: 0 4px 14px rgba(0,0,0,0.06); }
    .header { background: #4a5826; color: #ffffff; padding: 24px 30px; }
    .header h2 { margin: 0; font-size: 21px; color: #f0bc17; font-weight: bold; }
    .header p { margin: 6px 0 0; font-size: 13px; color: #e2e8d5; }
    .content { padding: 30px; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 22px; }
    td { padding: 11px 14px; border-bottom: 1px solid #edf0ea; font-size: 14px; vertical-align: top; }
    td.label { width: 34%; font-weight: bold; color: #4a5826; background: #fbfbfa; }
    .notes-box { background: #f8faf6; border-left: 4px solid #f0bc17; padding: 16px; margin-top: 14px; font-size: 14px; line-height: 1.65; border-radius: 0 6px 6px 0; }
    .footer { background: #f1f4ee; padding: 16px 30px; font-size: 12px; color: #727f6e; text-align: center; border-top: 1px solid #e3e7de; }
    .badge { display: inline-block; padding: 3px 8px; border-radius: 4px; font-size: 11px; font-weight: bold; background: #f0bc17; color: #191e16; }
  </style>
</head>
<body>
  <div class='card'>
    <div class='header'>
      <h2>RakuTex BD — Sourcing Lead Notification</h2>
      <p>A new buyer inquiry was received via rakutex.com</p>
    </div>
    <div class='content'>
      <table>
        <tr><td class='label'>Client Name</td><td><strong>" . htmlspecialchars($name) . "</strong></td></tr>
        <tr><td class='label'>Email Address</td><td><a href='mailto:" . htmlspecialchars($email) . "'>" . htmlspecialchars($email) . "</a></td></tr>
        <tr><td class='label'>Phone / WhatsApp</td><td>" . htmlspecialchars($phone ?: 'Not provided') . "</td></tr>
        <tr><td class='label'>Company / Brand</td><td>" . htmlspecialchars($company ?: 'Not provided') . "</td></tr>
        <tr><td class='label'>Country / Market</td><td>" . htmlspecialchars($country ?: 'Not provided') . "</td></tr>
        <tr><td class='label'>Product Category</td><td><span class='badge'>" . htmlspecialchars($category ?: 'Denim & Knitwear') . "</span></td></tr>
        <tr><td class='label'>Estimated Quantity</td><td>" . htmlspecialchars($quantity ?: 'To be discussed') . "</td></tr>
        <tr><td class='label'>Target Timeline</td><td>" . htmlspecialchars($timeline ?: 'Flexible') . "</td></tr>
      </table>

      <strong>Buyer Project Specifications / Requirements:</strong>
      <div class='notes-box'>" . nl2br(htmlspecialchars($message)) . "</div>
    </div>
    <div class='footer'>
      Received on " . date('Y-m-d H:i:s T') . " &bull; Client IP: " . htmlspecialchars($client_ip) . "<br>
      RakuTex BD — House-50 (1st Floor), Road-03, Sector-12, Uttara, Dhaka-1230, Bangladesh
    </div>
  </div>
</body>
</html>
";

// Headers
$headers = [
    'MIME-Version: 1.0',
    'Content-Type: text/html; charset=UTF-8',
    'From: RakuTex BD <' . $from_email . '>',
    'Reply-To: ' . $name . ' <' . $email . '>',
    'X-Mailer: PHP/' . phpversion()
];

// Attempt mail sending
$mail_sent = @mail($to_email, $email_subject, $email_body, implode("\r\n", $headers));

// Increment rate limit counter
$rate_data['count']++;
@file_put_contents($rate_file, json_encode($rate_data));

// -----------------------------------------------------------------------------
// 7. Fail-Safe Storage: Secure JSON Backup Log
// -----------------------------------------------------------------------------
$data_dir = __DIR__ . '/assets/data';
if (!is_dir($data_dir)) {
    @mkdir($data_dir, 0755, true);
}

$log_entry = [
    'timestamp' => date('c'),
    'name'      => $name,
    'email'     => $email,
    'phone'     => $phone,
    'company'   => $company,
    'country'   => $country,
    'category'  => $category,
    'quantity'  => $quantity,
    'timeline'  => $timeline,
    'message'   => $message,
    'mail_sent' => $mail_sent,
    'ip'        => $client_ip
];

$log_file = $data_dir . '/inquiries.json';
$current_data = [];
if (file_exists($log_file)) {
    $raw = @file_get_contents($log_file);
    $current_data = json_decode($raw, true) ?: [];
}
$current_data[] = $log_entry;
@file_put_contents($log_file, json_encode($current_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

// Return success response to front-end
echo json_encode([
    'success' => true,
    'message' => 'Thank you! Your sourcing inquiry has been forwarded to our team. CEO Kazi Zakaria or a senior merchandising lead will contact you within 24 hours.'
]);
