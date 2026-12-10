<?php

namespace App\Mail;

use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;

/**
 * Sends through PHP's mail() function (MAIL_MAILER=php), for hosts where only
 * mail() is configured and the sendmail binary cannot be called directly.
 *
 * shortcut: Bcc recipients are dropped (Symfony strips the Bcc header and mail() only
 * takes "To"); switch to smtp/sendmail if Bcc is ever needed.
 */
class PhpMailTransport extends AbstractTransport
{
    protected function doSend(SentMessage $message): void
    {
        [$to, $subject, $headers, $body] = self::split($message->toString());

        $sender = $message->getEnvelope()->getSender()->getAddress();

        if (!mail($to, $subject, $body, $headers, '-f' . $sender)) {
            throw new TransportException('PHP mail() refused the message; check sendmail_path / SMTP in php.ini.');
        }
    }

    /**
     * mail() adds "To" and "Subject" itself, so they are pulled out of the raw headers.
     *
     * @return array{0: string, 1: string, 2: string, 3: string} [to, subject, other headers, body]
     */
    public static function split(string $raw): array
    {
        [$head, $body] = explode("\r\n\r\n", $raw, 2) + [1 => ''];

        $to = $subject = '';
        $headers = [];
        // Split on line breaks that do not start a folded continuation line.
        foreach (preg_split('/\r\n(?![ \t])/', $head) as $line) {
            [$name, $value] = explode(':', $line, 2) + [1 => ''];
            $unfolded = trim(preg_replace('/\r\n[ \t]+/', ' ', $value));

            match (strtolower($name)) {
                'to' => $to = $unfolded,
                'subject' => $subject = $unfolded,
                default => $headers[] = $line,
            };
        }

        return [$to, $subject, implode("\r\n", $headers), $body];
    }

    public function __toString(): string
    {
        return 'php://mail';
    }
}
