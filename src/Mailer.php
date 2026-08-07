<?php
declare(strict_types=1);

namespace Talentia;


final class Mailer
{
    public static function send(string $to, string $subject, string $body): void
    {
        $log = rtrim((string)config('uploads.dir'), '/') . '/mail.log';
        @file_put_contents(
            $log,
            sprintf("[%s] TO:%s SUBJ:%s\n%s\n---\n", date('c'), $to, $subject, $body),
            FILE_APPEND
        );
    }
}
