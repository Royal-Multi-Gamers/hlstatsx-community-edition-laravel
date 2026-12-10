<?php

use App\Mail\PhpMailTransport;
use Symfony\Component\Mime\Email;

test('split pulls To and Subject out of the raw message and keeps the rest', function () {
    $email = (new Email())
        ->from('stats@example.com')
        ->to('Joueur <player@example.com>')
        ->subject(str_repeat('Confirmez la suppression de votre compte é ', 3))
        ->text('Bonjour');

    [$to, $subject, $headers, $body] = PhpMailTransport::split($email->toString());

    expect($to)->toBe('Joueur <player@example.com>')
        ->and(iconv_mime_decode($subject, 0, 'UTF-8'))->toBe(trim(str_repeat('Confirmez la suppression de votre compte é ', 3)))
        ->and($subject)->not->toContain("\r\n")
        ->and($headers)->toContain('From: stats@example.com')
        ->and($headers)->not->toMatch('/^(To|Subject):/mi')
        ->and($body)->toContain('Bonjour');
});
