<?php
function smtp_read($socket)
{
    $response = "";

    while ($line = fgets($socket, 515)) {
        $response .= $line;
        if (isset($line[3]) && $line[3] === " ") {
            break;
        }
    }

    return $response;
}

function smtp_set_error($message)
{
    $GLOBALS["smtp_last_error"] = $message;
}

function smtp_last_error()
{
    return $GLOBALS["smtp_last_error"] ?? "No SMTP error details available.";
}

function smtp_command($socket, $command, $expectedCode)
{
    fwrite($socket, $command . "\r\n");
    $response = smtp_read($socket);

    if (substr($response, 0, 3) !== (string) $expectedCode) {
        smtp_set_error(trim($response));
        return false;
    }

    return true;
}

function send_smtp_mail($to, $subject, $message)
{
    $config = require __DIR__ . "/mail_config.php";
    $remote = ($config["encryption"] ?? "") === "ssl"
        ? "ssl://" . $config["host"] . ":" . $config["port"]
        : $config["host"] . ":" . $config["port"];

    $socket = stream_socket_client($remote, $errno, $errstr, 30);

    if (!$socket) {
        smtp_set_error("Connection failed: " . $errstr . " (" . $errno . ")");
        return false;
    }

    stream_set_timeout($socket, 30);
    smtp_read($socket);

    if (!smtp_command($socket, "EHLO localhost", 250)) {
        fclose($socket);
        return false;
    }

    if (($config["encryption"] ?? "") === "tls") {
        if (!smtp_command($socket, "STARTTLS", 220)) {
            fclose($socket);
            return false;
        }

        if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
            smtp_set_error("Could not enable TLS encryption.");
            fclose($socket);
            return false;
        }

        if (!smtp_command($socket, "EHLO localhost", 250)) {
            fclose($socket);
            return false;
        }
    }

    if (!smtp_command($socket, "AUTH LOGIN", 334)) {
        fclose($socket);
        return false;
    }

    if (!smtp_command($socket, base64_encode($config["username"]), 334)) {
        fclose($socket);
        return false;
    }

    if (!smtp_command($socket, base64_encode($config["password"]), 235)) {
        fclose($socket);
        return false;
    }

    if (!smtp_command($socket, "MAIL FROM:<" . $config["from_email"] . ">", 250)) {
        fclose($socket);
        return false;
    }

    if (!smtp_command($socket, "RCPT TO:<" . $to . ">", 250)) {
        fclose($socket);
        return false;
    }

    if (!smtp_command($socket, "DATA", 354)) {
        fclose($socket);
        return false;
    }

    $headers = [];
    $headers[] = "From: " . $config["from_name"] . " <" . $config["from_email"] . ">";
    $headers[] = "To: <" . $to . ">";
    $headers[] = "Subject: " . $subject;
    $headers[] = "MIME-Version: 1.0";
    $headers[] = "Content-Type: text/plain; charset=UTF-8";

    $payload = implode("\r\n", $headers) . "\r\n\r\n" . $message . "\r\n.";
    fwrite($socket, $payload . "\r\n");
    $response = smtp_read($socket);

    smtp_command($socket, "QUIT", 221);
    fclose($socket);

    return substr($response, 0, 3) === "250";
}
?>
