<?php
/**
 * Career application handler.
 * Receives the multipart form from careers.php, validates it, stores the resume
 * and e-mails the HR team. Prints "success" or a human readable error message.
 */

// ---------- Settings ----------
const CAREER_TO_EMAIL   = 'support@jjrtech.io';      // where applications are sent
const CAREER_FROM_EMAIL = 'no-reply@jjrtech.io';     // must be an address on your domain
const CAREER_MAX_SIZE   = 5 * 1024 * 1024;           // 5 MB
const CAREER_ALLOWED    = [
    'pdf'  => ['application/pdf'],
    'doc'  => ['application/msword', 'application/octet-stream', 'application/x-ole-storage'],
    'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip', 'application/octet-stream'],
];
// ------------------------------

header('Content-Type: text/plain; charset=utf-8');

function fail($message) {
    echo $message;
    exit;
}

function clean($value, $max = 200) {
    $value = trim((string) $value);
    $value = preg_replace('/[\r\n\t]+/', ' ', $value);
    return mb_substr(strip_tags($value), 0, $max);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    fail('Invalid request.');
}

// Honeypot - bots fill this hidden field
if (!empty($_POST['website'])) {
    echo 'success';
    exit;
}

$name       = clean($_POST['name'] ?? '', 100);
$email      = clean($_POST['email'] ?? '', 120);
$phone      = clean($_POST['phone'] ?? '', 30);
$location   = clean($_POST['location'] ?? '', 100);
$position   = clean($_POST['position'] ?? '', 100);
$experience = clean($_POST['experience'] ?? '', 50);
$notice     = clean($_POST['notice'] ?? '', 50);
$link       = clean($_POST['link'] ?? '', 200);
$message    = trim(strip_tags((string) ($_POST['message'] ?? '')));
$message    = mb_substr($message, 0, 2000);

if ($name === '' || $email === '' || $phone === '' || $location === '' || $position === '' || $experience === '') {
    fail('Please fill in all required fields.');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    fail('Please enter a valid email address.');
}
if (!preg_match('/^\+?[0-9 ()\-]{7,20}$/', $phone)) {
    fail('Please enter a valid phone number.');
}
if ($link !== '' && !filter_var($link, FILTER_VALIDATE_URL)) {
    fail('Please enter a valid LinkedIn / portfolio URL.');
}
if (empty($_POST['consent'])) {
    fail('Please accept the privacy consent to continue.');
}

// ---------- Resume ----------
if (!isset($_FILES['resume']) || $_FILES['resume']['error'] === UPLOAD_ERR_NO_FILE) {
    fail('Please upload your resume.');
}
$file = $_FILES['resume'];
if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE || $file['size'] > CAREER_MAX_SIZE) {
    fail('Your resume is too large. The maximum size is 5 MB.');
}
if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
    fail('The resume could not be uploaded. Please try again.');
}

$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
if (!isset(CAREER_ALLOWED[$ext])) {
    fail('Please upload your resume as a PDF, DOC or DOCX file.');
}
$mime = function_exists('mime_content_type') ? mime_content_type($file['tmp_name']) : '';
if ($mime !== '' && !in_array($mime, CAREER_ALLOWED[$ext], true)) {
    fail('The uploaded file does not look like a valid ' . strtoupper($ext) . ' document.');
}

// Store the resume outside of public execution (see .htaccess created below)
$dir = dirname(__DIR__, 2) . '/uploads/resumes';
if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
    fail('Server error: unable to store the resume.');
}
$guard = dirname($dir) . '/.htaccess';
if (!file_exists($guard)) {
    @file_put_contents($guard, "Options -Indexes\n<IfModule mod_authz_core.c>\n    Require all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\n    Deny from all\n</IfModule>\n");
}
$safeName = preg_replace('/[^A-Za-z0-9]+/', '-', strtolower($name));
$stored   = date('Ymd-His') . '-' . trim($safeName, '-') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
$target   = $dir . '/' . $stored;
if (!move_uploaded_file($file['tmp_name'], $target)) {
    fail('Server error: unable to save the resume.');
}

// Keep a record of every application
$record = [
    'date' => date('c'), 'name' => $name, 'email' => $email, 'phone' => $phone,
    'location' => $location, 'position' => $position, 'experience' => $experience,
    'notice' => $notice, 'link' => $link, 'resume' => $stored,
];
@file_put_contents(dirname($dir) . '/applications.log', json_encode($record, JSON_UNESCAPED_UNICODE) . PHP_EOL, FILE_APPEND | LOCK_EX);

// ---------- E-mail to HR ----------
$subject = 'New Job Application - ' . $position . ' - ' . $name;
$body  = "A new job application was received.\r\n\r\n";
$body .= "Name: $name\r\nEmail: $email\r\nPhone: $phone\r\nLocation: $location\r\n";
$body .= "Position: $position\r\nExperience: $experience\r\nNotice period: " . ($notice ?: '-') . "\r\n";
$body .= "LinkedIn / Portfolio: " . ($link ?: '-') . "\r\n\r\nMessage:\r\n" . ($message ?: '-') . "\r\n";

$boundary = md5(uniqid('', true));
$headers  = "From: JJR TECH Careers <" . CAREER_FROM_EMAIL . ">\r\n";
$headers .= "Reply-To: $name <$email>\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: multipart/mixed; boundary=\"$boundary\"\r\n";

$mail  = "--$boundary\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: 8bit\r\n\r\n$body\r\n";
$mail .= "--$boundary\r\nContent-Type: application/octet-stream; name=\"" . $stored . "\"\r\n";
$mail .= "Content-Transfer-Encoding: base64\r\nContent-Disposition: attachment; filename=\"" . $stored . "\"\r\n\r\n";
$mail .= chunk_split(base64_encode(file_get_contents($target))) . "\r\n--$boundary--";

@mail(CAREER_TO_EMAIL, '=?UTF-8?B?' . base64_encode($subject) . '?=', $mail, $headers);

// The application is stored even if the mail server is unavailable
echo 'success';
