
<?php

// ========================================
// JJR TECH - CONTACT FORM EMAIL HANDLER
// SMTP NOT REQUIRED
// ========================================

// Allow POST requests only
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Basic honeypot spam protection
if (!empty($_POST['website'] ?? '')) {
    header('Location: thank-you.php');
    exit;
}

// ========================================
// GET FORM DATA
// ========================================

$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$service = trim($_POST['service'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');
$terms   = $_POST['terms'] ?? '';

// ========================================
// VALIDATION
// ========================================

if (
    $name === '' ||
    $email === '' ||
    $service === '' ||
    $phone === '' ||
    $subject === '' ||
    $message === '' ||
    $terms !== 'Yes'
) {
    http_response_code(400);
    exit('Please complete all required fields.');
}

// Validate field lengths
if (
    strlen($name) > 100 ||
    strlen($email) > 254 ||
    strlen($phone) > 25 ||
    strlen($subject) > 200 ||
    strlen($message) > 10000
) {
    http_response_code(400);
    exit('One or more fields exceed the allowed length.');
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    exit('Please enter a valid email address.');
}

// Prevent email header injection
if (preg_match('/[\r\n]/', $email)) {
    http_response_code(400);
    exit('Invalid email address.');
}

// Allow only the services offered in the form
$allowedServices = [
    'Web Design & Development',
    'Mobile App Development',
    'Software Development',
    'E-Commerce Development',
    'UI/UX Design',
    'Digital Marketing',
    'SEO Services',
    'IT Consulting & Maintenance',
    'Other Services'
];

if (!in_array($service, $allowedServices, true)) {
    http_response_code(400);
    exit('Please select a valid service.');
}

// ========================================
// EMAIL SETTINGS
// ========================================

$to = 'support@jjrtech.io';

// Use an address belonging to your domain
$from = 'support@jjrtech.io';

$mailSubject = 'New Website Enquiry - JJR TECH';

// ========================================
// SANITIZE EMAIL CONTENT
// ========================================

$safeName = htmlspecialchars(
    $name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'
);

$safeEmail = htmlspecialchars(
    $email, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'
);

$safeService = htmlspecialchars(
    $service, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'
);

$safePhone = htmlspecialchars(
    $phone, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'
);

$safeSubject = htmlspecialchars(
    $subject, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'
);

$safeMessage = nl2br(
    htmlspecialchars(
        $message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'
    )
);

// ========================================
// HTML EMAIL TEMPLATE
// ========================================

$emailBody = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New JJR TECH Enquiry</title>
</head>

<body style="
    margin:0;
    padding:25px;
    background:#f4f6f9;
    font-family:Arial,sans-serif;
    color:#333;
">

<div style="
    max-width:650px;
    margin:auto;
    background:#ffffff;
    border:1px solid #e5e5e5;
">

    <div style="
        background:#141414;
        color:#ffffff;
        padding:25px;
    ">

        <h2 style="margin:0;">JJR TECH</h2>

        <p style="margin:8px 0 0;">
            New Website Contact Enquiry
        </p>

    </div>

    <div style="padding:25px;">

        <h3 style="color:#125D9E;">
            Customer Information
        </h3>

        <table width="100%"
            cellpadding="12"
            cellspacing="0"
            style="border-collapse:collapse;">

            <tr>
                <td style="border-bottom:1px solid #eee;">
                    <strong>Name</strong>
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
                    <strong>Service</strong>
                </td>
                <td style="border-bottom:1px solid #eee;">
                    ' . $safeService . '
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
                    <strong>Subject</strong>
                </td>
                <td style="border-bottom:1px solid #eee;">
                    ' . $safeSubject . '
                </td>
            </tr>

        </table>

        <h3 style="color:#125D9E;margin-top:25px;">
            Project Details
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
            This enquiry was submitted through the
            official JJR TECH website contact form.
        </p>

    </div>

</div>

</body>
</html>
';

// ========================================
// EMAIL HEADERS
// ========================================

$headers = [];

$headers[] = 'MIME-Version: 1.0';

$headers[] = 'Content-Type: text/html; charset=UTF-8';

$headers[] = 'From: JJR TECH Website <' . $from . '>';

$headers[] = 'Reply-To: ' . $email;

$headers[] = 'X-Mailer: PHP/' . phpversion();

// Encode email subject
$encodedSubject = '=?UTF-8?B?' .
    base64_encode($mailSubject) . '?=';

// ========================================
// SEND EMAIL WITHOUT SMTP
// ========================================

try {

    $mailSent = mail(
        $to,
        $encodedSubject,
        $emailBody,
        implode("\r\n", $headers)
    );

} catch (Throwable $e) {

    $mailSent = false;

}

// ========================================
// SUCCESS / FAILURE
// ========================================

if ($mailSent) {

    header('Location: thank-you.php');
    exit;

} else {

    http_response_code(500);

    echo '
    <h2>Sorry!</h2>
    <p>Your enquiry could not be sent.</p>
    <a href="javascript:history.back()">Go Back</a>
    ';

    exit;
}

?>
