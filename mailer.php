<?php
/**
 * Simple SMTP Mailer Class for Kural Technologies
 * Handles authenticated SMTP without external dependencies
 */
class SimpleSMTP {
    private $host;
    private $port;
    private $user;
    private $pass;
    private $debug = [];

    public function __construct($host, $port, $user, $pass) {
        $this->host = $host;
        $this->port = $port;
        $this->user = $user;
        $this->pass = $pass;
    }

    public function send($to, $subject, $message, $fromName) {
        $timeout = 10;
        $socket = fsockopen(($this->port == 465 ? 'ssl://' : '') . $this->host, $this->port, $errno, $errstr, $timeout);
        
        if (!$socket) {
            error_log("SMTP Connection Error: $errstr ($errno)");
            return false;
        }

        $this->getResponse($socket); // Banner

        $this->sendCommand($socket, "EHLO " . $this->host);
        if ($this->port == 587) {
            $this->sendCommand($socket, "STARTTLS");
            stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
            $this->sendCommand($socket, "EHLO " . $this->host);
        }

        $this->sendCommand($socket, "AUTH LOGIN");
        $this->sendCommand($socket, base64_encode($this->user));
        $this->sendCommand($socket, base64_encode($this->pass));

        $this->sendCommand($socket, "MAIL FROM: <{$this->user}>");
        $this->sendCommand($socket, "RCPT TO: <{$to}>");
        $this->sendCommand($socket, "DATA");

        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/plain; charset=utf-8\r\n";
        $headers .= "To: <$to>\r\n";
        $headers .= "From: $fromName <{$this->user}>\r\n";
        $headers .= "Subject: $subject\r\n";
        $headers .= "Date: " . date('r') . "\r\n";

        $this->sendCommand($socket, $headers . "\r\n" . $message . "\r\n.");
        $this->sendCommand($socket, "QUIT");

        fclose($socket);
        return true;
    }

    private function sendCommand($socket, $cmd) {
        fputs($socket, $cmd . "\r\n");
        return $this->getResponse($socket);
    }

    private function getResponse($socket) {
        $response = "";
        while ($line = fgets($socket, 515)) {
            $response .= $line;
            if (substr($line, 3, 1) == " ") break;
        }
        return $response;
    }
}
?>
