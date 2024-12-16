<?php

declare(strict_types=1);

namespace App\Services;

use App\Exception\WorkspaceNotFoundException;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;

// phpcs:disable PSR1.Files.SideEffects
readonly class SentryService
{
    public function getBeforeSend(): callable
    {
        return static function (\Sentry\Event $event, ?\Sentry\EventHint $hint): ?\Sentry\Event {
            // Ignore the event if the original exception is an instance of MyException
            if ($hint !== null) {
                if (
                    $hint->exception instanceof WorkspaceNotFoundException ||
                    $hint->exception instanceof AccessDeniedException ||
                    $hint->exception?->getMessage() &&
                    (strtolower($hint->exception?->getMessage()) === 'user not found' ||
                    str_contains(strtolower($hint->exception?->getMessage()), 'credentials not valid') ||
                    strtolower($hint->exception->getMessage()) === 'access denied')
                ) {
                    return null;
                }
            }

            return $event;
        };
    }
}
