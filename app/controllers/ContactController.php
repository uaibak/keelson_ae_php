<?php

declare(strict_types=1);

final class ContactController extends Controller
{
    public function index(): void
    {
        $this->view('frontend/contact', ['title' => 'Contact']);
    }

    public function submit(): void
    {
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/contact');
        }

        $errors = Validator::required($_POST, ['name', 'email', 'message']);
        if (!Validator::email($_POST['email'] ?? null)) {
            $errors['email'] = 'Email is invalid.';
        }

        if ($errors) {
            $_SESSION['old'] = $_POST;
            flash('error', implode(' ', array_values($errors)));
            redirect('/contact');
        }

        $model = new Contact();
        $contactData = [
            'name' => trim((string) $_POST['name']),
            'email' => trim((string) $_POST['email']),
            'phone' => trim((string) ($_POST['phone'] ?? '')),
            'company' => trim((string) ($_POST['company'] ?? '')),
            'message' => trim((string) $_POST['message']),
        ];
        $model->create($contactData);
        $mailSent = $this->sendContactNotification($contactData);

        unset($_SESSION['old']);
        if ($mailSent) {
            flash('success', 'Thank you. Your message has been received.');
        } else {
            flash('success', 'Thank you. Your message has been received. Email notification is currently unavailable.');
        }
        redirect('/contact');
    }

    private function sendContactNotification(array $contactData): bool
    {
        $to = (string) config('contact_recipient_email', 'info@keelson.ae');
        if ($to === '') {
            error_log('Contact email not sent: contact_recipient_email is empty.');
            return false;
        }

        $subject = 'New Contact Form Message - ' . ($contactData['name'] ?: 'Unknown Sender');
        $lines = [
            'A new contact form message was submitted.',
            '',
            'Name: ' . $contactData['name'],
            'Email: ' . $contactData['email'],
            'Phone: ' . ($contactData['phone'] ?: '-'),
            'Company: ' . ($contactData['company'] ?: '-'),
            '',
            'Message:',
            $contactData['message'],
        ];
        $body = implode("\r\n", $lines);

        $from = (string) config('contact_from_email', 'noreply@keelson.ae');
        $senderEmail = str_replace(["\r", "\n"], '', (string) $contactData['email']);

        $headers = [
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
            'From: ' . $from,
            'Reply-To: ' . $senderEmail,
            'X-Mailer: PHP/' . PHP_VERSION,
        ];

        $smtpEnabled = (bool) config('contact_smtp_enabled', false);
        if ($smtpEnabled) {
            $sent = $this->sendViaSmtp($to, $subject, $body, $from, $senderEmail);
        } else {
            $sent = @mail($to, $subject, $body, implode("\r\n", $headers));
        }

        if (!$sent) {
            error_log('Contact email not sent: recipient=' . $to . ', sender=' . $senderEmail);
        }

        return $sent;
    }

    private function sendViaSmtp(string $to, string $subject, string $body, string $from, string $replyTo): bool
    {
        $host = (string) config('contact_smtp_host', '');
        $port = (int) config('contact_smtp_port', 465);
        $username = (string) config('contact_smtp_username', '');
        $password = (string) config('contact_smtp_password', '');
        $encryption = strtolower((string) config('contact_smtp_encryption', 'ssl'));

        if ($host === '' || $username === '' || $password === '') {
            error_log('Contact SMTP not configured: host/username/password missing.');
            return false;
        }

        $remoteHost = $encryption === 'ssl' ? 'ssl://' . $host : $host;
        $socket = @stream_socket_client($remoteHost . ':' . $port, $errno, $errstr, 15);
        if (!$socket) {
            error_log('Contact SMTP connection failed: ' . $errstr . ' (' . $errno . ')');
            return false;
        }

        stream_set_timeout($socket, 15);

        try {
            $this->smtpExpect($socket, [220]);
            $this->smtpCommand($socket, 'EHLO localhost', [250]);

            if ($encryption === 'tls') {
                $this->smtpCommand($socket, 'STARTTLS', [220]);
                if (!@stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                    throw new RuntimeException('SMTP TLS negotiation failed.');
                }
                $this->smtpCommand($socket, 'EHLO localhost', [250]);
            }

            $this->smtpCommand($socket, 'AUTH LOGIN', [334]);
            $this->smtpCommand($socket, base64_encode($username), [334]);
            $this->smtpCommand($socket, base64_encode($password), [235]);

            $this->smtpCommand($socket, 'MAIL FROM:<' . $from . '>', [250]);
            $this->smtpCommand($socket, 'RCPT TO:<' . $to . '>', [250, 251]);
            $this->smtpCommand($socket, 'DATA', [354]);

            $lines = [
                'From: ' . $from,
                'To: ' . $to,
                'Reply-To: ' . $replyTo,
                'Subject: ' . $subject,
                'MIME-Version: 1.0',
                'Content-Type: text/plain; charset=UTF-8',
                '',
                $body,
            ];
            $message = implode("\r\n", $lines);
            $message = str_replace("\n.", "\n..", $message);

            fwrite($socket, $message . "\r\n.\r\n");
            $this->smtpExpect($socket, [250]);
            $this->smtpCommand($socket, 'QUIT', [221]);
            fclose($socket);
            return true;
        } catch (Throwable $e) {
            error_log('Contact SMTP send failed: ' . $e->getMessage());
            if (is_resource($socket)) {
                fclose($socket);
            }
            return false;
        }
    }

    private function smtpCommand($socket, string $command, array $expectedCodes): void
    {
        fwrite($socket, $command . "\r\n");
        $this->smtpExpect($socket, $expectedCodes);
    }

    private function smtpExpect($socket, array $expectedCodes): void
    {
        $response = '';
        while (($line = fgets($socket, 515)) !== false) {
            $response .= $line;
            if (strlen($line) >= 4 && $line[3] === ' ') {
                break;
            }
        }

        $code = (int) substr($response, 0, 3);
        if (!in_array($code, $expectedCodes, true)) {
            throw new RuntimeException('SMTP unexpected response: ' . trim($response));
        }
    }
}
