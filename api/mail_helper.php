<?php
class MailHelper {
    private $config;
    private $debug = [];
    private $debugMode = false;

    public function __construct() {
        $this->config = require __DIR__ . '/../config/mail.php';
    }

    public function send($to, $subject, $message) {
        $from = $this->config['from_email'];
        $fromName = $this->config['from_name'];
        
        if ($this->config['driver'] === 'mail') {
            $headers = "From: $fromName <$from>\r\n";
            $headers .= "Reply-To: $from\r\n";
            $headers .= "MIME-Version: 1.0\r\n";
            $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
            return mail($to, $subject, $message, $headers);
        } else if ($this->config['driver'] === 'smtp') {
            return $this->sendSMTP($to, $subject, $message);
        }
        
        return false;
    }

    public function setDebug($debug) {
        $this->debugMode = $debug;
    }

    private function log($message) {
        error_log($message);
        if (isset($this->debugMode) && $this->debugMode) {
            echo "DEBUG: $message<br>\n";
        }
    }

    private function sendSMTP($to, $subject, $message) {
        $host = $this->config['host'];
        $port = $this->config['port'];
        $username = $this->config['username'];
        $password = $this->config['password'];
        $encryption = $this->config['encryption']; 
        $from = $this->config['from_email'];
        $fromName = $this->config['from_name'];

        $socketHost = ($encryption === 'ssl' ? 'ssl://' : '') . $host;
        $timeout = 30;

        try {
            $this->log("Connecting to $socketHost:$port...");
            $socket = fsockopen($socketHost, $port, $errno, $errstr, $timeout);
            if (!$socket) {
                $this->log("SMTP Connect Error: $errstr ($errno)");
                return false;
            }

            $this->log("Connected. Reading banner...");
            $this->readResponse($socket); 

            $this->log("Sending EHLO...");
            $this->sendCommand($socket, 'EHLO ' . gethostname());
            
            if ($encryption === 'tls') {
                $this->log("Starting TLS...");
                $this->sendCommand($socket, 'STARTTLS');
                stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
                $this->sendCommand($socket, 'EHLO ' . gethostname());
            }

            $this->log("Authenticating...");
            $this->sendCommand($socket, 'AUTH LOGIN');
            $this->sendCommand($socket, base64_encode($username));
            $this->sendCommand($socket, base64_encode($password));

            $this->log("Sending Mail From...");
            $this->sendCommand($socket, "MAIL FROM: <$from>");
            
            $this->log("Sending Rcpt To...");
            $this->sendCommand($socket, "RCPT TO: <$to>");

            $this->log("Sending Data...");
            $this->sendCommand($socket, 'DATA');

            $headers = "MIME-Version: 1.0\r\n";
            $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
            $headers .= "Date: " . date('r') . "\r\n";
            $headers .= "From: $fromName <$from>\r\n";
            $headers .= "To: <$to>\r\n";
            $headers .= "Subject: $subject\r\n";

            $this->sendCommand($socket, "$headers\r\n$message\r\n.");

            $this->log("Quitting...");
            $this->sendCommand($socket, 'QUIT');
            fclose($socket);

            return true;
        } catch (Exception $e) {
            $this->log("SMTP Error: " . $e->getMessage());
            return false;
        }
    }

    private function sendCommand($socket, $command) {
        fwrite($socket, $command . "\r\n");
        return $this->readResponse($socket);
    }

    private function readResponse($socket) {
        $response = '';
        while (($line = fgets($socket, 515)) !== false) {
            $response .= $line;
            if (substr($line, 3, 1) === ' ') {
                break;
            }
        }
        return $response;
    }

    public function sendVerificationCode($to, $code) {
        $subject = "Verify Your Email - The Book Nook";
        $message = "
            <html>
            <head>
                <title>Email Verification</title>
            </head>
            <body>
                <div style='font-family: Arial, sans-serif; padding: 20px; border: 1px solid #ddd; border-radius: 5px;'>
                    <h2 style='color: #6B4A2D;'>Welcome to The Book Nook!</h2>
                    <p>Please use the following code to verify your email address:</p>
                    <div style='font-size: 24px; font-weight: bold; color: #6B4A2D; padding: 10px; background: #f9f9f9; text-align: center; border-radius: 5px;'>
                        $code
                    </div>
                    <p>This code will expire in 15 minutes.</p>
                    <p>If you didn't request this, please ignore this email.</p>
                </div>
            </body>
            </html>
        ";
        return $this->send($to, $subject, $message);
    }
}
?>
