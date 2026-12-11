<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - source_mandate_notification.Object
 */
enum MandateNotificationEnum: string
{
    case SourceMandateNotification = 'source_mandate_notification';
}
