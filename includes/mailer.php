<?php
declare(strict_types=1);

require_once __DIR__ . '/../lib/PHPMailer/Exception.php';
require_once __DIR__ . '/../lib/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/../lib/PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as MailerException;

/**
 * Envía un email. Usa driver 'log' o 'smtp' según config.
 *
 * @param array{to_email:string,to_name:string,subject:string,html:string,text:string,list_unsub:string} $msg
 */
function mailer_send(array $msg): bool {
    $cfg  = cfg()['mail'];
    $logs = __DIR__ . '/../logs';

    if ($cfg['driver'] === 'log') {
        if (!is_dir($logs)) mkdir($logs, 0750, true);
        $ts   = date('Y-m-d_H-i-s_') . substr(uniqid(), -6);
        $path = "$logs/mail-$ts.eml";
        $raw  = "To: {$msg['to_name']} <{$msg['to_email']}>\r\n"
              . "From: {$cfg['from_name']} <{$cfg['from_email']}>\r\n"
              . "Reply-To: {$cfg['reply_to']}\r\n"
              . "Subject: {$msg['subject']}\r\n"
              . "List-Unsubscribe: {$msg['list_unsub']}\r\n"
              . "List-Unsubscribe-Post: List-Unsubscribe=One-Click\r\n"
              . "Precedence: bulk\r\n"
              . "X-Auto-Response-Suppress: OOF, AutoReply\r\n"
              . "\r\n--- HTML BODY ---\r\n"
              . $msg['html']
              . "\r\n--- PLAIN TEXT BODY ---\r\n"
              . $msg['text'];
        file_put_contents($path, $raw);
        return true;
    }

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = $cfg['host'];
        $mail->SMTPAuth   = true;
        $mail->Username   = $cfg['user'];
        $mail->Password   = $cfg['pass'];
        $mail->SMTPSecure = $cfg['secure'];
        $mail->Port       = $cfg['port'];
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom($cfg['from_email'], $cfg['from_name']);
        $mail->addReplyTo($cfg['reply_to']);
        $mail->addAddress($msg['to_email'], $msg['to_name']);

        $mail->addCustomHeader('List-Unsubscribe', $msg['list_unsub']);
        $mail->addCustomHeader('List-Unsubscribe-Post', 'List-Unsubscribe=One-Click');
        $mail->addCustomHeader('Precedence', 'bulk');
        $mail->addCustomHeader('X-Auto-Response-Suppress', 'OOF, AutoReply');

        $mail->isHTML(true);
        $mail->Subject = $msg['subject'];
        $mail->Body    = $msg['html'];
        $mail->AltBody = $msg['text'];

        $mail->send();
        return true;
    } catch (MailerException) {
        return false;
    }
}
