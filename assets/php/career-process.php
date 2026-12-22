
<?php

// ==================================================
// JJR TECH - CAREER APPLICATION EMAIL HANDLER
// PHP MAIL() - WITHOUT SMTP
// ==================================================

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../index.php');
    exit;
}

// ==================================================
// HONEYPOT SPAM PROTECTION
// ==================================================

if (!empty($_POST['website'] ?? '')) {
    header('Location: ../../thank-you.php');
    exit;
}

// ==================================================
// COLLECT FORM DATA
// ==================================================

$name       = trim($_POST['name'] ?? '');
$email      = trim($_POST['email'] ?? '');
$phone      = trim($_POST['phone'] ?? '');
$location   = trim($_POST['location'] ?? '');
$position   = trim($_POST['position'] ?? '');
$experience = trim($_POST['experience'] ?? '');
$notice     = trim($_POST['notice'] ?? '');
$link       = trim($_POST['link'] ?? '');
$message    = trim($_POST['message'] ?? '');
$consent    = $_POST['consent'] ?? '';

// ==================================================
// VALIDATE REQUIRED FIELDS
// ==================================================

if (
    $name === '' ||
    $email === '' ||
    $phone === '' ||
    $location === '' ||
    $position === '' ||
    $experience === '' ||
    $consent !== '1'
) {
    http_response_code(400);
    exit('Please complete all required fields.');
}

// ==================================================
// VALIDATE FIELD LENGTHS
// ==================================================

if (
    strlen($name) > 100 ||
    strlen($email) > 120 ||
    strlen($phone) > 50 ||
    strlen($location) > 100 ||
    strlen($link) > 200 ||
    strlen($message) > 2000
) {
    http_response_code(400);
    exit('Please check the length of your submitted information.');
}

// ==================================================
// VALIDATE EMAIL
// ==================================================

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    exit('Please enter a valid email address.');
}

// Prevent email header injection
if (preg_match('/[\r\n]/', $email)) {
    http_response_code(400);
    exit('Invalid email address.');
}

// ==================================================
// VALIDATE PORTFOLIO URL
// ==================================================

if ($link !== '' && !filter_var($link, FILTER_VALIDATE_URL)) {
    http_response_code(400);
    exit('Please enter a valid LinkedIn or Portfolio URL.');
}

if ($link !== '' && !in_array(
    strtolower(parse_url($link, PHP_URL_SCHEME) ?? ''),
    ['http', 'https'],
    true
)) {
    http_response_code(400);
    exit('Only HTTP and HTTPS portfolio URLs are allowed.');
}

// ==================================================
// ALLOWED POSITION AND EXPERIENCE
// ==================================================

$allowedPositions = [
    'Frontend Developer',
    'PHP / Laravel Developer',
    'UI/UX Designer',
    'Mobile App Developer',
    'Digital Marketing Executive',
    'QA / Test Engineer',
    'Other / General Application'
];

$allowedExperience = [
    'Fresher',
    'Less than 1 year',
    '1 - 2 years',
    '3 - 5 years',
    '5 - 8 years',
    '8+ years'
];

$allowedNotice = [
    '',
    'Immediate',
    '15 days',
    '30 days',
    '60 days',
    '90 days'
];

if (!in_array($position, $allowedPositions, true)) {
    http_response_code(400);
    exit('Please select a valid job position.');
}

if (!in_array($experience, $allowedExperience, true)) {
    http_response_code(400);
    exit('Please select valid experience.');
}

if (!in_array($notice, $allowedNotice, true)) {
    http_response_code(400);
    exit('Please select a valid notice period.');
}

// ==================================================
// RESUME UPLOAD VALIDATION
// ==================================================

if (!isset($_FILES['resume'])) {
    http_response_code(400);
    exit('Please upload your resume.');
}

$resume = $_FILES['resume'];

if ($resume['error'] !== UPLOAD_ERR_OK) {

    http_response_code(400);

    if ($resume['error'] === UPLOAD_ERR_INI_SIZE ||
        $resume['error'] === UPLOAD_ERR_FORM_SIZE) {

        exit('Resume exceeds the allowed upload size.');

    }

    exit('Resume upload failed. Please try again.');
}

// Maximum resume size: 5 MB
$maxFileSize = 5 * 1024 * 1024;

if ($resume['size'] <= 0 || $resume['size'] > $maxFileSize) {
    http_response_code(400);
    exit('Resume must be between 1 byte and 5 MB.');
}

// Get original file extension
$originalName = basename($resume['name']);
$extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

// Allowed extensions
$allowedExtensions = ['pdf', 'doc', 'docx'];

if (!in_array($extension, $allowedExtensions, true)) {
    http_response_code(400);
    exit('Only PDF, DOC and DOCX resume files are allowed.');
}

// Verify actual MIME type
if (!class_exists('finfo')) {
    http_response_code(500);
    exit('Server file validation is unavailable.');
}

$finfo = new finfo(FILEINFO_MIME_TYPE);
$fileMime = $finfo->file($resume['tmp_name']);

$allowedMimeTypes = [
    'pdf' => ['application/pdf'],
    'doc' => ['application/msword'],
    'docx' => [
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/zip',
        'application/octet-stream'
    ]
];

if (!in_array($fileMime, $allowedMimeTypes[$extension], true)) {
    http_response_code(400);
    exit('Invalid resume file. Please upload a genuine PDF, DOC or DOCX.');
}

// ==================================================
// EMAIL CONFIGURATION
// ==================================================

$to = 'support@jjrtech.io';

$from = 'support@jjrtech.io';

$mailSubject = 'New Career Application - JJR TECH - ' . $position;

// ==================================================
// ESCAPE DATA FOR HTML EMAIL
// ==================================================

function safeEmailText($value)
{
    return htmlspecialchars(
        $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

$safeName       = safeEmailText($name);
$safeEmail      = safeEmailText($email);
$safePhone      = safeEmailText($phone);
$safeLocation   = safeEmailText($location);
$safePosition   = safeEmailText($position);
$safeExperience = safeEmailText($experience);
$safeNotice     = safeEmailText($notice ?: 'Not specified');
$safeLink       = safeEmailText($link ?: 'Not provided');
$safeMessage    = nl2br(safeEmailText($message ?: 'Not provided'));
$safeResumeName = safeEmailText($originalName);

// ==================================================
// HTML EMAIL BODY
// ==================================================

$emailBody = '
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>New Career Application - JJR TECH</title>
</head>

<body style="
    margin:0;
    padding:25px;
    background:#f4f6f9;
    font-family:Arial,sans-serif;
    color:#333;
">

<div style="
    max-width:700px;
    margin:auto;
    background:#ffffff;
    border:1px solid #ddd;
">

    <div style="
        background:#141414;
        padding:25px;
        color:#ffffff;
    ">

        <h2 style="margin:0;">JJR TECH</h2>

        <p style="margin:8px 0 0;">
            New Career Application Received
        </p>

    </div>

    <div style="padding:25px;">

        <h3 style="color:#125D9E;">
            Candidate Information
        </h3>

        <table width="100%" cellpadding="12" cellspacing="0"
        style="border-collapse:collapse;">

            <tr>
                <td style="border-bottom:1px solid #eee;">
                    <strong>Full Name</strong>
                </td>
                <td style="border-bottom:1px solid #eee;">
                    ' . $safeName . '
                </td>
            </tr>

            <tr>
                <td style="border-bottom:1px solid #eee;">
                    <strong>Email</strong>
                </td>
                <td style="border-bottom:1px solid #eee;">
                    ' . $safeEmail . '
                </td>
            </tr>

            <tr>
                <td style="border-bottom:1px solid #eee;">
                    <strong>Phone</strong>
                </td>
                <td style="border-bottom:1px solid #eee;">
                    ' . $safePhone . '
                </td>
            </tr>

            <tr>
                <td style="border-bottom:1px solid #eee;">
                    <strong>Location</strong>
                </td>
                <td style="border-bottom:1px solid #eee;">
                    ' . $safeLocation . '
                </td>
            </tr>

            <tr>
                <td style="border-bottom:1px solid #eee;">
                    <strong>Position</strong>
                </td>
                <td style="border-bottom:1px solid #eee;">
                    ' . $safePosition . '
                </td>
            </tr>

            <tr>
                <td style="border-bottom:1px solid #eee;">
                    <strong>Experience</strong>
                </td>
                <td style="border-bottom:1px solid #eee;">
                    ' . $safeExperience . '
                </td>
            </tr>

            <tr>
                <td style="border-bottom:1px solid #eee;">
                    <strong>Notice Period</strong>
                </td>
                <td style="border-bottom:1px solid #eee;">
                    ' . $safeNotice . '
                </td>
            </tr>

            <tr>
                <td style="border-bottom:1px solid #eee;">
                    <strong>LinkedIn / Portfolio</strong>
                </td>
                <td style="border-bottom:1px solid #eee;">
                    ' . $safeLink . '
                </td>
            </tr>

            <tr>
                <td style="border-bottom:1px solid #eee;">
                    <strong>Resume</strong>
                </td>
                <td style="border-bottom:1px solid #eee;">
                    ' . $safeResumeName . '
                </td>
            </tr>

        </table>

        <h3 style="color:#125D9E;margin-top:25px;">
            Cover Letter / Message
        </h3>

        <div style="
            padding:18px;
            background:#f4f6f9;
            border-radius:5px;
            line-height:1.7;
        ">
            ' . $safeMessage . '
        </div>

        <hr style="
            border:0;
            border-top:1px solid #eee;
            margin-top:25px;
        ">

        <p style="font-size:12px;color:#888;">
            This application was submitted through the
            official JJR TECH career page.
        </p>

    </div>

</div>

</body>
</html>
';

// ==================================================
// CREATE MIME EMAIL WITH RESUME ATTACHMENT
// ==================================================

$boundary = 'JJRTECH_' . bin2hex(random_bytes(16));

$encodedSubject = '=?UTF-8?B?' .
    base64_encode($mailSubject) . '?=';

$headers = [];

$headers[] = 'MIME-Version: 1.0';

$headers[] = 'From: JJR TECH Careers <' . $from . '>';

$headers[] = 'Reply-To: ' . $email;

$headers[] = 'X-Mailer: PHP/' . phpversion();

$headers[] = 'Content-Type: multipart/mixed; boundary="' .
    $boundary . '"';

$body = "--$boundary\r\n";

$body .= "Content-Type: text/html; charset=UTF-8\r\n";

$body .= "Content-Transfer-Encoding: base64\r\n\r\n";

$body .= chunk_split(base64_encode($emailBody));

$body .= "--$boundary\r\n";

$body .= 'Content-Type: ' . $fileMime .
    '; name="' . $originalName . '"' . "\r\n";

$body .= "Content-Transfer-Encoding: base64\r\n";

$body .= 'Content-Disposition: attachment; filename="' .
    $originalName . '"' . "\r\n\r\n";

$fileContent = file_get_contents($resume['tmp_name']);

if ($fileContent === false) {
    http_response_code(500);
    exit('Unable to read the uploaded resume.');
}

$body .= chunk_split(base64_encode($fileContent));

$body .= "--$boundary--\r\n";

// ==================================================
// SEND EMAIL WITHOUT SMTP
// ==================================================

try {

    $mailSent = mail(
        $to,
        $encodedSubject,
        $body,
        implode("\r\n", $headers)
    );

} catch (Throwable $e) {

    $mailSent = false;

}

// ==================================================
// REDIRECT AFTER SUBMISSION
// ==================================================

if ($mailSent) {

    header('Location: ../../career-thank-you.php');
    exit;

} else {

    http_response_code(500);

    echo '
    <h2>Application could not be sent!</h2>
    <p>Please try again later.</p>
    <a href="../../index.php#apply-now">Back to Application Form</a>
    ';

    exit;

}

?>
