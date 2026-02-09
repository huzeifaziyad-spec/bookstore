<?php
// Mail Configuration
return [
    'driver' => 'smtp', // Options: 'mail', 'smtp'
    'host' => 'smtp.gmail.com', // Example: smtp.gmail.com
    'port' => 587, // 587 for TLS, 465 for SSL
    'username' => 'your_email@gmail.com',
    'password' => 'your_app_password', // For Gmail, use an App Password
    'encryption' => 'tls', // 'tls' or 'ssl'
    'from_email' => 'noreply@booknook.com',
    'from_name' => 'The Book Nook',
];
?>
