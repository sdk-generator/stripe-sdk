<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Used by:
 * - V1.Sources.Post.Mandate.Notification_method
 * - V1.Sources.BySource.Post.Mandate.Notification_method
 */
enum NotificationMethodEnum: string
{
    case DeprecatedNone = 'deprecated_none';
    case Email = 'email';
    case Manual = 'manual';
    case None = 'none';
    case StripeEmail = 'stripe_email';
}
