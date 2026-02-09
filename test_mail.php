<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/db.php'; // Just to ensure path is correct
require_once 'api/mail_helper.php';

echo "<h2>Email Delivery Test</h2>";
echo "<pre>";

$mail = new MailHelper();
$mail->setDebug(true);
$to = 'huz949505@gmail.com'; // Hardcoded for your testing based on previous screenshot
// Or use a query param: $to = $_GET['email'] ?? 'your_email@example.com';

echo "Attempting to send test email to: $to ...\n";

// We need to expose a debug method in MailHelper or just try the standard send
// For now, let's just try sending and see if PHP errors pop up.
// If MailHelper swallows errors (which it currently does with error_log), 
// we won't see them here unless we modify MailHelper to echo them or return them.

// Let's modify MailHelper momentarily to be more verbose or create a new instance method if needed.
// Actually, let's just try to send.

$result = $mail->send($to, "Test Subject", "This is a test email from the Book Nook debug script.");

if ($result) {
    echo "\nSUCCESS: Email accepted by the server (or PHP mail function).\n";
    echo "Check your spam folder.\n";
} else {
    echo "\nFAILURE: Email was not accepted.\n";
    echo "Check your 'config/mail.php' settings.\n";
    echo "If using Gmail, did you use an App Password?\n";
}

echo "</pre>";
?>
