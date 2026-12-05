
<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class EmailService
{
    /**
     * Send an email using the configured SMTP server.
     */
    private static function send(
        string $recipient,
        string $recipientName,
        string $subject,
        string $htmlBody
    ): bool {
        try {
            
            require_once dirname(__DIR__, 2) . '/vendor/autoload.php';
            $config = require dirname(__DIR__) . '/Config/mail.php';

            $mail = new PHPMailer(true);
            $mail->Timeout = 10;

            $mail->isSMTP();
            $mail->Host = $config['host'];
            $mail->Port = $config['port'];
            $mail->SMTPAuth = $config['auth'];

            if ($config['auth']) {
                $mail->Username = $config['username'];
                $mail->Password = $config['password'];
            }

            if ($config['encryption'] === 'tls') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            } elseif ($config['encryption'] === 'ssl') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            }

            $mail->CharSet = 'UTF-8';

            $mail->setFrom(
                $config['from_email'],
                $config['from_name']
            );

            $mail->addAddress($recipient, $recipientName);

            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $htmlBody;

            $mail->AltBody = trim(strip_tags(
                str_replace(['<br>', '<br/>', '<br />'], "\n", $htmlBody)
            ));

            $mail->send();

            return true;

        } catch (Throwable $exception) {
            error_log(
                'AgriReach email error: ' . $exception->getMessage()
            );

            return false;
        }
    }

    /**
     * Send a buyer registration confirmation.
     */
    public static function sendBuyerConfirmation(
        string $name,
        string $email
    ): bool {
        $body = '
            <h2>Welcome to AgriReach!</h2>
            <p>Hello ' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . ',</p>
            <p>Your AgriReach Marketplace account has been created successfully.</p>
            <p>You can now log in and explore fresh produce from local farmers.</p>
            <p>Thank you for joining AgriReach!</p>
        ';

        return self::send(
            $email,
            $name,
            'Welcome to AgriReach Marketplace',
            $body
        );
    }

    /**
     * Send a farmer application confirmation.
     */
    public static function sendFarmerConfirmation(
        string $name,
        string $email
    ): bool {
        $body = '
            <h2>Farmer Application Received</h2>
            <p>Hello ' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . ',</p>
            <p>Thank you for registering as a farmer with AgriReach Marketplace.</p>
            <p>Your application has been received and is currently pending administrator approval.</p>
            <p>You will be able to manage your produce listings once your account is approved.</p>
            <p>Thank you for choosing AgriReach!</p>
        ';

        return self::send(
            $email,
            $name,
            'AgriReach Farmer Application Received',
            $body
        );
    }

    /**
     * Notify all registered administrators about a new farmer application.
     */
    public static function notifyAdministrators(
        string $farmerName,
        string $farmerEmail
    ): void {
        try {
            $stmt = db()->query(
                "SELECT full_name, email FROM users WHERE role = 'admin' AND is_active = TRUE"
            );

            $administrators = $stmt->fetchAll();

            foreach ($administrators as $admin) {
                $body = '
                    <h2>New Farmer Application</h2>
                    <p>A new farmer has registered on AgriReach Marketplace.</p>
                    <p><strong>Farmer:</strong> ' .
                    htmlspecialchars($farmerName, ENT_QUOTES, 'UTF-8') . '</p>
                    <p><strong>Email:</strong> ' .
                    htmlspecialchars($farmerEmail, ENT_QUOTES, 'UTF-8') . '</p>
                    <p>The application is awaiting your review.</p>
                ';

                self::send(
                    $admin['email'],
                    $admin['full_name'],
                    'New Farmer Application - AgriReach',
                    $body
                );
            }

            if (!$administrators) {
                error_log('AgriReach: No active administrators found for notification.');
            }

        } catch (Throwable $exception) {
            error_log(
                'AgriReach administrator notification error: ' .
                $exception->getMessage()
            );
        }
    }
}

